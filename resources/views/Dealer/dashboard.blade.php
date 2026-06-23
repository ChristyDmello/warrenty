<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealer Dashboard | WarrantyPlus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: #0f172a;
            background: linear-gradient(135deg, #eff6ff 0%, #ffffff 40%, #eef2ff 100%);
        }
        .wrap {
            max-width: 980px;
            margin: 0 auto;
            padding: 48px 20px;
        }
        .card {
            padding: 36px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 24px 70px rgba(15, 23, 42, 0.12);
        }
        h1 {
            margin: 0 0 10px;
            font-family: 'Outfit', sans-serif;
            font-size: 2.6rem;
            color: #0f1f3d;
        }
        p { color: #475569; line-height: 1.7; }
        .meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin: 28px 0;
        }
        .meta-box {
            padding: 18px;
            border-radius: 18px;
            background: #f8fbff;
            border: 1px solid rgba(15, 31, 61, 0.08);
        }
        .meta-box strong {
            display: block;
            margin-bottom: 6px;
            color: #0f1f3d;
        }
        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn {
            padding: 13px 18px;
            border-radius: 999px;
            border: 0;
            cursor: pointer;
            font-weight: 700;
        }
        .btn-primary {
            background: linear-gradient(135deg, #0f1f3d, #3b82f6);
            color: #fff;
        }
        .btn-light {
            background: #fff;
            color: #0f1f3d;
            border: 1px solid rgba(15, 31, 61, 0.12);
        }
        form { margin: 0; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <h1>Welcome, {{ $dealer->name }}</h1>
            <p>Your dealer account is active and logged in successfully. This page gives you a clean landing point after dealer login while keeping the new public homepage at `/`.</p>

            <div class="meta">
                <div class="meta-box">
                    <strong>Group</strong>
                    {{ $dealer->group_label }}
                </div>
                <div class="meta-box">
                    <strong>Username</strong>
                    {{ $dealer->username ?: '-' }}
                </div>
                <div class="meta-box">
                    <strong>Email</strong>
                    {{ $dealer->email ?: '-' }}
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('dealer.home') }}" class="btn btn-light">Go to Home</a>
                <form method="POST" action="{{ route('dealer.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Logout</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
