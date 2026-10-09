<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $holding['name'] }} - Dettagli Holding</title>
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
            max-width: 800px;
            margin: 0 auto 1.5rem auto;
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

        .container {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .holding-detail-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 1.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
        }

        .holding-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff;
        }

        .capital-highlight-box {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.9) 0%, rgba(88, 28, 135, 0.4) 100%);
            border: 1px solid rgba(139, 92, 246, 0.4);
            border-radius: 0.75rem;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .cap-label {
            font-size: 0.8rem;
            color: #c4b5fd;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.35rem;
        }

        .cap-val {
            font-size: 2.25rem;
            font-weight: 800;
            color: #ffffff;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .detail-item {
            background: #0f172a;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 1rem;
        }

        .item-label {
            font-size: 0.8rem;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 0.35rem;
        }

        .item-value {
            font-size: 1.15rem;
            font-weight: 600;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>Manager Live</h1>
        <div class="nav-links">
            <a href="/api/v1/{{ $player->id }}/holdings" class="btn-nav">&larr; Tutte le Holding</a>
            <a href="/dashboard" class="btn-nav">Dashboard</a>
        </div>
    </header>

    <main class="container">
        <div class="holding-detail-card">
            <div class="card-top">
                <h2 class="holding-title">&#128188; {{ $holding['name'] }}</h2>
                <span class="btn-nav" style="background: rgba(139, 92, 246, 0.2); color: #c4b5fd;">ID #{{ $holding['id'] }}</span>
            </div>

            <div class="capital-highlight-box">
                <div class="cap-label">Capitale Sociale della Holding</div>
                <div class="cap-val">{{ $holding['formatted_capital'] }}</div>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <div class="item-label">Soci (Partners name)</div>
                    <div class="item-value">{{ is_array($holding['partners_name']) ? implode(', ', $holding['partners_name']) : $holding['partners_name'] }}</div>
                </div>
                <div class="detail-item">
                    <div class="item-label">Azioni Totali Possedute</div>
                    <div class="item-value">{{ number_format($holding['total_shares'], 0, ',', '.') }} quote</div>
                </div>
                <div class="detail-item">
                    <div class="item-label">Gettoni NOVA Posseduti</div>
                    <div class="item-value">{{ number_format($holding['total_nova_tokens'], 0, ',', '.') }} NOVA</div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
