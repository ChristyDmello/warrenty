<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dealer Portal' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('logo/paperlogo.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        *,:before,:after{margin:0;padding:0;box-sizing:border-box}
        :root{--bg:#fbf5f5;--surface:rgba(255,255,255,.82);--surface-solid:#fff;--border:rgba(148,163,184,.2);--text-primary:#1f2937;--text-secondary:#475569;--text-muted:#6b7280;--shadow:0 12px 40px rgba(31,41,55,.08);--shadow-hover:0 22px 58px rgba(239,68,68,.14);--radius:22px;--radius-sm:14px;--primary:#ef4444;--primary-light:#fda4af;--primary-dark:#b91c1c;--accent:#fee2e2;--success:#ef4444;--warning:#d97706;--danger:#dc2626;--sidebar-width:286px;--sidebar-collapsed:82px;--topbar-height:82px;--transition:.32s cubic-bezier(.22,1,.36,1);--font:'Manrope',sans-serif;--font-display:'Sora',sans-serif}
        [data-theme=dark]{--bg:#140f12;--surface:rgba(34,20,24,.82);--surface-solid:#221418;--border:rgba(71,85,105,.34);--text-primary:#f8fafc;--text-secondary:#e2e8f0;--text-muted:#cbd5e1;--shadow:0 12px 40px rgba(0,0,0,.45);--shadow-hover:0 22px 58px rgba(239,68,68,.18)}
        body{font-family:var(--font);background:radial-gradient(circle at top left,rgba(239,68,68,.14),transparent 26%),radial-gradient(circle at top right,rgba(255,255,255,.95),transparent 24%),var(--bg);color:var(--text-primary);display:flex;min-height:100vh;overflow-x:hidden}
        a{text-decoration:none}
        .sidebar{position:fixed;top:16px;left:16px;height:calc(100vh - 32px);width:var(--sidebar-width);background:var(--surface);backdrop-filter:blur(24px);border:1px solid var(--border);border-radius:var(--radius);display:flex;flex-direction:column;padding:0 14px 20px;z-index:1000;transition:width var(--transition),transform var(--transition);box-shadow:var(--shadow);overflow:hidden}
        .sidebar-brand{display:flex;align-items:center;gap:14px;padding:22px 8px;border-bottom:1px solid var(--border)}
        .logo-icon{width:46px;height:46px;border-radius:16px;background:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 12px 30px rgba(239,68,68,.16);border:1px solid rgba(239,68,68,.14);overflow:hidden}
        .logo-icon img{width:100%;height:100%;object-fit:contain;padding:6px}
        .brand-text{font:800 24px var(--font-display);letter-spacing:-.03em}
        .sidebar-nav{flex:1;overflow-y:auto;overflow-x:hidden;padding:20px 0 12px;display:flex;flex-direction:column;gap:4px}
        .sidebar-nav .nav-label{font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.16em;color:var(--text-muted);padding:10px 12px 4px}
        .sidebar-nav a{display:flex;align-items:center;gap:14px;padding:12px 14px;border-radius:16px;color:var(--text-secondary);font-size:14px;font-weight:700;transition:all var(--transition)}
        .sidebar-nav a i{width:20px;text-align:center}
        .sidebar-nav a:hover,.sidebar-nav a.active{background:linear-gradient(135deg,rgba(252,165,165,.24),rgba(255,255,255,.95));color:var(--text-primary)}
        .sidebar-footer{border-top:1px solid var(--border);padding-top:14px;overflow:hidden}
        .user-card{display:flex;align-items:center;gap:12px;padding:10px;border-radius:16px;background:var(--surface-solid);border:1px solid var(--border);width:100%;max-width:100%;overflow:hidden}
        .user-card.active,.user-card:hover{background:linear-gradient(135deg,rgba(252,165,165,.24),rgba(255,255,255,.95));color:var(--text-primary)}
        .user-card img,.avatar,.dealer-row img,.profile-avatar,.image-preview{object-fit:cover}
        .user-card img,.avatar{width:42px;height:42px;border-radius:50%}
        .user-info{min-width:0;overflow:hidden}
        .user-info .name,.user-info .role{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .user-info .name{font-size:14px;font-weight:800}.user-info .role{font-size:12px;color:var(--text-muted)}
        .sidebar.collapsed{width:var(--sidebar-collapsed)}.sidebar.collapsed .brand-text,.sidebar.collapsed .nav-label,.sidebar.collapsed .user-info,.sidebar.collapsed a span{display:none}.sidebar.collapsed .sidebar-brand,.sidebar.collapsed .sidebar-nav a,.sidebar.collapsed .user-card{justify-content:center}
        .main-content{margin-left:calc(var(--sidebar-width) + 16px);flex:1;display:flex;flex-direction:column;min-height:100vh;padding:16px 24px 24px;transition:margin-left var(--transition)}
        .sidebar.collapsed~.main-content{margin-left:calc(var(--sidebar-collapsed) + 16px)}
        .topbar{height:var(--topbar-height);background:var(--surface);backdrop-filter:blur(24px);border:1px solid var(--border);border-radius:var(--radius);padding:0 26px;display:flex;align-items:center;justify-content:space-between;gap:18px;box-shadow:var(--shadow);margin-bottom:24px}
        .topbar-left,.topbar-right{display:flex;align-items:center;gap:14px}.page-title{font-size:20px;font-weight:800}.page-title span{color:var(--text-muted);font-weight:600}
        .toggle-btn,.icon-btn,.logout-btn,.primary-action,.secondary-action,.action-btn,.tab-btn{border:none;cursor:pointer;font:inherit}
        .toggle-btn,.icon-btn{background:transparent;color:var(--text-secondary);width:42px;height:42px;border-radius:50%}
        .filter-select,.form-card input,.form-card select,.form-card textarea,.image-upload-card input{border:none;outline:none;background:transparent;font:inherit;color:var(--text-primary);width:100%}
        .logout-btn,.primary-action{background:linear-gradient(135deg,#fca5a5,var(--primary-dark));color:#fff;padding:13px 18px;border-radius:14px;font-weight:800;box-shadow:0 14px 28px rgba(239,68,68,.22)}
        .logout-btn{width:44px;height:44px;padding:0;display:inline-flex;align-items:center;justify-content:center;border-radius:50%}
        .secondary-action{background:var(--surface-solid);color:var(--text-secondary);padding:13px 18px;border-radius:14px;font-weight:800;border:1px solid var(--border)}
        .dashboard-content{display:flex;flex-direction:column;gap:24px}
        .hero-card,.stat-card,.chart-card,.table-card,.activity-card,.flash-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
        .flash-card{padding:16px 20px;background:rgba(220,252,231,.9);color:#166534;border-color:rgba(134,239,172,.8)}
        .hero-card,.chart-card,.table-card,.activity-card{padding:24px}
        .hero-card{display:flex;justify-content:space-between;gap:20px;align-items:flex-start}
        .eyebrow{font-size:12px;letter-spacing:.18em;text-transform:uppercase;color:var(--primary);font-weight:800;margin-bottom:10px}
        .hero-card h1{font:800 34px/1.08 var(--font-display);margin-bottom:10px}.hero-card p{color:var(--text-secondary);max-width:760px;line-height:1.7}
        .hero-meta,.stats-grid,.quick-actions,.profile-form-grid,.password-panel,.image-grid,.list-shell,.warranty-form-grid{display:grid;gap:18px}
        .hero-meta{min-width:260px}.hero-chip,.mini-card,.form-card,.image-preview-card,.image-upload-card,.detail-card,.action-tile{background:var(--surface-solid);border:1px solid var(--border);border-radius:18px}
        .hero-chip{display:flex;justify-content:space-between;padding:14px 16px}.hero-chip span,.mini-card span,.hint-text,.field-error,.meta-soft{color:var(--text-muted)}
        .stats-grid{grid-template-columns:repeat(auto-fit,minmax(220px,1fr))}
        .stat-card{padding:22px 24px;display:flex;justify-content:space-between;align-items:center}
        .stat-card .number{font-size:30px;font-weight:800;margin-top:6px}
        .stat-icon{width:56px;height:56px;border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:22px;background:rgba(239,68,68,.12);color:var(--primary)}
        .stat-icon.warning{background:rgba(245,158,11,.14);color:var(--warning)}.stat-icon.danger{background:rgba(220,38,38,.12);color:var(--danger)}
        .quick-actions{grid-template-columns:repeat(auto-fit,minmax(180px,1fr))}
        .action-tile{padding:20px;display:flex;flex-direction:column;gap:12px;color:var(--text-primary);transition:transform var(--transition),box-shadow var(--transition)}
        .action-tile:hover{transform:translateY(-4px);box-shadow:var(--shadow-hover)}
        .action-tile i{width:48px;height:48px;border-radius:16px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,rgba(252,165,165,.24),rgba(255,255,255,.96));color:var(--primary)}
        .card-header,.profile-header,.dealer-toolbar{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
        .table-wrap{overflow:auto}
        table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:14px 0;border-bottom:1px solid var(--border)}th{font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:var(--text-muted)}td{font-size:14px;color:var(--text-secondary)}
        .dealer-row{display:flex;align-items:center;gap:12px}.dealer-row img{width:42px;height:42px;border-radius:14px}
        .status-pill{display:inline-flex;align-items:center;gap:8px;padding:6px 12px;border-radius:999px;font-size:12px;font-weight:800}.status-pill.active,.status-pill.approved{background:rgba(220,252,231,.92);color:#166534}.status-pill.expired,.status-pill.rejected{background:rgba(220,38,38,.12);color:#991b1b}.status-pill.pending{background:rgba(245,158,11,.15);color:#92400e}
        .profile-avatar,.image-preview{width:92px;height:92px;border-radius:24px;border:3px solid rgba(239,68,68,.16)}
        .profile-user{display:flex;align-items:center;gap:16px}.profile-user h3{font-size:24px;margin-bottom:6px}.profile-user p{color:var(--text-muted)}
        .profile-tabs{display:flex;gap:12px;flex-wrap:wrap}.tab-btn{padding:12px 18px;border-radius:999px;background:var(--surface-solid);color:var(--text-secondary);border:1px solid var(--border);font-weight:800}
        .tab-btn.active,.tab-btn:hover{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border-color:transparent}
        .profile-form-grid,.password-panel,.warranty-form-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
        .form-card{padding:18px}.form-card label,.image-upload-card label{display:block;font-size:13px;font-weight:800;color:var(--text-secondary);margin-bottom:10px}
        .form-card input,.form-card select,.form-card textarea,.image-upload-card input,.filter-select{background:#fff;border:1px solid var(--border);border-radius:14px;padding:13px 14px}
        .form-card textarea{min-height:120px;resize:vertical}
        .image-grid,.list-shell{grid-template-columns:300px 1fr}
        .image-preview-card,.image-upload-card,.detail-card{padding:18px}
        .full-span{grid-column:1/-1}.form-actions{display:flex;justify-content:flex-end;gap:12px}
        .field-error{display:block;font-size:12px;margin-top:8px;color:#b91c1c}.hint-text{font-size:13px;line-height:1.6}
        .filters{display:flex;gap:12px;flex-wrap:wrap}.filter-select{min-width:160px}
        .count-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px}.mini-card{padding:18px}.mini-card strong{display:block;font-size:26px;margin-top:8px}
        .list-shell{align-items:start}.warranty-panel{display:flex;flex-direction:column;gap:18px}
        .panel-top{display:flex;justify-content:space-between;gap:12px;align-items:flex-start;flex-wrap:wrap}
        .panel-actions{display:flex;gap:10px;flex-wrap:wrap}
        .detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
        .detail-card strong{display:block;margin-bottom:8px;color:var(--text-primary)}
        .empty-note{padding:26px;text-align:center;color:var(--text-muted)}
        .toast-stack{position:fixed;top:28px;right:28px;display:grid;gap:12px;z-index:2500;pointer-events:none}
        .toast{min-width:300px;max-width:420px;display:flex;align-items:flex-start;gap:12px;padding:16px 18px;border-radius:18px;border:1px solid rgba(148,163,184,.16);background:rgba(255,255,255,.96);box-shadow:0 18px 40px rgba(15,23,42,.14);backdrop-filter:blur(14px);transform:translateY(-10px);opacity:0;animation:toastIn .28s ease forwards}
        .toast.success{border-color:rgba(134,239,172,.7);background:rgba(240,253,244,.98);color:#166534}
        .toast.error{border-color:rgba(252,165,165,.7);background:rgba(254,242,242,.98);color:#991b1b}
        .toast-icon{width:36px;height:36px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:rgba(255,255,255,.8)}
        .toast-body{display:grid;gap:4px}
        .toast-title{font-size:13px;font-weight:800;letter-spacing:.04em;text-transform:uppercase}
        .toast-message{font-size:14px;line-height:1.5}
        .toast-hide{animation:toastOut .28s ease forwards}
        .sidebar-overlay{position:fixed;inset:0;background:rgba(15,23,42,.45);opacity:0;pointer-events:none;transition:opacity .25s ease;z-index:999}.sidebar-overlay.active{opacity:1;pointer-events:auto}
        @keyframes toastIn{to{opacity:1;transform:translateY(0)}}
        @keyframes toastOut{to{opacity:0;transform:translateY(-8px)}}
        @media (max-width:1200px){.list-shell,.image-grid{grid-template-columns:1fr}.hero-card{flex-direction:column}.hero-meta{width:100%}}
        @media (max-width:992px){.sidebar{transform:translateX(calc(-100% - 18px));width:var(--sidebar-width)}.sidebar.open{transform:translateX(0)}.main-content,.sidebar.collapsed~.main-content{margin-left:0;padding:16px}.topbar{padding:16px 18px;height:auto;flex-direction:column;align-items:stretch}}
        @media (max-width:768px){.profile-form-grid,.password-panel,.warranty-form-grid,.detail-grid{grid-template-columns:1fr}.toast-stack{left:16px;right:16px;top:16px}.toast{min-width:0;max-width:none;width:100%}}
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    @if (session('message') || session('error'))
        <div class="toast-stack" id="toastStack">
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
    @include('Dealer.layouts.sidebar', ['dealer' => $dealer ?? auth()->user()])
    <main class="main-content">
        @include('Dealer.layouts.topbar', ['pageTitle' => $pageTitle ?? null, 'pageSubtitle' => $pageSubtitle ?? null])
        {{ $slot }}
    </main>
    @livewireScripts
    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggleBtn = document.getElementById('sidebarToggle');
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const html = document.documentElement;
            const currentTheme = localStorage.getItem('dealer-theme') || 'light';
            html.setAttribute('data-theme', currentTheme);
            if (themeIcon) themeIcon.className = currentTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            if (themeToggle) themeToggle.addEventListener('click', function () {
                const next = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
                html.setAttribute('data-theme', next);
                localStorage.setItem('dealer-theme', next);
                if (themeIcon) themeIcon.className = next === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            });
            if (toggleBtn) toggleBtn.addEventListener('click', function () {
                if (window.innerWidth <= 992) {
                    sidebar.classList.toggle('open');
                    overlay.classList.toggle('active');
                } else {
                    sidebar.classList.toggle('collapsed');
                }
            });
            if (overlay) overlay.addEventListener('click', function () {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
            });
            document.querySelectorAll('[data-toast]').forEach(function (toast) {
                setTimeout(function () {
                    toast.classList.add('toast-hide');
                    setTimeout(function () {
                        toast.remove();
                    }, 280);
                }, 4200);
            });
        })();
    </script>
</body>
</html>
