<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notizie ed Eventi - Manager Live</title>
    <link rel="stylesheet" href="/css/app.css">
    <script src="/js/app.js" defer></script>
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --card-hover: #27354f;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --accent-green: #10b981;
            --accent-green-hover: #059669;
            --accent-amber: #f59e0b;
            --accent-purple: #8b5cf6;
            --accent-red: #ef4444;
            --accent-red-hover: #dc2626;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        html {
            max-width: 100vw;
            width: 100%;
            overflow-x: hidden !important;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            padding: 1.5rem 1rem;
            max-width: 100vw;
            width: 100%;
            overflow-x: hidden !important;
            box-sizing: border-box;
            position: relative;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 900px;
            margin: 0 auto 1.5rem auto;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
            flex-wrap: wrap !important;
            gap: 1rem;
        }

        .header-title-group h1 {
            font-size: 1.6rem;
            color: #ffffff;
            font-weight: 700;
        }

        .header-title-group p {
            color: var(--text-muted);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .nav-links {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .btn-nav {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.45rem 1rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .btn-nav:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .player-badge {
            background: rgba(59, 130, 246, 0.15);
            border: 1px solid var(--primary);
            padding: 0.4rem 0.9rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            color: #60a5fa;
            font-weight: 500;
        }

        .live-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: var(--accent-green);
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--accent-green);
            box-shadow: 0 0 8px var(--accent-green);
            animation: livePulse 1.8s infinite ease-in-out;
        }

        @keyframes livePulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.35); opacity: 0.5; }
        }

        @keyframes cardEntrance {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .news-card-new {
            animation: cardEntrance 0.3s ease-out;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        /* FILTERS BAR */
        .filters-panel {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .filter-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .filter-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            min-width: 130px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .filter-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-filter {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 0.35rem 0.8rem;
            border-radius: 0.4rem;
            font-size: 0.825rem;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
        }

        .btn-filter:hover {
            border-color: var(--primary);
            color: var(--text-main);
        }

        .btn-filter.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
            font-weight: 600;
        }

        /* SCROLL VIEW CONTAINER */
        .news-scroll-container {
            max-height: 65vh;
            overflow-y: auto;
            padding-right: 0.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .news-scroll-container::-webkit-scrollbar {
            width: 8px;
        }

        .news-scroll-container::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.6);
            border-radius: 4px;
        }

        .news-scroll-container::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
        }

        .news-scroll-container::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }

        /* NEWS CARDS: TWO SECTIONS (TITLE AND DESCRIPTION) */
        .news-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.875rem;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
            position: relative;
        }

        /* ONLY NOTIFICATIONS ARE CLICKABLE */
        .news-card.card-notification {
            cursor: pointer;
            border-left: 4px solid var(--accent-purple);
        }

        .news-card.card-notification:hover {
            border-color: var(--primary);
            border-left-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
            background-color: var(--card-hover);
        }

        .news-card.card-event {
            cursor: default;
            border-left: 4px solid var(--primary);
        }

        /* SEZIONE 1: TITOLO */
        .news-card-title-section {
            background: linear-gradient(180deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.6) 100%);
            border-bottom: 1px solid var(--border-color);
            padding: 1.1rem 1.4rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .news-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.4;
            flex: 1;
            min-width: 250px;
        }

        .news-meta {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .badge-tag {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.2rem 0.5rem;
            border-radius: 0.35rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .badge-notification {
            background: rgba(139, 92, 246, 0.2);
            color: #c4b5fd;
            border: 1px solid rgba(139, 92, 246, 0.4);
        }

        .badge-event {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.4);
        }

        .badge-type {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.4);
        }

        .news-date {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* SEZIONE 2: DESCRIZIONE */
        .news-card-description-section {
            padding: 1.1rem 1.4rem;
            font-size: 0.95rem;
            line-height: 1.6;
            color: #e2e8f0;
        }

        .clickable-hint {
            font-size: 0.8rem;
            color: #a78bfa;
            margin-top: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-weight: 500;
        }

        .empty-state {
            background: var(--card-bg);
            border: 1px dashed var(--border-color);
            border-radius: 0.875rem;
            padding: 3rem 1.5rem;
            text-align: center;
            color: var(--text-muted);
        }

        /* POP-UP MODAL FOR NOTIFICATIONS */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            padding: 1.25rem;
            backdrop-filter: blur(4px);
            overflow-y: auto;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            width: 100%;
            max-width: 540px;
            max-height: 85vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.6);
            overflow: hidden;
            animation: modalFadeIn 0.2s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            background: rgba(15, 23, 42, 0.4);
            flex-shrink: 0;
        }

        .modal-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #ffffff;
        }

        .btn-close-modal {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 1.5rem;
            cursor: pointer;
            line-height: 1;
        }

        .btn-close-modal:hover {
            color: #ffffff;
        }

        .modal-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            flex: 1 1 auto;
            overflow-y: auto;
            max-height: calc(85vh - 140px);
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
        }

        .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.3);
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 9999px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.4);
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 1rem;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }

        .detail-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .detail-value {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-main);
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            padding: 1.25rem 1.5rem;
            border-top: 1px solid var(--border-color);
            background: rgba(15, 23, 42, 0.4);
            flex-shrink: 0;
        }

        .btn-modal {
            padding: 0.6rem 1.2rem;
            border-radius: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.15s ease;
        }

        .btn-accept {
            background-color: var(--accent-green);
            color: #ffffff;
        }

        .btn-accept:hover:not(:disabled) {
            background-color: var(--accent-green-hover);
        }

        .btn-decline {
            background-color: var(--accent-red);
            color: #ffffff;
        }

        .btn-decline:hover:not(:disabled) {
            background-color: var(--accent-red-hover);
        }

        .btn-modal:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .btn-secondary {
            background-color: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-main);
        }

        .btn-secondary:hover {
            border-color: var(--primary);
        }

        .auth-notice {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-style: italic;
            margin-top: 0.25rem;
        }

        @media (max-width: 768px) {
            .modal-box {
                max-height: 92vh;
                margin: auto;
            }

            .modal-body {
                max-height: calc(92vh - 130px);
                padding: 1.15rem;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .modal-actions {
                flex-wrap: wrap;
            }

            .modal-actions .btn-modal {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-title-group">
            <h1>Notizie ed Eventi</h1>
            <p>Aggiornamenti in tempo reale su eventi, annunci e notifiche di mercato</p>
        </div>
        <div class="nav-links">
            <div class="live-indicator">
                <span class="live-dot"></span>
                <span>Live</span>
            </div>
            <a href="/dashboard" class="btn-nav">&larr; Dashboard</a>
            <div class="player-badge">
                Giocatore: <strong>{{ $player->name }}</strong>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- BARRA FILTRI -->
        <div class="filters-panel">
            <div class="filter-row">
                <span class="filter-label">Tipo Notizia:</span>
                <div class="filter-buttons" id="filterNewsType">
                    <button type="button" class="btn-filter {{ $filterType === 'all' ? 'active' : '' }}" data-filter="all">Tutte</button>
                    <button type="button" class="btn-filter {{ $filterType === 'event' ? 'active' : '' }}" data-filter="event">Solo Eventi</button>
                    <button type="button" class="btn-filter {{ $filterType === 'notification' ? 'active' : '' }}" data-filter="notification">Solo Notifiche</button>
                </div>
            </div>

            <div class="filter-row" id="filterNotifTypeRow">
                <span class="filter-label">Tipo Notifica:</span>
                <div class="filter-buttons" id="filterNotifType">
                    <button type="button" class="btn-filter {{ $filterNotifType === 'all' ? 'active' : '' }}" data-notif-filter="all">Tutte le notifiche</button>
                    <button type="button" class="btn-filter {{ $filterNotifType === 'BUY_REQUEST' ? 'active' : '' }}" data-notif-filter="BUY_REQUEST">Richieste Acquisto</button>
                    <button type="button" class="btn-filter {{ $filterNotifType === 'SELL_PROPOSAL' ? 'active' : '' }}" data-notif-filter="SELL_PROPOSAL">Proposte Vendita</button>
                    <button type="button" class="btn-filter {{ $filterNotifType === 'HOLDING_PARTNERSHIP' ? 'active' : '' }}" data-notif-filter="HOLDING_PARTNERSHIP">Partnership Holding</button>
                </div>
            </div>
        </div>

        <!-- SCROLL VIEW: LISTA NOTIZIE ED EVENTI -->
        <div class="news-scroll-container" id="newsFeedContainer">
            @forelse($feed as $item)
                @php
                    $isNotification = ($item['item_type'] === 'notification');
                    $notifType = $item['notif_type'] ?? '';
                    $notifDetails = $item['details'] ?? [];
                    $isDirectReceiver = false;
                    if ($isNotification) {
                        $isDirectReceiver = (($item['receiver_type'] === 'PLAYER' || $item['receiver_type'] === \App\Models\Player::class) && (int) $item['receiver_id'] === (int) $player->id);
                    }
                @endphp

                <article
                    class="news-card {{ $isNotification ? 'card-notification notification-clickable-card' : 'card-event' }}"
                    id="item-{{ $item['id'] }}"
                    data-item-type="{{ $item['item_type'] }}"
                    data-notif-type="{{ $notifType }}"
                    data-clickable="{{ $item['is_clickable'] ? 'true' : 'false' }}"
                    data-is-clickable="{{ $item['is_clickable'] ? 'true' : 'false' }}"
                    @if($isNotification)
                        onclick="openNotificationModalById('{{ $item['id'] }}')"
                    @endif
                >
                    <!-- SEZIONE 1: TITOLO -->
                    <header class="news-card-title-section">
                        <h2 class="news-title">{{ $item['title'] }}</h2>
                        <div class="news-meta">
                            @if($isNotification)
                                <span class="badge-tag badge-notification">Notifica</span>
                                @if($notifType === 'BUY_REQUEST')
                                    <span class="badge-tag badge-type">Richiesta Acquisto</span>
                                @elseif($notifType === 'SELL_PROPOSAL')
                                    <span class="badge-tag badge-type">Proposta Vendita</span>
                                @elseif($notifType === 'HOLDING_PARTNERSHIP')
                                    <span class="badge-tag badge-type">Partnership Holding</span>
                                @endif
                            @else
                                <span class="badge-tag badge-event">{{ $item['category'] ?? 'Evento' }}</span>
                            @endif
                            <time class="news-date" datetime="{{ $item['timestamp'] }}">
                                {{ $item['formatted_date'] ?? $item['timestamp'] }}
                            </time>
                        </div>
                    </header>

                    <!-- SEZIONE 2: DESCRIZIONE -->
                    <div class="news-card-description-section">
                        <p>{{ $item['description'] }}</p>
                        @if($isNotification)
                            <div class="clickable-hint">
                                <span>&#128065;</span>
                                <span>Clicca per visualizzare i dettagli completi</span>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="empty-state" id="emptyStateMessage">
                    <p>Nessuna notizia o notifica al momento.</p>
                </div>
            @endforelse
        </div>
    </main>

    <!-- POP-UP MODAL PER NOTIFICHE -->
    <div class="modal-overlay" id="notificationModal" onclick="if(event.target === this) closeNotificationModal();">
        <div class="modal-box">
            <header class="modal-header">
                <h3 class="modal-title" id="modalTitle">Dettaglio Notifica</h3>
                <button type="button" class="btn-close-modal" onclick="closeNotificationModal()">&times;</button>
            </header>

            <div class="modal-body">
                <p id="modalDescription" style="color: var(--text-muted); line-height: 1.5;"></p>

                <div class="details-grid" id="modalDetailsGrid">
                    <!-- Populated dynamically via JS from JSON details -->
                </div>

                <div id="authNotice" class="auth-notice" style="display: none;"></div>
            </div>

            <footer class="modal-actions" id="modalActions">
                <button type="button" class="btn-modal btn-secondary" onclick="closeNotificationModal()">Chiudi</button>
                <div id="buyRequestActions" style="display: none; gap: 0.5rem;">
                    <form id="acceptForm" method="POST" action="/news/accept" style="display: inline;">
                        @csrf
                        <input type="hidden" name="notification_id" id="acceptNotificationId" value="">
                        <button type="submit" id="btnAccept" class="btn-modal btn-accept">Accetta</button>
                    </form>
                    <form id="declineForm" method="POST" action="/news/deny" style="display: inline;">
                        @csrf
                        <input type="hidden" name="notification_id" id="denyNotificationId" value="">
                        <button type="submit" id="btnDecline" class="btn-modal btn-decline">Rifiuta</button>
                    </form>
                </div>
                <div id="sellProposalActions" style="display: none;">
                    <form id="proposeForm" method="POST" action="/news/propose" style="display: inline;">
                        @csrf
                        <input type="hidden" name="notification_id" id="proposeNotificationId" value="">
                        <button type="submit" id="btnPropose" class="btn-modal" style="background-color: var(--primary); color: #ffffff;">Proponi</button>
                    </form>
                </div>
            </footer>
        </div>
    </div>

    <script>
        // Client-side instant filtering
        let currentType = '{{ $filterType }}';
        let currentNotifType = '{{ $filterNotifType }}';

        // Local cache of all feed items mapped by id
        let feedItemsMap = {};
        let initialFeed = @json($feed);
        initialFeed.forEach(item => {
            feedItemsMap[item.id] = item;
        });

        // Currently open modal tracking
        let activeModalNotificationId = null;

        document.querySelectorAll('#filterNewsType .btn-filter').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#filterNewsType .btn-filter').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentType = btn.getAttribute('data-filter');
                applyFilters();
            });
        });

        document.querySelectorAll('#filterNotifType .btn-filter').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#filterNotifType .btn-filter').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentNotifType = btn.getAttribute('data-notif-filter');
                applyFilters();
            });
        });

        function applyFilters() {
            const cards = document.querySelectorAll('.news-card');
            cards.forEach(card => {
                const itemType = card.getAttribute('data-item-type');
                const notifType = card.getAttribute('data-notif-type');

                let matchType = (currentType === 'all' || itemType === currentType);
                let matchNotif = true;

                if (currentNotifType !== 'all') {
                    matchNotif = (itemType === 'notification' && notifType === currentNotifType);
                }

                if (matchType && matchNotif) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function getFeedSignature(items) {
            if (!items || !items.length) return '';
            return items.map(it => `${it.id}:${it.status || ''}:${it.timestamp || ''}:${it.title || ''}`).join('|');
        }

        let currentFeedSignature = getFeedSignature(initialFeed);

        function renderFeed(items) {
            const container = document.getElementById('newsFeedContainer');
            if (!container) return;

            if (!items || items.length === 0) {
                container.innerHTML = '<div class="empty-state" id="emptyStateMessage"><p>Nessuna notizia o notifica al momento.</p></div>';
                feedItemsMap = {};
                return;
            }

            const previousIds = new Set(Object.keys(feedItemsMap));
            const newMap = {};
            let html = '';

            items.forEach(item => {
                newMap[item.id] = item;
                const isNew = !previousIds.has(item.id);
                const isNotification = (item.item_type === 'notification');
                const notifType = item.notif_type || '';

                let badgeHtml = '';
                if (isNotification) {
                    badgeHtml = '<span class="badge-tag badge-notification">Notifica</span>';
                    if (notifType === 'BUY_REQUEST') {
                        badgeHtml += ' <span class="badge-tag badge-type">Richiesta Acquisto</span>';
                    } else if (notifType === 'SELL_PROPOSAL') {
                        badgeHtml += ' <span class="badge-tag badge-type">Proposta Vendita</span>';
                    } else if (notifType === 'HOLDING_PARTNERSHIP') {
                        badgeHtml += ' <span class="badge-tag badge-type">Partnership Holding</span>';
                    }
                } else {
                    badgeHtml = `<span class="badge-tag badge-event">${escapeHtml(item.category || 'Evento')}</span>`;
                }

                let descSection = `<p>${escapeHtml(item.description)}</p>`;
                if (isNotification) {
                    descSection += `<div class="clickable-hint">
                        <span>&#128065;</span>
                        <span>Clicca per visualizzare i dettagli completi</span>
                    </div>`;
                }

                const cardClasses = [
                    'news-card',
                    isNotification ? 'card-notification notification-clickable-card' : 'card-event',
                    isNew ? 'news-card-new' : ''
                ].filter(Boolean).join(' ');

                const clickAttr = isNotification ? `onclick="openNotificationModalById('${escapeHtml(item.id)}')"` : '';

                html += `
                    <article
                        class="${cardClasses}"
                        id="item-${escapeHtml(item.id)}"
                        data-item-type="${escapeHtml(item.item_type)}"
                        data-notif-type="${escapeHtml(notifType)}"
                        data-clickable="${item.is_clickable ? 'true' : 'false'}"
                        data-is-clickable="${item.is_clickable ? 'true' : 'false'}"
                        ${clickAttr}
                    >
                        <header class="news-card-title-section">
                            <h2 class="news-title">${escapeHtml(item.title)}</h2>
                            <div class="news-meta">
                                ${badgeHtml}
                                <time class="news-date" datetime="${escapeHtml(item.timestamp)}">
                                    ${escapeHtml(item.formatted_date || item.timestamp)}
                                </time>
                            </div>
                        </header>
                        <div class="news-card-description-section">
                            ${descSection}
                        </div>
                    </article>
                `;
            });

            container.innerHTML = html;
            feedItemsMap = newMap;
            applyFilters();

            // Reconcile modal if active
            if (activeModalNotificationId) {
                const updatedItem = feedItemsMap[activeModalNotificationId];
                if (!updatedItem || (updatedItem.status && updatedItem.status !== 'PENDING')) {
                    const authNotice = document.getElementById('authNotice');
                    const btnAccept = document.getElementById('btnAccept');
                    const btnDecline = document.getElementById('btnDecline');
                    if (btnAccept) btnAccept.disabled = true;
                    if (btnDecline) btnDecline.disabled = true;
                    if (authNotice) {
                        authNotice.textContent = updatedItem
                            ? `Notifica già elaborata (stato: ${updatedItem.status}).`
                            : 'Questa notifica è stata completata o non è più disponibile.';
                        authNotice.style.display = 'block';
                    }
                }
            }
        }

        function openNotificationModalById(itemId) {
            const item = feedItemsMap[itemId];
            if (!item) return;
            openNotificationModal(item, item.can_respond ?? false);
        }

        // Notification Pop-up Modal handler
        function openNotificationModal(item, canRespond) {
            activeModalNotificationId = item.id;
            const modal = document.getElementById('notificationModal');
            document.getElementById('modalTitle').textContent = item.title;
            document.getElementById('modalDescription').textContent = item.description;

            const grid = document.getElementById('modalDetailsGrid');
            grid.innerHTML = '';

            const details = item.details || {};
            let fields = [];

            if (item.notif_type === 'HOLDING_PARTNERSHIP') {
                // For holding partnership insert ONLY:
                // 1. type
                // 2. sender
                // 3. contributed capital of receiver
                // 4. name of the partners
                // 5. total capital
                // 6. name (of holding)

                // Partner names
                let partnerNames = 'N/A';
                if (Array.isArray(details.partners) && details.partners.length > 0) {
                    partnerNames = details.partners
                        .map(p => {
                            if (typeof p === 'string') return p;
                            if (p && typeof p === 'object') return p.name || (p.player_id ? 'ID #' + p.player_id : '');
                            return String(p);
                        })
                        .filter(Boolean)
                        .join(', ');
                } else if (typeof details.partners === 'string') {
                    partnerNames = details.partners;
                } else if (details.partner_names) {
                    partnerNames = Array.isArray(details.partner_names) ? details.partner_names.join(', ') : String(details.partner_names);
                }

                // Contributed capital of receiver
                let contributedCap = 'N/A';
                const cCap = details.contributed_capital ?? details.receiver_contributed_capital;
                if (cCap !== undefined && cCap !== null && cCap !== '') {
                    contributedCap = '€' + Number(cCap).toLocaleString('it-IT');
                }

                // Total capital
                let totalCap = 'N/A';
                if (details.total_capital !== undefined && details.total_capital !== null && details.total_capital !== '') {
                    totalCap = '€' + Number(details.total_capital).toLocaleString('it-IT');
                }

                const holdingName = details.holding_name || details.name || 'N/A';
                const senderName = item.sender_name || details.creator_name || (details.sender_id ? 'ID #' + details.sender_id : 'N/A');

                fields = [
                    { label: 'Tipo', value: 'Partnership Holding', field: 'type' },
                    { label: 'Mittente', value: senderName, field: 'sender' },
                    { label: 'Capitale conferito destinatario', value: contributedCap, field: 'contributed_capital' },
                    { label: 'Partner', value: partnerNames, field: 'partners' },
                    { label: 'Capitale totale', value: totalCap, field: 'total_capital' },
                    { label: 'Nome', value: holdingName, field: 'name' },
                ];
            } else {
                // For buy/sell insert ONLY:
                // 1. type
                // 2. sender
                // 3. company
                // 4. number of shares
                // 5. unit price

                let typeLabel = 'Compravendita Azioni';
                if (item.notif_type === 'BUY_REQUEST') {
                    typeLabel = 'Richiesta di Acquisto';
                } else if (item.notif_type === 'SELL_PROPOSAL') {
                    typeLabel = 'Proposta di Vendita';
                } else if (item.notif_type) {
                    typeLabel = item.notif_type;
                }

                const senderName = item.sender_name || (details.sender_id ? 'ID #' + details.sender_id : 'N/A');
                const companyName = details.company_name || (details.company_id ? 'Azienda #' + details.company_id : 'N/A');
                const sharesCount = String(details.quantity ?? details.shares ?? 'N/A');

                let unitPrice = 'Mercato';
                const p = details.price ?? details.price_per_share;
                if (p !== undefined && p !== null && p !== '') {
                    unitPrice = '€' + Number(p).toLocaleString('it-IT');
                }

                fields = [
                    { label: 'Tipo', value: typeLabel, field: 'type' },
                    { label: 'Mittente', value: senderName, field: 'sender' },
                    { label: 'Azienda', value: companyName, field: 'company' },
                    { label: 'Numero quote', value: sharesCount, field: 'shares' },
                    { label: 'Prezzo unitario', value: unitPrice, field: 'unit_price' },
                ];
            }

            // Strictly render ONLY the specified fields above. No other fields are added.
            fields.forEach(f => {
                const div = document.createElement('div');
                div.className = 'detail-item';
                div.setAttribute('data-field', f.field);
                div.innerHTML = `<span class="detail-label">${escapeHtml(f.label)}</span><span class="detail-value">${escapeHtml(f.value)}</span>`;
                grid.appendChild(div);
            });

            // Handle Accept / Decline buttons for BUY_REQUEST & HOLDING_PARTNERSHIP
            const buyActions = document.getElementById('buyRequestActions');
            const sellActions = document.getElementById('sellProposalActions');
            const authNotice = document.getElementById('authNotice');
            const btnAccept = document.getElementById('btnAccept');
            const btnDecline = document.getElementById('btnDecline');
            const acceptNotifInput = document.getElementById('acceptNotificationId');
            const denyNotifInput = document.getElementById('denyNotificationId');
            const proposeNotifInput = document.getElementById('proposeNotificationId');

            if (item.notif_type === 'BUY_REQUEST' || item.notif_type === 'HOLDING_PARTNERSHIP') {
                buyActions.style.display = 'inline-flex';
                sellActions.style.display = 'none';
                acceptNotifInput.value = item.raw_id;
                denyNotifInput.value = item.raw_id;

                if (canRespond && (item.status === 'PENDING' || !item.status)) {
                    btnAccept.disabled = false;
                    btnDecline.disabled = false;
                    btnAccept.style.opacity = '1';
                    btnDecline.style.opacity = '1';
                    btnAccept.style.pointerEvents = 'auto';
                    btnDecline.style.pointerEvents = 'auto';
                    authNotice.style.display = 'none';
                } else {
                    btnAccept.disabled = true;
                    btnDecline.disabled = true;
                    btnAccept.style.opacity = '0.4';
                    btnDecline.style.opacity = '0.4';
                    btnAccept.style.pointerEvents = 'none';
                    btnDecline.style.pointerEvents = 'none';
                    authNotice.textContent = item.status && item.status !== 'PENDING'
                        ? `Notifica già elaborata (stato: ${item.status}).`
                        : 'Solo il destinatario autorizzato (o socio con poteri decisionali) può accettare o rifiutare la richiesta.';
                    authNotice.style.display = 'block';
                }
            } else if (item.notif_type === 'SELL_PROPOSAL') {
                buyActions.style.display = 'none';
                authNotice.style.display = 'none';

                if (item.status === 'PENDING' || !item.status) {
                    sellActions.style.display = 'inline-block';
                    proposeNotifInput.value = item.raw_id;
                } else {
                    sellActions.style.display = 'none';
                }
            } else {
                buyActions.style.display = 'none';
                sellActions.style.display = 'none';
                authNotice.style.display = 'none';
            }

            modal.classList.add('active');
        }

        function closeNotificationModal() {
            activeModalNotificationId = null;
            const modal = document.getElementById('notificationModal');
            modal.classList.remove('active');
        }

        // Real-time polling
        let isPolling = false;
        async function pollLiveNews() {
            if (isPolling) return;
            isPolling = true;
            try {
                const response = await fetch('/news/feed', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (response.ok) {
                    const data = await response.json();
                    if (data && Array.isArray(data.feed)) {
                        const newSignature = getFeedSignature(data.feed);
                        if (newSignature !== currentFeedSignature) {
                            currentFeedSignature = newSignature;
                            renderFeed(data.feed);
                        }
                    }
                }
            } catch (err) {
                // Silently ignore network hiccup and retry next second
            } finally {
                isPolling = false;
            }
        }

        // Poll every 1000ms for immediate real-time update
        setInterval(pollLiveNews, 1000);
    </script>
    @include('partials.notification_overlay')
</body>
</html>
