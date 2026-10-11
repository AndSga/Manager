<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Holding - {{ $player->name }}</title>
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
            --accent-green-hover: #059669;
            --accent-amber: #f59e0b;
            --accent-red: #ef4444;
            --accent-purple: #8b5cf6;
            --accent-purple-hover: #7c3aed;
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
            max-width: 850px;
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

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background-color: var(--card-bg);
            color: var(--text-muted);
            border: 1px solid var(--border-color);
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-back:hover {
            color: var(--text-main);
            border-color: var(--primary);
            background-color: var(--card-hover);
        }

        .container {
            max-width: 850px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .movement-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
        }

        .player-info-banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.75rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .player-name-label {
            font-size: 1.15rem;
            font-weight: 700;
            color: #ffffff;
        }

        .capital-pill {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--accent-green);
            padding: 0.4rem 0.85rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-grid {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }

        @media (max-width: 640px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-muted);
        }

        .search-input {
            background: #0f172a;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.65rem 0.85rem;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            margin-bottom: 0.4rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-input:focus {
            border-color: var(--primary);
        }

        .form-select, .form-input {
            background: #0f172a;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.75rem 0.85rem;
            border-radius: 0.5rem;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s;
            width: 100%;
        }

        .form-select:focus, .form-input:focus {
            border-color: var(--primary);
        }

        .inactive-field {
            background: #0b1120 !important;
            color: #64748b !important;
            border-color: #1e293b !important;
            cursor: not-allowed;
            user-select: none;
            opacity: 0.85;
        }

        .btn-confirm {
            background-color: var(--accent-purple);
            color: #ffffff;
            border: none;
            padding: 0.95rem 1.75rem;
            border-radius: 0.5rem;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
            margin-top: 0.5rem;
            width: 100%;
        }

        .btn-confirm:hover {
            background-color: var(--accent-purple-hover);
        }

        .btn-confirm:active {
            transform: scale(0.99);
        }

        .alert-box {
            padding: 0.85rem 1.25rem;
            border-radius: 0.5rem;
            margin-bottom: 1.25rem;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--accent-green);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: var(--accent-red);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-title-group">
            <h1>New Holding</h1>
        </div>
        <div>
            <a href="/dashboard" class="btn-back">&larr; Dashboard</a>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert-box alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-box alert-error">{{ session('error') }}</div>
        @endif

        <!-- Card containing the form to make a new holding -->
        <div class="movement-card">
            <div class="player-info-banner">
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Giocatore Promotore</div>
                    <div class="player-name-label">{{ $player->name }}</div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; text-align: right;">Capitale Disponibile</div>
                    <div class="capital-pill">€{{ number_format((float) $player->capital, 0, ',', '.') }}</div>
                </div>
            </div>

            <form id="new-holding-form" action="/api/v1/{{ $player->id }}/NewHolding" method="POST">
                @csrf
                <div class="form-grid">
                    <!-- 1. Select for players and system, default is system, user writes to search, select of only player names -->
                    <div class="form-group">
                        <label class="form-label" for="partner_select">Seleziona Socio (System o Giocatori)</label>
                        <input type="text" id="partner_search" class="search-input" placeholder="Scrivi per cercare il giocatore..." autocomplete="off">
                        <select id="partner_select" name="partner" class="form-select">
                            <option value="system" selected>System</option>
                            @foreach($players as $other)
                                <option value="{{ $other->id }}">{{ $other->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 2. Two number fields to insert capital given by players to the holding, placeholder contains correspondent player name -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="player_capital">Capitale versato da {{ $player->name }}</label>
                            <input type="number" step="1" min="1" id="player_capital" name="player_capital" value="100000" placeholder="{{ $player->name }}" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="partner_capital" id="partner_capital_label">Capitale versato dal socio (System)</label>
                            <input type="number" step="1" min="1" id="partner_capital" name="partner_capital" value="100000" placeholder="System" class="form-input" required>
                        </div>
                    </div>

                    <!-- 3. Two number fields, not active, containing own percentage based on capital given -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="player_percentage">Quota di possesso {{ $player->name }} (Non attivo)</label>
                            <input type="number" step="0.01" id="player_percentage" name="player_percentage" value="50.00" readonly disabled class="form-input inactive-field">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="partner_percentage" id="partner_percentage_label">Quota di possesso socio (Non attivo)</label>
                            <input type="number" step="0.01" id="partner_percentage" name="partner_percentage" value="50.00" readonly disabled class="form-input inactive-field">
                        </div>
                    </div>

                    <!-- 4. Text field to insert the name of the holding -->
                    <div class="form-group">
                        <label class="form-label" for="holding_name">Nome della Holding</label>
                        <input type="text" id="holding_name" name="name" placeholder="Inserisci il nome della holding..." class="form-input" required>
                    </div>

                    <!-- 5. Button to confirm the movement -->
                    <button type="submit" id="btn-confirm-holding" class="btn-confirm">Conferma Movimento</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        const partnerSelect = document.getElementById('partner_select');
        const partnerSearch = document.getElementById('partner_search');
        const playerCapital = document.getElementById('player_capital');
        const partnerCapital = document.getElementById('partner_capital');
        const partnerCapitalLabel = document.getElementById('partner_capital_label');
        const playerPercentage = document.getElementById('player_percentage');
        const partnerPercentage = document.getElementById('partner_percentage');
        const partnerPercentageLabel = document.getElementById('partner_percentage_label');

        function updatePartnerInfo() {
            if (!partnerSelect) return;
            const selectedOpt = partnerSelect.options[partnerSelect.selectedIndex];
            const partnerName = selectedOpt ? selectedOpt.text.trim() : 'System';

            // Update partner capital placeholder to contain correspondent player name
            partnerCapital.placeholder = partnerName;
            partnerCapitalLabel.textContent = 'Capitale versato da ' + partnerName;
            partnerPercentageLabel.textContent = 'Quota di possesso ' + partnerName + ' (Non attivo)';

            updatePercentages();
        }

        function updatePercentages() {
            const cap1 = parseFloat(playerCapital.value) || 0;
            const cap2 = parseFloat(partnerCapital.value) || 0;
            const total = cap1 + cap2;

            if (total > 0) {
                const pct1 = ((cap1 / total) * 100).toFixed(2);
                const pct2 = ((cap2 / total) * 100).toFixed(2);
                playerPercentage.value = pct1;
                partnerPercentage.value = pct2;
            } else {
                playerPercentage.value = (0).toFixed(2);
                partnerPercentage.value = (0).toFixed(2);
            }
        }

        if (partnerSearch) {
            partnerSearch.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                let firstMatched = false;
                for (let i = 0; i < partnerSelect.options.length; i++) {
                    const opt = partnerSelect.options[i];
                    const text = opt.text.toLowerCase();
                    const match = text.includes(query);
                    opt.style.display = match ? '' : 'none';
                    if (match && !firstMatched) {
                        partnerSelect.selectedIndex = i;
                        firstMatched = true;
                    }
                }
                updatePartnerInfo();
            });
        }

        if (partnerSelect) {
            partnerSelect.addEventListener('change', updatePartnerInfo);
        }
        if (playerCapital) {
            playerCapital.addEventListener('input', updatePercentages);
        }
        if (partnerCapital) {
            partnerCapital.addEventListener('input', updatePercentages);
        }

        document.addEventListener('DOMContentLoaded', function () {
            updatePartnerInfo();
        });
    </script>
</body>
</html>
