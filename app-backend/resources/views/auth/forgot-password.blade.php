<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¿Olvidaste tu contraseña? | Electrónica Digital MX</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --brand-dark: #0A111F;
            --brand-card: #121C2F;
            --brand-border: #2A395C;
            --text: #F8FAFC;
            --muted: #94A3B8;
            --accent: #2563EB;
            --green: #10B981;
            --input-bg: #0B132B;
        }

        html[data-theme='light'] {
            --brand-dark: #F1F5F9;
            --brand-card: #FFFFFF;
            --brand-border: #E2E8F0;
            --text: #0F172A;
            --muted: #64748B;
            --accent: #1D4ED8;
            --input-bg: #FFFFFF;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--brand-dark);
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            transition: background 0.3s ease, color 0.3s ease;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 20% 15%, rgba(21, 78, 231, 0.2) 0%, transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(37, 99, 235, 0.15) 0%, transparent 45%),
                radial-gradient(circle at 50% 100%, rgba(100, 116, 139, 0.08) 0%, transparent 40%);
            pointer-events: none;
        }

        .login-shell {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
            background: var(--brand-card);
            border: 1px solid var(--brand-border);
            border-radius: 20px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.4);
            overflow: hidden;
        }

        .theme-toggle-btn {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--brand-card);
            border: 1px solid var(--brand-border);
            color: var(--text);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            z-index: 2;
        }

        .theme-toggle-btn:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .login-card {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .brand-img {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            object-fit: contain;
            background: var(--accent);
            padding: 4px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
        }

        .login-card-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--text);
            margin-top: 1.5rem;
            letter-spacing: -0.02em;
        }

        .login-card-subtitle {
            font-size: 0.9rem;
            color: var(--muted);
            line-height: 1.6;
            max-width: 420px;
            margin-top: 0.5rem;
        }

        .alert-box {
            padding: 0.85rem 1rem;
            border-radius: 10px;
            font-size: 0.84rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            line-height: 1.4;
            width: 100%;
        }

        .alert-box.error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #F87171;
        }

        .alert-box.success {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--green);
        }

        .form-group {
            width: 100%;
            margin-bottom: 1.35rem;
            text-align: left;
        }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 0.45rem;
        }

        .input-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-prefix {
            position: absolute;
            left: 14px;
            color: var(--muted);
            font-size: 0.95rem;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 48px;
            padding: 0 44px;
            background: var(--input-bg);
            border: 1.5px solid var(--brand-border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.92rem;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control::placeholder {
            color: var(--muted);
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
        }

        .form-control:focus + .input-icon-prefix,
        .input-box:focus-within .input-icon-prefix {
            color: var(--accent);
        }

        .btn-submit-login {
            width: 100%;
            height: 52px;
            background: var(--accent);
            border: none;
            border-radius: 10px;
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.35);
            transition: all 0.2s ease;
        }

        .btn-submit-login:hover {
            background: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(37, 99, 235, 0.45);
        }

        .back-to-site-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            margin-top: 1.5rem;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 600;
            transition: color 0.15s ease;
            text-align: center;
        }

        .back-to-site-link:hover {
            color: var(--accent);
        }

        @media (max-width: 640px) {
            .login-shell {
                border-radius: 16px;
            }
            .login-card {
                padding: 2.25rem 1.75rem;
            }
            .theme-toggle-btn {
                top: 1rem;
                right: 1rem;
            }
        }
    </style>
</head>
<body>

    <main class="login-shell" role="main">
        <section class="login-card" aria-label="Formulario de recuperación de contraseña">
            <button type="button" class="theme-toggle-btn" id="themeToggleBtn" aria-label="Alternar tema de color" title="Alternar tema Claro/Oscuro">
                <i class="fa-solid fa-circle-half-stroke"></i>
            </button>

            <img src="{{ asset('images/logo-emblem.png') }}" alt="Electrónica Digital MX" class="brand-img">

            <h2 class="login-card-title">¿Olvidaste tu contraseña?</h2>
            <p class="login-card-subtitle">Ingresa tu correo y te enviaremos un enlace para restablecer tu contraseña.</p>

            @if(session('sent'))
                <div class="alert-box success" role="status">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('sent') }}</span>
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" autocomplete="on">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Correo Electrónico</label>
                    <div class="input-box">
                        <i class="fa-solid fa-envelope input-icon-prefix"></i>
                        <input type="email" id="email" name="email" class="form-control" placeholder="tu@empresa.mx" value="{{ old('email') }}" required autocomplete="email">
                    </div>
                </div>

                <button type="submit" class="btn-submit-login">
                    <i class="fa-solid fa-envelope-open-text"></i>
                    <span>Enviar enlace de recuperación</span>
                </button>
            </form>

            <a href="{{ route('login') }}" class="back-to-site-link">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Volver al Login</span>
            </a>
        </section>
    </main>

    <script>
        (function () {
            const root = document.documentElement;
            const toggleBtn = document.getElementById('themeToggleBtn');
            const savedTheme = localStorage.getItem('edmx-theme');

            if (savedTheme === 'light' || savedTheme === 'dark') {
                root.dataset.theme = savedTheme;
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const current = root.dataset.theme;
                    const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    const activeTheme = current || (systemDark ? 'dark' : 'light');
                    const newTheme = activeTheme === 'dark' ? 'light' : 'dark';
                    root.dataset.theme = newTheme;
                    localStorage.setItem('edmx-theme', newTheme);
                });
            }
        })();
    </script>
</body>
</html>
