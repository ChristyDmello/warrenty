@php
    $currentRoute = request()->route()?->getName();
    $avatarUrl = $employee?->avatar_path ? Storage::url($employee->avatar_path) : 'https://i.pravatar.cc/80?img=' . ((($employee?->id ?? 1) % 70) + 1);
    $modules = $employee?->permittedModules() ?? collect();
@endphp

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="logo-icon"><i class="fas fa-user-shield"></i></div>
        <div>
            <div style="font-size:22px;font-weight:800;">Employee</div>
            <div style="font-size:12px;color:#64748b;">Permission Portal</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('employee.dashboard') }}" class="{{ $currentRoute === 'employee.dashboard' ? 'active' : '' }}">
            <i class="fas fa-house"></i>
            <span>Dashboard</span>
        </a>
        @foreach ($modules as $module)
            @if ($module->route_name)
                <a href="{{ route($module->route_name) }}" class="{{ $currentRoute === $module->route_name ? 'active' : '' }}">
                    <i class="{{ $module->icon ?: 'fas fa-circle' }}"></i>
                    <span>{{ $module->name }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    <div class="user-card">
        <img src="{{ $avatarUrl }}" alt="{{ $employee?->name }}">
        <div>
            <div style="font-weight:800;">{{ $employee?->name }}</div>
            <div style="font-size:12px;color:#64748b;">{{ $employee?->group_label }}</div>
        </div>
    </div>
</aside>
