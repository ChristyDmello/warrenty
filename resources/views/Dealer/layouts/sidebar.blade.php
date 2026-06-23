@php
    $currentRoute = request()->route()?->getName();
    $avatarUrl = $dealer?->avatar_path ? Storage::url($dealer->avatar_path) : 'https://i.pravatar.cc/80?img=' . (($dealer?->id ?? 1) % 70 + 1);
@endphp

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="logo-icon">
            <i class="fas fa-shield-heart"></i>
        </div>
        <span class="brand-text">WarrantyHub</span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Dealer Portal</div>
        <a href="{{ route('dealer.dashboard') }}" class="{{ $currentRoute === 'dealer.dashboard' ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('dealer.warranties.create') }}" class="{{ $currentRoute === 'dealer.warranties.create' ? 'active' : '' }}">
            <i class="fas fa-file-circle-plus"></i>
            <span>Register Warranty</span>
        </a>
        <a href="{{ route('dealer.warranties.index') }}" class="{{ $currentRoute === 'dealer.warranties.index' ? 'active' : '' }}">
            <i class="fas fa-rectangle-list"></i>
            <span>Warranty List</span>
        </a>
        <a href="{{ route('dealer.profile') }}" class="{{ $currentRoute === 'dealer.profile' ? 'active' : '' }}">
            <i class="fas fa-id-card"></i>
            <span>Dealer Profile</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <img src="{{ $avatarUrl }}" alt="{{ $dealer?->name }}">
            <div class="user-info">
                <div class="name">{{ $dealer?->name ?? 'Dealer' }}</div>
                <div class="role">{{ $dealer?->business_name ?: ($dealer?->group_label ?? 'Dealer Portal') }}</div>
            </div>
        </div>
    </div>
</aside>
