<header class="topbar">
    <div class="page-title">{{ $pageTitle ?? 'Employee Dashboard' }} <span>/ {{ $pageSubtitle ?? 'overview' }}</span></div>
    <div style="display:flex;align-items:center;gap:14px;">
        <button type="button" class="logout-btn" wire:click="logout" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="logout">Logout</span>
            <span wire:loading wire:target="logout">Logging out...</span>
        </button>
        <img src="{{ ($employee ?? auth()->user())?->avatar_path ? Storage::url(($employee ?? auth()->user())->avatar_path) : 'https://i.pravatar.cc/80?img=' . (((($employee ?? auth()->user())?->id ?? 1) % 70) + 1) }}" alt="Avatar" class="avatar">
    </div>
</header>
