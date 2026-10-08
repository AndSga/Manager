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
            <a href="#portafoglio" id="card-portfolio" class="nav-block-card">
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
            <a href="#holding" id="card-holding" class="nav-block-card">
                <div class="card-header">
                    <span class="card-title">Holding</span>
                    <span class="card-tag tag-purple">Società</span>
                </div>
                <div class="preview-body">
                    @if($holdingPreview['is_partner'])
                        <div class="preview-row">
                            <span class="preview-label">Totale azioni</span>
                            <span class="preview-value">{{ $holdingPreview['total_shares'] }}</span>
                        </div>
                        <div class="preview-row">
                            <span class="preview-label">Capitale totale</span>
                            <span class="preview-value">{{ $holdingPreview['formatted_capital'] }}</span>
                        </div>
                    @else
                        <div class="preview-label">Stato socio</div>
                        <p style="font-size: 0.9rem; color: var(--text-muted);">Non sei socio di alcuna holding</p>
                        <div class="preview-row">
                            <span class="preview-label">Totale azioni</span>
                            <span class="preview-value">0</span>
                        </div>
                        <div class="preview-row">
                            <span class="preview-label">Totale capitale</span>
                            <span class="preview-value">€0</span>
                        </div>
                    @endif
                </div>
                <div class="nav-hint">Gestisci Holding &rarr;</div>
            </a>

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
</body>
</html>
