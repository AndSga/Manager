/**
 * Manager Live Global Client Application Script
 * Handles real-time notification overlay, responsive utilities, and global interactions.
 */

(function () {
    'use strict';

    let overlayTimer = null;
    let lastSeenNotificationId = null;
    let gameEndRedirectStarted = false;
    let gameEndOverlayStylesAdded = false;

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
     * Pages that must never auto-redirect when a game is finished.
     * The host main page handles the redirect server-side, the lobby must stay
     * usable after the final ranking, and the final ranking itself is the target.
     */
    function isGameEndCheckSuppressed() {
        if (window.MANAGER_LIVE_DISABLE_GAME_END_CHECK) {
            return true;
        }

        const path = window.location.pathname;
        const suppressedPaths = ['/mainPage', '/lobby', '/finalRank'];

        return suppressedPaths.some(function (suppressedPath) {
            return path === suppressedPath || path.indexOf(suppressedPath + '/') === 0;
        });
    }

    function ensureGameEndOverlayStyles() {
        if (gameEndOverlayStylesAdded) {
            return;
        }

        const style = document.createElement('style');
        style.id = 'gameEndOverlayStyles';
        style.textContent = `
            #gameEndedOverlay {
                position: fixed;
                inset: 0;
                z-index: 2147483647;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 1.5rem;
                background: rgba(10, 13, 20, 0.92);
                backdrop-filter: blur(8px);
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                animation: gameEndedFadeIn 0.25s ease-out;
            }

            #gameEndedOverlay .game-ended-card {
                width: 100%;
                max-width: 420px;
                padding: 2.5rem 2rem;
                text-align: center;
                background: #101622;
                border: 1px solid rgba(239, 68, 68, 0.45);
                border-radius: 1rem;
                box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.8), 0 0 30px rgba(239, 68, 68, 0.15);
            }

            #gameEndedOverlay .game-ended-icon {
                width: 64px;
                height: 64px;
                margin: 0 auto 1.25rem auto;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.9rem;
                border-radius: 50%;
                background: rgba(239, 68, 68, 0.12);
                border: 1px solid rgba(239, 68, 68, 0.35);
            }

            #gameEndedOverlay h2 {
                margin: 0 0 0.75rem 0;
                font-size: 1.75rem;
                font-weight: 800;
                letter-spacing: -0.025em;
                color: #f8fafc;
            }

            #gameEndedOverlay p {
                margin: 0;
                font-size: 0.95rem;
                line-height: 1.5;
                color: #94a3b8;
            }

            @keyframes gameEndedFadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
        `;

        document.head.appendChild(style);
        gameEndOverlayStylesAdded = true;
    }

    function showGameEndedOverlay() {
        if (document.getElementById('gameEndedOverlay')) {
            return;
        }

        ensureGameEndOverlayStyles();

        const overlay = document.createElement('div');
        overlay.id = 'gameEndedOverlay';
        overlay.setAttribute('role', 'alert');
        overlay.setAttribute('aria-live', 'assertive');
        overlay.innerHTML = `
            <div class="game-ended-card">
                <div class="game-ended-icon">🏁</div>
                <h2>Game ended</h2>
                <p>La partita è terminata. Verrai reindirizzato alla classifica finale...</p>
            </div>
        `;

        document.body.appendChild(overlay);
    }

    /**
     * When the host ends the game, player pages show a "Game ended" message
     * and then move to the final ranking instead of staying on the dashboard.
     */
    async function checkGameEnded() {
        if (gameEndRedirectStarted || isGameEndCheckSuppressed()) {
            return;
        }

        try {
            const res = await fetch('/lobby/status', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) {
                return;
            }

            const data = await res.json();

            if (data && data.status === 'FINISHED' && data.has_player) {
                gameEndRedirectStarted = true;
                showGameEndedOverlay();

                setTimeout(function () {
                    window.location.href = '/finalRank?source=player';
                }, 2500);
            }
        } catch (e) {
            // Silently retry on the next poll cycle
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
            checkGameEnded();
            enhanceResponsiveTables();
            setInterval(checkNotificationOverlay, 2000);
            setInterval(checkGameEnded, 2000);
        });
    } else {
        checkNotificationOverlay();
        checkGameEnded();
        enhanceResponsiveTables();
        setInterval(checkNotificationOverlay, 2000);
        setInterval(checkGameEnded, 2000);
    }
})();
