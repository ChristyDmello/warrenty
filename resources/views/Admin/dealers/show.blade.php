<section class="dashboard-content">
    <div class="chart-card warranty-panel">
        <style>
            .record-shell{display:flex;flex-direction:column;gap:22px}
            .record-hero{display:grid;grid-template-columns:minmax(0,1.3fr) auto;gap:18px;align-items:start;padding:22px;border-radius:22px;background:linear-gradient(135deg,rgba(79,70,229,.08),rgba(255,255,255,.82));border:1px solid rgba(99,102,241,.16)}
            .record-meta{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
            .record-chip{padding:14px 16px;border-radius:18px;background:rgba(255,255,255,.92);border:1px solid var(--border)}
            .record-chip span{display:block;font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px}
            .record-chip strong{font-size:16px}
            .details-shell{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
            .dealer-detail-tabs{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
            .dealer-detail-tab{border:1px solid var(--border);background:#fff;color:var(--text-secondary);padding:14px 18px;border-radius:16px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:10px}
            .dealer-detail-tab.active,.dealer-detail-tab:hover{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border-color:transparent}
            .dealer-detail-tab .count{padding:4px 10px;border-radius:999px;background:rgba(255,255,255,.18);font-size:12px}
            .dealer-warranty-table{min-width:920px}
            .dealer-warranty-meta{display:flex;flex-direction:column;gap:4px}
            .dealer-warranty-meta strong{color:var(--text-primary);font-size:14px}
            .dealer-warranty-meta small{color:var(--text-muted);font-size:12px}
            .panel-icon-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center;justify-content:flex-end}
            .icon-action{height:44px;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:0 16px;border-radius:14px;border:1px solid var(--border);background:var(--surface-solid);color:var(--text-primary);font-size:14px;font-weight:700}
            .icon-action:hover{background:rgba(252,165,165,.18);color:var(--primary)}
            .icon-action.edit-only{width:44px;padding:0;font-size:16px}
            .icon-action.approve-action{background:rgba(220,252,231,.9);border-color:rgba(134,239,172,.9);color:#166534}
            .icon-action.approve-action:hover{background:rgba(187,247,208,.95);color:#166534}
            .icon-action.reject-action{background:rgba(254,226,226,.92);border-color:rgba(252,165,165,.92);color:#b91c1c}
            .icon-action.reject-action:hover{background:rgba(254,202,202,.96);color:#991b1b}
            .back-link{display:inline-flex;align-items:center;gap:8px;color:var(--text-secondary);font-weight:700;padding:10px 14px;border-radius:14px;background:var(--surface-solid);border:1px solid var(--border);width:max-content}
            .back-link:hover{color:var(--text-primary)}
            .record-subtitle{color:var(--text-muted);margin-top:4px}
            .section-title{font-size:15px;font-weight:800;margin-bottom:2px}
            @media (max-width:900px){.record-hero,.record-meta{grid-template-columns:1fr}}
            @media (max-width:768px){.details-shell{grid-template-columns:1fr}}
        </style>

        <div class="record-shell">
            <a href="{{ route('admin.dealers') }}" class="back-link">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Dealer List</span>
            </a>

            <div class="record-hero">
                <div>
                    <h3>{{ $dealer->name }}</h3>
                    <p class="record-subtitle">{{ $dealer->business_name ?: 'No business name' }}</p>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;">
                        <span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span>
                    </div>
                </div>
                <div class="panel-icon-actions">
                    <button type="button" wire:click="editDealer" class="icon-action edit-only" aria-label="Edit dealer">
                        <i class="fas fa-pen"></i>
                    </button>
                    @if ($statusLabel === 'Pending')
                        <button type="button" wire:click="approveDealer" class="icon-action approve-action" aria-label="Approve dealer">
                            <i class="fas fa-check-circle"></i>
                            <span>Approve</span>
                        </button>
                        <button type="button" wire:click="rejectDealer" class="icon-action reject-action" aria-label="Reject dealer">
                            <i class="fas fa-times-circle"></i>
                            <span>Reject</span>
                        </button>
                    @endif
                </div>
            </div>

            <div class="record-meta">
                <div class="record-chip"><span>Username</span><strong>{{ $dealer->username ?: '-' }}</strong></div>
                <div class="record-chip"><span>Email</span><strong>{{ $dealer->email ?: '-' }}</strong></div>
                <div class="record-chip"><span>Total Warranties</span><strong>{{ $warrantyCount }}</strong></div>
            </div>

            @if ($isEditing)
                <form wire:submit="saveDealer" class="warranty-form-grid">
                <div class="form-card"><label>Title</label><input type="text" wire:model.defer="title">@error('title') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Username</label><input type="text" wire:model.defer="username">@error('username') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>First Name</label><input type="text" wire:model.defer="firstname">@error('firstname') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Middle Name</label><input type="text" wire:model.defer="middlename">@error('middlename') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Last Name</label><input type="text" wire:model.defer="lastname">@error('lastname') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Email</label><input type="email" wire:model.defer="email">@error('email') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Mobile</label><input type="text" wire:model.defer="mobile">@error('mobile') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Telephone</label><input type="text" wire:model.defer="telephone">@error('telephone') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Gender</label><select wire:model.defer="gender"><option value="">Select gender</option><option value="Male">Male</option><option value="Female">Female</option><option value="Other">Other</option></select>@error('gender') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Date of Birth</label><input type="date" wire:model.defer="date_of_birth">@error('date_of_birth') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-actions full-span">
                    <button type="submit" class="primary-action">Save Changes</button>
                    <button type="button" wire:click="cancelEdit" class="secondary-action">Cancel</button>
                </div>
                </form>
            @else
                <div class="dealer-detail-tabs">
                    <button type="button" wire:click="setSection('details')" class="dealer-detail-tab {{ $activeSection === 'details' ? 'active' : '' }}">
                        Dealer Details
                    </button>
                    <button type="button" wire:click="setSection('warranties')" class="dealer-detail-tab {{ $activeSection === 'warranties' ? 'active' : '' }}">
                        Warranties <span class="count">{{ $warrantyCount }}</span>
                    </button>
                </div>

                @if ($activeSection === 'details')
                <div>
                    <div class="section-title">Dealer Details</div>
                    <p class="record-subtitle">Business and contact information arranged in a cleaner admin detail layout.</p>
                </div>
                <div class="details-shell">
                <div class="detail-card"><strong>Username</strong><div>{{ $dealer->username ?: '-' }}</div></div>
                <div class="detail-card"><strong>Email</strong><div>{{ $dealer->email ?: '-' }}</div></div>
                <div class="detail-card"><strong>Mobile</strong><div>{{ $dealer->mobile ?: '-' }}</div></div>
                <div class="detail-card"><strong>Telephone</strong><div>{{ $dealer->telephone ?: '-' }}</div></div>
                <div class="detail-card"><strong>Business Name</strong><div>{{ $dealer->business_name ?: '-' }}</div></div>
                <div class="detail-card"><strong>GST Number</strong><div>{{ $dealer->gst_number ?: '-' }}</div></div>
                <div class="detail-card"><strong>Gender</strong><div>{{ $dealer->gender ?: '-' }}</div></div>
                <div class="detail-card"><strong>Date of Birth</strong><div>{{ optional($dealer->date_of_birth)->format('d M Y') ?: '-' }}</div></div>
                <div class="detail-card"><strong>Business Address</strong><div>{{ $dealer->business_address ?: '-' }}</div></div>
                <div class="detail-card"><strong>Location</strong><div>{{ collect([$dealer->city, $dealer->state, $dealer->postal_code])->filter()->implode(', ') ?: '-' }}</div></div>
                <div class="detail-card full-span"><strong>Current Record State</strong><div>{{ $statusLabel }} | Activation: {{ $dealer->activation ?: 'pending' }}</div></div>
                </div>
                @else
                <div>
                    <div class="section-title">Dealer Warranties</div>
                    <p class="record-subtitle">All warranty registrations submitted by this dealer.</p>
                </div>
                <div class="table-wrap">
                    <table class="dealer-warranty-table">
                        <thead>
                            <tr>
                                <th>Warranty ID</th>
                                <th>Product</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($warranties as $warranty)
                                @php
                                    $approvalLabel = match ($warranty->status) {
                                        'pending' => 'Pending',
                                        'rejected' => 'Rejected',
                                        default => 'Approved',
                                    };
                                    $approvalClass = strtolower($approvalLabel);
                                @endphp
                                <tr wire:key="dealer-warranty-{{ $warranty->id }}">
                                    <td>
                                        <div class="dealer-warranty-meta">
                                            <strong>{{ $warranty->warranty_id }}</strong>
                                            <small>Serial: {{ $warranty->product_serial_number }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="dealer-warranty-meta">
                                            <strong>{{ $warranty->product_name }}</strong>
                                            <small>{{ optional($warranty->purchase_date)->format('d M Y') ?: '-' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="dealer-warranty-meta">
                                            <strong>{{ $warranty->customer_name }}</strong>
                                            <small>{{ $warranty->customer_mobile_number ?: 'No mobile' }}</small>
                                        </div>
                                    </td>
                                    <td><span class="status-pill {{ $approvalClass }}">{{ $approvalLabel }}</span></td>
                                    <td>
                                        <a href="{{ route('admin.warranties.show', $warranty->id) }}" class="icon-action edit-only" aria-label="View warranty">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty-note">No warranties found for this dealer.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @endif
            @endif
        </div>
    </div>
</section>
