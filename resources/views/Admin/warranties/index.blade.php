<section class="dashboard-content">
    <style>
        .warranty-page{display:flex;flex-direction:column;gap:20px}
        .warranty-toolbar{display:flex;flex-direction:column;gap:16px;padding:18px;border:1px solid var(--border);border-radius:22px;background:var(--surface-solid)}
        .warranty-filters{display:grid;grid-template-columns:1.4fr 180px 180px 180px;gap:12px}
        .warranty-tabs{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;width:100%}
        .warranty-tab{border:1px solid var(--border);background:#fff;color:var(--text-secondary);padding:14px 18px;border-radius:16px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:10px}
        .warranty-tab.active,.warranty-tab:hover{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border-color:transparent}
        .warranty-tab .count{padding:4px 10px;border-radius:999px;background:rgba(255,255,255,.18);font-size:12px}
        .warranty-table{min-width:980px}
        .warranty-table td,.warranty-table th{vertical-align:top}
        .warranty-meta{display:flex;flex-direction:column;gap:4px}
        .warranty-meta strong{color:var(--text-primary);font-size:14px}
        .warranty-meta small{color:var(--text-muted);font-size:12px}
        .action-cell{display:flex;align-items:center;gap:8px}
        .icon-action{width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:12px;border:1px solid var(--border);background:var(--surface-solid);color:var(--text-primary);font-size:15px}
        .icon-action:hover{background:rgba(252,165,165,.18);color:var(--primary)}
        @media (max-width:1100px){.warranty-filters,.warranty-tabs{grid-template-columns:1fr 1fr}}
        @media (max-width:768px){.warranty-filters,.warranty-tabs{grid-template-columns:1fr}}
    </style>

    <div class="hero-card">
        <div>
            <div class="eyebrow">Warranty Control</div>
            <h1>Manage warranty approvals</h1>
            <p>Review warranty records in a cleaner table and open each one on a dedicated page for full details or edits.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Total</span><strong>{{ $counts['all'] }}</strong></div>
            <div class="hero-chip"><span>Approved</span><strong>{{ $counts['approved'] }}</strong></div>
            <div class="hero-chip"><span>Pending</span><strong>{{ $counts['pending'] }}</strong></div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><div class="stat-info"><h4>All Warranties</h4><div class="number">{{ $counts['all'] }}</div><span class="trend"><i class="fas fa-file-shield"></i> total records</span></div><div class="stat-icon"><i class="fas fa-file-shield"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Approved Warranties</h4><div class="number">{{ $counts['approved'] }}</div><span class="trend"><i class="fas fa-check-circle"></i> active or expired</span></div><div class="stat-icon green"><i class="fas fa-check"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Pending Warranties</h4><div class="number">{{ $counts['pending'] }}</div><span class="trend"><i class="fas fa-hourglass-half"></i> waiting review</span></div><div class="stat-icon orange"><i class="fas fa-hourglass-half"></i></div></div>
        <div class="stat-card"><div class="stat-info"><h4>Rejected Warranties</h4><div class="number">{{ $counts['rejected'] }}</div><span class="trend down"><i class="fas fa-ban"></i> rejected claims</span></div><div class="stat-icon pink"><i class="fas fa-ban"></i></div></div>
    </div>

    <div class="table-card">
        <div class="warranty-page">
            <div class="warranty-toolbar">
                <div class="warranty-tabs">
                    <button type="button" wire:click="setTab('all')" class="warranty-tab {{ $activeTab === 'all' ? 'active' : '' }}">All <span class="count">{{ $counts['all'] }}</span></button>
                    <button type="button" wire:click="setTab('pending')" class="warranty-tab {{ $activeTab === 'pending' ? 'active' : '' }}">Pending <span class="count">{{ $counts['pending'] }}</span></button>
                    <button type="button" wire:click="setTab('approved')" class="warranty-tab {{ $activeTab === 'approved' ? 'active' : '' }}">Approved <span class="count">{{ $counts['approved'] }}</span></button>
                    <button type="button" wire:click="setTab('rejected')" class="warranty-tab {{ $activeTab === 'rejected' ? 'active' : '' }}">Rejected <span class="count">{{ $counts['rejected'] }}</span></button>
                </div>
                <div class="warranty-filters">
                    <input type="text" wire:model.live.debounce.300ms="search" class="filter-select" placeholder="Search by ID, product, customer, serial">
                    <input type="date" wire:model.live="dateFrom" class="filter-select" title="From date">
                    <input type="date" wire:model.live="dateTo" class="filter-select" title="To date">
                    <select wire:model.live="sort" class="filter-select">
                        <option value="desc">Newest First</option>
                        <option value="asc">Oldest First</option>
                    </select>
                </div>
            </div>

            <div class="table-wrap">
                <table class="warranty-table">
                    <thead>
                        <tr>
                            <th>Warranty ID</th>
                            <th>Product</th>
                            <th>Dealer</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($warranties as $warranty)
                            @php($status = $statusResolver($warranty))
                            <tr wire:key="warranty-row-{{ $warranty->id }}">
                                <td>
                                    <div class="warranty-meta">
                                        <strong>{{ $warranty->warranty_id }}</strong>
                                        <small>Serial: {{ $warranty->product_serial_number }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="warranty-meta">
                                        <strong>{{ $warranty->product_name }}</strong>
                                        <small>{{ $warranty->customer_name }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="warranty-meta">
                                        <strong>{{ $warranty->dealer?->name ?: 'Unknown Dealer' }}</strong>
                                        <small>{{ $warranty->dealer?->email ?: 'No email' }}</small>
                                    </div>
                                </td>
                                <td><span class="status-pill {{ strtolower($status) }}">{{ $status }}</span></td>
                                <td>
                                    <div class="action-cell">
                                        <a href="{{ route('admin.warranties.show', $warranty->id) }}" class="icon-action" aria-label="View warranty">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-note">No warranties found for this tab.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
