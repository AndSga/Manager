<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Live - Sala d'attesa Giocatore</title>
    <link rel="stylesheet" href="/css/app.css">
    <script src="/js/app.js" defer></script>
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --primary: #3b82f6;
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
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .container {
            width: 100%;
            max-width: 480px;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-sizing: border-box;
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
            width: 100%;
        }

        .header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .player-card {
            width: 100%;
            max-width: 100% !important;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 2rem 1.5rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
            margin-bottom: 1.5rem;
            text-align: center;
            overflow-x: auto;
            box-sizing: border-box;
            -webkit-overflow-scrolling: touch;
        }

        .avatar-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent-purple) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.75rem;
            color: #ffffff;
            margin: 0 auto 1.25rem auto;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .player-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 1.5rem;
        }

        .btn-reload {
            background: rgba(59, 130, 246, 0.25);
            border: 1px solid rgba(59, 130, 246, 0.6);
            color: #93c5fd;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.65rem;
            border-radius: 9999px;
            cursor: pointer;
            transition: all 0.15s ease;
            margin-bottom: 1.5rem;
        }

        .btn-reload:hover {
            background: #3b82f6;
            color: #ffffff;
            border-color: #3b82f6;
        }

        .capital-block {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.25);
            border-radius: 0.75rem;
            padding: 1.25rem 1rem;
            margin-bottom: 0.5rem;
        }

        .capital-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.35rem;
        }

        .capital-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--accent-green);
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }

        .waiting-status {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1rem;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .spinner {
            width: 18px;
            height: 18px;
            border: 2px solid rgba(59, 130, 246, 0.2);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>Manager Live</h1>
            <p>Sei registrato alla partita</p>
        </header>

        <div class="player-card">
            <div class="avatar-circle">
                {{ strtoupper(substr($name, 0, 1)) }}
            </div>
            <div style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-bottom: 1.5rem;">
                <div class="player-name" id="playerNameDisplay" style="margin-bottom: 0;">{{ $name }}</div>
                <button type="button" class="btn-reload" onclick="window.location.reload();" title="Ricarica i dati della pagina" style="margin-bottom: 0;">Ricarica</button>
            </div>

            <div class="capital-block">
                <div class="capital-label">Capitale Ricevuto</div>
                <div class="capital-value" id="playerCapitalDisplay">{{ $formattedCapital }}</div>
            </div>
        </div>

        <div class="waiting-status">
            <div class="spinner"></div>
            <span>In attesa che l'amministratore avvii la partita...</span>
        </div>
    </div>

    <script id="redirectScript">
        // Controllo periodico dello stato della partita.
        // Quando l'amministratore avvia la partita (status === 'RUNNING'), il giocatore viene reindirizzato alla dashboard.
        // Se l'amministratore chiude la partita (status === 'FINISHED'), il giocatore vede il messaggio e va alla classifica finale.
        let gameEndedRedirect = false;

        async function checkGameStatus() {
            try {
                const response = await fetch('/lobby/status', {
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) return;
                const data = await response.json();

                if (data.status === 'FINISHED' && !gameEndedRedirect) {
                    gameEndedRedirect = true;
                    const waitingStatus = document.querySelector('.waiting-status');
                    if (waitingStatus) {
                        waitingStatus.innerHTML = '<span>Game ended</span>';
                    }
                    setTimeout(() => {
                        window.location.href = '/finalRank?source=player';
                    }, 2000);
                    return;
                }

                if (data.status === 'RUNNING') {
                    window.location.href = '/dashboard';
                }
            } catch (e) {
                // Riprova silenziosamente al turno successivo
            }
        }

        setInterval(checkGameStatus, 1500);
    </script>
</body>
</html>
