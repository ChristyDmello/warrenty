<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Employee Portal' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        *,:before,:after{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:#f8fafc;color:#0f172a;display:flex;min-height:100vh}
        .sidebar{position:fixed;top:16px;left:16px;height:calc(100vh - 32px);width:270px;background:#fff;border:1px solid rgba(148,163,184,.18);border-radius:22px;box-shadow:0 10px 35px rgba(15,23,42,.08);padding:0 14px 18px;display:flex;flex-direction:column}
        .sidebar-brand{display:flex;align-items:center;gap:12px;padding:22px 8px;border-bottom:1px solid rgba(148,163,184,.18)}
        .logo-icon{width:42px;height:42px;border-radius:14px;background:linear-gradient(135deg,#0f766e,#14b8a6);display:flex;align-items:center;justify-content:center;color:#fff}
        .sidebar-nav{flex:1;padding:18px 0;display:flex;flex-direction:column;gap:6px}
        .sidebar-nav a{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:14px;color:#475569;text-decoration:none;font-weight:700}
        .sidebar-nav a.active,.sidebar-nav a:hover{background:#ecfeff;color:#115e59}
        .user-card{display:flex;align-items:center;gap:12px;padding:10px;border-top:1px solid rgba(148,163,184,.18)}
        .user-card img,.avatar{width:42px;height:42px;border-radius:50%;object-fit:cover}
        .main-content{margin-left:302px;flex:1;padding:16px 24px 24px}
        .topbar{height:80px;background:#fff;border:1px solid rgba(148,163,184,.18);border-radius:22px;padding:0 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 10px 35px rgba(15,23,42,.06);margin-bottom:24px}
        .page-title{font-size:20px;font-weight:800}.page-title span{color:#64748b;font-weight:500}
        .logout-btn{border:none;background:linear-gradient(135deg,#0f766e,#115e59);color:#fff;padding:12px 18px;border-radius:14px;font-weight:800;cursor:pointer}
        .dashboard-content{display:flex;flex-direction:column;gap:24px}
        .hero-card,.table-card,.flash-card{background:#fff;border:1px solid rgba(148,163,184,.18);border-radius:22px;box-shadow:0 10px 35px rgba(15,23,42,.06)}
        .hero-card,.table-card{padding:24px}.flash-card{padding:16px 20px;background:#dcfce7;color:#166534}
        .toast-stack{position:fixed;top:28px;right:28px;display:grid;gap:12px;z-index:2500;pointer-events:none}
        .toast{min-width:300px;max-width:420px;display:flex;align-items:flex-start;gap:12px;padding:16px 18px;border-radius:18px;border:1px solid rgba(148,163,184,.16);background:rgba(255,255,255,.96);box-shadow:0 18px 40px rgba(15,23,42,.14);backdrop-filter:blur(14px);transform:translateY(-10px);opacity:0;animation:toastIn .28s ease forwards}
        .toast.success{border-color:rgba(134,239,172,.7);background:rgba(240,253,244,.98);color:#166534}
        .toast.error{border-color:rgba(252,165,165,.7);background:rgba(254,242,242,.98);color:#991b1b}
        .toast-icon{width:36px;height:36px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:rgba(255,255,255,.8)}
        .toast-body{display:grid;gap:4px}
        .toast-title{font-size:13px;font-weight:800;letter-spacing:.04em;text-transform:uppercase}
        .toast-message{font-size:14px;line-height:1.5}
        .toast-hide{animation:toastOut .28s ease forwards}
        @keyframes toastIn{to{opacity:1;transform:translateY(0)}}
        @keyframes toastOut{to{opacity:0;transform:translateY(-8px)}}
        .hero-card h1{font-size:32px;margin:8px 0}.hero-card p,.helper{color:#64748b;line-height:1.7}
        .eyebrow{font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:#0f766e;font-weight:800}
        table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:14px 0;border-bottom:1px solid rgba(148,163,184,.18)}th{font-size:12px;color:#64748b;text-transform:uppercase}
        @media (max-width:992px){.sidebar{position:static;width:100%;height:auto;margin:16px}.main-content{margin-left:0;padding:16px}.topbar{height:auto;padding:16px;flex-direction:column;align-items:flex-start;gap:12px}body{display:block}.toast-stack{left:16px;right:16px;top:16px}.toast{min-width:0;max-width:none;width:100%}}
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
    @include('Employee.layouts.sidebar', ['employee' => $employee ?? auth()->user()])
    <main class="main-content">
        @include('Employee.layouts.topbar', ['pageTitle' => $pageTitle ?? 'Employee Dashboard', 'pageSubtitle' => $pageSubtitle ?? 'overview'])
        {{ $slot }}
    </main>
    @livewireScripts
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
