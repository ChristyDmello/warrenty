<section class="dashboard-content">
    <div class="hero-card">
        <div>
            <div class="eyebrow">Admin Panel</div>
            <h1>Welcome, {{ $admin?->name ?? 'Administrator' }}</h1>
            <p>This dashboard now shows live dealer, employee, and warranty data from the system instead of placeholder metrics.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Username</span><strong>{{ $admin?->username ?? 'admin' }}</strong></div>
            <div class="hero-chip"><span>Email</span><strong>{{ $admin?->email ?? '-' }}</strong></div>
            <div class="hero-chip"><span>Status</span><strong>{{ ($admin?->is_active ?? false) ? 'Active' : 'Inactive' }}</strong></div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><div class="stat-info"><h4>Total Dealers</h4><div class="number">{{ $stats['dealers'] }}</div><span class="trend"><i class="fas fa-store"></i> {{ $stats['pendingDealers'] }} pending</span></div><div class="stat-icon"><i class="fas fa-store"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Total Employees</h4><div class="number">{{ $stats['employees'] }}</div><span class="trend"><i class="fas fa-user-check"></i> {{ $stats['activeEmployees'] }} active</span></div><div class="stat-icon green"><i class="fas fa-users"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Total Warranties</h4><div class="number">{{ $stats['warranties'] }}</div><span class="trend"><i class="fas fa-shield-check"></i> {{ $stats['approvedWarranties'] }} approved</span></div><div class="stat-icon orange"><i class="fas fa-file-shield"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Review Queue</h4><div class="number">{{ $stats['pendingDealers'] + $stats['pendingWarranties'] }}</div><span class="trend down"><i class="fas fa-clock"></i> {{ $stats['rejectedWarranties'] }} rejected warranties</span></div><div class="stat-icon pink"><i class="fas fa-list-check"></i></div></div>
    </div>

    <div class="bottom-grid">
        <div class="table-card">
            <div class="card-header"><h3>Recent Warranty Registrations</h3><a href="{{ route('admin.warranties') }}" class="view-all">View All <i class="fas fa-arrow-right"></i></a></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Warranty</th><th>Dealer</th><th>Customer</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($recentWarranties as $warranty)
                            <tr>
                                <td>{{ $warranty->warranty_id }}</td>
                                <td>{{ $warranty->dealer?->name ?: 'Unknown Dealer' }}</td>
                                <td>{{ $warranty->customer_name }}</td>
                                <td><span class="status-pill {{ $warranty->status === 'pending' ? 'pending' : ($warranty->status === 'rejected' ? 'inactive' : 'active') }}">{{ ucfirst($warranty->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-note">No warranty records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="activity-card">
            <div class="card-header"><h3>Recent Accounts</h3></div>
            @foreach ($recentDealers as $dealer)
                <div class="activity-item"><div class="avatar-sm"><i class="fas fa-store"></i></div><div class="activity-content"><p><strong>{{ $dealer->name }}</strong> dealer record created</p><span class="time">{{ optional($dealer->created_at)->format('d M Y h:i A') ?: '-' }}</span></div></div>
            @endforeach
            @foreach ($recentEmployees as $employee)
                <div class="activity-item"><div class="avatar-sm"><i class="fas fa-user"></i></div><div class="activity-content"><p><strong>{{ $employee->name }}</strong> employee record added</p><span class="time">{{ optional($employee->created_at)->format('d M Y h:i A') ?: '-' }}</span></div></div>
            @endforeach
        </div>
    </div>
</section>
