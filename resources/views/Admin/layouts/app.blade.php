<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Nova - Admin Dashboard' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        *,:before,:after{margin:0;padding:0;box-sizing:border-box}
        :root{--bg:#f1f5f9;--surface:rgba(255,255,255,.72);--surface-solid:#fff;--border:rgba(148,163,184,.18);--text-primary:#0f172a;--text-secondary:#334155;--text-muted:#64748b;--shadow:0 8px 32px rgba(15,23,42,.06);--shadow-hover:0 16px 48px rgba(79,70,229,.15);--glow:0 0 0 1px rgba(79,70,229,.12);--radius:20px;--radius-sm:12px;--primary:#4f46e5;--primary-light:#818cf8;--primary-dark:#4338ca;--success:#10b981;--warning:#f59e0b;--danger:#ef4444;--sidebar-width:280px;--sidebar-collapsed:80px;--topbar-height:80px;--transition:.35s cubic-bezier(.34,1.56,.64,1);--font:'Inter',sans-serif}
        [data-theme=dark]{--bg:#0b1120;--surface:rgba(30,41,59,.75);--surface-solid:#1e293b;--border:rgba(71,85,105,.35);--text-primary:#f1f5f9;--text-secondary:#cbd5e1;--text-muted:#94a3b8;--shadow:0 8px 32px rgba(0,0,0,.45);--shadow-hover:0 16px 48px rgba(79,70,229,.25);--glow:0 0 0 1px rgba(79,70,229,.25)}
        body{font-family:var(--font);background:var(--bg);color:var(--text-primary);display:flex;min-height:100vh;overflow-x:hidden;transition:background var(--transition),color var(--transition)}
        ::-webkit-scrollbar{width:5px;height:5px}::-webkit-scrollbar-track{background:transparent}::-webkit-scrollbar-thumb{background:var(--primary-light);border-radius:20px}
        .sidebar{position:fixed;top:16px;left:16px;height:calc(100vh - 32px);width:var(--sidebar-width);background:var(--surface);backdrop-filter:blur(24px) saturate(1.2);border:1px solid var(--border);border-radius:var(--radius);display:flex;flex-direction:column;padding:0 14px 20px;z-index:1000;transition:width var(--transition),transform var(--transition);box-shadow:var(--shadow);overflow:hidden}
        .sidebar-brand{display:flex;align-items:center;gap:12px;padding:20px 8px 22px;border-bottom:1px solid var(--border)}
        .logo-icon{width:44px;height:44px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;color:#fff;font-size:22px;box-shadow:0 6px 16px rgba(79,70,229,.3)}
        .brand-text{font-size:22px;font-weight:800;letter-spacing:-.6px;white-space:nowrap;background:linear-gradient(135deg,var(--primary),var(--primary-light));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .sidebar-nav{flex:1;overflow-y:auto;padding:20px 0 12px;display:flex;flex-direction:column;gap:2px}
        .sidebar-nav .nav-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:var(--text-muted);padding:12px 12px 6px}
        .sidebar-section-gap{margin-top:16px}
        .sidebar-nav a{display:flex;align-items:center;gap:14px;padding:10px 14px;border-radius:var(--radius-sm);text-decoration:none;color:var(--text-secondary);font-size:14px;font-weight:500;transition:all var(--transition);white-space:nowrap;position:relative}
        .sidebar-nav a i{width:22px;font-size:18px;text-align:center;color:var(--text-muted)}
        .sidebar-nav a:hover,.sidebar-nav a.active{background:var(--surface-solid);color:var(--primary);box-shadow:var(--glow)}
        .sidebar-nav a:hover i,.sidebar-nav a.active i{color:var(--primary)}
        .sidebar-nav a.active:before{content:'';position:absolute;left:0;top:30%;height:40%;width:3px;background:var(--primary);border-radius:0 6px 6px 0}
        .badge{margin-left:auto;background:var(--danger);color:#fff;font-size:10px;font-weight:700;padding:2px 10px;border-radius:40px}.badge.success{background:var(--success)}.badge.warning{background:var(--warning);color:#0f172a}
        .sidebar-footer{border-top:1px solid var(--border);padding-top:14px}.user-card{display:flex;align-items:center;gap:12px;padding:8px;border-radius:var(--radius-sm)}.user-card img,.avatar,.user-cell img{border-radius:50%;object-fit:cover}.user-card img{width:40px;height:40px;border:2px solid var(--primary-light)}.user-info .name{font-size:14px;font-weight:600}.user-info .role{font-size:12px;color:var(--text-muted)}
        .sidebar.collapsed{width:var(--sidebar-collapsed)}.sidebar.collapsed .brand-text,.sidebar.collapsed .nav-label,.sidebar.collapsed .user-info,.sidebar.collapsed a .badge,.sidebar.collapsed a span:not(.badge){display:none}.sidebar.collapsed .sidebar-brand,.sidebar.collapsed .sidebar-nav a,.sidebar.collapsed .user-card{justify-content:center}.sidebar.collapsed .sidebar-nav a{padding:12px}
        .main-content{margin-left:calc(var(--sidebar-width) + 16px);flex:1;display:flex;flex-direction:column;min-height:100vh;padding:16px 24px 24px;transition:margin-left var(--transition)}.sidebar.collapsed~.main-content{margin-left:calc(var(--sidebar-collapsed) + 16px)}
        .topbar{height:var(--topbar-height);background:var(--surface);backdrop-filter:blur(24px) saturate(1.2);border:1px solid var(--border);border-radius:var(--radius);padding:0 28px;display:flex;align-items:center;justify-content:space-between;gap:16px;box-shadow:var(--shadow);margin-bottom:24px}
        .topbar-left,.topbar-right{display:flex;align-items:center;gap:12px}.topbar-left{gap:18px}.toggle-btn,.icon-btn{border:none;background:transparent;cursor:pointer;transition:var(--transition)}.toggle-btn{font-size:22px;color:var(--text-secondary);padding:6px 8px;border-radius:var(--radius-sm)}.toggle-btn:hover,.icon-btn:hover{background:var(--surface-solid);color:var(--primary)}
        .page-title{font-size:20px;font-weight:700;letter-spacing:-.4px}.page-title span{color:var(--text-muted);font-weight:400}
        .search-box{display:flex;align-items:center;background:var(--surface-solid);border-radius:40px;padding:6px 18px 6px 20px;gap:12px;border:1px solid transparent}.search-box:focus-within{border-color:var(--primary-light);box-shadow:0 0 0 4px rgba(79,70,229,.08)}.search-box input{border:none;background:transparent;outline:none;font-size:14px;padding:7px 0;min-width:180px;font-family:var(--font);color:var(--text-primary)}.search-box input::placeholder,.card-kicker,.bar-label,.bar-value,.activity-content .time{color:var(--text-muted)}
        .icon-btn{width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--text-secondary);font-size:18px;position:relative}.dot{position:absolute;top:8px;right:8px;width:8px;height:8px;background:var(--danger);border-radius:50%;border:2px solid var(--surface-solid)}
        .logout-btn{border:none;background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;font-weight:700;border-radius:999px;padding:11px 18px;cursor:pointer;box-shadow:0 12px 24px rgba(79,70,229,.2)}.logout-btn[disabled]{opacity:.7;cursor:wait}
        .avatar{width:42px;height:42px;border:2px solid var(--border)}.dashboard-content{display:flex;flex-direction:column;gap:24px}.stats-grid,.charts-row,.bottom-grid{display:grid;gap:20px}.stats-grid{grid-template-columns:repeat(auto-fit,minmax(210px,1fr))}.charts-row{grid-template-columns:2fr 1fr}.bottom-grid{grid-template-columns:1.6fr 1fr}
        .stat-card,.chart-card,.table-card,.activity-card,.hero-card,.flash-card{background:var(--surface);backdrop-filter:blur(12px);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}.flash-card{padding:16px 20px;color:#065f46;background:rgba(220,252,231,.75);border-color:rgba(134,239,172,.7)}.hero-card,.chart-card,.table-card,.activity-card{padding:24px}.hero-card{display:flex;align-items:center;justify-content:space-between;gap:20px}.eyebrow{font-size:12px;letter-spacing:.18em;text-transform:uppercase;color:var(--primary);font-weight:700;margin-bottom:10px}.hero-card h1{font-size:32px;line-height:1.1;margin-bottom:8px}.hero-card p{color:var(--text-secondary);max-width:720px}.hero-meta{display:grid;gap:12px;min-width:220px}.hero-chip{display:flex;justify-content:space-between;gap:12px;padding:14px 16px;border-radius:16px;background:var(--surface-solid);border:1px solid var(--border)}.hero-chip span{color:var(--text-muted);font-size:13px}.hero-chip strong{font-size:14px}
        .stat-card{padding:22px 24px;display:flex;align-items:center;justify-content:space-between;position:relative;overflow:hidden}.stat-card:after{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--primary),var(--primary-light));opacity:0;transition:var(--transition)}.stat-card:hover:after{opacity:1}.stat-card:hover,.chart-card:hover,.table-card:hover,.activity-card:hover,.hero-card:hover{transform:translateY(-6px);box-shadow:var(--shadow-hover);border-color:var(--primary-light)}
        .stat-info h4,.period{font-size:13px;font-weight:600;color:var(--text-muted)}.stat-info .number{font-size:30px;font-weight:800;letter-spacing:-.8px;line-height:1.1;margin-top:6px}.trend{font-size:12px;font-weight:600;margin-top:8px;display:inline-flex;align-items:center;gap:4px;padding:2px 12px 2px 8px;border-radius:40px;background:rgba(16,185,129,.1);color:var(--success)}.trend.down{background:rgba(239,68,68,.1);color:var(--danger)}
        .stat-icon{width:54px;height:54px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:24px;background:rgba(79,70,229,.08);color:var(--primary)}.stat-icon.green{background:rgba(16,185,129,.08);color:var(--success)}.stat-icon.orange{background:rgba(245,158,11,.08);color:var(--warning)}.stat-icon.pink{background:rgba(239,68,68,.08);color:var(--danger)}
        .card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;gap:12px}.card-header h3{font-size:16px;font-weight:700}.period{background:var(--surface-solid);padding:4px 14px;border-radius:40px;border:1px solid var(--border)}.chart-container{height:200px}.bar-chart{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;height:100%;padding-top:20px}.bar-item{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:10px;height:100%}.bar{width:100%;max-width:34px;border-radius:16px 16px 6px 6px;background:linear-gradient(180deg,var(--primary-light),var(--primary))}
        .donut-wrapper,.donut-legend,.activity-card{display:grid;gap:12px}.donut-wrapper{justify-items:center;gap:18px}.donut-wrap{position:relative;width:170px;height:170px}.donut-svg{width:170px;height:170px;transform:rotate(-90deg)}.donut-svg circle{fill:none;stroke-width:16}.donut-center-text{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800}.legend-item{display:flex;align-items:center;gap:10px;color:var(--text-secondary);font-size:14px}.legend-item .dot{position:static;width:10px;height:10px;border:none}
        .view-all{color:var(--primary);text-decoration:none;font-size:13px;font-weight:700}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:14px 0;border-bottom:1px solid var(--border)}th{font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:var(--text-muted)}td{color:var(--text-secondary);font-size:14px}.user-cell{display:flex;align-items:center;gap:12px}.user-cell img{width:38px;height:38px}.user-cell .name{color:var(--text-primary);font-weight:600}.status-pill{display:inline-flex;align-items:center;gap:8px;border-radius:999px;padding:6px 12px;font-size:12px;font-weight:700}.status-pill.active{color:#065f46;background:rgba(16,185,129,.1)}.status-pill.pending{color:#92400e;background:rgba(245,158,11,.14)}.status-pill.inactive{color:#991b1b;background:rgba(239,68,68,.1)}.dot-indicator{width:8px;height:8px;border-radius:50%;background:currentColor}
        .profile-shell{display:flex;flex-direction:column;gap:24px}.profile-header{display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap}.profile-user{display:flex;align-items:center;gap:16px}.profile-avatar,.image-preview{width:88px;height:88px;border-radius:24px;object-fit:cover;border:3px solid rgba(79,70,229,.16)}.profile-user h3{font-size:22px;margin-bottom:4px}.profile-user p{color:var(--text-muted)}.profile-tabs{display:flex;gap:12px;flex-wrap:wrap}.tab-btn{border:1px solid var(--border);background:var(--surface-solid);color:var(--text-secondary);padding:12px 18px;border-radius:999px;font-weight:700;cursor:pointer;transition:var(--transition)}.tab-btn.active,.tab-btn:hover{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border-color:transparent}
        .profile-form-grid,.password-panel{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.tab-panel.single-panel{display:block}.form-card,.image-preview-card,.image-upload-card{background:var(--surface-solid);border:1px solid var(--border);border-radius:18px;padding:18px}.form-card label,.image-upload-card label{display:block;font-size:13px;font-weight:700;color:var(--text-secondary);margin-bottom:10px}.form-card input,.form-card select,.image-upload-card input{width:100%;border:1px solid var(--border);border-radius:14px;background:#fff;padding:13px 14px;font:inherit;color:var(--text-primary);outline:none}.form-card input:focus,.form-card select:focus,.image-upload-card input:focus{border-color:var(--primary-light);box-shadow:0 0 0 4px rgba(79,70,229,.08)}
        .full-span{grid-column:1/-1}.form-actions{display:flex;justify-content:flex-end}.primary-action{border:none;background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;padding:13px 20px;border-radius:14px;font-weight:700;cursor:pointer;box-shadow:0 14px 26px rgba(79,70,229,.2)}.field-error{display:block;color:#b91c1c;font-size:12px;margin-top:8px}.helper-text{margin-top:10px;color:var(--text-muted);font-size:13px}.image-grid{display:grid;grid-template-columns:280px 1fr;gap:18px;align-items:start}.image-preview-card p{margin-top:12px;color:var(--text-muted);line-height:1.5}.image-upload-card{display:grid;gap:14px}
        .activity-item{display:flex;gap:12px;align-items:flex-start;padding:14px 0;border-bottom:1px solid var(--border)}.activity-item:last-child,tbody tr:last-child td{border-bottom:none}.avatar-sm{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(79,70,229,.1);color:var(--primary);flex-shrink:0}.activity-content p{color:var(--text-secondary);line-height:1.5}.activity-content strong{color:var(--text-primary)}
        .sidebar-overlay{position:fixed;inset:0;background:rgba(15,23,42,.4);opacity:0;pointer-events:none;transition:opacity .25s ease;z-index:999}.sidebar-overlay.active{opacity:1;pointer-events:auto}
        @media (max-width:1200px){.charts-row,.bottom-grid{grid-template-columns:1fr}}
        @media (max-width:992px){.sidebar{transform:translateX(calc(-100% - 18px));width:var(--sidebar-width)}.sidebar.open{transform:translateX(0)}.sidebar.collapsed{width:var(--sidebar-width)}.main-content,.sidebar.collapsed~.main-content{margin-left:0;padding:16px}.topbar{padding:0 18px}.search-box input{min-width:120px}}
        @media (max-width:768px){.topbar{height:auto;padding:16px;flex-direction:column;align-items:stretch}.topbar-right{flex-wrap:wrap;justify-content:space-between}.search-box{order:3;width:100%}.search-box input{min-width:0;width:100%}.hero-card{flex-direction:column;align-items:flex-start}.hero-card h1{font-size:28px}.profile-form-grid,.password-panel,.image-grid{grid-template-columns:1fr}}
        @media (max-width:576px){.stats-grid{grid-template-columns:1fr}.page-title{font-size:18px}.avatar{display:none}}
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    @include('Admin.layouts.sidebar', ['admin' => $admin ?? auth()->user()])
    <main class="main-content">
        @include('Admin.layouts.topbar', ['pageTitle' => $pageTitle ?? 'Dashboard', 'pageSubtitle' => $pageSubtitle ?? 'overview'])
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
            const currentTheme = localStorage.getItem('theme') || 'light';
            html.setAttribute('data-theme', currentTheme);
            if (themeIcon) themeIcon.className = currentTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            if (themeToggle) themeToggle.addEventListener('click', function () {
                const current = html.getAttribute('data-theme');
                const next = current === 'light' ? 'dark' : 'light';
                html.setAttribute('data-theme', next);
                localStorage.setItem('theme', next);
                if (themeIcon) themeIcon.className = next === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            });
            if (toggleBtn) toggleBtn.addEventListener('click', function () {
                if (window.innerWidth <= 992) {
                    sidebar.classList.toggle('open');
                    overlay.classList.toggle('active');
                    sidebar.classList.remove('collapsed');
                } else {
                    sidebar.classList.toggle('collapsed');
                    sidebar.classList.remove('open');
                    overlay.classList.remove('active');
                }
            });
            if (overlay) overlay.addEventListener('click', function () {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
            });
            const bars = document.querySelectorAll('.bar-chart .bar');
            const heights = [];
            bars.forEach(function (bar) {
                heights.push(bar.style.height);
                bar.style.height = '4px';
                bar.style.opacity = '0';
            });
            setTimeout(function () {
                bars.forEach(function (bar, index) {
                    setTimeout(function () {
                        bar.style.transition = 'height .7s cubic-bezier(.34,1.56,.64,1), opacity .5s ease';
                        bar.style.height = heights[index];
                        bar.style.opacity = '1';
                    }, index * 70);
                });
            }, 300);
        })();
    </script>
</body>
</html>
