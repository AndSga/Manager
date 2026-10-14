<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Holding - {{ $player->name }}</title>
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
            max-width: 800px;
            margin: 0 auto 1.5rem auto;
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

        .nav-links {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            flex-wrap: wrap !important;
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
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .page-intro {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .page-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #ffffff;
        }

        .count-badge {
            background: rgba(139, 92, 246, 0.2);
            color: #c4b5fd;
            border: 1px solid rgba(139, 92, 246, 0.4);
            padding: 0.25rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.825rem;
            font-weight: 600;
        }

        /* Vertical list of cards */
        .holdings-vertical-list {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .holding-card {
            display: block;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 1.5rem;
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s ease, border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
            overflow-x: auto;
            max-width: 100%;
            -webkit-overflow-scrolling: touch;
            box-sizing: border-box;
        }

        .holding-card:hover {
            transform: translateY(-3px);
            border-color: var(--accent-purple);
            background-color: var(--card-hover);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.4);
        }

        .holding-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 0.75rem;
            flex-wrap: wrap !important;
            gap: 0.5rem;
        }

        .holding-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .holding-badge {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.2rem 0.55rem;
            border-radius: 0.35rem;
            font-weight: 600;
            background: rgba(139, 92, 246, 0.2);
            color: #a78bfa;
        }

        /* First element: Capital, a little bigger than others */
        .holding-capital-box {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(88, 28, 135, 0.3) 100%);
            border: 1px solid rgba(139, 92, 246, 0.3);
            border-radius: 0.75rem;
            padding: 1.1rem 1.25rem;
            margin-bottom: 1.25rem;
        }

        .label-dim {
            font-size: 0.8rem;
            color: #c4b5fd;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }

        .highlight-big {
            font-size: 2rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.1;
        }

        /* Information rows */
        .holding-info-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .holding-info-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding: 0.4rem 0;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.06);
            font-size: 0.95rem;
            flex-wrap: wrap !important;
            gap: 0.5rem;
        }

        .holding-info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .info-value {
            font-weight: 600;
            color: #f8fafc;
            text-align: right;
        }

        .card-action-hint {
            margin-top: 1.25rem;
            padding-top: 0.75rem;
            border-top: 1px solid var(--border-color);
            font-size: 0.825rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-weight: 500;
        }

        .empty-state {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 2.5rem 1.5rem;
            text-align: center;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>Manager Live</h1>
        <div class="nav-links">
            <a href="/dashboard" class="btn-nav">Dashboard</a>
            <a href="/CompaniesDashboard" class="btn-nav">Mercato</a>
            <a href="/players/{{ $player->id }}" class="btn-nav">Portafoglio</a>
            <div class="player-badge">
                Giocatore: <strong>{{ $player->name }}</strong>
                <button type="button" class="btn-reload" onclick="window.location.reload();" title="Ricarica i dati della pagina">Ricarica</button>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="page-intro">
            <h2 class="page-title">Dashboard Holding</h2>
            <span class="count-badge">{{ count($holdings) }} Holding partecipate</span>
        </div>

        @if(count($holdings) > 0)
            <div class="holdings-vertical-list">
                @foreach($holdings as $holding)
                    <a href="/players/{{ $player->id }}/holdings/{{ $holding['id'] }}" class="holding-card">
                        <div class="holding-card-header">
                            <span class="holding-name">
                                <span>&#128188;</span>
                                <span>{{ $holding['name'] }}</span>
                            </span>
                            <span class="holding-badge">Holding #{{ $holding['id'] }}</span>
                        </div>

                        <!-- 1. The first element, a little bigger than others: the capital -->
                        <div class="holding-capital-box">
                            <div class="label-dim">Capitale della Holding</div>
                            <div class="highlight-big">{{ $holding['formatted_capital'] }}</div>
                        </div>

                        <!-- Followed by: partners name, total shares owned, total nova tokens owned -->
                        <div class="holding-info-list">
                            <div class="holding-info-row">
                                <span class="info-label">Soci della holding <span style="display:none;">Partners name</span></span>
                                <span class="info-value">{{ is_array($holding['partners_name']) ? implode(', ', $holding['partners_name']) : $holding['partners_name'] }}</span>
                            </div>
                            <div class="holding-info-row">
                                <span class="info-label">Azioni totali possedute <span style="display:none;">Total shares owned</span></span>
                                <span class="info-value">{{ number_format($holding['total_shares'], 0, ',', '.') }}</span>
                            </div>
                            <div class="holding-info-row">
                                <span class="info-label">Gettoni NOVA totali <span style="display:none;">Total nova tokens owned</span></span>
                                <span class="info-value">{{ number_format($holding['total_nova_tokens'], 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="card-action-hint">
                            Visualizza ogni dettaglio della holding &rarr;
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <p style="font-size: 1.1rem; color: #ffffff; margin-bottom: 0.5rem;">Non sei socio di alcuna holding <span style="display:none;">You are not a partner in any holding</span></p>
                <p>Non risultano holding attive collegate al tuo profilo di gioco.</p>
                <div style="margin-top: 1.25rem;">
                    <a href="/dashboard" class="btn-nav">Torna alla Dashboard</a>
                </div>
            </div>
        @endif
    </main>
    @include('partials.notification_overlay')
</body>
</html>
