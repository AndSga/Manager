<!-- Global Notification Overlay: displays "Hai una nuova notifica" only for receiver, disappears automatically after 3 seconds -->
<div id="globalNotificationOverlay" class="global-notification-overlay" style="display: none;" role="alert" aria-live="assertive">
    <div class="notification-overlay-content">
        <div class="notification-overlay-icon">🔔</div>
        <div class="notification-overlay-body">
            <span class="notification-overlay-title">Hai una nuova notifica</span>
        </div>
        <div class="notification-overlay-actions">
            <a href="/news" class="btn-overlay-view">Visualizza</a>
            <button type="button" class="btn-overlay-close" onclick="dismissNotificationOverlay()" aria-label="Chiudi">&times;</button>
        </div>
    </div>
</div>

<style>
.global-notification-overlay {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 99999;
    animation: overlaySlideDown 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    max-width: 90vw;
}

@keyframes overlaySlideDown {
    from {
        opacity: 0;
        transform: translate(-50%, -24px) scale(0.96);
    }
    to {
        opacity: 1;
        transform: translate(-50%, 0) scale(1);
    }
}

@keyframes overlayFadeOut {
    from {
        opacity: 1;
        transform: translate(-50%, 0) scale(1);
    }
    to {
        opacity: 0;
        transform: translate(-50%, -16px) scale(0.96);
    }
}

.notification-overlay-content {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    background: #1e293b;
    color: #ffffff;
    border: 1.5px solid #3b82f6;
    box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.5), 0 0 15px rgba(59, 130, 246, 0.35);
    padding: 0.85rem 1.25rem;
    border-radius: 9999px;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}

.notification-overlay-icon {
    font-size: 1.25rem;
    animation: bellRing 1s ease-in-out infinite alternate;
}

@keyframes bellRing {
    0% { transform: rotate(-10deg); }
    100% { transform: rotate(10deg); }
}

.notification-overlay-title {
    font-weight: 700;
    font-size: 0.95rem;
    color: #f8fafc;
    letter-spacing: -0.01em;
}

.notification-overlay-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-left: 0.5rem;
}

.btn-overlay-view {
    background: #3b82f6;
    color: #ffffff;
    padding: 0.35rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.15s;
}

.btn-overlay-view:hover {
    background: #2563eb;
}

.btn-overlay-close {
    background: transparent;
    border: none;
    color: #94a3b8;
    font-size: 1.2rem;
    cursor: pointer;
    line-height: 1;
    padding: 0 0.25rem;
}

.btn-overlay-close:hover {
    color: #ffffff;
}
</style>

<script>
(function() {
    let overlayTimer = null;
    let lastSeenNotificationId = null;

    window.dismissNotificationOverlay = function() {
        const overlay = document.getElementById('globalNotificationOverlay');
        if (!overlay) return;
        overlay.style.animation = 'overlayFadeOut 0.25s ease-out forwards';
        setTimeout(() => {
            overlay.style.display = 'none';
            overlay.style.animation = '';
        }, 240);
        if (overlayTimer) {
            clearTimeout(overlayTimer);
            overlayTimer = null;
        }
    };

    window.showNotificationOverlay = function(notifId) {
        const overlay = document.getElementById('globalNotificationOverlay');
        if (!overlay) return;

        overlay.style.display = 'flex';
        overlay.style.animation = 'overlaySlideDown 0.35s cubic-bezier(0.16, 1, 0.3, 1)';

        if (overlayTimer) clearTimeout(overlayTimer);

        // Disappear automatically after 3 seconds
        overlayTimer = setTimeout(function() {
            dismissNotificationOverlay();
        }, 3000);
    };

    async function checkNotificationOverlay() {
        try {
            const res = await fetch('/notifications/check-overlay', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (res.ok) {
                const data = await res.json();
                if (data && data.has_new_notification && data.latest_notification_id) {
                    const storedKey = 'notif_seen_' + data.latest_notification_id;
                    if (!sessionStorage.getItem(storedKey) && data.latest_notification_id !== lastSeenNotificationId) {
                        lastSeenNotificationId = data.latest_notification_id;
                        sessionStorage.setItem(storedKey, '1');
                        showNotificationOverlay(data.latest_notification_id);
                    }
                }
            }
        } catch (e) {
            // Silently retry next cycle
        }
    }

    // Check immediately on page load, then poll every 2000ms
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            checkNotificationOverlay();
            setInterval(checkNotificationOverlay, 2000);
        });
    } else {
        checkNotificationOverlay();
        setInterval(checkNotificationOverlay, 2000);
    }
})();
</script>
