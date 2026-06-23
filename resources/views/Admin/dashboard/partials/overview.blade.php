<section class="dashboard-content">
    @if (session('message'))
        <div class="flash-card">{{ session('message') }}</div>
    @endif

    <div class="hero-card">
        <div>
            <div class="eyebrow">Admin Panel</div>
            <h1>Welcome, {{ $admin?->name ?? 'Administrator' }}</h1>
            <p>You are logged in as {{ $admin?->group_label ?? 'Admin' }}. This dashboard now uses the shared admin layout with reusable sidebar, topbar, and content sections.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Username</span><strong>{{ $admin?->username ?? 'admin' }}</strong></div>
            <div class="hero-chip"><span>Email</span><strong>{{ $admin?->email ?? 'admin@example.com' }}</strong></div>
            <div class="hero-chip"><span>Status</span><strong>{{ ($admin?->is_active ?? false) ? 'Active' : 'Inactive' }}</strong></div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><div class="stat-info"><h4>Total Revenue</h4><div class="number">$48,295</div><span class="trend"><i class="fas fa-arrow-up"></i> +12.5%</span></div><div class="stat-icon"><i class="fas fa-dollar-sign"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>New Users</h4><div class="number">1,284</div><span class="trend"><i class="fas fa-arrow-up"></i> +8.2%</span></div><div class="stat-icon green"><i class="fas fa-user-plus"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Orders</h4><div class="number">3,721</div><span class="trend down"><i class="fas fa-arrow-down"></i> -2.1%</span></div><div class="stat-icon orange"><i class="fas fa-shopping-bag"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Conversion</h4><div class="number">18.6%</div><span class="trend"><i class="fas fa-arrow-up"></i> +4.3%</span></div><div class="stat-icon pink"><i class="fas fa-percent"></i></div></div>
    </div>

    <div class="charts-row">
        <div class="chart-card">
            <div class="card-header"><h3>Weekly Revenue</h3><span class="period">Last 7 days</span></div>
            <div class="chart-container">
                <div class="bar-chart">
                    <div class="bar-item"><div class="bar-value">$1.2k</div><div class="bar" style="height:45px;"></div><span class="bar-label">Mon</span></div>
                    <div class="bar-item"><div class="bar-value">$1.8k</div><div class="bar" style="height:72px;"></div><span class="bar-label">Tue</span></div>
                    <div class="bar-item"><div class="bar-value">$0.9k</div><div class="bar" style="height:32px;"></div><span class="bar-label">Wed</span></div>
                    <div class="bar-item"><div class="bar-value">$2.4k</div><div class="bar" style="height:98px;"></div><span class="bar-label">Thu</span></div>
                    <div class="bar-item"><div class="bar-value">$3.1k</div><div class="bar" style="height:126px;"></div><span class="bar-label">Fri</span></div>
                    <div class="bar-item"><div class="bar-value">$1.6k</div><div class="bar" style="height:64px;"></div><span class="bar-label">Sat</span></div>
                    <div class="bar-item"><div class="bar-value">$2.0k</div><div class="bar" style="height:82px;"></div><span class="bar-label">Sun</span></div>
                </div>
            </div>
        </div>
        <div class="chart-card">
            <div class="card-header"><h3>Traffic Sources</h3><span class="period">This month</span></div>
            <div class="donut-wrapper">
                <div class="donut-wrap">
                    <svg class="donut-svg" viewBox="0 0 120 120">
                        <circle cx="60" cy="60" r="48" stroke="var(--primary)" stroke-dasharray="196.35 301.59" />
                        <circle cx="60" cy="60" r="48" stroke="var(--success)" stroke-dasharray="51.27 446.67" stroke-dashoffset="-196.35" />
                        <circle cx="60" cy="60" r="48" stroke="var(--warning)" stroke-dasharray="36.19 461.75" stroke-dashoffset="-247.62" />
                        <circle cx="60" cy="60" r="48" stroke="var(--danger)" stroke-dasharray="18.09 479.85" stroke-dashoffset="-283.81" />
                    </svg>
                    <span class="donut-center-text">72%</span>
                </div>
                <div class="donut-legend">
                    <div class="legend-item"><span class="dot" style="background:var(--primary);"></span>Organic (65%)</div>
                    <div class="legend-item"><span class="dot" style="background:var(--success);"></span>Social (17%)</div>
                    <div class="legend-item"><span class="dot" style="background:var(--warning);"></span>Referral (12%)</div>
                    <div class="legend-item"><span class="dot" style="background:var(--danger);"></span>Other (6%)</div>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-grid">
        <div class="table-card">
            <div class="card-header"><h3>Recent Orders</h3><a href="javascript:void(0);" class="view-all">View All <i class="fas fa-arrow-right"></i></a></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Customer</th><th>Product</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        <tr><td><div class="user-cell"><img src="https://i.pravatar.cc/60?img=1" alt="User"><span class="name">Emma Wilson</span></div></td><td>Pro Plan</td><td>$49.00</td><td><span class="status-pill active"><span class="dot-indicator"></span> Active</span></td></tr>
                        <tr><td><div class="user-cell"><img src="https://i.pravatar.cc/60?img=5" alt="User"><span class="name">James Carter</span></div></td><td>Starter Kit</td><td>$19.00</td><td><span class="status-pill pending"><span class="dot-indicator"></span> Pending</span></td></tr>
                        <tr><td><div class="user-cell"><img src="https://i.pravatar.cc/60?img=9" alt="User"><span class="name">Sophia Lee</span></div></td><td>Business Suite</td><td>$129.00</td><td><span class="status-pill active"><span class="dot-indicator"></span> Active</span></td></tr>
                        <tr><td><div class="user-cell"><img src="https://i.pravatar.cc/60?img=20" alt="User"><span class="name">Liam Brown</span></div></td><td>Enterprise</td><td>$299.00</td><td><span class="status-pill inactive"><span class="dot-indicator"></span> Inactive</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="activity-card">
            <div class="card-header"><h3>Recent Activity</h3></div>
            <div class="activity-item"><div class="avatar-sm"><i class="fas fa-user-plus"></i></div><div class="activity-content"><p><strong>Alex Rivera</strong> created a new account</p><span class="time">2 min ago</span></div></div>
            <div class="activity-item"><div class="avatar-sm"><i class="fas fa-dollar-sign"></i></div><div class="activity-content"><p><strong>Order #1024</strong> was completed</p><span class="time">18 min ago</span></div></div>
            <div class="activity-item"><div class="avatar-sm"><i class="fas fa-edit"></i></div><div class="activity-content"><p><strong>Sarah Chen</strong> updated profile settings</p><span class="time">1 hour ago</span></div></div>
            <div class="activity-item"><div class="avatar-sm"><i class="fas fa-file-invoice"></i></div><div class="activity-content"><p><strong>Monthly Report</strong> was generated</p><span class="time">3 hours ago</span></div></div>
        </div>
    </div>
</section>
