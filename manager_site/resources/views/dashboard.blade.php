<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Live - Dashboard</title>
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --card-hover: #27354f;
            --primary: #3b82f6;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --accent-green: #10b981;
            --accent-purple: #8b5cf6;
            --accent-amber: #f59e0b;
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
            max-width: 1000px;
            margin: 0 auto 2rem auto;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .header h1 {
            font-size: 1.5rem;
            color: #ffffff;
            font-weight: 700;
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
            max-width: 1000px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 1.25rem;
        }

        .nav-block-card {
            display: block;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.875rem;
            padding: 1.5rem;
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s ease, border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-block-card:hover {
            transform: translateY(-3px);
            border-color: var(--primary);
            background-color: var(--card-hover);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.4);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #ffffff;
        }

        .card-tag {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.2rem 0.5rem;
            border-radius: 0.25rem;
            font-weight: 600;
        }

        .tag-blue { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
        .tag-green { background: rgba(16, 185, 129, 0.2); color: #34d399; }
        .tag-purple { background: rgba(139, 92, 246, 0.2); color: #a78bfa; }
        .tag-amber { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }

        .preview-body {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .preview-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            font-size: 0.95rem;
        }

        .preview-label {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .preview-value {
            font-weight: 600;
            color: var(--text-main);
        }

        .highlight-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff;
        }

        .growth-badge {
            display: inline-block;
            background: rgba(16, 185, 129, 0.15);
            color: var(--accent-green);
            padding: 0.2rem 0.5rem;
            border-radius: 0.25rem;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .nav-hint {
            margin-top: 1.25rem;
            font-size: 0.8rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-weight: 500;
        }

        .card-disabled {
            opacity: 0.6;
            cursor: not-allowed !important;
            pointer-events: none !important;
        }

        .card-disabled:hover {
            transform: none !important;
            border-color: var(--border-color) !important;
            background-color: var(--card-bg) !important;
            box-shadow: none !important;
        }

        .holding-names-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-top: 0.25rem;
        }

        .holding-name-item {
            background: rgba(139, 92, 246, 0.15);
            border: 1px solid rgba(139, 92, 246, 0.3);
            color: #c4b5fd;
            padding: 0.45rem 0.75rem;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .holding-empty-message {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.4;
            padding: 0.5rem 0;
        }

        /* Holdings Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            padding: 1rem;
            backdrop-filter: blur(4px);
        }

        .modal-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.6);
            overflow: hidden;
            animation: modalFadeIn 0.2s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
        }

        .btn-close {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 1.75rem;
            cursor: pointer;
            line-height: 1;
            padding: 0;
        }

        .btn-close:hover {
            color: #ffffff;
        }

        .modal-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            max-height: 380px;
            overflow-y: auto;
        }

        .modal-subtitle {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .holdings-modal-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            padding: 0;
            margin: 0;
        }

        .holding-modal-item {
            background: #0f172a;
            border: 1px solid var(--border-color);
            padding: 0.85rem 1.1rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #f8fafc;
            font-weight: 600;
            font-size: 1rem;
        }

        .modal-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            background: rgba(15, 23, 42, 0.4);
        }

        .btn-primary-action {
            background: var(--primary);
            color: #ffffff;
            border: none;
            padding: 0.55rem 1.1rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .btn-primary-action:hover {
            background: #2563eb;
        }

        .btn-secondary-action {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.55rem 1.1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            cursor: pointer;
        }

        .btn-secondary-action:hover {
            border-color: var(--primary);
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>Manager Live</h1>
        <div class="player-badge">
            Giocatore: <strong>{{ $player->name }}</strong>
        </div>
    </header>

    <main class="container">
        <h2 class="section-title">Dashboard Navigabile</h2>

        <div class="dashboard-grid">
            <!-- 1. Player summary / Portafoglio -->
            <a href="/api/v1/{{ $player->id }}" id="card-portfolio" class="nav-block-card">
                <div class="card-header">
                    <span class="card-title">Portafoglio</span>
                    <span class="card-tag tag-blue">Riepilogo</span>
                </div>
                <div class="preview-body">
                    <div>
                        <div class="preview-label">Capitale rimasto</div>
                        <div class="highlight-value">{{ $playerSummary['formatted_capital'] }}</div>
                    </div>
                    <div class="preview-row">
                        <span class="preview-label">Totale azioni possedute</span>
                        <span class="preview-value">{{ $playerSummary['total_shares'] }}</span>
                    </div>
                </div>
                <div class="nav-hint">Accedi al Portafoglio &rarr;</div>
            </a>

            <!-- 2. Market preview / Mercato -->
            <a href="/api/v1/CompaniesDashboard" id="card-market" class="nav-block-card">
                <div class="card-header">
                    <span class="card-title">Mercato</span>
                    <span class="card-tag tag-green">Top Azienda</span>
                </div>
                <div class="preview-body">
                    <div>
                        <div class="preview-label">Migliore azienda</div>
                        <div class="highlight-value">{{ $marketPreview['name'] }}</div>
                    </div>
                    <div class="preview-row">
                        <span class="preview-label">Valore per azione</span>
                        <span class="preview-value">{{ $marketPreview['formatted_share_value'] }}</span>
                    </div>
                    <div class="preview-row">
                        <span class="preview-label">Percentuale di crescita</span>
                        <span class="growth-badge">{{ $marketPreview['growth_percentage'] }}</span>
                    </div>
                </div>
                <div class="nav-hint">Esplora il Mercato &rarr;</div>
            </a>

            <!-- 3. Holding -->
            @if($holdingPreview['is_partner'])
                <a href="/api/v1/{{ $player->id }}/holdings" id="card-holding" class="nav-block-card" onclick="openHoldingsModal(event)">
                    <div class="card-header">
                        <span class="card-title">Holding</span>
                        <span class="card-tag tag-purple">Socio</span>
                    </div>
                    <div class="preview-body">
                        <div class="holding-names-list">
                            @foreach($holdingPreview['holding_names'] as $holdingName)
                                <div class="holding-name-item">
                                    <span>&#128188;</span>
                                    <span>{{ $holdingName }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="nav-hint">Visualizza lista holding &rarr;</div>
                </a>
            @else
                <a href="#holding" id="card-holding" class="nav-block-card card-disabled" aria-disabled="true" onclick="event.preventDefault(); return false;">
                    <div class="card-header">
                        <span class="card-title">Holding</span>
                        <span class="card-tag tag-purple">Nessuna</span>
                    </div>
                    <div class="preview-body">
                        <p class="holding-empty-message">You are not a partner in any holding</p>
                        <span style="display: none;">Non sei socio di alcuna holding</span>
                    </div>
                    <div class="nav-hint text-muted" style="color: var(--text-muted); opacity: 0.6;">Card disabilitata</div>
                </a>
            @endif

            <!-- 4. News / Notizie -->
            <a href="#notizie" id="card-news" class="nav-block-card">
                <div class="card-header">
                    <span class="card-title">Notizie</span>
                    <span class="card-tag tag-amber">Aggiornamenti</span>
                </div>
                <div class="preview-body">
                    <div class="preview-label">Ultime Notizie</div>
                    <div class="highlight-value" style="font-size: 1.25rem;">{{ $newsPreview }}</div>
                    <p style="font-size: 0.85rem; color: var(--text-muted);">Quotazioni e aggiornamenti di mercato in tempo reale.</p>
                </div>
                <div class="nav-hint">Leggi Notizie &rarr;</div>
            </a>

            <!-- 5. Ranking / Classifica -->
            <a href="#classifica" id="card-ranking" class="nav-block-card">
                <div class="card-header">
                    <span class="card-title">Classifica</span>
                    <span class="card-tag tag-blue">Generale</span>
                </div>
                <div class="preview-body">
                    <div class="preview-label">Posizione attuale</div>
                    <div class="highlight-value">{{ $rankingPreview }}</div>
                    <p style="font-size: 0.85rem; color: var(--text-muted);">Classifica generale basata sul patrimonio.</p>
                </div>
                <div class="nav-hint">Vedi Classifica Completa &rarr;</div>
            </a>
        </div>
    </main>

    @if($holdingPreview['is_partner'])
        <!-- MODAL LISTA HOLDING -->
        <div id="holdings-modal" class="modal-overlay" style="display: none;" onclick="if(event.target === this) closeHoldingsModal();">
            <div class="modal-card">
                <div class="modal-header">
                    <h3 class="modal-title">Holding di cui sei socio</h3>
                    <button type="button" class="btn-close" onclick="closeHoldingsModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <p class="modal-subtitle">Lista delle holding di cui sei partner ({{ count($holdingPreview['holding_names']) }}):</p>
                    <ul class="holdings-modal-list">
                        @foreach($holdingPreview['holding_names'] as $holdingName)
                            <li class="holding-modal-item">
                                <span>&#128188;</span>
                                <span>{{ $holdingName }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="modal-footer">
                    <a href="/api/v1/{{ $player->id }}/holdings" class="btn-primary-action">Vai alla pagina Holding</a>
                    <button type="button" class="btn-secondary-action" onclick="closeHoldingsModal()">Chiudi</button>
                </div>
            </div>
        </div>
    @endif

    <script>
        function openHoldingsModal(event) {
            if (event) {
                event.preventDefault();
            }
            const modal = document.getElementById('holdings-modal');
            if (modal) {
                modal.style.display = 'flex';
            }
        }

        function closeHoldingsModal() {
            const modal = document.getElementById('holdings-modal');
            if (modal) {
                modal.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const disabledCard = document.querySelector('.card-disabled');
            if (disabledCard) {
                disabledCard.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                });
            }
        });
    </script>
</body>
</html>
