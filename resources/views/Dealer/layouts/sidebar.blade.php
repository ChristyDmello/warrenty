@php
    $currentRoute = request()->route()?->getName();
    $avatarUrl = $dealer?->avatar_path ? Storage::url($dealer->avatar_path) : 'https://i.pravatar.cc/80?img=' . (($dealer?->id ?? 1) % 70 + 1);
@endphp

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="logo-icon">
            <img src="{{ asset('logo/paperlogo.png') }}" alt="Paper LAM">
        </div>
        <span class="brand-text">Paper LAM</span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Dealer Portal</div>
        <a href="{{ route('dealer.dashboard') }}" class="{{ $currentRoute === 'dealer.dashboard' ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('dealer.warranties.index') }}" class="{{ $currentRoute === 'dealer.warranties.index' ? 'active' : '' }}">
            <i class="fas fa-rectangle-list"></i>
            <span>Warranty List</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="{{ route('dealer.profile') }}" class="user-card {{ $currentRoute === 'dealer.profile' ? 'active' : '' }}">
            <img src="{{ $avatarUrl }}" alt="{{ $dealer?->name }}">
            <div class="user-info">
                <div class="name">{{ $dealer?->name ?? 'Dealer' }}</div>
                <div class="role">{{ $dealer?->business_name ?: ($dealer?->group_label ?? 'Dealer Portal') }}</div>
            </div>
        </a>
    </div>
</aside>
