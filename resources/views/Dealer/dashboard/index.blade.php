<section class="dashboard-content">
    @if (session('message'))
        <div class="flash-card">{{ session('message') }}</div>
    @endif

    <div class="hero-card">
        <div>
            <div class="eyebrow">Dealer Dashboard</div>
            <h1>Welcome back, {{ $dealer->name }}</h1>
            <p>Track registration activity, spot expiring warranties early, and jump straight into the actions your team handles most often.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Business</span><strong>{{ $dealer->business_name ?: 'Add in profile' }}</strong></div>
            <div class="hero-chip"><span>Username</span><strong>{{ $dealer->username ?: '-' }}</strong></div>
            <div class="hero-chip"><span>Status</span><strong>{{ $dealer->is_active ? 'Active Dealer' : 'Pending' }}</strong></div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><div><div class="meta-soft">Total Warranties Registered</div><div class="number">{{ $totalWarranties }}</div></div><div class="stat-icon"><i class="fas fa-certificate"></i></div></div>
        <div class="stat-card"><div><div class="meta-soft">Active Warranties</div><div class="number">{{ $activeWarranties }}</div></div><div class="stat-icon"><i class="fas fa-shield-check"></i></div></div>
        <div class="stat-card"><div><div class="meta-soft">Expired Warranties</div><div class="number">{{ $expiredWarranties }}</div></div><div class="stat-icon danger"><i class="fas fa-calendar-xmark"></i></div></div>
        <div class="stat-card"><div><div class="meta-soft">Recent Registrations</div><div class="number">{{ $recentWarranties->count() }}</div></div><div class="stat-icon warning"><i class="fas fa-clock-rotate-left"></i></div></div>
    </div>

    <div class="quick-actions">
        <a href="{{ route('dealer.warranties.create') }}" class="action-tile"><i class="fas fa-plus"></i><strong>Register New Warranty</strong><span class="hint-text">Create a new warranty record with auto-generated warranty ID.</span></a>
        <a href="{{ route('dealer.warranties.index') }}" class="action-tile"><i class="fas fa-list"></i><strong>View Warranty List</strong><span class="hint-text">Search, filter, review, and update registered warranties.</span></a>
        <a href="{{ route('dealer.profile') }}" class="action-tile"><i class="fas fa-user-gear"></i><strong>Update Dealer Profile</strong><span class="hint-text">Manage profile details, business information, logo, and password.</span></a>
    </div>

    <div class="table-card">
        <div class="card-header">
            <h3>Recent Warranty Registrations</h3>
            <a href="{{ route('dealer.warranties.index') }}" class="secondary-action">Open Full List</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Warranty ID</th>
                        <th>Product</th>
                        <th>Customer</th>
                        <th>End Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentWarranties as $warranty)
                        <tr>
                            <td>{{ $warranty->warranty_id }}</td>
                            <td>{{ $warranty->product_name }}<br><span class="meta-soft">{{ $warranty->product_serial_number }}</span></td>
                            <td>{{ $warranty->customer_name }}<br><span class="meta-soft">{{ $warranty->customer_mobile_number }}</span></td>
                            <td>{{ optional($warranty->warranty_end_date)->format('d M Y') }}</td>
                            <td><span class="status-pill {{ $warranty->status }}">{{ ucfirst($warranty->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-note">No warranties registered yet. Use the quick action above to create the first one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
