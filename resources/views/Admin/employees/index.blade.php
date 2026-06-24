<section class="dashboard-content">
    <style>
        .employee-page{display:flex;flex-direction:column;gap:20px}
        .employee-actions{display:flex;gap:10px;flex-wrap:wrap}
        .employee-toolbar{display:flex;flex-direction:column;gap:16px;padding:18px;border:1px solid var(--border);border-radius:22px;background:var(--surface-solid)}
        .employee-tabs{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;width:100%}
        .employee-tab{border:1px solid var(--border);background:#fff;color:var(--text-secondary);padding:14px 18px;border-radius:16px;font-weight:700;cursor:pointer;text-align:center}
        .employee-tab.active,.employee-tab:hover{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border-color:transparent}
        .employee-filters{display:grid;grid-template-columns:1.4fr 180px 180px 180px;gap:12px}
        .employee-table{min-width:920px}
        .employee-table td,.employee-table th{vertical-align:top}
        .employee-meta{display:flex;flex-direction:column;gap:4px}
        .employee-meta strong{color:var(--text-primary);font-size:14px}
        .employee-meta small{color:var(--text-muted);font-size:12px}
        .action-cell{display:flex;align-items:center;gap:8px}
        .icon-action{width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:12px;border:1px solid var(--border);background:var(--surface-solid);color:var(--text-primary);font-size:15px}
        .icon-action:hover{background:rgba(252,165,165,.18);color:var(--primary)}
        @media (max-width:1100px){.employee-filters,.employee-tabs{grid-template-columns:1fr 1fr}}
        @media (max-width:768px){.employee-filters,.employee-tabs{grid-template-columns:1fr}}
    </style>

    <div class="hero-card">
        <div>
            <div class="eyebrow">Employee Control</div>
            <h1>Manage employees and permissions</h1>
            <p>Use the table to review employee accounts, then open a separate page to create, view, edit, or update module permissions.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Records</span><strong>{{ $counts['all'] }}</strong></div>
            <div class="hero-chip"><span>Active</span><strong>{{ $counts['active'] }}</strong></div>
            <div class="hero-chip"><span>Action</span><strong><a href="{{ route('admin.employees.create') }}" style="color:inherit;text-decoration:none;">+ Employee</a></strong></div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><div class="stat-info"><h4>All Employees</h4><div class="number">{{ $counts['all'] }}</div><span class="trend"><i class="fas fa-users"></i> employee records</span></div><div class="stat-icon"><i class="fas fa-users"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Active Employees</h4><div class="number">{{ $counts['active'] }}</div><span class="trend"><i class="fas fa-user-check"></i> currently enabled</span></div><div class="stat-icon green"><i class="fas fa-user-check"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Inactive Employees</h4><div class="number">{{ $counts['inactive'] }}</div><span class="trend down"><i class="fas fa-user-slash"></i> need review</span></div><div class="stat-icon pink"><i class="fas fa-user-slash"></i></div></div>
    </div>

    <div class="table-card">
        <div class="employee-page">
            <div class="employee-toolbar">
                <div class="employee-tabs">
                    <button type="button" wire:click="setTab('all')" class="employee-tab {{ $activeTab === 'all' ? 'active' : '' }}">All</button>
                    <button type="button" wire:click="setTab('active')" class="employee-tab {{ $activeTab === 'active' ? 'active' : '' }}">Active</button>
                    <button type="button" wire:click="setTab('inactive')" class="employee-tab {{ $activeTab === 'inactive' ? 'active' : '' }}">Inactive</button>
                </div>
                <div class="employee-filters">
                    <input type="text" wire:model.live.debounce.300ms="search" class="filter-select" placeholder="Search by name, username, email, mobile">
                    <input type="date" wire:model.live="dateFrom" class="filter-select" title="From date">
                    <input type="date" wire:model.live="dateTo" class="filter-select" title="To date">
                    <select wire:model.live="sort" class="filter-select">
                        <option value="desc">Newest First</option>
                        <option value="asc">Oldest First</option>
                    </select>
                </div>
            </div>

            <div class="table-wrap">
                <table class="employee-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $employee)
                            <tr wire:key="employee-row-{{ $employee->id }}">
                                <td>
                                    <div class="employee-meta">
                                        <strong>{{ $employee->name }}</strong>
                                        <small>{{ $employee->username ?: 'No username' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="employee-meta">
                                        <strong>{{ $employee->email ?: 'No email' }}</strong>
                                        <small>{{ $employee->mobile ?: 'No mobile' }}</small>
                                    </div>
                                </td>
                                <td><span class="status-pill {{ $employee->is_active ? 'active' : 'inactive' }}">{{ $employee->is_active ? 'Active' : 'Inactive' }}</span></td>
                                <td>
                                    <div class="action-cell">
                                        <a href="{{ route('admin.employees.show', $employee->id) }}" class="icon-action" aria-label="View employee">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-note">No employees found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
