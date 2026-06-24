<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dealer Access')</title>
    <link rel="icon" type="image/png" href="{{ asset('logo/paperlogo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --primary: #2f3640;
            --primary-light: #4b5563;
            --accent: #ef4444;
            --accent-light: #f87171;
            --gold: #f59e0b;
            --text-dark: #111827;
            --text-body: #4b5563;
            --bg-soft: #f7f7f8;
            --panel: rgba(255, 255, 255, 0.88);
            --border: rgba(55, 65, 81, 0.12);
            --shadow: 0 24px 80px rgba(17, 24, 39, 0.14);
            --radius: 28px;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            background:
                radial-gradient(circle at top left, rgba(239, 68, 68, 0.14), transparent 28%),
                radial-gradient(circle at bottom right, rgba(245, 158, 11, 0.10), transparent 24%),
                linear-gradient(135deg, #f9fafb 0%, #ffffff 42%, #f4f4f5 100%);
        }

        a { color: inherit; text-decoration: none; }

        .shell {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
            padding: 32px 0;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .brand {
            display: none;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: #fff;
            box-shadow: 0 10px 30px rgba(15, 31, 61, 0.12);
            overflow: hidden;
            border: 1px solid rgba(15, 31, 61, 0.10);
        }

        .brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 6px;
        }

        .card {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            overflow: hidden;
            border-radius: 36px;
            background: var(--panel);
            backdrop-filter: blur(18px);
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.7);
        }

        .hero {
            padding: 52px;
            background:
                radial-gradient(circle at bottom left, rgba(239, 68, 68, 0.16), transparent 20%),
                linear-gradient(145deg, rgba(31, 41, 55, 0.98), rgba(55, 65, 81, 0.96));
            color: #fff;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: auto auto -70px -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(239, 68, 68, 0.22), transparent 65%);
        }

        .hero-brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
        }

        .hero-brand-icon {
            width: 84px;
            height: 84px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.96);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.5);
            overflow: hidden;
        }

        .hero-brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 10px;
        }

        .hero-brand-copy {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .hero-brand-copy strong {
            font-family: 'Outfit', sans-serif;
            font-size: 1.55rem;
            letter-spacing: 0.02em;
        }

        .hero-brand-copy span {
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.92rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .hero h1 {
            margin: 20px 0 14px;
            font-family: 'Outfit', sans-serif;
            font-size: clamp(2.2rem, 4vw, 3.8rem);
            line-height: 1.05;
        }

        .hero p {
            margin: 0;
            max-width: 440px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 1rem;
            line-height: 1.75;
        }

        .hero-points {
            margin: 30px 0 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 14px;
        }

        .hero-points li {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.88);
        }

        .hero-points i {
            color: var(--gold);
        }

        .panel {
            padding: 44px;
            background: rgba(255, 255, 255, 0.92);
        }

        .panel h2 {
            margin: 0 0 10px;
            font-family: 'Outfit', sans-serif;
            font-size: 2rem;
            color: var(--primary);
        }

        .panel-copy {
            margin: 0 0 26px;
            color: var(--text-body);
            line-height: 1.7;
        }

        .toast-stack {
            position: fixed;
            top: 24px;
            right: 24px;
            display: grid;
            gap: 12px;
            z-index: 2500;
            pointer-events: none;
        }

        .toast {
            min-width: 300px;
            max-width: 420px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px 18px;
            border-radius: 18px;
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.14);
            backdrop-filter: blur(14px);
            transform: translateY(-10px);
            opacity: 0;
            animation: toastIn 0.28s ease forwards;
        }

        .toast.success {
            border-color: rgba(134, 239, 172, 0.7);
            background: rgba(240, 253, 244, 0.98);
            color: #166534;
        }

        .toast.error {
            border-color: rgba(252, 165, 165, 0.7);
            background: rgba(254, 242, 242, 0.98);
            color: #991b1b;
        }

        .toast-icon {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.8);
        }

        .toast-body {
            display: grid;
            gap: 4px;
        }

        .toast-title {
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .toast-message {
            font-size: 0.94rem;
            line-height: 1.5;
        }

        .toast-hide {
            animation: toastOut 0.28s ease forwards;
        }

        form { display: grid; gap: 18px; }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--primary);
        }

        .field input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: #fff;
            color: var(--text-dark);
            font-size: 0.96rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .field input:focus {
            border-color: rgba(239, 68, 68, 0.34);
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.10);
        }

        .field-error {
            margin-top: 8px;
            color: #b91c1c;
            font-size: 0.84rem;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-body);
            font-size: 0.94rem;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: var(--accent);
        }

        .submit-btn {
            width: 100%;
            padding: 15px 20px;
            border: 0;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--primary), #1f2937 32%, var(--accent));
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 16px 36px rgba(17, 24, 39, 0.18);
        }

        .switch-text {
            margin: 8px 0 0;
            color: var(--text-body);
            text-align: center;
        }

        .switch-text a {
            color: var(--accent);
            font-weight: 700;
        }

        .meta-note {
            margin-top: 12px;
            color: #64748b;
            font-size: 0.84rem;
            text-align: center;
        }

        @keyframes toastIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes toastOut {
            to {
                opacity: 0;
                transform: translateY(-8px);
            }
        }

        @media (max-width: 900px) {
            .card { grid-template-columns: 1fr; }
            .hero, .panel { padding: 34px 24px; }
            .hero-brand { margin-bottom: 18px; }
            .hero-brand-icon { width: 72px; height: 72px; }
        }

        @media (max-width: 640px) {
            .shell { width: min(100% - 20px, 1120px); }
            .topbar { flex-direction: column; align-items: flex-start; }
            .grid { grid-template-columns: 1fr; }
            .panel h2 { font-size: 1.7rem; }
            .toast-stack { left: 16px; right: 16px; top: 16px; }
            .toast { min-width: 0; max-width: none; width: 100%; }
        }
    </style>
</head>
<body>
    @if (session('message') || session('error'))
        <div class="toast-stack">
            @if (session('message'))
                <div class="toast success" data-toast>
                    <div class="toast-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="toast-body">
                        <div class="toast-title">Success</div>
                        <div class="toast-message">{{ session('message') }}</div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="toast error" data-toast>
                    <div class="toast-icon"><i class="fas fa-circle-exclamation"></i></div>
                    <div class="toast-body">
                        <div class="toast-title">Error</div>
                        <div class="toast-message">{{ session('error') }}</div>
                    </div>
                </div>
            @endif
        </div>
    @endif
    <div class="shell">
        <div class="topbar">
            <a href="{{ route('dealer.home') }}" class="brand">
                <span class="brand-icon"><img src="{{ asset('logo/paperlogo.png') }}" alt="Paperlam"></span>
            </a>
        </div>

        <div class="card">
            <div class="hero">
                <div class="hero-brand">
                    <div class="hero-brand-icon">
                        <img src="{{ asset('logo/paperlogo.png') }}" alt="Paperlam">
                    </div>
                    <div class="hero-brand-copy">
                        <strong>Paperlam</strong>
                        <span>Dealer Access</span>
                    </div>
                </div>
                <h1>@yield('hero_title')</h1>
                <p>@yield('hero_text')</p>

                <ul class="hero-points">
                    <li><i class="fas fa-check-circle"></i> Smart entrance warranty onboarding</li>
                    <li><i class="fas fa-check-circle"></i> Real-time dealer support workflow</li>
                    <li><i class="fas fa-check-circle"></i> Approval-based activation for new accounts</li>
                </ul>
            </div>

            <div class="panel">
                <h2>@yield('heading')</h2>
                <p class="panel-copy">@yield('copy')</p>

                @yield('content')
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('[data-toast]').forEach(function (toast) {
            setTimeout(function () {
                toast.classList.add('toast-hide');
                setTimeout(function () {
                    toast.remove();
                }, 280);
            }, 4200);
        });
    </script>
</body>
</html>
