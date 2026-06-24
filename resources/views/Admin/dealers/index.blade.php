<section class="dashboard-content">
    <style>
        .dealer-page{display:flex;flex-direction:column;gap:20px}
        .dealer-toolbar{display:flex;flex-direction:column;gap:16px;padding:18px;border:1px solid var(--border);border-radius:22px;background:var(--surface-solid)}
        .dealer-table{min-width:980px}
        .dealer-table td,.dealer-table th{vertical-align:top}
        .dealer-meta{display:flex;flex-direction:column;gap:4px}
        .dealer-meta strong{color:var(--text-primary);font-size:14px}
        .dealer-meta small{color:var(--text-muted);font-size:12px}
        .dealer-tabs{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;width:100%}
        .dealer-tab{border:1px solid var(--border);background:#fff;color:var(--text-secondary);padding:14px 18px;border-radius:16px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:10px}
        .dealer-tab.active,.dealer-tab:hover{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border-color:transparent}
        .dealer-tab .count{padding:4px 10px;border-radius:999px;background:rgba(255,255,255,.18);font-size:12px}
        .dealer-filters{display:grid;grid-template-columns:1.4fr 180px 180px 180px;gap:12px}
        .action-cell{display:flex;align-items:center;gap:8px}
        .icon-action{width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:12px;border:1px solid var(--border);background:var(--surface-solid);color:var(--text-primary);font-size:15px}
        .icon-action:hover{background:rgba(252,165,165,.18);color:var(--primary)}
        @media (max-width:1100px){.dealer-tabs,.dealer-filters{grid-template-columns:1fr 1fr}}
        @media (max-width:768px){.dealer-tabs,.dealer-filters{grid-template-columns:1fr}}
    </style>

    <div class="hero-card">
        <div>
            <div class="eyebrow">Dealer Control</div>
            <h1>Manage dealer approvals</h1>
            <p>Review dealer registrations in a single table, then open a dedicated page to view or edit full details.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Total</span><strong>{{ $counts['all'] }}</strong></div>
            <div class="hero-chip"><span>Pending</span><strong>{{ $counts['pending'] }}</strong></div>
            <div class="hero-chip"><span>Approved</span><strong>{{ $counts['approved'] }}</strong></div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><div class="stat-info"><h4>All Dealers</h4><div class="number">{{ $counts['all'] }}</div><span class="trend"><i class="fas fa-store"></i> registered dealers</span></div><div class="stat-icon"><i class="fas fa-store"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Pending Dealers</h4><div class="number">{{ $counts['pending'] }}</div><span class="trend"><i class="fas fa-clock"></i> waiting approval</span></div><div class="stat-icon orange"><i class="fas fa-clock"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Approved Dealers</h4><div class="number">{{ $counts['approved'] }}</div><span class="trend"><i class="fas fa-badge-check"></i> active access</span></div><div class="stat-icon green"><i class="fas fa-check"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Rejected Dealers</h4><div class="number">{{ $counts['rejected'] }}</div><span class="trend down"><i class="fas fa-times-circle"></i> closed requests</span></div><div class="stat-icon pink"><i class="fas fa-times"></i></div></div>
    </div>

    <div class="table-card">
        <div class="dealer-page">
            <div class="dealer-toolbar">
                <div class="dealer-tabs">
                    <button type="button" wire:click="setTab('all')" class="dealer-tab {{ $activeTab === 'all' ? 'active' : '' }}">All <span class="count">{{ $counts['all'] }}</span></button>
                    <button type="button" wire:click="setTab('pending')" class="dealer-tab {{ $activeTab === 'pending' ? 'active' : '' }}">Pending <span class="count">{{ $counts['pending'] }}</span></button>
                    <button type="button" wire:click="setTab('approved')" class="dealer-tab {{ $activeTab === 'approved' ? 'active' : '' }}">Approved <span class="count">{{ $counts['approved'] }}</span></button>
                    <button type="button" wire:click="setTab('rejected')" class="dealer-tab {{ $activeTab === 'rejected' ? 'active' : '' }}">Rejected <span class="count">{{ $counts['rejected'] }}</span></button>
                </div>
                <div class="dealer-filters">
                    <input type="text" wire:model.live.debounce.300ms="search" class="filter-select" placeholder="Search by name, username, email, mobile, business">
                    <input type="date" wire:model.live="dateFrom" class="filter-select" title="From date">
                    <input type="date" wire:model.live="dateTo" class="filter-select" title="To date">
                    <select wire:model.live="sort" class="filter-select">
                        <option value="desc">Newest First</option>
                        <option value="asc">Oldest First</option>
                    </select>
                </div>
            </div>

            <div class="table-wrap">
                <table class="dealer-table">
                    <thead>
                        <tr>
                            <th>Dealer</th>
                            <th>Business</th>
                            <th>Contact</th>
                            <th>Warranties</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dealers as $dealer)
                            @php($status = $statusResolver($dealer))
                            <tr wire:key="dealer-row-{{ $dealer->id }}">
                                <td>
                                    <div class="dealer-meta">
                                        <strong>{{ $dealer->name }}</strong>
                                        <small>{{ $dealer->username ?: 'No username' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="dealer-meta">
                                        <strong>{{ $dealer->business_name ?: 'No business name' }}</strong>
                                        <small>{{ $dealer->city ?: 'No city' }}{{ $dealer->state ? ', '.$dealer->state : '' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="dealer-meta">
                                        <strong>{{ $dealer->email ?: 'No email' }}</strong>
                                        <small>{{ $dealer->mobile ?: 'No mobile' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-pill approved">{{ $dealer->warranties_count }} {{ Str::plural('Warranty', $dealer->warranties_count) }}</span>
                                </td>
                                <td><span class="status-pill {{ strtolower($status) }}">{{ $status }}</span></td>
                                <td>
                                    <div class="action-cell">
                                        <a href="{{ route('admin.dealers.show', $dealer->id) }}" class="icon-action" aria-label="View dealer">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-note">No dealers found for this tab.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
