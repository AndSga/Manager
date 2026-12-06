<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Live - Schermo Principale</title>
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
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .container {
            width: 100%;
            max-width: 600px;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
            max-width: 100% !important;
            box-sizing: border-box;
            overflow-x: auto;
        }

        h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #ffffff;
        }

        p {
            color: var(--text-muted);
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .badge-running {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(16, 185, 129, 0.15);
            color: var(--accent-green);
            border: 1px solid var(--accent-green);
            padding: 0.5rem 1.25rem;
            border-radius: 9999px;
            font-weight: 600;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: var(--accent-green);
        }

        .badge-finished {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border: 1px solid #ef4444;
            padding: 0.5rem 1.25rem;
            border-radius: 9999px;
            font-weight: 600;
        }

        .badge-finished .status-dot {
            background-color: #ef4444;
        }

        .actions {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .btn-end {
            background: linear-gradient(135deg, #ef4444 0%, #991b1b 100%);
            color: #ffffff;
            border: none;
            padding: 1rem 3rem;
            font-size: 1.15rem;
            font-weight: 700;
            border-radius: 0.75rem;
            cursor: pointer;
            box-shadow: 0 10px 25px -5px rgba(239, 68, 68, 0.4);
            transition: transform 0.15s, box-shadow 0.15s, opacity 0.15s;
        }

        .btn-end:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(239, 68, 68, 0.5);
        }

        .btn-end:active {
            transform: scale(0.98);
        }

        .btn-end:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
    </style>
</head>
<body>
    @php
        $gameStatus = $game?->status ?? 'RUNNING';
        $isFinished = $gameStatus === 'FINISHED';
    @endphp

    <div class="container">
        <h1>Manager Live</h1>

        @if ($isFinished)
            <p>La partita è terminata. I risultati finali sono stati registrati.</p>
            <div class="badge-finished">
                <span class="status-dot"></span>
                <span>Partita terminata (Turno {{ $game?->current_turn ?? 1 }})</span>
            </div>
            <div class="actions">
                <button type="button" class="btn-end" disabled>End Game</button>
            </div>
        @else
            <p>Partita avviata con successo sullo schermo principale!</p>
            <div class="badge-running">
                <span class="status-dot"></span>
                <span>Partita in corso (Turno {{ $game?->current_turn ?? 1 }})</span>
            </div>
            <div class="actions">
                <form action="{{ route('lobby.end') }}" method="POST" onsubmit="return confirm('Terminare definitivamente la partita? Questa operazione chiude il gioco per tutti i giocatori.');">
                    @csrf
                    <input type="hidden" name="game_id" value="{{ $game?->id }}">
                    <button type="submit" id="endBtn" class="btn-end">End Game</button>
                </form>
            </div>
        @endif
    </div>
</body>
</html>
