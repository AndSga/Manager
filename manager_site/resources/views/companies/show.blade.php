<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $company->name }} ({{ $company->ticker }}) - Scheda Azienda</title>
    <link rel="stylesheet" href="/css/app.css">
    <script src="/js/app.js" defer></script>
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
            --accent-red: #ef4444;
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
            max-width: 850px;
            margin: 0 auto 1.5rem auto;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
            flex-wrap: wrap !important;
            gap: 1rem;
        }

        .nav-links {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap !important;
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
            max-width: 850px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        /* CARD 1: ID Card */
        .id-card {
            background: linear-gradient(145deg, #1e293b, #172033);
            border: 2px solid var(--border-color);
            border-radius: 1rem;
            padding: 1.75rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
            position: relative;
        }

        .id-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .id-badge-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .id-badge-title h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #ffffff;
        }

        .ticker-pill {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
            font-family: monospace;
            padding: 0.3rem 0.65rem;
            border-radius: 0.5rem;
            font-size: 0.9rem;
            font-weight: 700;
        }

        .id-stamp {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid var(--accent-green);
            color: var(--accent-green);
            padding: 0.35rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .id-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
        }

        .id-field {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(51, 65, 85, 0.6);
            border-radius: 0.65rem;
            padding: 1rem;
        }

        .id-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 0.35rem;
        }

        .id-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
        }

        .id-value-price {
            color: #60a5fa;
            font-size: 1.4rem;
        }

        .growth-badge {
            display: inline-block;
            background: rgba(16, 185, 129, 0.15);
            color: var(--accent-green);
            padding: 0.15rem 0.45rem;
            border-radius: 0.25rem;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 0.4rem;
        }

        /* CARD 2 & CARD 3 */
        .section-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.875rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px -2px rgba(0, 0, 0, 0.3);
        }

        .section-card-header {
            margin-bottom: 1.25rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 0.75rem;
        }

        .section-card-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-card-subtitle {
            font-size: 0.825rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        /* Movements list */
        .movements-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .movement-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 0.85rem 1rem;
            font-size: 0.9rem;
        }

        .movement-type {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .type-sell {
            color: #f87171;
        }

        .type-gain {
            color: var(--accent-green);
        }

        .movement-shares {
            font-weight: 700;
            color: #ffffff;
        }

        .empty-placeholder {
            text-align: center;
            color: var(--text-muted);
            padding: 1.5rem;
            font-size: 0.9rem;
            font-style: italic;
        }

        /* Growth percentages list */
        .growth-history-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .growth-history-pill {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 0.65rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .growth-index {
            color: var(--text-muted);
            font-size: 0.75rem;
            font-weight: 600;
        }

        .growth-val {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--accent-green);
        }

        .growth-val.negative {
            color: var(--accent-red);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="nav-links">
            <a href="/CompaniesDashboard" class="btn-nav">&larr; Lista Aziende</a>
            <a href="/dashboard" class="btn-nav">Dashboard</a>
        </div>
        <div class="player-badge">
            Giocatore: <strong>{{ $player->name }}</strong>
            <button type="button" class="btn-reload" onclick="window.location.reload();" title="Ricarica i dati della pagina">Ricarica</button>
        </div>
    </header>

    <main class="container">
        <!-- 1. ID CARD: MAIN COMPANY INFO -->
        <div class="id-card" id="company-id-card">
            <div class="id-card-header">
                <div class="id-badge-title">
                    <h1 id="company-name">{{ $company->name }}</h1>
                    <span class="ticker-pill" id="company-ticker">{{ $company->ticker }}</span>
                </div>
            </div>

            @if($company->description)
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.25rem; line-height: 1.5;">{{ $company->description }}</p>
            @endif

            <div class="id-grid">
                <!-- Prezzo Azioni -->
                <div class="id-field">
                    <div class="id-label">Prezzo Azione</div>
                    <div class="id-value id-value-price" id="company-share-price">
                        €{{ number_format((float) $company->shares_value, 0, ',', '.') }}
                    </div>
                </div>

                <!-- Azioni Disponibili -->
                <div class="id-field">
                    <div class="id-label">Azioni Disponibili</div>
                    <div class="id-value" id="company-available-shares">
                        {{ number_format($company->available_system_shares, 0, ',', '.') }}
                    </div>
                </div>

                <!-- Rischio -->
                <div class="id-field">
                    <div class="id-label">Rischio (0–100)</div>
                    <div class="id-value" id="company-risk">
                        {{ $company->risk }} / 100
                    </div>
                </div>

                <!-- Rendita -->
                <div class="id-field">
                    <div class="id-label">Rendita per periodo</div>
                    <div class="id-value" id="company-rent">
                        €{{ number_format((float) $company->rent, 0, ',', '.') }}
                    </div>
                </div>

                <!-- Penalità Inattività -->
                <div class="id-field">
                    <div class="id-label">Penalità Inattività</div>
                    <div class="id-value" id="company-inactive-penalty">
                        {{ number_format((float) $company->inactive_penalty, 1, ',', '.') }}%
                    </div>
                </div>

                <!-- Proprietario -->
                <div class="id-field">
                    <div class="id-label">Nome Proprietario</div>
                    <div class="id-value" id="company-owner-name">
                        @if($company->owner)
                            {{ $company->owner->name }}
                        @else
                            Nessuno <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: normal;">(Nessun controllore)</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. MOVEMENTS CARD: LAST FIVE MOVEMENTS (SYSTEM ONLY, NO PLAYER NAMES) -->
        <div class="section-card" id="share-movements-card">
            <div class="section-card-header">
                <h2 class="section-card-title">Ultimi 5 Movimenti delle Azioni</h2>
                <p class="section-card-subtitle">Operazioni di vendita o acquisizione quote da parte del Sistema</p>
            </div>

            <div class="movements-body">
                @if(!empty($shareMovements) && count($shareMovements) > 0)
                    <div class="movements-list">
                        @foreach($shareMovements as $movement)
                            <div class="movement-item">
                                <span class="movement-type {{ (isset($movement['type']) && str_contains(strtolower($movement['type']), 'sell')) ? 'type-sell' : 'type-gain' }}">
                                    {{ $movement['description'] ?? ($movement['type'] ?? 'Operazione Sistema') }}
                                </span>
                                <span class="movement-shares">
                                    {{ $movement['shares'] ?? 0 }} azioni
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="empty-placeholder">Nessun movimento recente registrato per il Sistema.</p>
                @endif
            </div>
        </div>

        <!-- 3. GROWTH PERCENTAGE CARD: LAST FIVE GROWTH PERCENTAGES -->
        <div class="section-card" id="growth-percentage-card">
            <div class="section-card-header">
                <h2 class="section-card-title">Ultime 5 Percentuali di Crescita</h2>
                <p class="section-card-subtitle">Andamento delle ultime 5 variazioni percentuali registrate</p>
            </div>

            <div class="growth-history-grid">
                @if(!empty($growthHistories) && count($growthHistories) > 0)
                    @foreach($growthHistories as $history)
                        <div class="growth-history-pill">
                            <span class="growth-index">Turno {{ $history->turn_number }}</span>
                            <span class="growth-val {{ $history->growth_percentage < 0 ? 'negative' : '' }}">{{ $history->formatted_growth_percentage }}</span>
                            <span style="display:none;">{{ ($history->growth_percentage > 0 ? '+' : '').number_format($history->growth_percentage, 1, '.', '').'%' }}</span>
                            <span style="font-size: 0.85rem; color: var(--text-muted);">({{ $history->formatted_price_after_growth }})</span>
                        </div>
                    @endforeach
                @else
                    <p class="empty-placeholder">Nessuna percentuale di crescita registrata (0%).</p>
                @endif
            </div>
        </div>
    </main>
    @include('partials.notification_overlay')
</body>
</html>
