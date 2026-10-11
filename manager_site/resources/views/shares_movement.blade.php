<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy/Sell Shares - {{ $player->name }}</title>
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
            --accent-red-hover: #dc2626;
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
            max-width: 900px;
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
            margin-bottom: 1.5rem;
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

        /* Switch buy / sell */
        .switch-container {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .toggle-switch-wrapper {
            background: #0f172a;
            border: 1px solid var(--border-color);
            border-radius: 9999px;
            padding: 4px;
            display: inline-flex;
            gap: 4px;
        }

        .switch-btn {
            padding: 0.65rem 2.2rem;
            border-radius: 9999px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .switch-btn.active.btn-buy-active {
            background-color: var(--accent-green);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        }

        .switch-btn.active.btn-sell-active {
            background-color: var(--accent-red);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.35);
        }

        .form-section {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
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

        .company-display-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid var(--border-color);
            padding: 0.6rem 0.85rem;
            border-radius: 0.5rem;
            margin-top: 0.3rem;
        }

        .company-name {
            font-weight: 600;
            color: #ffffff;
        }

        .company-ticker-badge {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
            padding: 0.2rem 0.5rem;
            border-radius: 0.25rem;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .select-bottom-desc {
            margin-top: 0.5rem;
            padding: 0.75rem 1rem;
            background: #0f172a;
            border: 1px dashed var(--border-color);
            border-radius: 0.5rem;
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.4;
        }

        .desc-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 0.25rem;
            font-weight: 600;
        }

        .field-with-side {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .field-with-side .form-input {
            flex: 1;
        }

        .side-badge {
            background: rgba(59, 130, 246, 0.15);
            border: 1px solid rgba(59, 130, 246, 0.3);
            color: #60a5fa;
            padding: 0.75rem 1.1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            white-space: nowrap;
            font-size: 0.95rem;
        }

        .inactive-field {
            background: #0b1120 !important;
            color: #64748b !important;
            border-color: #1e293b !important;
            cursor: not-allowed;
            user-select: none;
            opacity: 0.85;
        }

        .field-hint {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 0.2rem;
        }

        .btn-confirm {
            background-color: var(--accent-green);
            color: #ffffff;
            border: none;
            padding: 0.9rem 1.75rem;
            border-radius: 0.5rem;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
            margin-top: 0.5rem;
            width: 100%;
        }

        .btn-confirm:hover {
            background-color: var(--accent-green-hover);
        }

        .btn-confirm:active {
            transform: scale(0.99);
        }

        .btn-sell {
            background-color: var(--accent-red);
        }

        .btn-sell:hover {
            background-color: var(--accent-red-hover);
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
            <h1>Buy/Sell Shares</h1>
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

        <!-- Card containing the movement form -->
        <div class="movement-card">
            <div class="player-info-banner">
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Giocatore</div>
                    <div class="player-name-label">{{ $player->name }}</div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; text-align: right;">Capitale</div>
                    <div class="capital-pill">€{{ number_format((float) $player->capital, 0, ',', '.') }}</div>
                </div>
            </div>

            <form id="movement-form" action="/api/v1/{{ $player->id }}/SharesMovement" method="POST">
                @csrf
                <input type="hidden" name="action_type" id="action_type_input" value="BUY">

                <!-- Switch buy / sell -->
                <div class="switch-container">
                    <div class="toggle-switch-wrapper">
                        <button type="button" id="switch-btn-buy" class="switch-btn active btn-buy-active" onclick="setMode('BUY')">Buy</button>
                        <button type="button" id="switch-btn-sell" class="switch-btn" onclick="setMode('SELL')">Sell</button>
                    </div>
                </div>

                <!-- BUY SECTION: active if buy is on, sell is off -->
                <div id="buy-section" class="form-section">
                    <!-- 1. Select for companies (searchable, name, ticker on the side, description on the bottom) -->
                    <div class="form-group">
                        <label class="form-label" for="buy_company_select">Seleziona Azienda</label>
                        <input type="text" id="buy_company_search" class="search-input" placeholder="Scrivi per cercare l'azienda..." autocomplete="off">
                        <select id="buy_company_select" name="company_id" class="form-select">
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}"
                                        data-name="{{ $comp->name }}"
                                        data-ticker="{{ $comp->ticker }}"
                                        data-price="{{ $comp->shares_value }}"
                                        data-desc="{{ $comp->description }}">
                                    {{ $comp->name }} ({{ $comp->ticker }})
                                </option>
                            @endforeach
                        </select>

                        <!-- Name and ticker on the side -->
                        <div class="company-display-row">
                            <span class="company-name" id="buy_company_name_display">{{ $companies->first()?->name ?? 'N/A' }}</span>
                            <span class="company-ticker-badge" id="buy_company_ticker_display">{{ $companies->first()?->ticker ?? 'N/A' }}</span>
                        </div>

                        <!-- On the bottom of the select the description -->
                        <div class="select-bottom-desc" id="buy_company_description_box">
                            <div class="desc-title">Descrizione Azienda</div>
                            <div id="buy_company_desc_text">{{ $companies->first()?->description ?? 'Nessuna descrizione disponibile.' }}</div>
                        </div>
                    </div>

                    <!-- 2. Number field (integer) for shares to buy, on the side the actual price -->
                    <div class="form-group">
                        <label class="form-label" for="buy_shares_count">Numero di Azioni da Acquistare (Intero)</label>
                        <div class="field-with-side">
                            <input type="number" step="1" min="1" id="buy_shares_count" name="shares" value="1" class="form-input" required>
                            <span class="side-badge" id="buy_actual_price_badge">
                                Prezzo attuale: €<span id="buy_actual_price_val">{{ number_format((float) ($companies->first()?->shares_value ?? 0), 0, ',', '.') }}</span>
                            </span>
                        </div>
                    </div>

                    <!-- 3. Field (not active) where is the total cost (actual price x shares to buy) -->
                    <div class="form-group">
                        <label class="form-label" for="buy_total_cost">Costo Totale Azioni (Non attivo)</label>
                        <input type="text" id="buy_total_cost" readonly disabled class="form-input inactive-field" value="">
                    </div>

                    <!-- 4. Button to confirm the movement -->
                    <button type="submit" id="btn-confirm-buy" class="btn-confirm">Conferma Movimento (Buy)</button>
                </div>

                <!-- SELL SECTION: active if sell is on, buy is off -->
                <div id="sell-section" class="form-section" style="display: none;">
                    <!-- Company selection for sell -->
                    <div class="form-group">
                        <label class="form-label" for="sell_company_select">Seleziona Azienda da Vendere</label>
                        <select id="sell_company_select" name="sell_company_id" class="form-select">
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}"
                                        data-name="{{ $comp->name }}"
                                        data-ticker="{{ $comp->ticker }}"
                                        data-price="{{ $comp->shares_value }}">
                                    {{ $comp->name }} ({{ $comp->ticker }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 1. Select for players and system, default is system, only the name of the player -->
                    <div class="form-group">
                        <label class="form-label" for="sell_target_select">Acquirente (System o Giocatore)</label>
                        <input type="text" id="sell_player_search" class="search-input" placeholder="Scrivi per cercare il giocatore..." autocomplete="off">
                        <select id="sell_target_select" name="buyer" class="form-select">
                            <option value="system" selected>System</option>
                            @foreach($players as $other)
                                <option value="{{ $other->id }}">{{ $other->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 2. Number field (integer) to insert the number of shares to sell -->
                    <div class="form-group">
                        <label class="form-label" for="sell_shares_count">Numero di Azioni da Vendere (Intero)</label>
                        <input type="number" step="1" min="1" id="sell_shares_count" name="sell_shares" value="1" class="form-input">
                    </div>

                    <!-- 3. Number field (decimal) for price per share: default actual price, modified only if player selected, deactivated if selling to system -->
                    <div class="form-group">
                        <label class="form-label" for="sell_share_price">Prezzo per Azione (Decimale)</label>
                        <input type="number" step="0.01" min="0.01" id="sell_share_price" name="sell_price" value="" disabled class="form-input inactive-field">
                        <div class="field-hint" id="sell_price_hint">Disattivato per vendite al System (prezzo effettivo automatico). Modificabile solo selezionando un giocatore.</div>
                    </div>

                    <!-- 4. Field (not active) where is the total cost of the shares (price x shares to sell) -->
                    <div class="form-group">
                        <label class="form-label" for="sell_total_cost">Valore Totale Vendita (Non attivo)</label>
                        <input type="text" id="sell_total_cost" readonly disabled class="form-input inactive-field" value="">
                    </div>

                    <!-- 5. Button to confirm the movement -->
                    <button type="submit" id="btn-confirm-sell" class="btn-confirm btn-sell">Conferma Movimento (Sell)</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Mode switch
        function setMode(mode) {
            const buySection = document.getElementById('buy-section');
            const sellSection = document.getElementById('sell-section');
            const btnBuy = document.getElementById('switch-btn-buy');
            const btnSell = document.getElementById('switch-btn-sell');
            const actionInput = document.getElementById('action_type_input');

            if (mode === 'BUY') {
                buySection.style.display = 'flex';
                sellSection.style.display = 'none';

                btnBuy.classList.add('active', 'btn-buy-active');
                btnSell.classList.remove('active', 'btn-sell-active');
                actionInput.value = 'BUY';
                updateBuyCalculations();
            } else {
                buySection.style.display = 'none';
                sellSection.style.display = 'flex';

                btnSell.classList.add('active', 'btn-sell-active');
                btnBuy.classList.remove('active', 'btn-buy-active');
                actionInput.value = 'SELL';
                updateSellCalculations();
            }
        }

        // --- BUY LOGIC ---
        const buyCompanySelect = document.getElementById('buy_company_select');
        const buyCompanySearch = document.getElementById('buy_company_search');
        const buyCompanyNameDisplay = document.getElementById('buy_company_name_display');
        const buyCompanyTickerDisplay = document.getElementById('buy_company_ticker_display');
        const buyCompanyDescText = document.getElementById('buy_company_desc_text');
        const buySharesCount = document.getElementById('buy_shares_count');
        const buyActualPriceVal = document.getElementById('buy_actual_price_val');
        const buyTotalCost = document.getElementById('buy_total_cost');

        function formatCurrency(num) {
            return '€' + Number(num).toLocaleString('it-IT', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
        }

        function updateBuyCalculations() {
            if (!buyCompanySelect) return;
            const selectedOpt = buyCompanySelect.options[buyCompanySelect.selectedIndex];
            if (!selectedOpt) return;

            const name = selectedOpt.getAttribute('data-name') || selectedOpt.text;
            const ticker = selectedOpt.getAttribute('data-ticker') || '';
            const price = parseFloat(selectedOpt.getAttribute('data-price')) || 0;
            const desc = selectedOpt.getAttribute('data-desc') || 'Nessuna descrizione disponibile.';

            buyCompanyNameDisplay.textContent = name;
            buyCompanyTickerDisplay.textContent = ticker;
            buyCompanyDescText.textContent = desc;
            buyActualPriceVal.textContent = Number(price).toLocaleString('it-IT');

            const shares = parseInt(buySharesCount.value) || 0;
            const total = shares * price;
            buyTotalCost.value = formatCurrency(total);
        }

        if (buyCompanySearch) {
            buyCompanySearch.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                let firstMatched = false;
                for (let i = 0; i < buyCompanySelect.options.length; i++) {
                    const opt = buyCompanySelect.options[i];
                    const text = opt.text.toLowerCase();
                    const ticker = (opt.getAttribute('data-ticker') || '').toLowerCase();
                    const match = text.includes(query) || ticker.includes(query);
                    opt.style.display = match ? '' : 'none';
                    if (match && !firstMatched) {
                        buyCompanySelect.selectedIndex = i;
                        firstMatched = true;
                    }
                }
                updateBuyCalculations();
            });
        }

        if (buyCompanySelect) {
            buyCompanySelect.addEventListener('change', updateBuyCalculations);
        }
        if (buySharesCount) {
            buySharesCount.addEventListener('input', updateBuyCalculations);
        }

        // --- SELL LOGIC ---
        const sellCompanySelect = document.getElementById('sell_company_select');
        const sellTargetSelect = document.getElementById('sell_target_select');
        const sellPlayerSearch = document.getElementById('sell_player_search');
        const sellSharesCount = document.getElementById('sell_shares_count');
        const sellSharePrice = document.getElementById('sell_share_price');
        const sellTotalCost = document.getElementById('sell_total_cost');

        function updateSellCalculations() {
            if (!sellCompanySelect || !sellTargetSelect) return;
            const compOpt = sellCompanySelect.options[sellCompanySelect.selectedIndex];
            if (!compOpt) return;

            const actualPrice = parseFloat(compOpt.getAttribute('data-price')) || 0;
            const isSystem = (sellTargetSelect.value === 'system');

            if (isSystem) {
                // If selling to system, price is actual price and field is deactivated
                sellSharePrice.value = actualPrice.toFixed(2);
                sellSharePrice.disabled = true;
                sellSharePrice.classList.add('inactive-field');
            } else {
                // Selling to a player: can be modified, default is actual price
                sellSharePrice.disabled = false;
                sellSharePrice.classList.remove('inactive-field');
                if (!sellSharePrice.value || sellSharePrice.value === '0') {
                    sellSharePrice.value = actualPrice.toFixed(2);
                }
            }

            const currentPrice = parseFloat(sellSharePrice.value) || actualPrice;
            const shares = parseInt(sellSharesCount.value) || 0;
            const total = shares * currentPrice;
            sellTotalCost.value = formatCurrency(total);
        }

        if (sellPlayerSearch) {
            sellPlayerSearch.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                let firstMatched = false;
                for (let i = 0; i < sellTargetSelect.options.length; i++) {
                    const opt = sellTargetSelect.options[i];
                    const text = opt.text.toLowerCase();
                    const match = text.includes(query);
                    opt.style.display = match ? '' : 'none';
                    if (match && !firstMatched) {
                        sellTargetSelect.selectedIndex = i;
                        firstMatched = true;
                    }
                }
                updateSellCalculations();
            });
        }

        if (sellCompanySelect) {
            sellCompanySelect.addEventListener('change', function () {
                const compOpt = sellCompanySelect.options[sellCompanySelect.selectedIndex];
                if (compOpt) {
                    const actualPrice = parseFloat(compOpt.getAttribute('data-price')) || 0;
                    sellSharePrice.value = actualPrice.toFixed(2);
                }
                updateSellCalculations();
            });
        }

        if (sellTargetSelect) {
            sellTargetSelect.addEventListener('change', updateSellCalculations);
        }
        if (sellSharesCount) {
            sellSharesCount.addEventListener('input', updateSellCalculations);
        }
        if (sellSharePrice) {
            sellSharePrice.addEventListener('input', updateSellCalculations);
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function () {
            updateBuyCalculations();
            updateSellCalculations();
        });
    </script>
</body>
</html>
