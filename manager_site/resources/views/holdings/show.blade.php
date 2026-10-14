<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $holding['name'] }} - Dettagli Holding</title>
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
            --accent-amber: #f59e0b;
            --accent-red: #ef4444;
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
            padding: 1.5rem 1rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 950px;
            margin: 0 auto 1.5rem auto;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
            flex-wrap: wrap !important;
            gap: 1rem;
        }

        .header-title-group h1 {
            font-size: 1.6rem;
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
            max-width: 950px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
            max-width: 100% !important;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            box-sizing: border-box;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 0.75rem;
            flex-wrap: wrap !important;
            gap: 0.5rem;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* CARD 1: Capitale */
        .capital-card {
            background: linear-gradient(135deg, #1e293b 0%, #3b1d60 100%);
            border: 2px solid #8b5cf6;
        }

        .capital-display {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .capital-label {
            font-size: 0.9rem;
            color: #ddd6fe;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.35rem;
        }

        .capital-amount {
            font-size: 2.25rem;
            font-weight: 800;
            color: #ffffff;
        }

        .capital-subinfo {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .subinfo-item {
            display: flex;
            flex-direction: column;
        }

        .subinfo-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .subinfo-val {
            font-size: 1.1rem;
            font-weight: 600;
            color: #f8fafc;
        }

        /* CARD 2: Movimenti con scroll */
        .movements-container {
            max-height: 240px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            padding-right: 0.5rem;
        }

        .movements-container::-webkit-scrollbar {
            width: 6px;
        }

        .movements-container::-webkit-scrollbar-track {
            background: #0f172a;
            border-radius: 4px;
        }

        .movements-container::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
        }

        .movements-container::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        .movement-item {
            background: #0f172a;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 0.85rem 1.1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .movement-desc {
            font-size: 0.95rem;
            font-weight: 600;
            color: #f8fafc;
        }

        .movement-date {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 0.2rem;
        }

        .movement-val {
            font-weight: 700;
            font-size: 1rem;
            color: var(--text-main);
        }

        .val-gain {
            color: var(--accent-green);
        }

        /* CARD 3: Tabella Azioni Possedute */
        .table-responsive {
            width: 100% !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        .shares-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .shares-table th {
            background: #0f172a;
            color: var(--text-muted);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .shares-table td {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.95rem;
        }

        .shares-table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .company-cell {
            font-weight: 600;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap !important;
        }

        .badge-ticker {
            font-size: 0.75rem;
            background: rgba(148, 163, 184, 0.15);
            padding: 0.15rem 0.4rem;
            border-radius: 0.25rem;
            color: var(--text-muted);
        }

        .growth-badge {
            display: inline-block;
            background: rgba(16, 185, 129, 0.15);
            color: var(--accent-green);
            padding: 0.2rem 0.55rem;
            border-radius: 0.35rem;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .growth-negative {
            background: rgba(239, 68, 68, 0.15);
            color: var(--accent-red);
        }

        .empty-state {
            text-align: center;
            color: var(--text-muted);
            padding: 1.5rem;
            font-size: 0.9rem;
        }

        /* CARD 4+: Owned Companies */
        .section-subtitle {
            font-size: 1.2rem;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 1rem;
        }

        .owned-companies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }

        .owned-company-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.875rem;
            padding: 1.25rem;
            text-decoration: none;
            color: inherit;
            display: block;
            transition: transform 0.2s, border-color 0.2s, background-color 0.2s, box-shadow 0.2s;
            overflow-x: auto;
            max-width: 100% !important;
            box-sizing: border-box;
            -webkit-overflow-scrolling: touch;
        }

        .owned-company-card:hover {
            transform: translateY(-3px);
            border-color: var(--primary);
            background-color: var(--card-hover);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.4);
        }

        .owned-company-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 0.65rem;
            flex-wrap: wrap !important;
            gap: 0.5rem;
        }

        .owned-company-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #ffffff;
        }

        .badge-ownership {
            background: rgba(139, 92, 246, 0.2);
            color: #c4b5fd;
            border: 1px solid var(--accent-purple);
            padding: 0.2rem 0.5rem;
            border-radius: 0.35rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .company-data-list {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            font-size: 0.9rem;
        }

        .data-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap !important;
            gap: 0.5rem;
        }

        .data-label {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .data-value {
            font-weight: 600;
            color: var(--text-main);
        }

        .company-card-link {
            margin-top: 1rem;
            padding-top: 0.65rem;
            border-top: 1px dashed var(--border-color);
            font-size: 0.825rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-title-group">
            <h1>{{ $holding['name'] }}</h1>
        </div>
        <div class="nav-links">
            <a href="/players/{{ $player->id }}/holdings" class="btn-nav">&larr; Tutte le Holding</a>
            <a href="/dashboard" class="btn-nav">Dashboard</a>
            <div class="player-badge">
                Giocatore: <strong>{{ $player->name }}</strong>
                <button type="button" class="btn-reload" onclick="window.location.reload();" title="Ricarica i dati della pagina">Ricarica</button>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- 1. CARD: CAPITALE -->
        <section class="card capital-card" id="card-capital">
            <div class="card-header" style="border-bottom-color: rgba(255,255,255,0.1);">
                <div class="card-title">&#128188; Capitale della Holding</div>
                <span class="badge-ticker">Holding ID: #{{ $holding['id'] }}</span>
            </div>
            <div class="capital-display">
                <div>
                    <div class="capital-label">Capitale Sociale</div>
                    <div class="capital-amount">{{ $holding['formatted_capital'] }}</div>
                </div>
                <div class="capital-subinfo">
                    <div class="subinfo-item">
                        <span class="subinfo-label">Soci (Partners)</span>
                        <span class="subinfo-val">{{ is_array($holding['partners_name']) ? implode(', ', $holding['partners_name']) : $holding['partners_name'] }}</span>
                    </div>
                    <div class="subinfo-item">
                        <span class="subinfo-label">Azioni Totali</span>
                        <span class="subinfo-val">{{ number_format($holding['total_shares'], 0, ',', '.') }}</span>
                    </div>
                    <div class="subinfo-item">
                        <span class="subinfo-label">Gettoni NOVA</span>
                        <span class="subinfo-val">{{ $holding['total_nova_tokens'] }}</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. CARD: ULTIMI 10 MOVIMENTI (3 VISIBILI, SCROLLABILE FINO A 10) -->
        <section class="card" id="card-movements">
            <div class="card-header">
                <div class="card-title">Ultimi Movimenti</div>
                <span class="badge-ticker">Fino a 10 movimenti recenti</span>
            </div>
            <div class="movements-container">
                @forelse($movements as $movement)
                    <div class="movement-item">
                        <div>
                            <div class="movement-desc">
                                {{ $movement['description'] ?? $movement['type'] ?? 'Operazione holding' }}
                            </div>
                            <div class="movement-date">
                                {{ $movement['date'] ?? $movement['timestamp'] ?? 'Operazione recente' }}
                                @if(isset($movement['shares']))
                                    &bull; {{ $movement['shares'] }} azioni
                                @endif
                            </div>
                        </div>
                        <div class="movement-val {{ isset($movement['type']) && str_contains(strtolower($movement['type']), 'sell') ? 'val-gain' : '' }}">
                            @if(isset($movement['amount']))
                                {{ is_numeric($movement['amount']) ? '€'.number_format((float) $movement['amount'], 0, ',', '.') : $movement['amount'] }}
                            @elseif(isset($movement['shares']))
                                {{ $movement['shares'] }} quote
                            @else
                                Confermato
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        Nessun movimento recente registrato per questa holding.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 3. CARD: AZIONI POSSEDUTE (TABELLA) -->
        <section class="card" id="card-shares">
            <div class="card-header">
                <div class="card-title">Azioni Possedute</div>
                <span class="badge-ticker">{{ count($shares_owned) }} partecipazioni</span>
            </div>
            <div class="table-responsive">
                <table class="shares-table">
                    <thead>
                        <tr>
                            <th>Azienda <span style="display:none;">Company</span></th>
                            <th>Azioni possedute <span style="display:none;">Shares for that company</span></th>
                            <th>Valore per azione <span style="display:none;">Value of one share</span></th>
                            <th>Percentuale di crescita <span style="display:none;">Growth percentage</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shares_owned as $share)
                            <tr>
                                <td>
                                    <div class="company-cell">
                                        <span>{{ $share['company_name'] ?? $share['name'] ?? 'Azienda' }}</span>
                                        <span class="badge-ticker">{{ $share['ticker'] ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td>{{ number_format($share['shares'] ?? $share['quantity'] ?? 0, 0, ',', '.') }}</td>
                                <td>{{ $share['share_value'] ?? '€0' }}</td>
                                <td>
                                    @php
                                        $growthStr = (string) ($share['growth_percentage'] ?? '+0,0%');
                                    @endphp
                                    <span class="growth-badge {{ str_starts_with($growthStr, '-') ? 'growth-negative' : '' }}">
                                        {{ $growthStr }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-state">
                                    Nessuna azione posseduta al momento da questa holding.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 4. CARDS: INFORMAZIONI SOCIETA' POSSEDUTE (UNA PER CIASCUNA SOCIETA', INVISIBILI SE NESSUNA) -->
        @if(count($owned_companies) > 0)
            <section id="card-owned-companies">
                <h2 class="section-subtitle">Società Controllate ({{ count($owned_companies) }})</h2>
                <div class="owned-companies-grid">
                    @foreach($owned_companies as $company)
                        <a href="/CompaniesDashboard/{{ $company['id'] }}" class="owned-company-card">
                            <div class="owned-company-header">
                                <div class="owned-company-title">
                                    {{ $company['name'] }}
                                    <span class="badge-ticker">{{ $company['ticker'] }}</span>
                                </div>
                                <span class="badge-ownership">{{ $company['own_percentage'] }}</span>
                            </div>
                            <div class="company-data-list">
                                <div class="data-row">
                                    <span class="data-label">Quota di possesso:</span>
                                    <span class="data-value">{{ $company['own_percentage'] }}</span>
                                </div>
                                <div class="data-row">
                                    <span class="data-label">Percentuale di crescita:</span>
                                    <span class="data-value growth-badge {{ str_starts_with($company['growth_percentage'], '-') ? 'growth-negative' : '' }}">
                                        {{ $company['growth_percentage'] }}
                                    </span>
                                </div>
                                <div class="data-row">
                                    <span class="data-label">Rendita:</span>
                                    <span class="data-value">{{ $company['rent'] }}</span>
                                </div>
                                <div class="data-row">
                                    <span class="data-label">Rischio:</span>
                                    <span class="data-value">{{ $company['risk'] }} / 100</span>
                                </div>
                                <div class="data-row">
                                    <span class="data-label">Penalità inattività:</span>
                                    <span class="data-value" style="color: var(--accent-red);">{{ $company['inactive_penalty'] }}</span>
                                </div>
                            </div>
                            <div class="company-card-link">
                                Vai alla pagina azienda &rarr;
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
    @include('partials.notification_overlay')
</body>
</html>
