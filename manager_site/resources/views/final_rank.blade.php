<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classifica Finale - Manager Live</title>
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
            --border-subtle: rgba(255, 255, 255, 0.08);
            --border-active: rgba(56, 189, 248, 0.4);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --accent-blue: #38bdf8;
            --accent-emerald: #10b981;
            --accent-red: #ef4444;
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

        .badge-finished {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            background: rgba(239, 68, 68, 0.12);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.35);
            text-transform: uppercase;
        }

        .finished-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: var(--accent-red);
            box-shadow: 0 0 8px var(--accent-red);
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

        main {
            flex: 1;
            padding: 2.5rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .final-layout {
            display: grid;
            grid-template-columns: minmax(0, 3fr) minmax(260px, 1fr);
            gap: 1.5rem;
            align-items: start;
        }

        .final-rank-card,
        .final-side-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 1rem;
            box-shadow: var(--shadow-subtle);
            backdrop-filter: blur(12px);
        }

        .final-rank-card {
            padding: 1.75rem;
            min-width: 0;
        }

        .page-header {
            margin-bottom: 1.5rem;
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

        .ranking-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .ranking-card {
            background-color: rgba(15, 23, 42, 0.55);
            border: 1px solid var(--border-subtle);
            border-radius: 1rem;
            padding: 1.25rem 1.75rem;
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

        .ranking-card.is-active-player {
            border: 2px solid var(--accent-emerald);
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.08) 0%, rgba(22, 30, 46, 0.8) 100%);
            box-shadow: 0 8px 30px rgba(16, 185, 129, 0.15);
        }

        .card-table-row {
            display: grid;
            grid-template-columns: 100px 1fr 180px 180px;
            align-items: center;
            gap: 1.5rem;
            min-width: 520px;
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
            background-color: rgba(15, 23, 42, 0.55);
            border: 1px dashed var(--border-subtle);
            border-radius: 1rem;
            color: var(--text-secondary);
        }

        .final-side-card {
            padding: 2rem 1.5rem;
            text-align: center;
            position: sticky;
            top: 7rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .side-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.9rem;
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.35);
        }

        .final-side-card h2 {
            font-size: 1.35rem;
            font-weight: 800;
            color: #f8fafc;
            letter-spacing: -0.02em;
        }

        .final-side-card p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .btn-quit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.95rem 1.5rem;
            border-radius: 0.75rem;
            border: none;
            background: linear-gradient(135deg, var(--accent-blue) 0%, var(--accent-purple) 100%);
            color: #ffffff;
            font-size: 1.05rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 10px 25px -5px rgba(56, 189, 248, 0.4);
            transition: transform 0.15s, box-shadow 0.15s, opacity 0.15s;
        }

        .btn-quit:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(56, 189, 248, 0.5);
        }

        .btn-quit:active {
            transform: scale(0.98);
        }

        @media (max-width: 900px) {
            .final-layout {
                grid-template-columns: 1fr;
            }

            .final-side-card {
                position: static;
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 1rem;
            }

            main {
                padding: 1.5rem 1rem;
            }

            .final-rank-card {
                padding: 1.25rem;
            }

            .card-table-row {
                min-width: 0;
                grid-template-columns: 80px 1fr;
                gap: 1rem;
            }

            .cell-capital,
            .cell-shares {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-brand">
            <h1>MANAGER LIVE</h1>
            <span class="badge-turn">Turno {{ $currentTurn }}</span>
            <span class="badge-finished"><span class="finished-dot"></span> Partita Terminata</span>
        </div>
        @if ($activePlayer)
            <div class="player-badge">
                Giocatore: <strong>{{ $activePlayer->name }}</strong>
            </div>
        @endif
    </header>

    <main>
        <div class="final-layout">
            <!-- Card 1: final ranking (about 75% of the page) -->
            <section class="final-rank-card" aria-label="Classifica finale">
                <div class="page-header">
                    <div>
                        <h2 class="page-title">🏆 Classifica Finale</h2>
                        <p class="page-subtitle">
                            La partita è terminata. Ecco la classifica definitiva calcolata sul patrimonio complessivo dei giocatori.
                        </p>
                    </div>
                    <div>
                        <span class="badge-turn">Totale Giocatori: {{ $totalPlayers }}</span>
                    </div>
                </div>

                @if (count($ranking) > 0)
                    <div class="ranking-list">
                        @foreach ($ranking as $playerRank)
                            <div class="ranking-card {{ $playerRank['is_active_player'] ? 'is-active-player' : '' }}" id="player-rank-{{ $playerRank['id'] }}">
                                <div class="card-table-row">
                                    <div class="table-cell cell-position">
                                        <span class="cell-label">Posizione</span>
                                        <div class="cell-position-val {{ $playerRank['position'] === 1 ? 'rank-gold' : ($playerRank['position'] === 2 ? 'rank-silver' : ($playerRank['position'] === 3 ? 'rank-bronze' : '')) }}">
                                            @if ($playerRank['position'] === 1) 🥇 @elseif ($playerRank['position'] === 2) 🥈 @elseif ($playerRank['position'] === 3) 🥉 @endif
                                            #{{ $playerRank['position'] }}
                                        </div>
                                    </div>

                                    <div class="table-cell cell-name">
                                        <span class="cell-label">Giocatore</span>
                                        <div class="cell-name-val">
                                            <span>{{ $playerRank['name'] }}</span>
                                            @if ($playerRank['is_active_player'])
                                                <span class="tag-you">Tu</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="table-cell cell-capital">
                                        <span class="cell-label">Capitale totale</span>
                                        <div class="cell-capital-val">
                                            {{ $playerRank['formatted_total_assets'] }}
                                        </div>
                                    </div>

                                    <div class="table-cell cell-shares">
                                        <span class="cell-label">Azioni Possedute</span>
                                        <div class="cell-shares-val">
                                            {{ $playerRank['total_shares'] }} quote
                                        </div>
                                    </div>
                                    @if(isset($playerRank['breakdown']))
                                        <div style="margin-top: 1rem; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.5rem 1.5rem;">
                                            <span>Capitale liquido: €{{ number_format($playerRank['breakdown']['liquid_capital'], 0, ',', '.') }}</span>
                                            <span>Valore azioni: €{{ number_format($playerRank['breakdown']['shares_value'], 0, ',', '.') }}</span>
                                            <span>Valore NOVA: €{{ number_format($playerRank['breakdown']['nova_value'], 0, ',', '.') }}</span>
                                            <span>Capitale holding proporzionale: €{{ number_format($playerRank['breakdown']['holding_capital'], 0, ',', '.') }}</span>
                                            <span>Azioni holding proporzionali: €{{ number_format($playerRank['breakdown']['holding_shares_value'], 0, ',', '.') }}</span>
                                            <span>NOVA holding proporzionali: €{{ number_format($playerRank['breakdown']['holding_nova_value'], 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-ranking">
                        <h3>Nessun giocatore in classifica</h3>
                        <p>Non ci sono partecipanti registrati alla partita.</p>
                    </div>
                @endif
            </section>

            <!-- Card 2: quit action (remaining 25% of the page) -->
            <aside class="final-side-card" aria-label="Azioni finali">
                <div class="side-icon">🏁</div>
                <h2>Game ended</h2>
                <p>La partita è terminata. Grazie per aver giocato!</p>
                <a href="{{ $quitUrl }}" class="btn-quit" data-source="{{ $source }}">Quit</a>
            </aside>
        </div>
    </main>
</body>
</html>
