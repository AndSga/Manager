<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compravendita Azioni - {{ $player->name }}</title>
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
            max-width: 900px;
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

        .header-title-group p {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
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

        .alert-box {
            padding: 0.85rem 1.25rem;
            border-radius: 0.5rem;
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

        .movement-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
        }

        /* Banner attore corrente */
        .actor-banner {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .actor-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .actor-selector-group {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .actor-selector-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .actor-select {
            background: var(--card-bg);
            color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 0.4rem 0.8rem;
            font-size: 0.95rem;
            font-weight: 600;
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

        .holding-status-pill {
            font-size: 0.8rem;
            padding: 0.25rem 0.6rem;
            border-radius: 9999px;
            font-weight: 600;
        }

        .status-majority {
            background: rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
            border: 1px solid rgba(16, 185, 129, 0.4);
        }

        .status-minority {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.4);
        }

        .status-equal {
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
            border: 1px solid rgba(59, 130, 246, 0.4);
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

        /* Form elements */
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
            color: var(--text-main);
        }

        .form-select, .form-input, .search-input {
            width: 100%;
            background-color: #0f172a;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            color: #ffffff;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }

        .form-select:focus, .form-input:focus, .search-input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .search-input {
            margin-bottom: 0.4rem;
            background-color: #141e33;
            font-size: 0.85rem;
        }

        .company-display-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #141e33;
            border: 1px solid var(--border-color);
            padding: 0.6rem 0.9rem;
            border-radius: 0.5rem;
            margin-top: 0.25rem;
        }

        .company-name {
            font-weight: 600;
            color: #ffffff;
        }

        .company-ticker-badge {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.4);
            padding: 0.2rem 0.5rem;
            border-radius: 0.35rem;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
        }

        .select-bottom-desc {
            background: rgba(15, 23, 42, 0.5);
            border-left: 3px solid var(--primary);
            padding: 0.6rem 0.9rem;
            border-radius: 0 0.5rem 0.5rem 0;
            margin-top: 0.25rem;
            font-size: 0.85rem;
            color: var(--text-muted);
            line-height: 1.4;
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
            line-height: 1.4;
        }

        .info-notice-box {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.25);
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            color: #93c5fd;
            line-height: 1.4;
        }

        .warning-notice-box {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            color: #fca5a5;
            line-height: 1.4;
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
            transition: background-color 0.2s, transform 0.1s, opacity 0.2s;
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

        .btn-disabled {
            opacity: 0.4 !important;
            cursor: not-allowed !important;
            pointer-events: none !important;
        }

        .empty-shares-msg {
            text-align: center;
            padding: 2rem;
            color: var(--text-muted);
            background: rgba(15, 23, 42, 0.4);
            border-radius: 0.75rem;
            border: 1px dashed var(--border-color);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-title-group">
            <h1>Compravendita Azioni <span style="display:none;">Buy/Sell Shares</span></h1>
            <p>Compravendita azioni dal Sistema o da altri Giocatori e Holding</p>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
            <div class="player-badge">
                Giocatore: <strong>{{ $player->name }}</strong>
                <button type="button" class="btn-reload" onclick="window.location.reload();" title="Ricarica i dati della pagina">Ricarica</button>
            </div>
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

        <div class="movement-card">
            <!-- BANNER ATTORE (GIOCATORE O HOLDING) -->
            <div class="actor-banner">
                <div class="actor-header">
                    <div class="actor-selector-group">
                        <label for="actor_selector">Operazione come:</label>
                        <select id="actor_selector" class="actor-select" onchange="onActorChange()">
                            <option value="PLAYER_{{ $player->id }}" data-type="PLAYER" data-id="{{ $player->id }}" data-capital="{{ $player->capital }}" data-role="OWNER" selected>
                                Giocatore: {{ $player->name }}
                            </option>
                            @foreach($playerHoldings as $h)
                                @php
                                    $myPct = (float) ($h->pivot->own_percentage ?? 0);
                                    $maxOther = \App\Models\HoldingMember::where('holding_id', $h->id)->where('player_id', '!=', $player->id)->max('own_percentage') ?? 0;
                                    $role = 'EQUAL';
                                    if ($myPct > (float) $maxOther) {
                                        $role = 'MAJORITY';
                                    } elseif ($myPct < (float) $maxOther) {
                                        $role = 'MINORITY';
                                    }
                                @endphp
                                <option value="HOLDING_{{ $h->id }}" data-type="HOLDING" data-id="{{ $h->id }}" data-capital="{{ $h->capital }}" data-role="{{ $role }}" data-pct="{{ $myPct }}">
                                    Holding: {{ $h->name }} ({{ number_format($myPct, 1) }}% - {{ $role === 'MAJORITY' ? 'Maggioranza' : ($role === 'MINORITY' ? 'Minoranza' : 'Paritario') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <span id="actor_status_badge" style="display: none;" class="holding-status-pill"></span>
                        <div class="capital-pill" id="actor_capital_display">
                            €{{ number_format((float) $player->capital, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div id="minority_warning" class="warning-notice-box" style="display: none;">
                    &#9888; <strong>Attenzione (Socio di minoranza):</strong> Non possiedi la maggioranza o parità decisionale in questa holding. Non puoi eseguire direttamente operazioni per conto della holding (REQ-F06/REQ-F07/REQ-F08).
                </div>
            </div>

            <!-- SWITCH BUY / SELL -->
            <div class="switch-container">
                <div class="toggle-switch-wrapper">
                    <button type="button" id="switch-btn-buy" class="switch-btn active btn-buy-active" onclick="setMode('BUY')">Acquista</button>
                    <button type="button" id="switch-btn-sell" class="switch-btn" onclick="setMode('SELL')">Vendi</button>
                </div>
            </div>

            <!-- ================= NOVA MARKET ================= -->
            <div class="movement-card">
                <h2 style="margin-bottom: 1rem;">Mercato NOVA</h2>
                <p style="color: var(--text-muted); margin-bottom: 1rem;">
                    Prezzo attuale: <strong>€{{ number_format((float) ($nova?->price ?? 20000), 2, ',', '.') }}</strong>
                    — Disponibili: <strong>{{ (int) ($nova?->available_quantity ?? 0) }}</strong>
                </p>

                <form action="/nova/buy" method="POST" class="form-section" style="margin-bottom: 1.25rem;">
                    @csrf
                    <input type="hidden" name="seller_type" value="SYSTEM">
                    <div class="form-group">
                        <label class="form-label" for="nova_buy_quantity">Acquista NOVA dal sistema</label>
                        <input id="nova_buy_quantity" type="number" name="quantity" min="1" step="1" value="1" class="form-input" required>
                    </div>
                    <button type="submit" class="btn-confirm">Acquista NOVA</button>
                </form>

                <form action="/nova/sell" method="POST" class="form-section">
                    @csrf
                    <input type="hidden" name="buyer_type" value="SYSTEM">
                    <div class="form-group">
                        <label class="form-label" for="nova_sell_quantity">Vendi NOVA al sistema</label>
                        <input id="nova_sell_quantity" type="number" name="quantity" min="1" step="1" value="1" class="form-input" required>
                    </div>
                    <button type="submit" class="btn-confirm btn-sell">Vendi NOVA</button>
                </form>
            </div>

            <!-- ================= BUY FORM ================= -->
            <form id="movement-form" action="/operations/buying" method="POST" class="form-section">
                @csrf
                <input type="hidden" name="action_type" value="BUY">
                <input type="hidden" name="buyer_type" id="buy_buyer_type" value="PLAYER">
                <input type="hidden" name="buyer_id" id="buy_buyer_id" value="{{ $player->id }}">

                <!-- Scegli da chi acquistare: Sistema, Altro Giocatore, Altra Holding -->
                <div class="form-group">
                    <label class="form-label" for="buy_source_type">Acquista da</label>
                    <select id="buy_source_type" name="seller_type" class="form-select" onchange="onBuySourceChange()">
                        <option value="COMPANY" selected>Sistema (Azioni disponibili sul mercato)</option>
                        @if($players->count() > 0)
                            <option value="PLAYER">Altro Giocatore (Invia Richiesta di Acquisto)</option>
                        @endif
                        @if($otherHoldings->count() > 0)
                            <option value="HOLDING">Altra Holding (Invia Richiesta di Acquisto)</option>
                        @endif
                    </select>
                </div>

                <!-- Seleziona Giocatore Venditore (se PLAYER selezionato) -->
                <div class="form-group" id="buy_player_seller_group" style="display: none;">
                    <label class="form-label" for="buy_seller_player_id">Seleziona Giocatore Venditore</label>
                    <select id="buy_seller_player_id" name="seller_id" class="form-select">
                        @foreach($players as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Seleziona Holding Venditrice (se HOLDING selezionato) -->
                <div class="form-group" id="buy_holding_seller_group" style="display: none;">
                    <label class="form-label" for="buy_seller_holding_id" style="display: none;">Seleziona Holding Venditrice</label>
                    <select id="buy_seller_holding_id" name="holding_seller_id" class="form-select" style="display: none;">
                        @foreach($otherHoldings as $oh)
                            <option value="{{ $oh->id }}">{{ $oh->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Seleziona Azienda -->
                <div class="form-group">
                    <label class="form-label" for="buy_company_select">Seleziona Azienda</label>
                    <input type="text" id="buy_company_search" class="search-input" placeholder="Scrivi per cercare l'azienda..." autocomplete="off">
                    @php
                        $selectedCompanyId = (string) ($prefill['company_id'] ?? request('company_id') ?? '');
                        $selectedComp = $companies->firstWhere('id', (int) $selectedCompanyId) ?? $companies->first();
                    @endphp
                    <select id="buy_company_select" name="company_id" class="form-select">
                        @foreach($companies as $comp)
                            <option value="{{ $comp->id }}"
                                    data-name="{{ $comp->name }}"
                                    data-ticker="{{ $comp->ticker }}"
                                    data-price="{{ $comp->shares_value }}"
                                    data-available="{{ $comp->available_system_shares }}"
                                    data-desc="{{ $comp->description }}"
                                    {{ (string) $comp->id === $selectedCompanyId ? 'selected' : '' }}>
                                {{ $comp->name }} ({{ $comp->ticker }}) - Azioni sistema: {{ $comp->available_system_shares }}
                            </option>
                        @endforeach
                    </select>

                    <div class="company-display-row">
                        <span class="company-name" id="buy_company_name_display">{{ $selectedComp?->name ?? 'N/A' }}</span>
                        <span class="company-ticker-badge" id="buy_company_ticker_display">{{ $selectedComp?->ticker ?? 'N/A' }}</span>
                    </div>

                    <div class="select-bottom-desc" id="buy_company_description_box">
                        <div id="buy_company_desc_text">{{ $selectedComp?->description ?? 'Nessuna descrizione disponibile.' }}</div>
                    </div>
                </div>

                <!-- Numero di azioni -->
                <div class="form-group">
                    <label class="form-label" for="buy_shares_count">Numero di Azioni da Acquistare (Intero)</label>
                    <div class="field-with-side">
                        <input type="number" step="1" min="1" id="buy_shares_count" name="shares" value="1" class="form-input" required>
                        <span class="side-badge" id="buy_actual_price_badge">
                            Prezzo: €<span id="buy_actual_price_val">{{ number_format((float) ($selectedComp?->shares_value ?? 0), 0, ',', '.') }}</span>
                        </span>
                    </div>
                </div>

                <!-- Prezzo pattuito per azione (abilitato se si acquista da giocatore/holding) -->
                <div class="form-group" id="buy_price_group" style="display: none;">
                    <label class="form-label" for="buy_negotiated_price">Prezzo per Azione Offerto (€)</label>
                    <input type="number" step="0.01" min="0.01" id="buy_negotiated_price" name="price" value="" class="form-input">
                    <div class="field-hint">Prezzo concordato con il venditore per ciascuna azione.</div>
                </div>

                <!-- Costo Totale (non attivo) -->
                <div class="form-group">
                    <label class="form-label" for="buy_total_cost">Costo Totale Azioni (Non attivo)</label>
                    <input type="text" id="buy_total_cost" readonly disabled class="form-input inactive-field" value="">
                </div>

                <div class="info-notice-box" id="buy_info_notice">
                    &#9432; <strong>Acquisto dal Sistema:</strong> L'operazione verrà completata immediatamente se le quote sul sistema sono disponibili e il capitale è sufficiente.
                </div>

                <button type="submit" id="btn-confirm-buy" class="btn-confirm">Conferma Movimento (Acquisto)</button>
            </form>


            <!-- ================= SELL FORM ================= -->
            <form id="sell-form" action="/operations/selling" method="POST" class="form-section" style="display: none;">
                @csrf
                <input type="hidden" name="action_type" value="SELL">
                <input type="hidden" name="seller_type" id="sell_seller_type" value="PLAYER">
                <input type="hidden" name="seller_id" id="sell_seller_id" value="{{ $player->id }}">

                <div id="sell_content_container">
                    <!-- Seleziona Azienda da vendere (solo quelle possedute) -->
                    <div class="form-group">
                        <label class="form-label" for="sell_company_select">Seleziona Azienda da Vendere (Solo azioni possedute)</label>
                        <select id="sell_company_select" name="company_id" class="form-select">
                            <!-- Populated dynamically based on active actor's owned shares -->
                        </select>
                        <div class="field-hint" id="sell_owned_shares_hint">Azioni possedute: 0</div>
                    </div>

                    <!-- Acquirente (Sistema o Proposta Giocatori) -->
                    <div class="form-group">
                        <label class="form-label" for="sell_target_select">Acquirente (System o Giocatore)</label>
                        <input type="text" id="sell_player_search" class="search-input" placeholder="Scrivi per cercare il giocatore..." autocomplete="off">
                        <select id="sell_target_select" name="buyer" class="form-select" onchange="onSellTargetChange()">
                            <option value="system" selected>System</option>
                            <option value="proposal">Proponi ad altri giocatori (Annuncio News)</option>
                            @foreach($players as $other)
                                <option value="{{ $other->id }}">{{ $other->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Numero di azioni da vendere -->
                    <div class="form-group">
                        <label class="form-label" for="sell_shares_count">Numero di Azioni da Vendere (Intero)</label>
                        <input type="number" step="1" min="1" id="sell_shares_count" name="sell_shares" value="1" class="form-input" required>
                    </div>

                    <!-- Prezzo per azione: bloccato a valore attuale per System, modificabile per altri giocatori -->
                    <div class="form-group">
                        <label class="form-label" for="sell_share_price">Prezzo per Azione (Decimale)</label>
                        <input type="number" step="0.01" min="0.01" id="sell_share_price" name="sell_price" value="" disabled class="form-input inactive-field">
                        <div class="field-hint" id="sell_price_hint">Disattivato per vendite al System (prezzo effettivo automatico). Modificabile solo selezionando un giocatore.</div>
                    </div>

                    <!-- Valore totale (non attivo) -->
                    <div class="form-group">
                        <label class="form-label" for="sell_total_cost">Valore Totale Vendita (Non attivo)</label>
                        <input type="text" id="sell_total_cost" readonly disabled class="form-input inactive-field" value="">
                    </div>

                    <div class="info-notice-box" id="sell_info_notice">
                        &#9432; <strong>Vendita al Sistema:</strong> Il prezzo è stabilito dal valore attuale delle quote memorizzato nel sistema. La vendita verrà completata direttamente.
                    </div>

                    <button type="submit" id="btn-confirm-sell" class="btn-confirm btn-sell">Conferma Movimento (Vendita)</button>
                </div>

                <div id="no_shares_msg" class="empty-shares-msg" style="display: none;">
                    <h3>Nessuna azione posseduta</h3>
                    <p style="margin-top: 0.5rem;">L'attore selezionato non possiede quote di alcuna azienda. Acquista prima delle azioni per poterle vendere.</p>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Data passed from backend
        const playerShares = @json($playerShares);
        const holdingShares = @json($holdingShares);
        const allCompanies = @json($companies);

        let currentMode = 'BUY';
        let currentActorRole = 'OWNER';

        // 1. Switch BUY / SELL Mode
        function setMode(mode) {
            currentMode = mode;
            const buyForm = document.getElementById('movement-form');
            const sellForm = document.getElementById('sell-form');
            const btnBuy = document.getElementById('switch-btn-buy');
            const btnSell = document.getElementById('switch-btn-sell');

            if (mode === 'BUY') {
                buyForm.style.display = 'flex';
                sellForm.style.display = 'none';
                btnBuy.classList.add('active', 'btn-buy-active');
                btnSell.classList.remove('active', 'btn-sell-active');
                updateBuyCalculations();
            } else {
                buyForm.style.display = 'none';
                sellForm.style.display = 'flex';
                btnSell.classList.add('active', 'btn-sell-active');
                btnBuy.classList.remove('active', 'btn-buy-active');
                populateSellCompanies();
                updateSellCalculations();
            }
            updateButtonPermissions();
        }

        // 2. Handle Actor switch (Player vs Holding)
        function onActorChange() {
            const selector = document.getElementById('actor_selector');
            const opt = selector.options[selector.selectedIndex];
            const type = opt.getAttribute('data-type');
            const id = opt.getAttribute('data-id');
            const capital = parseFloat(opt.getAttribute('data-capital')) || 0;
            const role = opt.getAttribute('data-role');

            currentActorRole = role;

            // Update capital pill
            document.getElementById('actor_capital_display').textContent = '€' + Number(capital).toLocaleString('it-IT');

            // Update hidden inputs
            document.getElementById('buy_buyer_type').value = type;
            document.getElementById('buy_buyer_id').value = id;
            document.getElementById('sell_seller_type').value = type;
            document.getElementById('sell_seller_id').value = id;

            // Status badge and minority warning
            const badge = document.getElementById('actor_status_badge');
            const warning = document.getElementById('minority_warning');

            if (type === 'HOLDING') {
                badge.style.display = 'inline-block';
                if (role === 'MAJORITY') {
                    badge.className = 'holding-status-pill status-majority';
                    badge.textContent = 'Maggioranza';
                    warning.style.display = 'none';
                } else if (role === 'MINORITY') {
                    badge.className = 'holding-status-pill status-minority';
                    badge.textContent = 'Minoranza';
                    warning.style.display = 'block';
                } else {
                    badge.className = 'holding-status-pill status-equal';
                    badge.textContent = 'Soci Paritari';
                    warning.style.display = 'none';
                }
            } else {
                badge.style.display = 'none';
                warning.style.display = 'none';
            }

            if (currentMode === 'SELL') {
                populateSellCompanies();
            }
            updateButtonPermissions();
            updateBuyCalculations();
            updateSellCalculations();
        }

        function updateButtonPermissions() {
            const btnBuy = document.getElementById('btn-confirm-buy');
            const btnSell = document.getElementById('btn-confirm-sell');

            if (currentActorRole === 'MINORITY') {
                btnBuy.classList.add('btn-disabled');
                btnBuy.disabled = true;
                btnSell.classList.add('btn-disabled');
                btnSell.disabled = true;
            } else {
                btnBuy.classList.remove('btn-disabled');
                btnBuy.disabled = false;
                btnSell.classList.remove('btn-disabled');
                btnSell.disabled = false;
            }
        }

        // 3. BUY Source Change (System, Player, Holding)
        function onBuySourceChange() {
            const sourceType = document.getElementById('buy_source_type').value;
            const playerGroup = document.getElementById('buy_player_seller_group');
            const holdingGroup = document.getElementById('buy_holding_seller_group');
            const priceGroup = document.getElementById('buy_price_group');
            const notice = document.getElementById('buy_info_notice');
            const btn = document.getElementById('btn-confirm-buy');

            if (sourceType === 'COMPANY') {
                playerGroup.style.display = 'none';
                holdingGroup.style.display = 'none';
                priceGroup.style.display = 'none';
                notice.innerHTML = '&#9432; <strong>Acquisto dal Sistema:</strong> L\'operazione verrà completata all\'istante scalando il capitale e accreditando le quote.';
                btn.textContent = 'Conferma Movimento (Buy)';
            } else if (sourceType === 'PLAYER') {
                playerGroup.style.display = 'block';
                holdingGroup.style.display = 'none';
                priceGroup.style.display = 'block';
                notice.innerHTML = '&#9432; <strong>Acquisto da Giocatore:</strong> Verrà inviata una notifica di richiesta acquisto (BUY_REQUEST) al venditore. La compravendita sarà completata quando il venditore accetterà.';
                btn.textContent = 'Invia Richiesta Acquisto al Giocatore';
            } else if (sourceType === 'HOLDING') {
                playerGroup.style.display = 'none';
                holdingGroup.style.display = 'block';
                priceGroup.style.display = 'block';
                notice.innerHTML = '&#9432; <strong>Acquisto da Holding:</strong> Verrà inviata una notifica di richiesta acquisto a tutti i soci della holding.';
                btn.textContent = 'Invia Richiesta Acquisto alla Holding';
            }
            updateBuyCalculations();
        }

        // 4. BUY Calculations
        function formatCurrency(num) {
            return '€' + Number(num).toLocaleString('it-IT', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
        }

        function updateBuyCalculations() {
            const select = document.getElementById('buy_company_select');
            if (!select || select.options.length === 0) return;

            const opt = select.options[select.selectedIndex];
            if (!opt) return;

            const name = opt.getAttribute('data-name');
            const ticker = opt.getAttribute('data-ticker');
            const price = parseFloat(opt.getAttribute('data-price')) || 0;
            const desc = opt.getAttribute('data-desc');

            document.getElementById('buy_company_name_display').textContent = name;
            document.getElementById('buy_company_ticker_display').textContent = ticker;
            document.getElementById('buy_company_desc_text').textContent = desc;
            document.getElementById('buy_actual_price_val').textContent = Number(price).toLocaleString('it-IT');

            const sourceType = document.getElementById('buy_source_type').value;
            const customPriceInput = document.getElementById('buy_negotiated_price');

            let unitPrice = price;
            if (sourceType !== 'COMPANY') {
                if (!customPriceInput.value || parseFloat(customPriceInput.value) <= 0) {
                    customPriceInput.value = price.toFixed(2);
                }
                unitPrice = parseFloat(customPriceInput.value) || price;
            }

            const count = parseInt(document.getElementById('buy_shares_count').value) || 0;
            const total = count * unitPrice;
            document.getElementById('buy_total_cost').value = formatCurrency(total);
        }

        // 5. Populate SELL Companies based on actor ownership (REQ-F08)
        function populateSellCompanies() {
            const actorOpt = document.getElementById('actor_selector').selectedOptions[0];
            const type = actorOpt.getAttribute('data-type');
            const id = parseInt(actorOpt.getAttribute('data-id'));

            let owned = [];
            if (type === 'PLAYER') {
                owned = playerShares;
            } else {
                owned = holdingShares[id] || [];
            }

            const sellSelect = document.getElementById('sell_company_select');
            const sellContent = document.getElementById('sell_content_container');
            const noSharesMsg = document.getElementById('no_shares_msg');

            sellSelect.innerHTML = '';

            if (owned.length === 0) {
                sellContent.style.display = 'none';
                noSharesMsg.style.display = 'block';
                return;
            }

            sellContent.style.display = 'block';
            noSharesMsg.style.display = 'none';

            owned.forEach(share => {
                const comp = share.company;
                if (comp && share.quantity > 0) {
                    const opt = document.createElement('option');
                    opt.value = comp.id;
                    opt.textContent = `${comp.name} (${comp.ticker}) - Possedute: ${share.quantity}`;
                    opt.setAttribute('data-name', comp.name);
                    opt.setAttribute('data-ticker', comp.ticker);
                    opt.setAttribute('data-price', comp.shares_value);
                    opt.setAttribute('data-owned', share.quantity);
                    sellSelect.appendChild(opt);
                }
            });

            updateSellCalculations();
        }

        // 6. SELL Target Change (System vs Proposal vs Player)
        function onSellTargetChange() {
            const target = document.getElementById('sell_target_select').value;
            const priceInput = document.getElementById('sell_share_price');
            const hint = document.getElementById('sell_price_hint');
            const notice = document.getElementById('sell_info_notice');
            const btn = document.getElementById('btn-confirm-sell');
            const compSelect = document.getElementById('sell_company_select');
            const compOpt = compSelect.options[compSelect.selectedIndex];
            const actualPrice = compOpt ? parseFloat(compOpt.getAttribute('data-price')) : 0;

            if (target === 'system') {
                priceInput.value = actualPrice.toFixed(2);
                priceInput.disabled = true;
                priceInput.classList.add('inactive-field');
                hint.textContent = 'Disattivato per vendite al System (prezzo effettivo automatico). Modificabile solo selezionando un giocatore.';
                notice.innerHTML = '&#9432; <strong>Vendita al Sistema:</strong> Il prezzo è stabilito dal valore attuale delle quote memorizzato nel sistema. La vendita verrà completata direttamente.';
                btn.textContent = 'Conferma Movimento (Sell)';
            } else if (target === 'proposal') {
                priceInput.disabled = false;
                priceInput.classList.remove('inactive-field');
                if (!priceInput.value || parseFloat(priceInput.value) <= 0) {
                    priceInput.value = actualPrice.toFixed(2);
                }
                hint.textContent = 'Stabilisci liberamente il prezzo di vendita proposto agli altri giocatori.';
                notice.innerHTML = '&#9432; <strong>Proposta di Vendita:</strong> Verrà inviata una notifica (SELL_PROPOSAL) nella sezione Notizie visibile a tutti i giocatori.';
                btn.textContent = 'Pubblica Proposta di Vendita';
            } else {
                priceInput.disabled = false;
                priceInput.classList.remove('inactive-field');
                if (!priceInput.value || parseFloat(priceInput.value) <= 0) {
                    priceInput.value = actualPrice.toFixed(2);
                }
                hint.textContent = 'Prezzo concordato con il giocatore selezionato.';
                notice.innerHTML = '&#9432; <strong>Vendita a Giocatore:</strong> La proposta verrà indirizzata al giocatore selezionato.';
                btn.textContent = 'Conferma Vendita a Giocatore';
            }

            updateSellCalculations();
        }

        // 7. SELL Calculations
        function updateSellCalculations() {
            const compSelect = document.getElementById('sell_company_select');
            if (!compSelect || compSelect.options.length === 0) return;

            const compOpt = compSelect.options[compSelect.selectedIndex];
            if (!compOpt) return;

            const owned = parseInt(compOpt.getAttribute('data-owned')) || 0;
            const actualPrice = parseFloat(compOpt.getAttribute('data-price')) || 0;

            document.getElementById('sell_owned_shares_hint').textContent = `Azioni possedute: ${owned}`;
            document.getElementById('sell_shares_count').max = owned;

            const target = document.getElementById('sell_target_select').value;
            const priceInput = document.getElementById('sell_share_price');

            if (target === 'system') {
                priceInput.value = actualPrice.toFixed(2);
            }

            const currentPrice = parseFloat(priceInput.value) || actualPrice;
            const count = parseInt(document.getElementById('sell_shares_count').value) || 0;
            const total = count * currentPrice;
            document.getElementById('sell_total_cost').value = formatCurrency(total);
        }

        // 8. Search filters and Event Listeners
        const buyCompanySearch = document.getElementById('buy_company_search');
        if (buyCompanySearch) {
            buyCompanySearch.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                const sel = document.getElementById('buy_company_select');
                let firstMatched = false;
                for (let i = 0; i < sel.options.length; i++) {
                    const opt = sel.options[i];
                    const match = opt.text.toLowerCase().includes(query);
                    opt.style.display = match ? '' : 'none';
                    if (match && !firstMatched) {
                        sel.selectedIndex = i;
                        firstMatched = true;
                    }
                }
                updateBuyCalculations();
            });
        }

        document.getElementById('buy_company_select')?.addEventListener('change', updateBuyCalculations);
        document.getElementById('buy_shares_count')?.addEventListener('input', updateBuyCalculations);
        document.getElementById('buy_negotiated_price')?.addEventListener('input', updateBuyCalculations);

        document.getElementById('sell_company_select')?.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (opt) {
                document.getElementById('sell_share_price').value = parseFloat(opt.getAttribute('data-price')).toFixed(2);
            }
            updateSellCalculations();
        });
        document.getElementById('sell_shares_count')?.addEventListener('input', updateSellCalculations);
        document.getElementById('sell_share_price')?.addEventListener('input', updateSellCalculations);

        // Prefill application for proposals
        function applyPrefill(prefill) {
            if (!prefill || typeof prefill !== 'object') return;

            if (prefill.company_id) {
                const compSelect = document.getElementById('buy_company_select');
                if (compSelect) {
                    compSelect.value = prefill.company_id;
                    updateBuyCalculations();
                }
            }

            const qty = prefill.shares || prefill.quantity;
            if (qty) {
                const sharesInput = document.getElementById('buy_shares_count');
                if (sharesInput) sharesInput.value = qty;
            }

            const sellerType = (prefill.seller_type || prefill.target_type || '').toUpperCase();
            const sourceSelect = document.getElementById('buy_source_type');
            if (sellerType && sourceSelect) {
                sourceSelect.value = (sellerType === 'HOLDING') ? 'HOLDING' : (sellerType === 'SYSTEM' || sellerType === 'COMPANY' ? 'COMPANY' : 'PLAYER');
                onBuySourceChange();
            }

            if (prefill.seller_id) {
                if (sellerType === 'HOLDING') {
                    const holdingSel = document.getElementById('buy_seller_holding_id');
                    if (holdingSel) holdingSel.value = prefill.seller_id;
                } else {
                    const playerSel = document.getElementById('buy_seller_player_id');
                    if (playerSel) playerSel.value = prefill.seller_id;
                }
            }

            if (prefill.price) {
                const priceInput = document.getElementById('buy_negotiated_price');
                if (priceInput) priceInput.value = parseFloat(prefill.price).toFixed(2);
            }

            updateBuyCalculations();
        }

        // Initialization
        document.addEventListener('DOMContentLoaded', function () {
            onActorChange();
            setMode('BUY');

            const prefillData = @json($prefill ?? null);
            if (prefillData && (prefillData.company_id || prefillData.quantity || prefillData.price || prefillData.seller_id)) {
                applyPrefill(prefillData);
            } else {
                const urlParams = new URLSearchParams(window.location.search);
                const compId = urlParams.get('company_id');
                if (compId) {
                    const sel = document.getElementById('buy_company_select');
                    if (sel) {
                        sel.value = compId;
                        updateBuyCalculations();
                    }
                }
            }
        });
    </script>
    @include('partials.notification_overlay')
</body>
</html>
