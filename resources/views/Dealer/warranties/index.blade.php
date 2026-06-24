<section class="dashboard-content">
    <div class="table-card">
        <style>
            .warranty-page{display:flex;flex-direction:column;gap:20px}
            .warranty-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap}
            .warranty-head h1{font-size:28px;line-height:1.1;margin:6px 0 8px}
            .warranty-head p{max-width:640px;color:var(--text-secondary);font-size:14px;line-height:1.6}
            .warranty-actions{display:flex;gap:10px;flex-wrap:wrap}
            .warranty-filters{display:grid;grid-template-columns:1.35fr repeat(4,minmax(140px,1fr));gap:12px}
            .warranty-filters .filter-select{width:100%}
            .warranty-table{min-width:980px}
            .warranty-table td,.warranty-table th{vertical-align:top}
            .warranty-meta{display:flex;flex-direction:column;gap:4px}
            .warranty-meta strong{color:var(--text-primary);font-size:14px}
            .warranty-meta small{color:var(--text-muted);font-size:12px}
            .action-cell{display:flex;align-items:center;gap:8px}
            .icon-action{width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:12px;border:1px solid var(--border);background:var(--surface-solid);color:var(--text-primary);font-size:15px}
            .icon-action:hover{background:rgba(252,165,165,.18);color:var(--primary)}
            @media (max-width:1100px){.warranty-filters{grid-template-columns:1fr 1fr}.warranty-head{align-items:stretch}}
            @media (max-width:768px){.warranty-filters{grid-template-columns:1fr}.warranty-head h1{font-size:24px}}
        </style>

        <div class="warranty-page">
            <div class="warranty-head">
                <div>
                    <div class="eyebrow">Warranty List</div>
                    <h1>Manage registered warranties</h1>
                    <p>Search, filter, and open any warranty record from one cleaner table view.</p>
                </div>

                <div class="warranty-actions">
                    <a href="{{ route('dealer.warranties.create') }}" class="primary-action">+ Warranty</a>
                    <a href="{{ route('dealer.warranties.export.excel', ['search' => $search, 'status' => $status, 'sort' => $sort]) }}" class="secondary-action">Export Excel</a>
                    <a href="{{ route('dealer.warranties.export.pdf', ['search' => $search, 'status' => $status, 'sort' => $sort]) }}" target="_blank" class="secondary-action">Export PDF</a>
                </div>
            </div>

            <div class="warranty-filters">
                <input type="text" wire:model.live.debounce.300ms="search" class="filter-select" placeholder="Search by ID, product, customer, mobile">
                <select wire:model.live="status" class="filter-select">
                    <option value="all">All Records</option>
                    <option value="approved">Approved</option>
                    <option value="pending">Pending</option>
                    <option value="rejected">Rejected</option>
                    <option value="active">Active Coverage</option>
                    <option value="expired">Expired Coverage</option>
                </select>
                <select wire:model.live="sort" class="filter-select">
                    <option value="desc">Newest First</option>
                    <option value="asc">Oldest First</option>
                </select>
                <div class="mini-card">
                    <span>Approved</span>
                    <strong>{{ $counts['all'] - $counts['pending'] - $counts['rejected'] }}</strong>
                </div>
                <div class="mini-card">
                    <span>Pending / Rejected</span>
                    <strong>{{ $counts['pending'] + $counts['rejected'] }}</strong>
                </div>
            </div>

            <div class="table-wrap">
                <table class="warranty-table">
                    <thead>
                        <tr>
                            <th>Warranty ID</th>
                            <th>Product</th>
                            <th>Customer</th>
                            <th>Purchase Date</th>
                            <th>Approval Status</th>
                            <th>Coverage Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($warranties as $warranty)
                            @php
                                $approvalLabel = $approvalResolver($warranty);
                                $approvalClass = $approvalClassResolver($warranty);
                                $coverageLabel = $coverageResolver($warranty);
                                $coverageClass = $coverageClassResolver($warranty);
                            @endphp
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
                                        <small>{{ $warranty->model_number ?: 'No model number' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="warranty-meta">
                                        <strong>{{ $warranty->customer_name }}</strong>
                                        <small>{{ $warranty->customer_mobile_number }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="warranty-meta">
                                        <strong>{{ optional($warranty->purchase_date)->format('d M Y') ?: '-' }}</strong>
                                        <small>Created {{ optional($warranty->created_at)->format('d M Y') ?: '-' }}</small>
                                    </div>
                                </td>
                                <td><span class="status-pill {{ $approvalClass }}">{{ $approvalLabel }}</span></td>
                                <td><span class="status-pill {{ $coverageClass }}">{{ $coverageLabel }}</span></td>
                                <td>
                                    <div class="action-cell">
                                        <a href="{{ route('dealer.warranties.show', $warranty->id) }}" class="icon-action" aria-label="View warranty">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if ($warranty->invoice_path)
                                            <a href="{{ Storage::url($warranty->invoice_path) }}" target="_blank" class="icon-action" aria-label="View invoice">
                                                <i class="fas fa-file-invoice"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-note">No warranties match the current search or filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
