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
            --accent-amber: #f59e0b;
            --accent-purple: #8b5cf6;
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

        .realtime-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: var(--accent-green);
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.25);
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background: var(--accent-green);
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 8px var(--accent-green);
        }

        /* CARD DELLE NOTIZIE: DIVISA IN 2 SEZIONI (TITOLO E DESCRIZIONE) */
        .news-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.875rem;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
        }

        .news-card:hover {
            border-color: rgba(59, 130, 246, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        }

        /* SEZIONE 1: TITOLO */
        .news-card-title-section {
            background: linear-gradient(180deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.6) 100%);
            border-bottom: 1px solid var(--border-color);
            padding: 1.25rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .news-title {
            font-size: 1.15rem;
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

        .badge-category {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.2rem 0.5rem;
            border-radius: 0.35rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .news-date {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* SEZIONE 2: DESCRIZIONE */
        .news-card-description-section {
            padding: 1.25rem 1.5rem;
            font-size: 0.95rem;
            line-height: 1.6;
            color: #e2e8f0;
        }

        .empty-state {
            background: var(--card-bg);
            border: 1px dashed var(--border-color);
            border-radius: 0.875rem;
            padding: 3rem 1.5rem;
            text-align: center;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-title-group">
            <h1>Notizie ed Eventi di Mercato</h1>
            <p>Aggiornamenti in tempo reale su quotazioni, annunci societari e andamento economico</p>
        </div>
        <div class="nav-links">
            <a href="/dashboard" class="btn-nav">&larr; Dashboard</a>
            <div class="player-badge">
                Giocatore: <strong>{{ $player->name }}</strong>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="realtime-indicator">
            <span class="pulse-dot"></span>
            <span>Feed eventi aggiornato in tempo reale &bull; Visualizzazione cronologica: ultime arrivate in cima</span>
        </div>

        @forelse($events as $event)
            <article class="news-card" id="event-{{ $event['id'] }}">
                <!-- SEZIONE 1: TITOLO -->
                <header class="news-card-title-section">
                    <h2 class="news-title">{{ $event['title'] }}</h2>
                    <div class="news-meta">
                        <span class="badge-category">{{ $event['category'] ?? 'Mercato' }}</span>
                        <time class="news-date" datetime="{{ $event['timestamp'] }}">
                            {{ $event['formatted_date'] ?? $event['timestamp'] }}
                        </time>
                    </div>
                </header>

                <!-- SEZIONE 2: DESCRIZIONE -->
                <div class="news-card-description-section">
                    <p>{{ $event['description'] }}</p>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <p>Nessun evento o notizia registrata al momento.</p>
            </div>
        @endforelse
    </main>
</body>
</html>
