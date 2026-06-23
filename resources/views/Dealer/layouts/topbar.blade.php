<header class="topbar">
    <div class="topbar-left">
        <button class="toggle-btn" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-title">{{ $pageTitle ?? 'Dealer Dashboard' }} <span>/ {{ $pageSubtitle ?? 'overview' }}</span></div>
    </div>

    <div class="topbar-right">
        <div class="search-box">
            <i class="fas fa-magnifying-glass"></i>
            <input type="text" value="{{ request('search', '') }}" placeholder="Quick search..." aria-label="Quick search" readonly />
        </div>
        <button class="icon-btn" id="themeToggle" aria-label="Toggle theme">
            <i class="fas fa-moon" id="themeIcon"></i>
        </button>
        <form method="POST" action="{{ route('dealer.logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>
        <img src="{{ ($dealer ?? auth()->user())?->avatar_path ? Storage::url(($dealer ?? auth()->user())->avatar_path) : 'https://i.pravatar.cc/80?img=' . ((($dealer ?? auth()->id()) ?? 1) % 70 + 1) }}" alt="Avatar" class="avatar" />
    </div>
</header>
