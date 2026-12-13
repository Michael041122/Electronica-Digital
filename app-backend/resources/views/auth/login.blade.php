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
            transition: color 0.2s ease;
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

        .toggle-password-btn {
            position: absolute;
            right: 10px;
            background: transparent;
            border: none;
            color: var(--muted);
            cursor: pointer;
            padding: 6px;
            font-size: 1rem;
            transition: color 0.15s ease;
        }

        .toggle-password-btn:hover {
            color: var(--text);
        }

        .remember-checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            color: var(--muted);
            font-size: 0.82rem;
            user-select: none;
        }

        .form-extra-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.75rem;
        }

        .forgot-link {
            color: #93C5FD;
            font-weight: 700;
            font-size: 0.85rem;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .forgot-link:hover {
            text-decoration: underline;
            color: #DBEAFE;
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

        .btn-submit-login:disabled {
            opacity: 0.65;
            cursor: progress;
            transform: none;
        }

        .btn-submit-login .fa-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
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

        .help-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--muted);
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.15s ease;
            margin-top: 1.25rem;
        }

        .help-link:hover {
            color: var(--text);
        }

        .help-link i {
            color: #10B981;
            font-size: 1rem;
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
        <section class="login-card" aria-label="Formulario de Inicio de Sesión">
            <button type="button" class="theme-toggle-btn" id="themeToggleBtn" aria-label="Alternar tema de color" title="Alternar tema Claro/Oscuro">
                <i class="fa-solid fa-circle-half-stroke"></i>
            </button>

            <img src="{{ asset('images/logo-emblem.png') }}" alt="Electrónica Digital MX" class="brand-img">

            <h2 class="login-card-title">Consola de Control</h2>
            <p class="login-card-subtitle">Ingresa tus credenciales autorizadas para gestionar el sistema.</p>

            @if($errors->any())
                <div class="alert-box error" role="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form id="loginForm" action="{{ route('login.post') }}" method="POST" autocomplete="on">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Correo Electrónico Institucional</label>
                    <div class="input-box">
                        <i class="fa-solid fa-envelope input-icon-prefix"></i>
                        <input type="email" id="email" name="email" class="form-control" placeholder="admin@electronicadigital.mx" value="{{ old('email') }}" required autofocus autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Contraseña de Acceso</label>
                    <div class="input-box">
                        <i class="fa-solid fa-key input-icon-prefix"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••••••" required autocomplete="current-password">
                        <button type="button" class="toggle-password-btn" id="togglePasswordBtn" aria-label="Mostrar u ocultar contraseña">
                            <i class="fa-solid fa-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-extra-row">
                    <label class="remember-checkbox-label">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Recordar sesión</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="forgot-link">¿Olvidaste tu contraseña?</a>
                </div>

                <button type="submit" class="btn-submit-login">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    <span>Ingresar al Sistema</span>
                </button>
            </form>

            <a href="https://wa.me/527227060068" target="_blank" rel="noopener noreferrer" class="help-link">
                <i class="fa-brands fa-whatsapp"></i><span>¿Necesitas ayuda? Escríbenos</span>
            </a>

            <a href="{{ route('home') }}" class="back-to-site-link">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Volver al Portal Público</span>
            </a>
        </section>
    </main>

    <script>
        // Tema claro/oscuro con persistencia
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

            // Visibilidad de contraseña
            const togglePwBtn = document.getElementById('togglePasswordBtn');
            const pwInput = document.getElementById('password');
            const pwIcon = document.getElementById('togglePasswordIcon');

            if (togglePwBtn && pwInput && pwIcon) {
                togglePwBtn.addEventListener('click', function () {
                    const isPassword = pwInput.type === 'password';
                    pwInput.type = isPassword ? 'text' : 'password';
                    pwIcon.className = isPassword ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
                });
            }
        })();

        // Estado de carga al enviar el formulario
        (function () {
            const form = document.getElementById('loginForm');
            if (!form) return;
            const submitBtn = form.querySelector('.btn-submit-login');
            form.addEventListener('submit', function () {
                if (form.classList.contains('is-submitting')) return;
                form.classList.add('is-submitting');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Enviando...</span>';
            });
        })();
    </script>
</body>
</html>
