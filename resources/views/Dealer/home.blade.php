<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WarrantyPlus — Smart Entrance Warranty</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <!-- Google Fonts: Inter + Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet" />
    <style>
        /* ============================================================
                   RESET & BASE
                   ============================================================ */
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0f1f3d;
            --primary-light: #1a3560;
            --primary-dark: #0a152b;
            --accent: #3b82f6;
            --accent-light: #60a5fa;
            --accent-glow: rgba(59, 130, 246, 0.25);
            --gold: #f59e0b;
            --gold-light: #fbbf24;
            --text-dark: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            --bg-white: #ffffff;
            --bg-soft: #f8fafc;
            --bg-gradient-start: #eff6ff;
            --bg-gradient-end: #e0e7ff;
            --shadow-sm: 0 4px 20px rgba(15, 23, 42, 0.06);
            --shadow-md: 0 12px 40px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 24px 64px rgba(15, 23, 42, 0.12);
            --shadow-xl: 0 32px 80px rgba(15, 23, 42, 0.16);
            --radius-sm: 12px;
            --radius-md: 20px;
            --radius-lg: 32px;
            --radius-xl: 48px;
            --transition: 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-white);
            color: var(--text-dark);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        img {
            max-width: 100%;
            display: block;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ============================================================
                   ANIMATIONS
                   ============================================================ */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.92);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes float {
            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-14px) rotate(1deg);
            }
        }

        @keyframes pulseGlow {
            0%,
            100% {
                box-shadow: 0 0 20px var(--accent-glow);
            }
            50% {
                box-shadow: 0 0 40px var(--accent-glow), 0 0 80px rgba(59, 130, 246, 0.1);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }
            100% {
                background-position: 200% 0;
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .animate-on-scroll.delay-1 {
            transition-delay: 0.1s;
        }
        .animate-on-scroll.delay-2 {
            transition-delay: 0.2s;
        }
        .animate-on-scroll.delay-3 {
            transition-delay: 0.3s;
        }
        .animate-on-scroll.delay-4 {
            transition-delay: 0.4s;
        }
        .animate-on-scroll.delay-5 {
            transition-delay: 0.5s;
        }

        /* ============================================================
                   BUTTONS
                   ============================================================ */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            padding: 16px 38px;
            border-radius: var(--radius-xl);
            border: none;
            cursor: pointer;
            transition: all var(--transition);
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.25);
            letter-spacing: 0.2px;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--accent), var(--primary-light));
            opacity: 0;
            transition: opacity var(--transition);
            border-radius: inherit;
        }

        .btn-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.30);
        }

        .btn-primary:hover::before {
            opacity: 1;
        }

        .btn-primary span,
        .btn-primary i {
            position: relative;
            z-index: 1;
        }

        .btn-primary i {
            font-size: 1.05rem;
            transition: transform var(--transition);
        }

        .btn-primary:hover i {
            transform: translateX(4px);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            color: var(--primary);
            font-weight: 600;
            font-size: 1rem;
            padding: 14px 34px;
            border-radius: var(--radius-xl);
            border: 2px solid var(--primary);
            cursor: pointer;
            transition: all var(--transition);
            letter-spacing: 0.2px;
        }

        .btn-secondary:hover {
            background: var(--primary);
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.15);
        }

        .btn-accent {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 12px 28px;
            border-radius: var(--radius-xl);
            border: none;
            cursor: pointer;
            transition: all var(--transition);
            box-shadow: 0 6px 24px rgba(59, 130, 246, 0.30);
            letter-spacing: 0.2px;
        }

        .btn-accent:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 36px rgba(59, 130, 246, 0.40);
        }

        .btn-outline-light {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #fff;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 10px 24px;
            border-radius: var(--radius-xl);
            border: 1px solid rgba(255, 255, 255, 0.25);
            cursor: pointer;
            transition: all var(--transition);
        }

        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }

        /* ============================================================
                   HEADER
                   ============================================================ */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            padding: 16px 0;
            transition: all var(--transition);
            background: transparent;
        }

        .header.scrolled {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 2px 32px rgba(15, 23, 42, 0.06);
            padding: 10px 0;
        }

        .header .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
            transition: transform var(--transition);
        }

        .logo:hover {
            transform: scale(1.02);
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.2rem;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.15);
            transition: transform var(--transition);
        }

        .logo:hover .logo-icon {
            transform: rotate(-4deg) scale(1.05);
        }

        .logo span {
            color: var(--accent);
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-menu a {
            font-weight: 500;
            font-size: 0.95rem;
            color: var(--text-body);
            transition: all var(--transition);
            position: relative;
            padding: 4px 0;
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2.5px;
            background: linear-gradient(90deg, var(--accent), var(--accent-light));
            border-radius: 4px;
            transition: width var(--transition);
        }

        .nav-menu a:hover {
            color: var(--primary);
        }

        .nav-menu a:hover::after {
            width: 100%;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-actions .btn-accent {
            padding: 10px 22px;
            font-size: 0.85rem;
        }

        .nav-actions .btn-secondary {
            padding: 10px 22px;
            font-size: 0.85rem;
            border-width: 1.5px;
        }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 6px;
            z-index: 1001;
        }

        .hamburger span {
            display: block;
            width: 28px;
            height: 2.5px;
            background: var(--primary);
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }

        /* ============================================================
                   BANNER / HERO
                   ============================================================ */
        .banner {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(160deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .banner::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -20%;
            width: 70%;
            height: 120%;
            background: radial-gradient(ellipse, rgba(59, 130, 246, 0.06) 0%, transparent 70%);
            pointer-events: none;
        }

        .banner::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 50%;
            height: 80%;
            background: radial-gradient(ellipse, rgba(245, 158, 11, 0.04) 0%, transparent 70%);
            pointer-events: none;
        }

        .banner .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
            position: relative;
            z-index: 1;
        }

        .banner-content {
            flex: 1 1 480px;
            animation: fadeInUp 0.8s ease forwards;
        }

        .banner-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(59, 130, 246, 0.10);
            color: var(--accent);
            font-weight: 600;
            font-size: 0.75rem;
            padding: 6px 18px;
            border-radius: var(--radius-xl);
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 20px;
            border: 1px solid rgba(59, 130, 246, 0.12);
            animation: fadeInDown 0.6s ease 0.2s both;
        }

        .banner-badge i {
            font-size: 0.7rem;
        }

        .banner-content h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 3.4rem;
            font-weight: 800;
            line-height: 1.1;
            color: var(--primary-dark);
            margin-bottom: 16px;
            letter-spacing: -1.2px;
            animation: fadeInUp 0.8s ease 0.15s both;
        }

        .banner-content h1 .highlight {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .banner-content h1 .gold {
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .banner-content p {
            font-size: 1.15rem;
            color: var(--text-body);
            max-width: 480px;
            line-height: 1.7;
            margin-bottom: 32px;
            animation: fadeInUp 0.8s ease 0.3s both;
        }

        .banner-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            animation: fadeInUp 0.8s ease 0.45s both;
        }

        .banner-actions .btn-primary {
            padding: 16px 40px;
            font-size: 1.05rem;
            animation: pulseGlow 3s ease-in-out infinite;
        }

        .banner-stats {
            display: flex;
            gap: 40px;
            margin-top: 40px;
            padding-top: 32px;
            border-top: 1px solid rgba(15, 23, 42, 0.06);
            animation: fadeInUp 0.8s ease 0.55s both;
        }

        .banner-stats .stat {
            display: flex;
            flex-direction: column;
        }

        .banner-stats .stat-number {
            font-family: 'Outfit', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: -0.5px;
        }

        .banner-stats .stat-number .plus {
            color: var(--accent);
            font-size: 1.4rem;
        }

        .banner-stats .stat-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .banner-visual {
            flex: 0 0 420px;
            animation: fadeInScale 0.9s ease 0.2s both;
        }

        .banner-visual .hero-illustration {
            width: 100%;
            aspect-ratio: 1 / 1;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.2));
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            border-radius: var(--radius-lg);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
            animation: float 6s ease-in-out infinite;
        }

        .banner-visual .hero-illustration .icon-big {
            font-size: 6rem;
            color: var(--primary);
            opacity: 0.9;
            filter: drop-shadow(0 8px 24px rgba(15, 23, 42, 0.12));
        }

        .banner-visual .hero-illustration .floating-badge {
            position: absolute;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 10px 18px;
            border-radius: var(--radius-sm);
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--primary);
            border: 1px solid rgba(255, 255, 255, 0.6);
            animation: float 4s ease-in-out infinite;
        }

        .banner-visual .hero-illustration .floating-badge:nth-child(2) {
            top: 12%;
            left: 8%;
            animation-delay: 0.5s;
        }

        .banner-visual .hero-illustration .floating-badge:nth-child(3) {
            bottom: 16%;
            right: 6%;
            animation-delay: 1s;
        }

        .banner-visual .hero-illustration .floating-badge:nth-child(4) {
            bottom: 30%;
            left: 6%;
            animation-delay: 1.5s;
        }

        .banner-visual .hero-illustration .floating-badge i {
            font-size: 1.1rem;
            color: var(--accent);
        }

        /* ============================================================
                   TRUSTED BY
                   ============================================================ */
        .trusted {
            padding: 48px 0 40px;
            background: var(--bg-white);
            border-bottom: 1px solid rgba(15, 23, 42, 0.04);
        }

        .trusted .container {
            text-align: center;
        }

        .trusted-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.8px;
            color: var(--text-muted);
            font-weight: 600;
            margin-bottom: 24px;
        }

        .trusted-logos {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 40px 64px;
        }

        .trusted-logos .logo-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: var(--text-muted);
            opacity: 0.55;
            font-size: 1.05rem;
            letter-spacing: 0.2px;
            transition: all var(--transition);
        }

        .trusted-logos .logo-item i {
            font-size: 1.6rem;
            color: var(--primary);
            opacity: 0.35;
            transition: all var(--transition);
        }

        .trusted-logos .logo-item:hover {
            opacity: 0.9;
            transform: translateY(-3px);
        }

        .trusted-logos .logo-item:hover i {
            opacity: 0.7;
        }

        /* ============================================================
                   HERO BLOCK — "Build the Future"
                   ============================================================ */
        .hero-block {
            padding: 80px 0 88px;
            background: var(--bg-white);
            position: relative;
        }

        .hero-block::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.12), transparent);
        }

        .hero-block .container {
            display: flex;
            align-items: center;
            gap: 64px;
        }

        .hero-content {
            flex: 1 1 460px;
        }

        .hero-content .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(59, 130, 246, 0.08);
            color: var(--accent);
            font-weight: 600;
            font-size: 0.75rem;
            padding: 5px 16px;
            border-radius: var(--radius-xl);
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 16px;
            border: 1px solid rgba(59, 130, 246, 0.08);
        }

        .hero-content h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 2.8rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--primary-dark);
            margin-bottom: 18px;
            letter-spacing: -0.8px;
        }

        .hero-content h2 .highlight {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-content p {
            font-size: 1.1rem;
            color: var(--text-body);
            max-width: 480px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }

        .hero-stats .stat {
            display: flex;
            flex-direction: column;
        }

        .hero-stats .stat-number {
            font-family: 'Outfit', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: -0.5px;
        }

        .hero-stats .stat-number .emoji {
            font-size: 1.4rem;
        }

        .hero-stats .stat-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .hero-actions .btn-primary {
            padding: 16px 42px;
            font-size: 1.05rem;
            animation: pulseGlow 3.5s ease-in-out infinite;
        }

        .hero-visual {
            flex: 1 1 400px;
        }

        .hero-visual .feature-card {
            background: var(--bg-white);
            border-radius: var(--radius-md);
            padding: 32px 30px;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(15, 23, 42, 0.04);
            transition: all var(--transition);
            position: relative;
            overflow: hidden;
        }

        .hero-visual .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
        }

        .hero-visual .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent), var(--accent-light), var(--gold));
            background-size: 200% 100%;
            animation: shimmer 4s linear infinite;
        }

        .hero-visual .feature-card .icon-row {
            display: flex;
            gap: 12px;
            margin-bottom: 18px;
        }

        .hero-visual .feature-card .icon-row span {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.12);
            transition: transform var(--transition);
        }

        .hero-visual .feature-card:hover .icon-row span {
            transform: scale(1.05) rotate(-2deg);
        }

        .hero-visual .feature-card h4 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .hero-visual .feature-card p {
            font-size: 0.95rem;
            color: var(--text-body);
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .hero-visual .feature-card .feature-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .hero-visual .feature-card .feature-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            color: var(--text-body);
            font-weight: 500;
        }

        .hero-visual .feature-card .feature-list li i {
            color: var(--accent);
            font-size: 0.9rem;
            width: 20px;
            text-align: center;
        }

        /* ============================================================
                   FOOTER
                   ============================================================ */
        .footer {
            background: var(--primary-dark);
            color: rgba(255, 255, 255, 0.7);
            padding: 56px 0 28px;
            position: relative;
            overflow: hidden;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.2), transparent);
        }

        .footer .container {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
        }

        .footer-brand .logo {
            color: #fff;
            margin-bottom: 14px;
        }

        .footer-brand .logo .logo-icon {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            box-shadow: 0 4px 16px rgba(59, 130, 246, 0.2);
        }

        .footer-brand .logo span {
            color: var(--accent-light);
        }

        .footer-brand p {
            font-size: 0.95rem;
            line-height: 1.7;
            max-width: 280px;
            color: rgba(255, 255, 255, 0.55);
        }

        .footer h4 {
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 18px;
            letter-spacing: 0.2px;
        }

        .footer ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer ul a {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
            transition: all var(--transition);
        }

        .footer ul a:hover {
            color: #fff;
            transform: translateX(4px);
        }

        .footer-bottom {
            grid-column: 1 / -1;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            padding-top: 24px;
            margin-top: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.35);
        }

        .footer-socials {
            display: flex;
            gap: 16px;
        }

        .footer-socials a {
            color: rgba(255, 255, 255, 0.3);
            font-size: 1.1rem;
            transition: all var(--transition);
        }

        .footer-socials a:hover {
            color: #fff;
            transform: translateY(-3px);
        }

        /* ============================================================
                   RESPONSIVE
                   ============================================================ */
        @media (max-width: 1024px) {
            .banner-content h1 {
                font-size: 2.8rem;
            }
            .banner-visual {
                flex: 0 0 340px;
            }
            .hero-block .container {
                gap: 40px;
            }
            .hero-content h2 {
                font-size: 2.4rem;
            }
        }

        @media (max-width: 920px) {
            .header .container {
                flex-wrap: wrap;
            }

            .nav-menu {
                display: none;
                flex-direction: column;
                width: 100%;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                padding: 20px 0 24px;
                gap: 16px;
                border-top: 1px solid rgba(15, 23, 42, 0.04);
                margin-top: 14px;
                border-radius: 0 0 var(--radius-sm) var(--radius-sm);
                box-shadow: var(--shadow-md);
            }

            .nav-menu.open {
                display: flex;
            }

            .nav-menu a {
                font-size: 1rem;
                padding: 6px 0;
                width: 100%;
                text-align: center;
            }

            .nav-menu a::after {
                display: none;
            }

            .nav-actions {
                flex-direction: column;
                width: 100%;
                gap: 10px;
            }

            .nav-actions .btn-accent,
            .nav-actions .btn-secondary {
                width: 100%;
                justify-content: center;
            }

            .hamburger {
                display: flex;
            }

            .banner .container {
                flex-direction: column;
                text-align: center;
            }

            .banner-content p {
                max-width: 100%;
                margin-left: auto;
                margin-right: auto;
            }

            .banner-actions {
                justify-content: center;
            }

            .banner-stats {
                justify-content: center;
            }

            .banner-visual {
                flex: 1 1 100%;
                max-width: 400px;
            }

            .banner-visual .hero-illustration {
                aspect-ratio: 1 / 1;
            }

            .banner-visual .hero-illustration .floating-badge {
                font-size: 0.75rem;
                padding: 6px 14px;
            }

            .banner-visual .hero-illustration .floating-badge:nth-child(2) {
                top: 6%;
                left: 4%;
            }
            .banner-visual .hero-illustration .floating-badge:nth-child(3) {
                bottom: 10%;
                right: 4%;
            }
            .banner-visual .hero-illustration .floating-badge:nth-child(4) {
                bottom: 22%;
                left: 4%;
            }

            .hero-block .container {
                flex-direction: column;
                text-align: center;
            }

            .hero-content p {
                max-width: 100%;
                margin-left: auto;
                margin-right: auto;
            }

            .hero-stats {
                justify-content: center;
            }

            .hero-actions {
                justify-content: center;
            }

            .hero-visual {
                max-width: 480px;
                width: 100%;
            }

            .footer .container {
                grid-template-columns: 1fr 1fr;
                gap: 32px;
            }

            .footer-brand p {
                max-width: 100%;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (max-width: 520px) {
            .banner-content h1 {
                font-size: 2.2rem;
            }

            .banner-stats {
                gap: 24px;
                flex-wrap: wrap;
            }

            .banner-stats .stat-number {
                font-size: 1.4rem;
            }

            .hero-content h2 {
                font-size: 2rem;
            }

            .hero-stats {
                gap: 24px;
            }

            .hero-stats .stat-number {
                font-size: 1.6rem;
            }

            .btn-primary {
                padding: 14px 28px;
                font-size: 0.9rem;
            }

            .btn-secondary {
                padding: 12px 24px;
                font-size: 0.9rem;
            }

            .trusted-logos {
                gap: 20px 32px;
            }

            .trusted-logos .logo-item {
                font-size: 0.85rem;
            }

            .footer .container {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .banner-visual .hero-illustration .floating-badge {
                display: none;
            }

            .banner-visual .hero-illustration .icon-big {
                font-size: 4rem;
            }
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-soft);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 8px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }
    </style>
</head>
<body>

    <!-- ============================================================
    HEADER
    ============================================================ -->
    <header class="header" id="header">
        <div class="container">
            <a href="{{ route('dealer.home') }}" class="logo">
                <span class="logo-icon"><i class="fas fa-shield-alt"></i></span>
                Warranty<span>Plus</span>
            </a>

            <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <ul class="nav-menu" id="navMenu">
                <li><a href="#">Solutions</a></li>
                <li><a href="#">Partners</a></li>
                <li><a href="#">Resources</a></li>
                <li><a href="#">About</a></li>
                <li class="nav-actions">
                    <a href="{{ route('dealer.login') }}" class="btn-secondary" style="border-color: var(--accent); color: var(--accent);">
                        <i class="fas fa-sign-in-alt"></i> Dealer Login
                    </a>
                    <a href="{{ route('dealer.register') }}" class="btn-accent">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                </li>
            </ul>
        </div>
    </header>

    <!-- ============================================================
    BANNER / HERO
    ============================================================ -->
    <section class="banner">
        <div class="container">
            <div class="banner-content">
                <div class="banner-badge">
                    <i class="fas fa-bolt"></i> Next-Gen Warranty
                </div>
                <h1>
                    Protect what matters<br />
                    with <span class="highlight">smart</span>
                    <span class="gold">warranty</span>
                </h1>
                <p>
                    End-to-end warranty management built for the modern era.
                    Real-time tracking, AI-powered claims, and complete peace
                    of mind for your smart entrance ecosystem.
                </p>
                <div class="banner-actions">
                    <a href="{{ route('dealer.register') }}" class="btn-primary">
                        <i class="fas fa-handshake"></i>
                        <span>Become a Dealer</span>
                    </a>
                    <a href="#" class="btn-secondary">
                        <i class="fas fa-arrow-right"></i> Learn More
                    </a>
                </div>
                <div class="banner-stats">
                    <div class="stat">
                        <span class="stat-number">12K<span class="plus">+</span></span>
                        <span class="stat-label">Active partners</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">98<span class="plus">%</span></span>
                        <span class="stat-label">Satisfaction rate</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">4.9<span class="plus">★</span></span>
                        <span class="stat-label">Average rating</span>
                    </div>
                </div>
            </div>

            <div class="banner-visual">
                <div class="hero-illustration">
                    <i class="fas fa-shield-halved icon-big"></i>
                    <div class="floating-badge">
                        <i class="fas fa-check-circle"></i> 24/7 Protection
                    </div>
                    <div class="floating-badge">
                        <i class="fas fa-bolt"></i> Instant Claims
                    </div>
                    <div class="floating-badge">
                        <i class="fas fa-robot"></i> AI Powered
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
    TRUSTED BY
    ============================================================ -->
    <section class="trusted animate-on-scroll">
        <div class="container">
            <p class="trusted-label">Trusted by industry leaders</p>
            <div class="trusted-logos">
                <span class="logo-item"><i class="fas fa-building"></i> TechCorp</span>
                <span class="logo-item"><i class="fas fa-industry"></i> Axiom</span>
                <span class="logo-item"><i class="fas fa-cogs"></i> Nexus</span>
                <span class="logo-item"><i class="fas fa-robot"></i> OmniTech</span>
                <span class="logo-item"><i class="fas fa-microchip"></i> CoreLogic</span>
                <span class="logo-item"><i class="fas fa-shield"></i> SecureOne</span>
            </div>
        </div>
    </section>

    <!-- ============================================================
    HERO BLOCK — "Build the Future"
    ============================================================ -->
    <section class="hero-block" id="our-story">
        <div class="container">
            <div class="hero-content animate-on-scroll">
                <div class="badge">
                    <i class="fas fa-rocket"></i> Partner Ecosystem
                </div>
                <h2>
                    Build the Future of <br />
                    <span class="highlight">Smart Entrances</span>
                </h2>
                <p>
                    Join our premium partner ecosystem and grow with a
                    world-class warranty infrastructure. Unlock new revenue
                    streams and deliver exceptional value to your customers.
                </p>
                <div class="hero-stats">
                    <div class="stat">
                        <span class="stat-number">12K<span class="emoji">+</span></span>
                        <span class="stat-label">Active partners</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">98<span class="emoji">%</span></span>
                        <span class="stat-label">Satisfaction rate</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">4.9<span class="emoji">★</span></span>
                        <span class="stat-label">Average rating</span>
                    </div>
                </div>
                <div class="hero-actions">
                    <a href="{{ route('dealer.register') }}" class="btn-primary">
                        <i class="fas fa-handshake"></i>
                        <span>Become a Dealer</span>
                    </a>
                </div>
            </div>

            <div class="hero-visual animate-on-scroll delay-2">
                <div class="feature-card">
                    <div class="icon-row">
                        <span><i class="fas fa-door-open"></i></span>
                        <span><i class="fas fa-key"></i></span>
                        <span><i class="fas fa-wifi"></i></span>
                    </div>
                    <h4>Smart Entrance Suite</h4>
                    <p>
                        Integrated warranty, access control &amp; monitoring
                        for modern buildings.
                    </p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Real-time claim tracking</li>
                        <li><i class="fas fa-check-circle"></i> AI-powered fraud detection</li>
                        <li><i class="fas fa-check-circle"></i> Seamless partner onboarding</li>
                        <li><i class="fas fa-check-circle"></i> Predictive maintenance alerts</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
    FOOTER
    ============================================================ -->
    <footer class="footer">
        <div class="container">
            <div class="footer-brand">
                <a href="{{ route('dealer.home') }}" class="logo">
                    <span class="logo-icon"><i class="fas fa-shield-alt"></i></span>
                    Warranty<span>Plus</span>
                </a>
                <p>
                    Intelligent warranty solutions for the smart entrance
                    ecosystem. Built for partners, trusted by industry leaders.
                </p>
            </div>

            <div>
                <h4>Product</h4>
                <ul>
                    <li><a href="#">Platform</a></li>
                    <li><a href="#">Integrations</a></li>
                    <li><a href="#">API</a></li>
                    <li><a href="#">Changelog</a></li>
                </ul>
            </div>

            <div>
                <h4>Company</h4>
                <ul>
                    <li><a href="#our-story">Our Story</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Press</a></li>
                </ul>
            </div>

            <div>
                <h4>Support</h4>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Documentation</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="footer-bottom">
                <span>&copy; 2026 WarrantyPlus. All rights reserved.</span>
                <div class="footer-socials">
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="GitHub"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ============================================================
    SCRIPTS
    ============================================================ -->
    <script>
        (function() {
            'use strict';

            // ---- Hamburger ----
            const hamburger = document.getElementById('hamburger');
            const navMenu = document.getElementById('navMenu');

            if (hamburger && navMenu) {
                hamburger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    this.classList.toggle('active');
                    navMenu.classList.toggle('open');
                });

                navMenu.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', function() {
                        hamburger.classList.remove('active');
                        navMenu.classList.remove('open');
                    });
                });

                document.addEventListener('click', function(e) {
                    if (!navMenu.contains(e.target) && !hamburger.contains(e.target)) {
                        hamburger.classList.remove('active');
                        navMenu.classList.remove('open');
                    }
                });
            }

            // ---- Header scroll effect ----
            const header = document.getElementById('header');
            let lastScroll = 0;

            window.addEventListener('scroll', function() {
                const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
                if (currentScroll > 20) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
                lastScroll = currentScroll;
            });

            // ---- Scroll-triggered animations ----
            const animateElements = document.querySelectorAll('.animate-on-scroll');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px'
            });

            animateElements.forEach(el => observer.observe(el));

            // ---- Also trigger on load for elements already visible ----
            window.addEventListener('load', function() {
                animateElements.forEach(el => {
                    const rect = el.getBoundingClientRect();
                    const winHeight = window.innerHeight || document.documentElement.clientHeight;
                    if (rect.top < winHeight - 80) {
                        el.classList.add('visible');
                    }
                });
            });

        })();
    </script>

</body>
</html>
