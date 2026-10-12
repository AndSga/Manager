<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notizie ed Eventi - Manager Live</title>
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

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            padding: 1.5rem 1rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 900px;
            margin: 0 auto 1.5rem auto;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
            flex-wrap: wrap;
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
            padding: 1rem;
            backdrop-filter: blur(4px);
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            width: 100%;
            max-width: 520px;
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
    </style>
</head>
<body>
    <header class="header">
        <div class="header-title-group">
            <h1>Notizie ed Eventi</h1>
            <p>Aggiornamenti in tempo reale su eventi, annunci e notifiche di mercato</p>
        </div>
        <div class="nav-links">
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
                        onclick="openNotificationModal({{ json_encode($item) }}, {{ ($item['can_respond'] ?? false) ? 'true' : 'false' }})"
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
                    <form id="acceptForm" method="POST" style="display: inline;">
                        @csrf
                        <input type="hidden" name="action" value="accept">
                        <button type="submit" id="btnAccept" class="btn-modal btn-accept">Accetta</button>
                    </form>
                    <form id="declineForm" method="POST" style="display: inline;">
                        @csrf
                        <input type="hidden" name="action" value="decline">
                        <button type="submit" id="btnDecline" class="btn-modal btn-decline">Rifiuta</button>
                    </form>
                </div>
            </footer>
        </div>
    </div>

    <script>
        // Client-side instant filtering
        let currentType = '{{ $filterType }}';
        let currentNotifType = '{{ $filterNotifType }}';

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

        // Notification Pop-up Modal handler
        function openNotificationModal(item, canRespond) {
            const modal = document.getElementById('notificationModal');
            document.getElementById('modalTitle').textContent = item.title;
            document.getElementById('modalDescription').textContent = item.description;

            const grid = document.getElementById('modalDetailsGrid');
            grid.innerHTML = '';

            const details = item.details || {};
            const fields = [
                { label: 'Tipo Notifica', value: item.notif_type === 'BUY_REQUEST' ? 'Richiesta di Acquisto' : (item.notif_type === 'SELL_PROPOSAL' ? 'Proposta di Vendita' : item.notif_type) },
                { label: 'Mittente', value: item.sender_name || (details.sender_id ? 'ID #' + details.sender_id : 'N/A') },
                { label: 'Stato Notifica', value: item.status || 'PENDING' },
                { label: 'Azienda', value: details.company_name || (details.company_id ? 'Azienda #' + details.company_id : 'N/A') },
                { label: 'Numero Quote', value: details.quantity || details.shares || 'N/A' },
                { label: 'Prezzo Quota', value: (details.price || details.price_per_share) ? '€' + Number(details.price || details.price_per_share).toLocaleString('it-IT') : 'Mercato' },
            ];

            if (details.sender_id) {
                fields.push({ label: 'ID Mittente', value: details.sender_id });
            }
            if (details.receiver_id) {
                fields.push({ label: 'ID Destinatario', value: details.receiver_id });
            }

            if (details.total_price || (details.quantity && details.price)) {
                const tot = details.total_price || (details.quantity * details.price);
                fields.push({ label: 'Totale Operazione', value: '€' + Number(tot).toLocaleString('it-IT') });
            }

            // Also dynamically append any other unexpected keys in details JSON
            const knownKeys = ['company_id', 'company_name', 'quantity', 'shares', 'price', 'price_per_share', 'total_price', 'sender_id', 'receiver_id'];
            Object.keys(details).forEach(k => {
                if (!knownKeys.includes(k) && details[k] !== null && details[k] !== undefined) {
                    fields.push({ label: k.replace(/_/g, ' ').toUpperCase(), value: String(details[k]) });
                }
            });

            fields.forEach(f => {
                const div = document.createElement('div');
                div.className = 'detail-item';
                div.innerHTML = `<span class="detail-label">${f.label}</span><span class="detail-value">${f.value}</span>`;
                grid.appendChild(div);
            });

            // Handle Accept / Decline buttons for BUY_REQUEST
            const buyActions = document.getElementById('buyRequestActions');
            const authNotice = document.getElementById('authNotice');
            const btnAccept = document.getElementById('btnAccept');
            const btnDecline = document.getElementById('btnDecline');
            const acceptForm = document.getElementById('acceptForm');
            const declineForm = document.getElementById('declineForm');

            if (item.notif_type === 'BUY_REQUEST') {
                buyActions.style.display = 'inline-flex';
                acceptForm.action = `/notifications/${item.raw_id}/respond`;
                declineForm.action = `/notifications/${item.raw_id}/respond`;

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
            } else {
                buyActions.style.display = 'none';
                authNotice.style.display = 'none';
            }

            modal.classList.add('active');
        }

        function closeNotificationModal() {
            const modal = document.getElementById('notificationModal');
            modal.classList.remove('active');
        }
    </script>
</body>
</html>
