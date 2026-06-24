@php
    $currentRoute = request()->route()?->getName();
    $titleMap = [
        'admin.dashboard' => ['Dashboard', 'overview'],
        'admin.dealers' => ['Dealers', 'approval and management'],
        'admin.employees' => ['Employees', 'permissions and management'],
        'admin.warranties' => ['Warranties', 'approval and review'],
        'admin.notifications' => ['Notifications', 'pending approvals'],
        'admin.profile' => ['Profile', 'account settings'],
    ];
    [$resolvedTitle, $resolvedSubtitle] = $titleMap[$currentRoute] ?? ['Admin Panel', 'workspace'];
    $notificationCount = \App\Models\User::query()
        ->where('group_id', 3)
        ->where(function ($query): void {
            $query->where('activation', 'pending')
                ->orWhere(function ($fallbackQuery): void {
                    $fallbackQuery->where(function ($emptyQuery): void {
                        $emptyQuery->whereNull('activation')
                            ->orWhere('activation', '');
                    })->where(function ($inactiveQuery): void {
                        $inactiveQuery->whereNull('is_active')
                            ->orWhere('is_active', 0);
                    });
                });
        })->count() + \App\Models\WarrantyRegistration::query()->where('status', 'pending')->count();
@endphp

<header class="topbar">
    <div class="topbar-left">
        <button class="toggle-btn" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-title">{{ $pageTitle ?? $resolvedTitle }} <span>/ {{ $pageSubtitle ?? $resolvedSubtitle }}</span></div>
    </div>

    <div class="topbar-right">
        <button class="icon-btn theme-toggle" id="themeToggle" aria-label="Toggle theme">
            <i class="fas fa-moon" id="themeIcon"></i>
        </button>
        <a href="{{ route('admin.notifications') }}" class="icon-btn" aria-label="Notifications" style="text-decoration:none;">
            <i class="fas fa-bell"></i>
            @if ($notificationCount > 0)
                <span class="dot"></span>
            @endif
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="logout-btn" aria-label="Logout">
                <i class="fas fa-right-from-bracket"></i>
            </button>
        </form>
    </div>
</header>
