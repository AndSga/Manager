<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Live - Mercato Aziende</title>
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
            max-width: 1100px;
            margin: 0 auto 1.5rem auto;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .header-left h1 {
            font-size: 1.5rem;
            color: #ffffff;
            font-weight: 700;
        }

        .header-left p {
            color: var(--text-muted);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1rem;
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

        .btn-back {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.45rem 1rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .btn-back:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .table-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.875rem;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background-color: #172033;
            border-bottom: 2px solid var(--border-color);
        }

        th {
            padding: 1rem 1.25rem;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            white-space: nowrap;
        }

        td {
            padding: 1rem 1.25rem;
            font-size: 0.95rem;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        tbody tr {
            transition: background-color 0.15s ease, transform 0.1s ease;
            cursor: pointer;
        }

        tbody tr:hover {
            background-color: var(--card-hover);
        }

        .company-name {
            font-weight: 600;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .ticker-pill {
            display: inline-block;
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
            font-family: monospace;
            padding: 0.2rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .price-cell {
            font-weight: 600;
            color: #ffffff;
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

        .shares-badge {
            font-weight: 500;
            color: var(--text-main);
        }

        .row-action a {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.35rem 0.75rem;
            border-radius: 0.375rem;
            border: 1px solid rgba(59, 130, 246, 0.3);
            transition: all 0.15s;
            display: inline-block;
        }

        .row-action a:hover {
            background-color: var(--primary);
            color: #ffffff;
        }

        .instructions-hint {
            margin-top: 1rem;
            font-size: 0.85rem;
            color: var(--text-muted);
            text-align: right;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-left">
            <h1>Mercato Azionario</h1>
            <p>Panoramica completa delle aziende quotate e disponibilità azioni</p>
        </div>
        <div class="header-right">
            <span class="player-badge">Giocatore: <strong>{{ $player->name }}</strong></span>
            <a href="/dashboard" class="btn-back">&larr; Dashboard</a>
        </div>
    </header>

    <main class="container">
        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Azienda</th>
                            <th>Ticker</th>
                            <th>Prezzo Azione</th>
                            <th>Azioni Disponibili</th>
                            <th>Azione</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($companies as $company)
                            <tr class="company-row" onclick="window.location.href='/CompaniesDashboard/{{ $company->id }}'">
                                <td>
                                    <span class="company-name">{{ $company->name }}</span>
                                </td>
                                <td>
                                    <span class="ticker-pill">{{ $company->ticker }}</span>
                                </td>
                                <td class="price-cell">
                                    €{{ number_format((float) $company->shares_value, 0, ',', '.') }}
                                    <span class="growth-badge">+0,0%</span>
                                </td>
                                <td>
                                    <span class="shares-badge">{{ number_format($company->available_system_shares, 0, ',', '.') }}</span>
                                </td>
                                <td class="row-action" onclick="event.stopPropagation();">
                                    <a href="/CompaniesDashboard/{{ $company->id }}" class="btn-company-detail">Dettaglio</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                                    Nessuna azienda disponibile.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <p class="instructions-hint">Clicca su una riga per aprire la pagina di dettaglio dell'azienda.</p>
    </main>
</body>
</html>
