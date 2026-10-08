<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $company->name }} ({{ $company->ticker }}) - Dettaglio Azienda</title>
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --accent-green: #10b981;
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
            max-width: 900px;
            margin: 0 auto 1.5rem auto;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .nav-links {
            display: flex;
            gap: 0.75rem;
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
            gap: 1.5rem;
        }

        .hero-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
        }

        .hero-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .hero-title-group h1 {
            font-size: 1.85rem;
            color: #ffffff;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .ticker-badge {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
            font-family: monospace;
            padding: 0.25rem 0.6rem;
            border-radius: 0.5rem;
            font-size: 0.9rem;
        }

        .description {
            color: var(--text-muted);
            font-size: 1rem;
            line-height: 1.5;
            max-width: 700px;
        }

        .price-highlight {
            text-align: right;
        }

        .price-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
        }

        .price-value {
            font-size: 2rem;
            font-weight: 700;
            color: #ffffff;
        }

        .growth-pill {
            display: inline-block;
            background: rgba(16, 185, 129, 0.15);
            color: var(--accent-green);
            padding: 0.2rem 0.6rem;
            border-radius: 0.375rem;
            font-weight: 600;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .detail-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            padding: 1.25rem;
        }

        .detail-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 0.4rem;
        }

        .detail-value {
            font-size: 1.35rem;
            font-weight: 700;
            color: #ffffff;
        }

        .detail-subtext {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 0.3rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="nav-links">
            <a href="/api/v1/CompaniesDashboard" class="btn-nav">&larr; Lista Aziende</a>
            <a href="/dashboard" class="btn-nav">Dashboard</a>
        </div>
        <div class="player-badge">
            Giocatore: <strong>{{ $player->name }}</strong>
        </div>
    </header>

    <main class="container">
        <div class="hero-card">
            <div class="hero-top">
                <div class="hero-title-group">
                    <h1>
                        {{ $company->name }}
                        <span class="ticker-badge">{{ $company->ticker }}</span>
                    </h1>
                    <p class="description">{{ $company->description }}</p>
                </div>
                <div class="price-highlight">
                    <div class="price-label">Prezzo Azione</div>
                    <div class="price-value">{{ $company->formatted_updated_share_price }}</div>
                    <div>
                        <span class="growth-pill">Crescita: {{ $company->formatted_growth_percentage }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="details-grid">
            <div class="detail-card">
                <div class="detail-label">Rendita per periodo</div>
                <div class="detail-value">{{ $company->formatted_rent }}</div>
                <div class="detail-subtext">Corrisposta al controllore</div>
            </div>

            <div class="detail-card">
                <div class="detail-label">Indice di Rischio</div>
                <div class="detail-value">{{ $company->risk }} / 100</div>
                <div class="detail-subtext">
                    @if($company->risk < 25)
                        Molto basso
                    @elseif($company->risk < 40)
                        Basso
                    @elseif($company->risk < 60)
                        Medio
                    @elseif($company->risk < 80)
                        Alto
                    @else
                        Molto alto
                    @endif
                </div>
            </div>

            <div class="detail-card">
                <div class="detail-label">Penalità Inattività</div>
                <div class="detail-value">{{ number_format((float) $company->inactivity_penalty, 1, ',', '.') }}%</div>
                <div class="detail-subtext">Riduzione valore per inattività</div>
            </div>

            <div class="detail-card">
                <div class="detail-label">Azioni Totali</div>
                <div class="detail-value">{{ number_format($company->total_shares, 0, ',', '.') }}</div>
                <div class="detail-subtext">1.000 quote complessive</div>
            </div>

            <div class="detail-card">
                <div class="detail-label">Azioni Disponibili (Sistema)</div>
                <div class="detail-value">{{ number_format($company->available_shares, 0, ',', '.') }}</div>
                <div class="detail-subtext">Acquistabili sul mercato</div>
            </div>

            <div class="detail-card">
                <div class="detail-label">Tue Azioni Possedute</div>
                <div class="detail-value">{{ $company->player_owned_shares ?? 0 }}</div>
                <div class="detail-subtext">Quote nel tuo portafoglio</div>
            </div>

            <div class="detail-card">
                <div class="detail-label">Controllo Societario</div>
                <div class="detail-value" style="font-size: 1.1rem;">
                    @if($company->owner_id)
                        Controllata da #{{ $company->owner_id }}
                    @else
                        Nessun controllore
                    @endif
                </div>
                <div class="detail-subtext">>50% per il controllo</div>
            </div>
        </div>
    </main>
</body>
</html>
