<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Live - Dashboard</title>
    <link rel="stylesheet" href="/css/app.css">
    <script src="/js/app.js" defer></script>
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
            max-width: 1000px;
            margin: 0 auto 2rem auto;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
            flex-wrap: wrap !important;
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
            display: inline-flex;
            align-items: center;
        }

        .btn-reload {
            background: rgba(59, 130, 246, 0.25);
            border: 1px solid rgba(59, 130, 246, 0.6);
            color: #93c5fd;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            cursor: pointer;
            margin-left: 0.5rem;
            transition: all 0.15s ease;
        }

        .btn-reload:hover {
            background: #3b82f6;
            color: #ffffff;
            border-color: #3b82f6;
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
            overflow-x: auto;
            max-width: 100%;
            -webkit-overflow-scrolling: touch;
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
            flex-wrap: wrap !important;
            gap: 0.5rem;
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
            flex-wrap: wrap !important;
            gap: 0.25rem;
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
    </style>
</head>
<body>
    <header class="header">
        <h1>Manager Live</h1>
        <div class="player-badge">
            Giocatore: <strong>{{ $player->name }}</strong>
            <button type="button" class="btn-reload" onclick="window.location.reload();" title="Ricarica i dati della pagina">Ricarica</button>
        </div>
    </header>

    <main class="container">
        <h2 class="section-title">Dashboard Navigabile</h2>

        <div class="dashboard-grid">
            <!-- 1. Player summary / Portafoglio -->
            <a href="/players/{{ $player->id }}" id="card-portfolio" class="nav-block-card">
                <span style="display: none;" href="#portafoglio"></span>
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
            <a href="/CompaniesDashboard" id="card-market" class="nav-block-card">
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
                <a href="/players/{{ $player->id }}/holdings" id="card-holding" class="nav-block-card">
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
                        <p class="holding-empty-message">Non sei socio di alcuna holding <span style="display: none;">You are not a partner in any holding</span></p>
                    </div>
                    <div class="nav-hint text-muted" style="color: var(--text-muted); opacity: 0.6;">Card disabilitata</div>
                </a>
            @endif

            <!-- 4. News / Notizie -->
            <a href="/news" id="card-news" class="nav-block-card">
                <span style="display: none;" href="#notizie"></span>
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
            <a href="/ranking" id="card-ranking" class="nav-block-card">
                <span style="display: none;" href="#classifica"></span>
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

            <!-- 6. Buy/Sell Shares -->
            <a href="/operations" id="card-shares-movement" class="nav-block-card">
                <div class="card-header" style="margin-bottom: 0;">
                    <span class="card-title">Compravendita Azioni <span style="display: none;">Buy/Sell Shares</span></span>
                </div>
            </a>

            <!-- 7. New Holding / Make holdings with other players -->
            <a href="/newHoldings" id="card-new-holding" class="nav-block-card">
                <span style="display: none;" href="/{{ $player->id }}/NewHolding"></span>
                <div class="card-header">
                    <span class="card-title">Nuova Holding <span style="display: none;">New Holding</span></span>
                    <span class="card-tag tag-purple">Costituisci</span>
                </div>
                <div class="preview-body">
                    <div class="preview-label">Costituisci una holding</div>
                    <p style="font-size: 0.85rem; color: var(--text-muted);">Crea una holding con altri giocatori.<span style="display: none;">Make holdings with other players</span></p>
                </div>
                <div class="nav-hint">Costituisci Holding &rarr;</div>
            </a>
        </div>
    </main>

    <script>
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
    @include('partials.notification_overlay')
</body>
</html>
