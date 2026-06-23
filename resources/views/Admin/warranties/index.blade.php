@php
    $selectedDealerAvatar = $selectedWarranty?->dealer?->avatar_path ? Storage::url($selectedWarranty->dealer->avatar_path) : 'https://i.pravatar.cc/160?img=' . ((($selectedWarranty?->dealer?->id ?? 1) % 70) + 1);
@endphp

<section class="dashboard-content">
    @if (session('message'))
        <div class="flash-card">{{ session('message') }}</div>
    @endif

    <style>
        .warranty-shell{display:grid;grid-template-columns:1.65fr 1fr;gap:24px}
        .warranty-topbar{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}
        .warranty-topbar p{color:var(--text-secondary);max-width:760px}
        .warranty-tabs{display:flex;gap:12px;flex-wrap:wrap}
        .warranty-tab{border:1px solid var(--border);background:var(--surface-solid);color:var(--text-secondary);padding:12px 18px;border-radius:999px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:10px}
        .warranty-tab.active,.warranty-tab:hover{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border-color:transparent}
        .warranty-tab .count{padding:4px 10px;border-radius:999px;background:rgba(255,255,255,.18);font-size:12px}
        .warranty-search{width:min(340px,100%)}
        .warranty-search input{width:100%;border:1px solid var(--border);background:var(--surface-solid);border-radius:18px;padding:14px 16px;font:inherit;color:var(--text-primary);outline:none}
        .warranty-search input:focus{border-color:var(--primary-light);box-shadow:0 0 0 4px rgba(79,70,229,.08)}
        .warranty-table-card,.warranty-panel{background:var(--surface);backdrop-filter:blur(12px);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
        .warranty-table-card{padding:24px}
        .warranty-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px}
        .warranty-mini{padding:18px;border-radius:18px;background:var(--surface-solid);border:1px solid var(--border)}
        .warranty-mini span{display:block;color:var(--text-muted);font-size:12px;text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px}
        .warranty-mini strong{font-size:28px;line-height:1.1}
        .warranty-table td{vertical-align:top}
        .warranty-meta{display:flex;flex-direction:column;gap:4px}
        .warranty-meta small{color:var(--text-muted)}
        .status-pill.rejected{color:#991b1b;background:rgba(239,68,68,.12)}
        .status-pill.approved{color:#065f46;background:rgba(16,185,129,.12)}
        .status-pill.pending{color:#92400e;background:rgba(245,158,11,.15)}
        .action-row{display:flex;flex-wrap:wrap;gap:8px}
        .action-btn{border:none;padding:9px 12px;border-radius:12px;font-size:12px;font-weight:700;cursor:pointer}
        .action-btn.approve{background:rgba(16,185,129,.12);color:#047857}
        .action-btn.reject{background:rgba(239,68,68,.12);color:#b91c1c}
        .action-btn.pending{background:rgba(245,158,11,.16);color:#a16207}
        .action-btn.edit{background:rgba(59,130,246,.12);color:#1d4ed8}
        .action-btn.view{background:rgba(99,102,241,.12);color:#4338ca}
        .warranty-panel{padding:24px;display:flex;flex-direction:column;gap:22px}
        .warranty-panel-header{display:flex;align-items:center;gap:16px}
        .warranty-panel-header img{width:72px;height:72px;border-radius:22px;object-fit:cover;border:3px solid rgba(79,70,229,.14)}
        .warranty-panel-header p,.detail-grid span,.detail-grid div{color:var(--text-secondary)}
        .panel-chip-wrap{display:flex;gap:10px;flex-wrap:wrap}
        .panel-chip{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:999px;background:var(--surface-solid);border:1px solid var(--border);font-size:12px;color:var(--text-secondary)}
        .detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
        .detail-card,.warranty-form-card{padding:16px;border-radius:18px;background:var(--surface-solid);border:1px solid var(--border)}
        .warranty-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
        .warranty-form-card label{display:block;margin-bottom:8px;font-size:13px;font-weight:700;color:var(--text-secondary)}
        .warranty-form-card input,.warranty-form-card textarea{width:100%;border:1px solid var(--border);border-radius:14px;background:#fff;padding:13px 14px;font:inherit;color:var(--text-primary);outline:none}
        .warranty-form-card textarea{min-height:110px;resize:vertical}
        .warranty-form-card input:focus,.warranty-form-card textarea:focus{border-color:var(--primary-light);box-shadow:0 0 0 4px rgba(79,70,229,.08)}
        .warranty-panel-actions{display:flex;flex-wrap:wrap;gap:10px}
        .primary-action.alt{background:var(--surface-solid);color:var(--text-secondary);box-shadow:none;border:1px solid var(--border)}
        @media (max-width:1200px){.warranty-shell{grid-template-columns:1fr}.warranty-panel{order:-1}}
        @media (max-width:768px){.detail-grid,.warranty-form{grid-template-columns:1fr}}
    </style>

    <div class="hero-card">
        <div>
            <div class="eyebrow">Warranty Control</div>
            <h1>Warranty approvals and rejection management</h1>
            <p>Review dealer-submitted warranty registrations, move them between pending, approved, and rejected states, and update warranty details from one admin workspace.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Total Warranties</span><strong>{{ $counts['all'] }}</strong></div>
            <div class="hero-chip"><span>Approved</span><strong>{{ $counts['approved'] }}</strong></div>
            <div class="hero-chip"><span>Pending</span><strong>{{ $counts['pending'] }}</strong></div>
        </div>
    </div>

    <div class="warranty-summary">
        <div class="warranty-mini"><span>All Warranties</span><strong>{{ $counts['all'] }}</strong></div>
        <div class="warranty-mini"><span>Pending Approval</span><strong>{{ $counts['pending'] }}</strong></div>
        <div class="warranty-mini"><span>Approved</span><strong>{{ $counts['approved'] }}</strong></div>
        <div class="warranty-mini"><span>Rejected</span><strong>{{ $counts['rejected'] }}</strong></div>
    </div>

    <div class="warranty-shell">
        <div class="warranty-table-card">
            <div class="warranty-topbar">
                <div>
                    <h3>Warranty List</h3>
                    <p>Switch tabs to review all, pending, approved, and rejected warranties. Each row includes quick actions to approve, reject, move back to pending, edit, or open details.</p>
                </div>
                <div class="warranty-search">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by ID, product, customer, serial">
                </div>
            </div>

            <div class="warranty-tabs" style="margin:20px 0 18px;">
                <button type="button" wire:click="setTab('all')" class="warranty-tab {{ $activeTab === 'all' ? 'active' : '' }}">All <span class="count">{{ $counts['all'] }}</span></button>
                <button type="button" wire:click="setTab('pending')" class="warranty-tab {{ $activeTab === 'pending' ? 'active' : '' }}">Pending <span class="count">{{ $counts['pending'] }}</span></button>
                <button type="button" wire:click="setTab('approved')" class="warranty-tab {{ $activeTab === 'approved' ? 'active' : '' }}">Approved <span class="count">{{ $counts['approved'] }}</span></button>
                <button type="button" wire:click="setTab('rejected')" class="warranty-tab {{ $activeTab === 'rejected' ? 'active' : '' }}">Rejected <span class="count">{{ $counts['rejected'] }}</span></button>
            </div>

            <div class="table-wrap">
                <table class="warranty-table">
                    <thead>
                        <tr>
                            <th>Warranty</th>
                            <th>Dealer</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($warranties as $warranty)
                            @php($status = $statusResolver($warranty))
                            <tr wire:key="warranty-row-{{ $warranty->id }}">
                                <td>
                                    <div class="warranty-meta">
                                        <span class="name">{{ $warranty->warranty_id }}</span>
                                        <small>{{ $warranty->product_name }} | {{ $warranty->customer_name }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="warranty-meta">
                                        <span>{{ $warranty->dealer?->name ?: 'Unknown Dealer' }}</span>
                                        <small>{{ $warranty->dealer?->business_name ?: ($warranty->dealer?->email ?: 'No business info') }}</small>
                                    </div>
                                </td>
                                <td><span class="status-pill {{ strtolower($status) }}">{{ $status }}</span></td>
                                <td>
                                    <div class="action-row">
                                        <button type="button" wire:click="approveWarranty({{ $warranty->id }})" class="action-btn approve">Approve</button>
                                        <button type="button" wire:click="rejectWarranty({{ $warranty->id }})" class="action-btn reject">Reject</button>
                                        <button type="button" wire:click="markPending({{ $warranty->id }})" class="action-btn pending">Pending</button>
                                        <button type="button" wire:click="editWarranty({{ $warranty->id }})" class="action-btn edit">Edit</button>
                                        <button type="button" wire:click="viewWarranty({{ $warranty->id }})" class="action-btn view">View Details</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-note">No warranties found for this tab.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="warranty-panel">
            @if ($selectedWarranty)
                @php($selectedStatus = $statusResolver($selectedWarranty))

                <div class="warranty-panel-header">
                    <img src="{{ $selectedDealerAvatar }}" alt="{{ $selectedWarranty->dealer?->name }}">
                    <div>
                        <h3>{{ $selectedWarranty->warranty_id }}</h3>
                        <p>{{ $selectedWarranty->dealer?->name ?: 'Unknown Dealer' }} | {{ $selectedWarranty->product_name }}</p>
                    </div>
                </div>

                <div class="panel-chip-wrap">
                    <span class="status-pill {{ strtolower($selectedStatus) }}">{{ $selectedStatus }}</span>
                    <span class="panel-chip">Registered: {{ optional($selectedWarranty->created_at)->format('d M Y') ?: '-' }}</span>
                    <span class="panel-chip">Warranty Ends: {{ optional($selectedWarranty->warranty_end_date)->format('d M Y') ?: '-' }}</span>
                </div>

                <div class="warranty-panel-actions">
                    <button type="button" wire:click="approveWarranty({{ $selectedWarranty->id }})" class="action-btn approve">Approve</button>
                    <button type="button" wire:click="rejectWarranty({{ $selectedWarranty->id }})" class="action-btn reject">Reject</button>
                    <button type="button" wire:click="markPending({{ $selectedWarranty->id }})" class="action-btn pending">Pending</button>
                    <button type="button" wire:click="editWarranty({{ $selectedWarranty->id }})" class="action-btn edit">Edit</button>
                    <button type="button" wire:click="viewWarranty({{ $selectedWarranty->id }})" class="action-btn view">View Details</button>
                    @if ($selectedWarranty->invoice_path)
                        <a href="{{ Storage::url($selectedWarranty->invoice_path) }}" target="_blank" class="primary-action alt">View Invoice</a>
                    @endif
                </div>

                @if ($panelMode === 'edit')
                    <form wire:submit="saveWarranty" class="warranty-form">
                        <div class="warranty-form-card">
                            <label>Product Serial Number</label>
                            <input type="text" wire:model.defer="product_serial_number">
                            @error('product_serial_number') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="warranty-form-card">
                            <label>Product Name</label>
                            <input type="text" wire:model.defer="product_name">
                            @error('product_name') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="warranty-form-card">
                            <label>Model Number</label>
                            <input type="text" wire:model.defer="model_number">
                            @error('model_number') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="warranty-form-card">
                            <label>Customer Name</label>
                            <input type="text" wire:model.defer="customer_name">
                            @error('customer_name') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="warranty-form-card">
                            <label>Customer Mobile Number</label>
                            <input type="text" wire:model.defer="customer_mobile_number">
                            @error('customer_mobile_number') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="warranty-form-card">
                            <label>Customer Email</label>
                            <input type="email" wire:model.defer="customer_email">
                            @error('customer_email') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="warranty-form-card">
                            <label>Purchase Date</label>
                            <input type="date" wire:model.defer="purchase_date">
                            @error('purchase_date') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="warranty-form-card">
                            <label>Warranty Start Date</label>
                            <input type="date" wire:model.defer="warranty_start_date">
                            @error('warranty_start_date') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="warranty-form-card">
                            <label>Warranty End Date</label>
                            <input type="date" wire:model.defer="warranty_end_date">
                            @error('warranty_end_date') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="warranty-form-card">
                            <label>Replace Invoice / Bill</label>
                            <input type="file" wire:model="invoice" accept=".jpg,.jpeg,.png,.pdf">
                            @error('invoice') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="warranty-form-card" style="grid-column:1/-1;">
                            <label>Notes</label>
                            <textarea wire:model.defer="notes"></textarea>
                            @error('notes') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="warranty-panel-actions" style="grid-column:1/-1;">
                            <button type="submit" class="primary-action">Save Warranty</button>
                            <button type="button" wire:click="viewWarranty({{ $selectedWarranty->id }})" class="primary-action alt">Cancel</button>
                        </div>
                    </form>
                @else
                    <div class="detail-grid">
                        <div class="detail-card"><strong>Dealer</strong><div>{{ $selectedWarranty->dealer?->name ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Business</strong><div>{{ $selectedWarranty->dealer?->business_name ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Product Serial Number</strong><div>{{ $selectedWarranty->product_serial_number }}</div></div>
                        <div class="detail-card"><strong>Product Name</strong><div>{{ $selectedWarranty->product_name }}</div></div>
                        <div class="detail-card"><strong>Model Number</strong><div>{{ $selectedWarranty->model_number ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Customer Name</strong><div>{{ $selectedWarranty->customer_name }}</div></div>
                        <div class="detail-card"><strong>Customer Mobile</strong><div>{{ $selectedWarranty->customer_mobile_number }}</div></div>
                        <div class="detail-card"><strong>Customer Email</strong><div>{{ $selectedWarranty->customer_email ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Purchase Date</strong><div>{{ optional($selectedWarranty->purchase_date)->format('d M Y') ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Warranty Start Date</strong><div>{{ optional($selectedWarranty->warranty_start_date)->format('d M Y') ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Warranty End Date</strong><div>{{ optional($selectedWarranty->warranty_end_date)->format('d M Y') ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Raw Status</strong><div>{{ $selectedWarranty->status }}</div></div>
                        <div class="detail-card" style="grid-column:1/-1;"><strong>Notes</strong><div>{{ $selectedWarranty->notes ?: 'No notes added.' }}</div></div>
                    </div>
                @endif
            @else
                <div class="empty-note">No warranty selected yet.</div>
            @endif
        </div>
    </div>
</section>
