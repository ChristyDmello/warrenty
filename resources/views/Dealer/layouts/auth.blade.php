<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dealer Access') | WarrantyPlus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --primary: #0f1f3d;
            --primary-light: #1a3560;
            --accent: #3b82f6;
            --accent-light: #60a5fa;
            --gold: #f59e0b;
            --text-dark: #0f172a;
            --text-body: #475569;
            --bg-soft: #eef4ff;
            --panel: rgba(255, 255, 255, 0.88);
            --border: rgba(15, 31, 61, 0.10);
            --shadow: 0 24px 80px rgba(15, 23, 42, 0.14);
            --radius: 28px;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.18), transparent 30%),
                radial-gradient(circle at bottom right, rgba(245, 158, 11, 0.14), transparent 28%),
                linear-gradient(135deg, #eff6ff 0%, #ffffff 40%, #eef2ff 100%);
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
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--primary);
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
            box-shadow: 0 10px 30px rgba(15, 31, 61, 0.22);
        }

        .toplink {
            padding: 11px 18px;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.72);
            color: var(--primary);
            font-weight: 600;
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
            background: linear-gradient(145deg, rgba(15, 31, 61, 0.97), rgba(26, 53, 96, 0.93));
            color: #fff;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: auto auto -70px -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(96, 165, 250, 0.45), transparent 65%);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.12);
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

        .flash,
        .error-box {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 16px;
            font-size: 0.95rem;
        }

        .flash {
            background: rgba(34, 197, 94, 0.10);
            color: #166534;
            border: 1px solid rgba(34, 197, 94, 0.18);
        }

        .error-box {
            background: rgba(239, 68, 68, 0.10);
            color: #991b1b;
            border: 1px solid rgba(239, 68, 68, 0.18);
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
            border-color: rgba(59, 130, 246, 0.45);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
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
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 16px 36px rgba(15, 31, 61, 0.18);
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

        @media (max-width: 900px) {
            .card { grid-template-columns: 1fr; }
            .hero, .panel { padding: 34px 24px; }
        }

        @media (max-width: 640px) {
            .shell { width: min(100% - 20px, 1120px); }
            .topbar { flex-direction: column; align-items: flex-start; }
            .grid { grid-template-columns: 1fr; }
            .panel h2 { font-size: 1.7rem; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <div class="topbar">
            <a href="{{ route('dealer.home') }}" class="brand">
                <span class="brand-icon"><i class="fas fa-shield-alt"></i></span>
                <span>WarrantyPlus</span>
            </a>
            <a href="{{ route('dealer.home') }}" class="toplink">Back to Home</a>
        </div>

        <div class="card">
            <div class="hero">
                <div class="hero-badge"><i class="fas fa-bolt"></i> Dealer Network</div>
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

                @if (session('message'))
                    <div class="flash">{{ session('message') }}</div>
                @endif

                @if (session('error'))
                    <div class="error-box">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
