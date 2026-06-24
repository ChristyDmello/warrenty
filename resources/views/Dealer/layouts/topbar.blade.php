@php
    $currentRoute = request()->route()?->getName();
    $titleMap = [
        'dealer.dashboard' => ['Dealer Dashboard', 'overview'],
        'dealer.warranties.create' => ['Register Warranty', 'new registration'],
        'dealer.warranties.index' => ['Warranty List', 'manage registrations'],
        'dealer.warranties.show' => ['Warranty Details', 'record view'],
        'dealer.profile' => ['Dealer Profile', 'account settings'],
    ];
    [$resolvedTitle, $resolvedSubtitle] = $titleMap[$currentRoute] ?? ['Dealer Portal', 'workspace'];
@endphp

<header class="topbar">
    <div class="topbar-left">
        <button class="toggle-btn" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-title">{{ $pageTitle ?? $resolvedTitle }} <span>/ {{ $pageSubtitle ?? $resolvedSubtitle }}</span></div>
    </div>

    <div class="topbar-right">
        <button class="icon-btn" id="themeToggle" aria-label="Toggle theme">
            <i class="fas fa-moon" id="themeIcon"></i>
        </button>
        <form method="POST" action="{{ route('dealer.logout') }}">
            @csrf
            <button type="submit" class="logout-btn" aria-label="Logout">
                <i class="fas fa-right-from-bracket"></i>
            </button>
        </form>
    </div>
</header>
