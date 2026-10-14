/**
 * Manager Live Global Client Application Script
 * Handles real-time notification overlay, responsive utilities, and global interactions.
 */

(function () {
    'use strict';

    let overlayTimer = null;
    let lastSeenNotificationId = null;

    /**
     * Dismiss the global notification overlay with animation.
     */
    window.dismissNotificationOverlay = function () {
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

    /**
     * Display the global notification overlay for 3 seconds.
     */
    window.showNotificationOverlay = function (notifId) {
        const overlay = document.getElementById('globalNotificationOverlay');
        if (!overlay) return;

        overlay.style.display = 'flex';
        overlay.style.animation = 'overlaySlideDown 0.35s cubic-bezier(0.16, 1, 0.3, 1)';

        if (overlayTimer) {
            clearTimeout(overlayTimer);
        }

        // Remain visible for 3 seconds, then disappear automatically
        overlayTimer = setTimeout(function () {
            dismissNotificationOverlay();
        }, 3000);
    };

    /**
     * Poll endpoint to check if there is an unread notification for the receiver.
     * Only triggers for notifications, never for game_events.
     */
    async function checkNotificationOverlay() {
        try {
            const res = await fetch('/notifications/check-overlay', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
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
            // Silently retry on next poll cycle
        }
    }

    /**
     * Auto-wrap any standalone table with table-responsive on mobile devices
     */
    function enhanceResponsiveTables() {
        const tables = document.querySelectorAll('table');
        tables.forEach((tbl) => {
            if (!tbl.parentElement || !tbl.parentElement.classList.contains('table-responsive')) {
                const wrapper = document.createElement('div');
                wrapper.className = 'table-responsive';
                tbl.parentNode.insertBefore(wrapper, tbl);
                wrapper.appendChild(tbl);
            }
        });
    }

    // Initialize listeners on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            checkNotificationOverlay();
            enhanceResponsiveTables();
            setInterval(checkNotificationOverlay, 2000);
        });
    } else {
        checkNotificationOverlay();
        enhanceResponsiveTables();
        setInterval(checkNotificationOverlay, 2000);
    }
})();
