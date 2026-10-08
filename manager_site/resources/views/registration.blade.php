<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Live - Registrazione Giocatore</title>
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --danger: #ef4444;
            --success: #10b981;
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 2rem 1.5rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .starter-kit-card {
            background: rgba(59, 130, 246, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.2);
            border-radius: 0.75rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .starter-kit-card h2 {
            font-size: 0.9rem;
            font-weight: 600;
            color: #60a5fa;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .starter-kit-list {
            list-style: none;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
        }

        .starter-kit-item {
            color: var(--text-muted);
        }

        .starter-kit-item strong {
            color: var(--text-main);
            display: block;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-main);
        }

        input[type="text"] {
            width: 100%;
            padding: 0.85rem 1rem;
            background-color: #0f172a;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            color: #ffffff;
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
        }

        .hint {
            margin-top: 0.4rem;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .alert-error {
            background-color: rgba(239, 68, 68, 0.15);
            border: 1px solid var(--danger);
            color: #fca5a5;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 1.25rem;
            display: none;
        }

        .btn-submit {
            width: 100%;
            padding: 0.9rem;
            background-color: var(--primary);
            color: #ffffff;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>Manager Live</h1>
            <p>Registra il tuo profilo per entrare in partita</p>
        </header>

        <div class="starter-kit-card">
            <h2>Dotazione iniziale</h2>
            <ul class="starter-kit-list">
                <li class="starter-kit-item">Capitale: <strong>€1.250.000</strong></li>
                <li class="starter-kit-item">Azioni: <strong>0</strong></li>
                <li class="starter-kit-item">Società: <strong>0</strong></li>
                <li class="starter-kit-item">Gettoni NOVA: <strong>0</strong></li>
            </ul>
        </div>

        <div id="errorMessage" class="alert-error" role="alert"></div>

        <form id="registrationForm" action="/api/v1/registration" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nome Giocatore</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    required
                    minlength="3"
                    maxlength="30"
                    placeholder="Es. MarioRossi"
                    autocomplete="name"
                    autofocus
                >
                <p class="hint">Minimo 3 caratteri, massimo 30 caratteri.</p>
            </div>

            <button type="submit" id="submitBtn" class="btn-submit">Entra in partita</button>
        </form>
    </div>

    <script>
        const form = document.getElementById('registrationForm');
        const errorBox = document.getElementById('errorMessage');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            errorBox.style.display = 'none';
            errorBox.textContent = '';
            submitBtn.disabled = true;

            const nameInput = document.getElementById('name');
            const payload = { name: nameInput.value.trim() };

            try {
                const response = await fetch('/api/v1/registration', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                if (response.redirected) {
                    window.location.href = response.url;
                    return;
                }

                if (response.status === 303 || response.status === 200 || response.status === 302) {
                    const location = response.headers.get('Location') || '/dashboard';
                    window.location.href = location;
                    return;
                }

                const data = await response.json();
                if (response.status === 400 || response.status === 422) {
                    let message = data.message || 'Dati non validi';
                    if (data.errors && data.errors.name) {
                        message = data.errors.name.join(' ');
                    }
                    errorBox.textContent = message;
                    errorBox.style.display = 'block';
                } else {
                    errorBox.textContent = 'Si è verificato un errore imprevisto. Riprova.';
                    errorBox.style.display = 'block';
                }
            } catch (err) {
                // Se fetch fallisce per qualsiasi motivo di rete, sottometti normalmente
                form.submit();
                return;
            } finally {
                submitBtn.disabled = false;
            }
        });
    </script>
</body>
</html>
