<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Holding - {{ $player->name }}</title>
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
            --accent-purple: #8b5cf6;
            --accent-purple-hover: #7c3aed;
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
            max-width: 850px;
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
            max-width: 100% !important;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            box-sizing: border-box;
        }

        .player-info-banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.75rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
            flex-wrap: wrap !important;
            gap: 1rem;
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

        .partner-section-card {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            transition: all 0.2s ease;
            max-width: 100% !important;
            box-sizing: border-box;
        }

        .partner-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.95rem;
            font-weight: 700;
            color: #ffffff;
            border-bottom: 1px solid rgba(51, 65, 85, 0.5);
            padding-bottom: 0.5rem;
            flex-wrap: wrap !important;
            gap: 0.5rem;
        }

        .badge-partner-num {
            background: rgba(139, 92, 246, 0.2);
            color: #c4b5fd;
            border: 1px solid rgba(139, 92, 246, 0.4);
            padding: 0.15rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            text-transform: uppercase;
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

        .rules-callout {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.25);
            border-radius: 0.5rem;
            padding: 0.85rem 1rem;
            font-size: 0.85rem;
            color: #93c5fd;
            line-height: 1.5;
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
    </style>
</head>
<body>
    <header class="header">
        <div class="header-title-group">
            <h1>Nuova Holding <span style="display:none;">New Holding</span></h1>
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

        <div class="rules-callout">
            <strong>Regole di costituzione holding:</strong> Da 2 a 4 soci. Due holding possono avere un solo socio in comune. Alla conferma verrà inviata una notifica di richiesta partnership ai soci selezionati; la holding verrà costituita nel sistema solo quando tutti i soci avranno accettato.
        </div>

        <!-- Card containing the form to make a new holding -->
        <div class="movement-card">
            <div class="player-info-banner">
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Giocatore Promotore</div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="player-name-label">{{ $player->name }}</span>
                        <button type="button" class="btn-reload" onclick="window.location.reload();" title="Ricarica i dati della pagina">Ricarica</button>
                    </div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; text-align: right;">Capitale Disponibile</div>
                    <div class="capital-pill">€{{ number_format((float) $player->capital, 0, ',', '.') }}</div>
                </div>
            </div>

            <form id="new-holding-form" action="{{ $formAction ?? '/newHoldings/create' }}" method="POST">
                @csrf
                <div class="form-grid">

                    <!-- SOCIO 1: Promotore (sempre visibile e completato) -->
                    <div class="partner-section-card" id="section_partner_1">
                        <div class="partner-section-header">
                            <span>Socio 1 (Promotore)</span>
                            <span class="badge-partner-num">Obbligatorio</span>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="partner_select_1">Giocatore Promotore</label>
                            <select id="partner_select_1" name="partners[0][player_id]" class="form-select inactive-field partner-select-control" style="pointer-events: none;" readonly>
                                <option value="{{ $player->id }}" selected>{{ $player->name }}</option>
                            </select>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="player_capital">Capitale versato da {{ $player->name }}</label>
                                <input type="number" step="1" min="1" max="{{ (float)$player->capital }}" id="player_capital" name="player_capital" value="100000" placeholder="{{ $player->name }}" class="form-input partner-capital-input" required>
                                <input type="hidden" id="partners_0_capital" name="partners[0][contributed_capital]" value="100000">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="player_percentage">Quota di possesso {{ $player->name }} (Non attivo)</label>
                                <input type="number" step="0.01" id="player_percentage" name="player_percentage" value="50.00" readonly disabled class="form-input inactive-field">
                            </div>
                        </div>
                    </div>

                    <!-- SOCIO 2: Sempre visibile inizialmente (almeno 2 select visibili) -->
                    <div class="partner-section-card" id="section_partner_2">
                        <div class="partner-section-header">
                            <span>Socio 2</span>
                            <span class="badge-partner-num">Obbligatorio</span>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="partner_select" id="partner_select_label">Seleziona Socio (System o Giocatori)</label>
                            <input type="text" id="partner_search" class="search-input" placeholder="Scrivi per cercare il giocatore..." autocomplete="off">
                            <select id="partner_select" name="partner" class="form-select partner-select-control" data-partner-index="1">
                                @if($allowSystem ?? true)
                                    <option value="system" selected>System</option>
                                @else
                                    <option value="">-- Seleziona 2° Socio --</option>
                                @endif
                                @foreach($players as $other)
                                    @if($other->id !== $player->id)
                                        <option value="{{ $other->id }}">{{ $other->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                            <input type="hidden" id="partners_1_player_id" name="partners[1][player_id]" value="{{ ($allowSystem ?? true) ? 'system' : '' }}">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="partner_capital" id="partner_capital_label">Capitale versato dal socio (System)</label>
                                <input type="number" step="1" min="1" id="partner_capital" name="partner_capital" value="100000" placeholder="{{ ($allowSystem ?? true) ? 'System' : 'Socio 2' }}" class="form-input partner-capital-input" required>
                                <input type="hidden" id="partners_1_capital" name="partners[1][contributed_capital]" value="100000">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="partner_percentage" id="partner_percentage_label">Quota di possesso socio (Non attivo)</label>
                                <input type="number" step="0.01" id="partner_percentage" name="partner_percentage" value="50.00" readonly disabled class="form-input inactive-field">
                            </div>
                        </div>
                    </div>

                    <!-- SOCIO 3: Visibile solo quando il Socio 2 è completato (visibili = completati + 1) -->
                    <div class="partner-section-card" id="section_partner_3" style="display: none;">
                        <div class="partner-section-header">
                            <span>Socio 3</span>
                            <span class="badge-partner-num" style="background: rgba(59, 130, 246, 0.2); color: #93c5fd; border-color: rgba(59, 130, 246, 0.4);">Opzionale</span>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="partner_select_3" id="partner_select_3_label">Seleziona 3° Socio</label>
                            <input type="text" id="partner_search_3" class="search-input" placeholder="Scrivi per cercare il 3° socio..." autocomplete="off">
                            <select id="partner_select_3" name="partner_select_3" class="form-select partner-select-control" data-partner-index="2">
                                <option value="">-- Seleziona 3° Socio (Opzionale) --</option>
                                @foreach($players as $other)
                                    @if($other->id !== $player->id)
                                        <option value="{{ $other->id }}">{{ $other->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                            <input type="hidden" id="partners_2_player_id" name="partners[2][player_id]" value="">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="partner_capital_3" id="partner_capital_3_label">Capitale versato dal 3° socio</label>
                                <input type="number" step="1" min="1" id="partner_capital_3" name="partner_capital_3" placeholder="Socio 3" class="form-input partner-capital-input">
                                <input type="hidden" id="partners_2_capital" name="partners[2][contributed_capital]" value="">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="partner_percentage_3" id="partner_percentage_3_label">Quota di possesso 3° socio (Non attivo)</label>
                                <input type="number" step="0.01" id="partner_percentage_3" readonly disabled class="form-input inactive-field">
                            </div>
                        </div>
                    </div>

                    <!-- SOCIO 4: Visibile solo quando il Socio 3 è completato (massimo 4) -->
                    <div class="partner-section-card" id="section_partner_4" style="display: none;">
                        <div class="partner-section-header">
                            <span>Socio 4</span>
                            <span class="badge-partner-num" style="background: rgba(59, 130, 246, 0.2); color: #93c5fd; border-color: rgba(59, 130, 246, 0.4);">Opzionale</span>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="partner_select_4" id="partner_select_4_label">Seleziona 4° Socio</label>
                            <input type="text" id="partner_search_4" class="search-input" placeholder="Scrivi per cercare il 4° socio..." autocomplete="off">
                            <select id="partner_select_4" name="partner_select_4" class="form-select partner-select-control" data-partner-index="3">
                                <option value="">-- Seleziona 4° Socio (Opzionale) --</option>
                                @foreach($players as $other)
                                    @if($other->id !== $player->id)
                                        <option value="{{ $other->id }}">{{ $other->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                            <input type="hidden" id="partners_3_player_id" name="partners[3][player_id]" value="">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="partner_capital_4" id="partner_capital_4_label">Capitale versato dal 4° socio</label>
                                <input type="number" step="1" min="1" id="partner_capital_4" name="partner_capital_4" placeholder="Socio 4" class="form-input partner-capital-input">
                                <input type="hidden" id="partners_3_capital" name="partners[3][contributed_capital]" value="">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="partner_percentage_4" id="partner_percentage_4_label">Quota di possesso 4° socio (Non attivo)</label>
                                <input type="number" step="0.01" id="partner_percentage_4" readonly disabled class="form-input inactive-field">
                            </div>
                        </div>
                    </div>

                    <!-- Nome della holding -->
                    <div class="form-group">
                        <label class="form-label" for="holding_name">Nome della Holding</label>
                        <input type="text" id="holding_name" name="name" placeholder="Inserisci il nome della holding..." class="form-input" required>
                    </div>

                    <!-- Bottone per confermare il movimento -->
                    <button type="submit" id="btn-confirm-holding" class="btn-confirm">Conferma Movimento</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        const creatorId = {{ (int) $player->id }};
        const creatorName = @json($player->name);
        const existingHoldingsPartners = @json($existingHoldingsPartners ?? []);

        const select1 = document.getElementById('partner_select_1');
        const cap1 = document.getElementById('player_capital');
        const pct1 = document.getElementById('player_percentage');
        const hiddenCap1 = document.getElementById('partners_0_capital');

        const section2 = document.getElementById('section_partner_2');
        const select2 = document.getElementById('partner_select');
        const search2 = document.getElementById('partner_search');
        const cap2 = document.getElementById('partner_capital');
        const cap2Label = document.getElementById('partner_capital_label');
        const pct2 = document.getElementById('partner_percentage');
        const pct2Label = document.getElementById('partner_percentage_label');
        const hiddenPid2 = document.getElementById('partners_1_player_id');
        const hiddenCap2 = document.getElementById('partners_1_capital');

        const section3 = document.getElementById('section_partner_3');
        const select3 = document.getElementById('partner_select_3');
        const search3 = document.getElementById('partner_search_3');
        const cap3 = document.getElementById('partner_capital_3');
        const cap3Label = document.getElementById('partner_capital_3_label');
        const pct3 = document.getElementById('partner_percentage_3');
        const pct3Label = document.getElementById('partner_percentage_3_label');
        const hiddenPid3 = document.getElementById('partners_2_player_id');
        const hiddenCap3 = document.getElementById('partners_2_capital');

        const section4 = document.getElementById('section_partner_4');
        const select4 = document.getElementById('partner_select_4');
        const search4 = document.getElementById('partner_search_4');
        const cap4 = document.getElementById('partner_capital_4');
        const cap4Label = document.getElementById('partner_capital_4_label');
        const pct4 = document.getElementById('partner_percentage_4');
        const pct4Label = document.getElementById('partner_percentage_4_label');
        const hiddenPid4 = document.getElementById('partners_3_player_id');
        const hiddenCap4 = document.getElementById('partners_3_capital');

        // Check if partner row is completed
        function isPartnerCompleted(selectEl, capEl) {
            if (!selectEl || !capEl) return false;
            const val = selectEl.value;
            const cap = parseFloat(capEl.value) || 0;
            return (val !== '' && cap > 0);
        }

        // Rule verification for selects:
        // 1. Two holdings can have only one partner in common.
        // 2. No duplicate partners in the same holding.
        function updateSelectsRuleConstraints() {
            const selects = [
                { el: select2, index: 1 },
                { el: select3, index: 2 },
                { el: select4, index: 3 }
            ];

            selects.forEach(target => {
                if (!target.el) return;

                // Collect other selected partner IDs
                const otherSelectedIds = [creatorId];
                selects.forEach(s => {
                    if (s.index !== target.index && s.el && s.el.value && s.el.value !== 'system' && !isNaN(parseInt(s.el.value))) {
                        otherSelectedIds.push(parseInt(s.el.value));
                    }
                });

                for (let i = 0; i < target.el.options.length; i++) {
                    const opt = target.el.options[i];
                    if (!opt.value || opt.value === 'system') continue;

                    const pid = parseInt(opt.value);

                    // Cannot select creator
                    if (pid === creatorId) {
                        opt.disabled = true;
                        continue;
                    }

                    // Cannot select already chosen player in another select
                    if (otherSelectedIds.includes(pid)) {
                        opt.disabled = true;
                        opt.title = 'Già selezionato in un altro campo.';
                        continue;
                    }

                    // Rule check: Two holdings can have only one partner in common
                    let violatesRule = false;
                    const hypotheticalPartners = [...otherSelectedIds, pid];

                    for (const holdingPartners of existingHoldingsPartners) {
                        const common = hypotheticalPartners.filter(id => holdingPartners.includes(id));
                        if (common.length > 1) {
                            violatesRule = true;
                            break;
                        }
                    }

                    if (violatesRule) {
                        opt.disabled = true;
                        opt.title = 'Regola violata: due holding possono avere un solo socio in comune.';
                    } else {
                        opt.disabled = false;
                        opt.title = '';
                    }
                }
            });
        }

        // The visible selects must be one more than the completed once, min 2, max 4
        function updateVisibility() {
            let completedCount = 1; // Partner 1 (promoter) is always completed

            if (isPartnerCompleted(select2, cap2)) {
                completedCount++;
                if (isPartnerCompleted(select3, cap3)) {
                    completedCount++;
                    if (isPartnerCompleted(select4, cap4)) {
                        completedCount++;
                    }
                }
            }

            const visibleCount = Math.min(4, Math.max(2, completedCount + 1));

            // Section 2 is always visible (min 2 selects)
            section2.style.display = '';

            // Section 3
            if (visibleCount >= 3) {
                section3.style.display = '';
            } else {
                section3.style.display = 'none';
                if (select3) select3.value = '';
                if (cap3) cap3.value = '';
                if (pct3) pct3.value = '';
            }

            // Section 4
            if (visibleCount >= 4) {
                section4.style.display = '';
            } else {
                section4.style.display = 'none';
                if (select4) select4.value = '';
                if (cap4) cap4.value = '';
                if (pct4) pct4.value = '';
            }
        }

        // Synchronize labels and placeholders
        function updatePartnerLabels() {
            if (select2) {
                const opt2 = select2.options[select2.selectedIndex];
                const name2 = opt2 && opt2.value ? opt2.text.trim() : 'Socio 2';
                cap2.placeholder = name2;
                cap2Label.textContent = 'Capitale versato da ' + name2;
                pct2Label.textContent = 'Quota di possesso ' + name2 + ' (Non attivo)';
            }

            if (select3) {
                const opt3 = select3.options[select3.selectedIndex];
                const name3 = opt3 && opt3.value ? opt3.text.trim() : 'Socio 3';
                cap3.placeholder = name3;
                cap3Label.textContent = 'Capitale versato da ' + name3;
                pct3Label.textContent = 'Quota di possesso ' + name3 + ' (Non attivo)';
            }

            if (select4) {
                const opt4 = select4.options[select4.selectedIndex];
                const name4 = opt4 && opt4.value ? opt4.text.trim() : 'Socio 4';
                cap4.placeholder = name4;
                cap4Label.textContent = 'Capitale versato da ' + name4;
                pct4Label.textContent = 'Quota di possesso ' + name4 + ' (Non attivo)';
            }
        }

        // Recalculate owning percentages based on capital
        function updatePercentages() {
            const c1 = parseFloat(cap1.value) || 0;
            const c2 = (section2.style.display !== 'none' && select2.value !== '') ? (parseFloat(cap2.value) || 0) : 0;
            const c3 = (section3.style.display !== 'none' && select3.value !== '') ? (parseFloat(cap3.value) || 0) : 0;
            const c4 = (section4.style.display !== 'none' && select4.value !== '') ? (parseFloat(cap4.value) || 0) : 0;

            const total = c1 + c2 + c3 + c4;

            if (total > 0) {
                pct1.value = ((c1 / total) * 100).toFixed(2);
                pct2.value = ((c2 / total) * 100).toFixed(2);
                pct3.value = ((c3 / total) * 100).toFixed(2);
                pct4.value = ((c4 / total) * 100).toFixed(2);
            } else {
                pct1.value = '0.00';
                pct2.value = '0.00';
                pct3.value = '0.00';
                pct4.value = '0.00';
            }

            // Sync hidden inputs for backend submission
            hiddenCap1.value = c1;
            hiddenPid2.value = select2.value;
            hiddenCap2.value = c2;
            hiddenPid3.value = (section3.style.display !== 'none') ? select3.value : '';
            hiddenCap3.value = (section3.style.display !== 'none') ? c3 : '';
            hiddenPid4.value = (section4.style.display !== 'none') ? select4.value : '';
            hiddenCap4.value = (section4.style.display !== 'none') ? c4 : '';
        }

        function refreshFormState() {
            updatePartnerLabels();
            updateVisibility();
            updateSelectsRuleConstraints();
            updatePercentages();
        }

        // Setup search filter for a given select
        function setupSearch(searchInput, selectElement) {
            if (!searchInput || !selectElement) return;
            searchInput.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                let firstMatched = false;
                for (let i = 0; i < selectElement.options.length; i++) {
                    const opt = selectElement.options[i];
                    if (!opt.value) continue;
                    const text = opt.text.toLowerCase();
                    const match = text.includes(query);
                    opt.style.display = match ? '' : 'none';
                    if (match && !firstMatched && !opt.disabled) {
                        selectElement.selectedIndex = i;
                        firstMatched = true;
                    }
                }
                refreshFormState();
            });
        }

        setupSearch(search2, select2);
        setupSearch(search3, select3);
        setupSearch(search4, select4);

        [select2, select3, select4].forEach(s => {
            if (s) s.addEventListener('change', refreshFormState);
        });

        [cap1, cap2, cap3, cap4].forEach(c => {
            if (c) c.addEventListener('input', refreshFormState);
        });

        document.addEventListener('DOMContentLoaded', function () {
            refreshFormState();
        });
    </script>
    @include('partials.notification_overlay')
</body>
</html>
