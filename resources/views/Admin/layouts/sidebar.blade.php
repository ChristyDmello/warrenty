@php
    $currentRoute = request()->route()?->getName();
@endphp

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="logo-icon">
            <img src="{{ asset('logo/paperlogo.png') }}" alt="Paper LAM">
        </div>
        <span class="brand-text">Paper LAM</span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ $currentRoute === 'admin.dashboard' ? 'active' : '' }}">
            <i class="fas fa-th-large"></i>
            <span>Dashboard</span>
        </a>
        <!-- <a href="{{ route('admin.employees') }}" class="{{ $currentRoute === 'admin.employees' ? 'active' : '' }}">
            <i class="fas fa-user-tie"></i>
            <span>Employee</span>
        </a> -->
        <a href="{{ route('admin.dealers') }}" class="{{ $currentRoute === 'admin.dealers' ? 'active' : '' }}">
            <i class="fas fa-store"></i>
            <span>Dealers</span>
        </a>
        <a href="{{ route('admin.warranties') }}" class="{{ $currentRoute === 'admin.warranties' ? 'active' : '' }}">
            <i class="fas fa-shield-alt"></i>
            <span>Warranty</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="{{ route('admin.profile') }}" class="user-card {{ $currentRoute === 'admin.profile' ? 'active' : '' }}">
            <img src="{{ $admin?->avatar_path ? Storage::url($admin->avatar_path) : 'https://i.pravatar.cc/80?img=12' }}" alt="User" />
            <div class="user-info">
                <div class="name">{{ $admin?->name ?? 'Administrator' }}</div>
                <div class="role">{{ $admin?->group_label ?? 'Admin Panel' }}</div>
            </div>
        </a>
    </div>
</aside>
