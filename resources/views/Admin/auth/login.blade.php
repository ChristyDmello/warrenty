<div>
    <style>
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #f1f5f9;
            --surface: rgba(255, 255, 255, 0.72);
            --surface-solid: #ffffff;
            --border: rgba(107, 114, 128, 0.18);
            --text-primary: #1f2937;
            --text-secondary: #374151;
            --text-muted: #6b7280;
            --shadow: 0 8px 32px rgba(31, 41, 55, 0.08);
            --shadow-hover: 0 16px 48px rgba(239, 68, 68, 0.16);
            --glow: 0 0 0 1px rgba(239, 68, 68, 0.12);
            --radius: 20px;
            --radius-sm: 12px;
            --primary: #ef4444;
            --primary-light: #f87171;
            --primary-dark: #b91c1c;
            --accent-dark: #3f3f46;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --transition: 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            --font: 'Inter', sans-serif;
        }

        [data-theme="dark"] {
            --bg: #0b1120;
            --surface: rgba(30, 41, 59, 0.75);
            --surface-solid: #1e293b;
            --border: rgba(71, 85, 105, 0.35);
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.45);
            --shadow-hover: 0 16px 48px rgba(239, 68, 68, 0.18);
            --glow: 0 0 0 1px rgba(239, 68, 68, 0.22);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            transition: background var(--transition), color var(--transition);
            margin: 0;
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            animation: fadeUp 0.6s ease forwards;
        }

        .login-card {
            background: var(--surface);
            backdrop-filter: blur(24px) saturate(1.2);
            -webkit-backdrop-filter: blur(24px) saturate(1.2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 40px 36px 36px;
            box-shadow: var(--shadow);
            transition: background var(--transition), border var(--transition), box-shadow var(--transition);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent-dark), var(--primary));
            background-size: 200% 100%;
            animation: shimmer 4s ease-in-out infinite;
        }

        @keyframes shimmer {
            0%,
            100% {
                background-position: -200% 0;
            }
            50% {
                background-position: 200% 0;
            }
        }

        .login-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 28px;
            text-decoration: none;
        }

        .login-brand .logo-icon {
            /* width: 48px; */
            height: 48px;
            background: #fff;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 10px 24px rgba(31, 41, 55, 0.10);
            transition: var(--transition);
            border: 1px solid rgba(107, 114, 128, 0.16);
            overflow: hidden;
        }

        .login-brand .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 6px;
        }

        .login-brand .brand-text {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.6px;
            background: linear-gradient(135deg, var(--accent-dark), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-header h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.4px;
            margin-bottom: 6px;
        }

        .login-header p {
            font-size: 14px;
            color: var(--text-muted);
            font-weight: 400;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            letter-spacing: 0.3px;
        }

        .form-group .input-wrap {
            display: flex;
            align-items: center;
            background: var(--surface-solid);
            border-radius: var(--radius-sm);
            padding: 0 16px;
            transition: var(--transition);
            border: 1.5px solid var(--border);
            position: relative;
        }

        .form-group .input-wrap:focus-within {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.08);
        }

        .form-group .input-wrap i {
            color: var(--text-muted);
            font-size: 16px;
            margin-right: 12px;
            transition: var(--transition);
            flex-shrink: 0;
        }

        .form-group .input-wrap:focus-within i {
            color: var(--primary);
        }

        .form-group .input-wrap input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 14px;
            font-family: var(--font);
            color: var(--text-primary);
            padding: 14px 0;
            width: 100%;
            transition: var(--transition);
        }

        .form-group .input-wrap input::placeholder {
            color: var(--text-muted);
            font-weight: 400;
        }

        .form-group .input-wrap .toggle-password {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px 0 4px 8px;
            font-size: 16px;
            transition: var(--transition);
            flex-shrink: 0;
        }

        .form-group .input-wrap .toggle-password:hover {
            color: var(--primary);
        }

        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 2px;
        }

        .login-options .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text-secondary);
            cursor: pointer;
        }

        .login-options .remember input[type="checkbox"] {
            appearance: none;
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border: 2px solid var(--border);
            border-radius: 5px;
            background: var(--surface-solid);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            flex-shrink: 0;
        }

        .login-options .remember input[type="checkbox"]:checked {
            background: var(--primary);
            border-color: var(--primary);
        }

        .login-options .remember input[type="checkbox"]:checked::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 11px;
            color: #fff;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .login-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            padding: 16px;
            font-size: 16px;
            font-weight: 700;
            font-family: var(--font);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 16px rgba(239, 68, 68, 0.24);
            margin-top: 6px;
            position: relative;
            overflow: hidden;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(239, 68, 68, 0.30);
        }

        .login-btn:active {
            transform: translateY(0px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.22);
        }

        .theme-toggle-float {
            position: fixed;
            top: 24px;
            right: 24px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: var(--surface);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: var(--text-secondary);
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            box-shadow: var(--shadow);
            z-index: 100;
        }

        .theme-toggle-float:hover {
            background: var(--surface-solid);
            color: var(--primary);
            transform: scale(1.06);
            box-shadow: var(--shadow-hover);
        }

        .back-link {
            position: fixed;
            top: 24px;
            left: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 40px;
            background: var(--surface);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--border);
            transition: var(--transition);
            box-shadow: var(--shadow);
            z-index: 100;
        }

        .back-link:hover {
            color: var(--primary);
            background: var(--surface-solid);
            transform: translateX(-4px);
            box-shadow: var(--shadow-hover);
        }

        .field-error {
            font-size: 12px;
            color: var(--danger);
            margin-top: 2px;
        }

        .alert-box {
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .alert-box.error {
            background: rgba(239, 68, 68, 0.12);
            color: #b91c1c;
            border: 1px solid rgba(239, 68, 68, 0.18);
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 20px 24px;
                border-radius: var(--radius-sm);
            }

            .login-brand .brand-text {
                font-size: 22px;
            }

            .login-brand .logo-icon {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }

            .login-header h1 {
                font-size: 20px;
            }

            .login-header p {
                font-size: 13px;
            }

            .form-group .input-wrap input {
                font-size: 13px;
                padding: 12px 0;
            }

            .form-group .input-wrap {
                padding: 0 14px;
            }

            .login-options {
                flex-wrap: wrap;
                gap: 8px;
            }

            .theme-toggle-float {
                top: 16px;
                right: 16px;
                width: 38px;
                height: 38px;
                font-size: 17px;
            }

            .back-link {
                top: 16px;
                left: 16px;
                font-size: 12px;
                padding: 8px 14px;
            }

            .back-link span {
                display: none;
            }
        }

        @media (max-width: 380px) {
            .login-card {
                padding: 20px 14px 18px;
            }

            .login-header h1 {
                font-size: 18px;
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(28px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>

    <link rel="icon" type="image/png" href="{{ asset('logo/paperlogo.png') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />


    <div class="login-wrapper">
        <div class="login-card">
            <a href="#" class="login-brand">
                <div class="logo-icon">
                    <img src="{{ asset('logo/paperlogo.png') }}" alt="Paperlam">
                </div>
            </a>

            <div class="login-header">
                <h1>Administrator Portal</h1>
                <p>Secure administrative sign-in</p>
            </div>

            <form method="POST" action="{{ route('admin.login.submit') }}" wire:submit.prevent="login" class="login-form" autocomplete="off" novalidate>
                @csrf
                @if (session('error'))
                    <div class="alert-box error">{{ session('error') }}</div>
                @endif

                @if ($errors->has('loginValue'))
                    <div class="alert-box error">{{ $errors->first('loginValue') }}</div>
                @endif

                @if ($errors->has('password') && ! $errors->has('loginValue'))
                    <div class="alert-box error">{{ $errors->first('password') }}</div>
                @endif

                <div class="form-group">
                    <label for="login">Email Address or Username</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="text" id="login" name="login" wire:model="loginValue" value="{{ old('login') }}" placeholder="hello@nova.com" required />
                    </div>
                    @error('loginValue')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" wire:model="password" placeholder="........" required />
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Toggle password visibility">
                            <i class="fas fa-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="login-options">
                    <label class="remember">
                        <input type="checkbox" name="remember" value="1" wire:model="remember" @checked(old('remember', true)) />
                        Remember me
                    </label>
                </div>

                <button type="submit" class="login-btn" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="login">Sign In</span>
                    <span wire:loading wire:target="login">Signing in...</span>
                    <i class="fas fa-arrow-right" wire:loading.remove wire:target="login"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        (function() {
            const html = document.documentElement;
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');

            const currentTheme = localStorage.getItem('theme') || 'light';
            html.setAttribute('data-theme', currentTheme);
            updateThemeIcon(currentTheme);

            if (themeToggle) {
                themeToggle.addEventListener('click', function() {
                    const current = html.getAttribute('data-theme');
                    const next = current === 'light' ? 'dark' : 'light';
                    html.setAttribute('data-theme', next);
                    localStorage.setItem('theme', next);
                    updateThemeIcon(next);
                });
            }

            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    passwordIcon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
                });
            }

            function updateThemeIcon(theme) {
                if (themeIcon) {
                    themeIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
                }
            }
        })();
    </script>
</div>
