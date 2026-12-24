<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="30">
    <title>Classifica Generale - Manager Live</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
    <script src="/js/app.js" defer></script>
    <style>
        :root {
            --bg-primary: #0a0d14;
            --bg-secondary: #101622;
            --bg-card: rgba(22, 30, 46, 0.7);
            --bg-card-hover: rgba(28, 38, 58, 0.85);
            --border-subtle: rgba(255, 255, 255, 0.08);
            --border-active: rgba(56, 189, 248, 0.4);
            --border-player: rgba(16, 185, 129, 0.6);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --accent-blue: #38bdf8;
            --accent-emerald: #10b981;
            --accent-amber: #f59e0b;
            --accent-purple: #a855f7;
            --shadow-subtle: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            max-width: 100vw;
            width: 100%;
            overflow-x: hidden !important;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-image:
                radial-gradient(circle at 15% 10%, rgba(56, 189, 248, 0.06) 0%, transparent 40%),
                radial-gradient(circle at 85% 85%, rgba(16, 185, 129, 0.05) 0%, transparent 45%);
            background-attachment: fixed;
            overflow-x: hidden !important;
            max-width: 100vw;
            width: 100%;
            box-sizing: border-box;
        }

        header {
            background-color: var(--bg-secondary);
            border-bottom: 1px solid var(--border-subtle);
            padding: 1.25rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(16px);
            flex-wrap: wrap !important;
            gap: 1rem;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap !important;
        }

        .header-brand h1 {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            background: linear-gradient(135deg, #f8fafc 0%, #cbd5e1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-nav {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-subtle);
            color: var(--text-primary);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--border-active);
        }

        .badge-turn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.85rem;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 700;
            background: rgba(56, 189, 248, 0.12);
            color: var(--accent-blue);
            border: 1px solid rgba(56, 189, 248, 0.3);
        }

        .badge-live {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent-emerald);
            border: 1px solid rgba(16, 185, 129, 0.25);
            text-transform: uppercase;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: var(--accent-emerald);
            box-shadow: 0 0 8px var(--accent-emerald);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.9); }
        }

        .player-badge {
            background: rgba(56, 189, 248, 0.15);
            border: 1px solid var(--accent-blue);
            padding: 0.4rem 0.9rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            color: #38bdf8;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
        }

        .btn-reload {
            background: rgba(56, 189, 248, 0.25);
            border: 1px solid rgba(56, 189, 248, 0.6);
            color: #bae6fd;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            cursor: pointer;
            margin-left: 0.5rem;
            transition: all 0.15s ease;
        }

        .btn-reload:hover {
            background: var(--accent-blue);
            color: #0a0d14;
            border-color: var(--accent-blue);
        }

        main {
            flex: 1;
            padding: 2.5rem 2rem;
            max-width: 1000px;
            margin: 0 auto;
            width: 100%;
        }

        .page-header {
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #f8fafc;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .page-subtitle {
            font-size: 0.95rem;
            color: var(--text-secondary);
            margin-top: 0.35rem;
        }

        /* Ranking Cards List */
        .ranking-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .ranking-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 1rem;
            padding: 1.25rem 1.75rem;
            box-shadow: var(--shadow-subtle);
            backdrop-filter: blur(12px);
            transition: transform 0.2s ease, border-color 0.2s ease;
            position: relative;
            overflow-x: auto !important;
            max-width: 100%;
            -webkit-overflow-scrolling: touch;
        }

        .ranking-card:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* Active Player Highlight */
        .ranking-card.is-active-player {
            border: 2px solid var(--accent-emerald);
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.08) 0%, rgba(22, 30, 46, 0.8) 100%);
            box-shadow: 0 8px 30px rgba(16, 185, 129, 0.15);
        }

        /* Table-like structured row inside each card */
        .card-table-row {
            display: grid;
            grid-template-columns: 100px 1fr 180px 180px;
            align-items: center;
            gap: 1.5rem;
            min-width: 520px;
        }

        @media (max-width: 768px) {
            .card-table-row {
                min-width: 0;
                grid-template-columns: 80px 1fr;
                gap: 1rem;
            }
            .cell-capital, .cell-shares {
                grid-column: span 1;
            }
        }

        .table-cell {
            display: flex;
            flex-direction: column;
        }

        .cell-label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 0.25rem;
        }

        /* First and second fields: a little bigger than others */
        .cell-position-val {
            font-size: 1.6rem;
            font-weight: 800;
            font-family: 'JetBrains Mono', monospace;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .rank-gold {
            color: #fbbf24;
            text-shadow: 0 0 12px rgba(251, 191, 36, 0.4);
        }

        .rank-silver {
            color: #cbd5e1;
            text-shadow: 0 0 12px rgba(203, 213, 225, 0.4);
        }

        .rank-bronze {
            color: #f97316;
            text-shadow: 0 0 12px rgba(249, 115, 22, 0.4);
        }

        .cell-name-val {
            font-size: 1.3rem;
            font-weight: 700;
            color: #f8fafc;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .tag-you {
            font-size: 0.7rem;
            padding: 0.2rem 0.5rem;
            border-radius: 9999px;
            background: rgba(16, 185, 129, 0.2);
            color: var(--accent-emerald);
            border: 1px solid rgba(16, 185, 129, 0.4);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        /* Third and fourth fields: standard font size */
        .cell-capital-val {
            font-size: 1.05rem;
            font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
            color: var(--accent-emerald);
        }

        .cell-shares-val {
            font-size: 1.05rem;
            font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
            color: var(--accent-blue);
        }

        .empty-ranking {
            text-align: center;
            padding: 4rem 2rem;
            background-color: var(--bg-card);
            border: 1px dashed var(--border-subtle);
            border-radius: 1rem;
            color: var(--text-secondary);
        }
    </style>
</head>
<body>
    <header>
        <div class="header-brand">
            <h1>MANAGER LIVE</h1>
            <span class="badge-turn">Turno {{ $currentTurn }}</span>
            <span class="badge-live"><span class="live-dot"></span> In Gioco</span>
        </div>
        <div class="header-nav" style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
            <div class="player-badge">
                Giocatore: <strong>{{ $activePlayer->name }}</strong>
                <button type="button" class="btn-reload" onclick="window.location.reload();" title="Ricarica i dati della pagina">Ricarica</button>
            </div>
            <a href="/dashboard" class="btn-back">
                &larr; Torna alla Dashboard
            </a>
        </div>
    </header>

    <main>
        <div class="page-header">
            <div>
                <h2 class="page-title">
                    🏆 Classifica Generale
                </h2>
                <p class="page-subtitle">
                    Classifica calcolata in base al patrimonio complessivo dei giocatori, aggiornata ad ogni turno.
                </p>
            </div>
            <div>
                <span class="badge-turn">Totale Giocatori: {{ $totalPlayers }}</span>
            </div>
        </div>

        @if(count($ranking) > 0)
            <div class="ranking-list">
                @foreach ($ranking as $playerRank)
                    <div class="ranking-card {{ $playerRank['is_active_player'] ? 'is-active-player' : '' }}" id="player-rank-{{ $playerRank['id'] }}">
                        <div class="card-table-row">
                            <!-- Field 1: Posizione (Bigger) -->
                            <div class="table-cell cell-position">
                                <span class="cell-label">Posizione</span>
                                <div class="cell-position-val {{ $playerRank['position'] === 1 ? 'rank-gold' : ($playerRank['position'] === 2 ? 'rank-silver' : ($playerRank['position'] === 3 ? 'rank-bronze' : '')) }}">
                                    @if($playerRank['position'] === 1) 🥇 @elseif($playerRank['position'] === 2) 🥈 @elseif($playerRank['position'] === 3) 🥉 @endif
                                    #{{ $playerRank['position'] }}
                                </div>
                            </div>

                            <!-- Field 2: Nome Giocatore (Bigger) -->
                            <div class="table-cell cell-name">
                                <span class="cell-label">Giocatore</span>
                                <div class="cell-name-val">
                                    <span>{{ $playerRank['name'] }}</span>
                                    @if($playerRank['is_active_player'])
                                        <span class="tag-you">Tu</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Field 3: Capitale -->
                            <div class="table-cell cell-capital">
                                <span class="cell-label">Capitale totale</span>
                                <div class="cell-capital-val">
                                    {{ $playerRank['formatted_total_assets'] }}
                                </div>
                            </div>

                            <!-- Field 4: Azioni Totali Possedute -->
                            <div class="table-cell cell-shares">
                                <span class="cell-label">Azioni Possedute</span>
                                <div class="cell-shares-val">
                                    {{ $playerRank['total_shares'] }} quote
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-ranking">
                <h3>Nessun giocatore in classifica</h3>
                <p>Non ci sono attualmente partecipanti registrati alla partita.</p>
            </div>
        @endif
    </main>
    @include('partials.notification_overlay')
</body>
</html>
