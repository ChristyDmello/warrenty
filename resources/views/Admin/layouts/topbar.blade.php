<header class="topbar">
    <div class="topbar-left">
        <button class="toggle-btn" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-title">{{ $pageTitle ?? 'Dashboard' }} <span>/ {{ $pageSubtitle ?? 'overview' }}</span></div>
    </div>

    <div class="topbar-right">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search anything..." aria-label="Search" />
        </div>
        <button class="icon-btn theme-toggle" id="themeToggle" aria-label="Toggle theme">
            <i class="fas fa-moon" id="themeIcon"></i>
        </button>
        <button class="icon-btn" aria-label="Notifications">
            <i class="fas fa-bell"></i>
            <span class="dot"></span>
        </button>
        <button type="button" class="logout-btn" wire:click="logout" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="logout">Logout</span>
            <span wire:loading wire:target="logout">Logging out...</span>
        </button>
        <img src="{{ ($admin ?? auth()->user())?->avatar_path ? Storage::url(($admin ?? auth()->user())->avatar_path) : 'https://i.pravatar.cc/80?img=12' }}" alt="Avatar" class="avatar" />
    </div>
</header>
