<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Live - Lobby</title>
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
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        html, body {
            overflow-x: hidden !important;
            max-width: 100vw;
            width: 100%;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .lobby-container {
            width: 100%;
            max-width: 900px;
            box-sizing: border-box;
        }

        .header {
            text-align: center;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .game-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.025em;
            margin-bottom: 0.75rem;
            background: linear-gradient(135deg, #60a5fa 0%, #a855f7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .code-container {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            background: var(--card-bg);
            border: 2px solid var(--primary);
            border-radius: 1rem;
            padding: 1rem 2rem;
            margin-top: 0.5rem;
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.2);
        }

        .code-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 0.25rem;
        }

        .game-code {
            font-size: 2.75rem;
            font-weight: 800;
            letter-spacing: 0.25em;
            color: #ffffff;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
            flex-wrap: wrap !important;
            gap: 0.5rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-main);
        }

        .players-count {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid var(--primary);
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .players-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1rem;
            margin-bottom: 2.5rem;
            min-height: 120px;
        }

        .player-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            padding: 1.25rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: transform 0.15s, border-color 0.15s, box-shadow 0.15s;
            animation: fadeIn 0.3s ease-out;
            max-width: 100% !important;
            overflow-x: auto;
            box-sizing: border-box;
            -webkit-overflow-scrolling: touch;
        }

        .player-card:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .player-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent-purple) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            color: #ffffff;
            flex-shrink: 0;
        }

        .player-info {
            overflow: hidden;
        }

        .player-name {
            font-size: 1.05rem;
            font-weight: 600;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-reload {
            background: rgba(59, 130, 246, 0.25);
            border: 1px solid rgba(59, 130, 246, 0.6);
            color: #93c5fd;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.15rem 0.5rem;
            border-radius: 9999px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-reload:hover {
            background: #3b82f6;
            color: #ffffff;
            border-color: #3b82f6;
        }

        .player-status {
            font-size: 0.75rem;
            color: var(--accent-green);
            display: flex;
            align-items: center;
            gap: 0.35rem;
            margin-top: 0.15rem;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: var(--accent-green);
        }

        .empty-players {
            grid-column: 1 / -1;
            text-align: center;
            padding: 3rem 1rem;
            background: rgba(30, 41, 59, 0.4);
            border: 1px dashed var(--border-color);
            border-radius: 0.75rem;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .actions-container {
            display: flex;
            justify-content: center;
            margin-top: 1rem;
        }

        .btn-start {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent-purple) 100%);
            color: #ffffff;
            border: none;
            padding: 1rem 3rem;
            font-size: 1.15rem;
            font-weight: 700;
            border-radius: 0.75rem;
            cursor: pointer;
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.4);
            transition: transform 0.15s, box-shadow 0.15s, opacity 0.15s;
        }

        .btn-start:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(59, 130, 246, 0.5);
        }

        .btn-start:active {
            transform: scale(0.98);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="lobby-container">
        <header class="header">
            <h1 class="game-title">Manager Live</h1>
            <div class="code-container">
                <span class="code-label">Codice Partita</span>
                <span class="game-code" id="gameCodeDisplay">{{ $game->code }}</span>
            </div>
        </header>

        <section>
            <div class="section-header">
                <h2 class="section-title">Giocatori Connessi</h2>
                <span class="players-count" id="playersCountBadge">{{ count($players) }} Giocatori</span>
            </div>

            <div class="players-grid" id="playersGrid">
                @forelse($players as $player)
                    <div class="player-card" data-player-id="{{ $player->id }}">
                        <div class="player-avatar">{{ strtoupper(substr($player->name, 0, 1)) }}</div>
                        <div class="player-info">
                            <div style="display: flex; align-items: center; gap: 0.35rem;">
                                <div class="player-name">{{ $player->name }}</div>
                                <button type="button" class="btn-reload" onclick="window.location.reload();" title="Ricarica i dati della pagina">Ricarica</button>
                            </div>
                            <div class="player-status">
                                <span class="status-dot"></span>
                                <span>Pronto</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-players" id="emptyPlayersMessage">
                        In attesa che i giocatori inseriscano il codice della partita...
                    </div>
                @endforelse
            </div>
        </section>

        <div class="actions-container">
            <form id="startForm" action="{{ route('lobby.start') }}" method="POST">
                @csrf
                <input type="hidden" name="game_id" value="{{ $game->id }}">
                <button type="submit" id="startBtn" class="btn-start">Avvia Partita</button>
            </form>
        </div>
    </div>

    <script>
        const gameId = {{ $game->id }};
        const playersGrid = document.getElementById('playersGrid');
        const countBadge = document.getElementById('playersCountBadge');
        let knownPlayers = new Set([
            @foreach($players as $player)
                "{{ addslashes($player->name) }}",
            @endforeach
        ]);

        async function pollLobbyPlayers() {
            try {
                const response = await fetch('/lobby/status?game_id=' + gameId, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) return;
                const data = await response.json();
                if (!data.players) return;

                const emptyMsg = document.getElementById('emptyPlayersMessage');
                if (data.players.length > 0 && emptyMsg) {
                    emptyMsg.remove();
                }

                data.players.forEach(name => {
                    if (!knownPlayers.has(name)) {
                        knownPlayers.add(name);

                        const card = document.createElement('div');
                        card.className = 'player-card';
                        card.innerHTML = `
                            <div class="player-avatar">${name.charAt(0).toUpperCase()}</div>
                            <div class="player-info">
                                <div style="display: flex; align-items: center; gap: 0.35rem;">
                                    <div class="player-name">${name}</div>
                                    <button type="button" class="btn-reload" onclick="window.location.reload();" title="Ricarica i dati della pagina">Ricarica</button>
                                </div>
                                <div class="player-status">
                                    <span class="status-dot"></span>
                                    <span>Pronto</span>
                                </div>
                            </div>
                        `;
                        playersGrid.appendChild(card);
                    }
                });

                countBadge.textContent = `${knownPlayers.size} Giocatori`;
            } catch (err) {
                // Silently retry on next interval
            }
        }

        setInterval(pollLobbyPlayers, 2000);
    </script>
</body>
</html>
