@php
    $selectedAvatar = $selectedDealer?->avatar_path ? Storage::url($selectedDealer->avatar_path) : 'https://i.pravatar.cc/160?img=22';
@endphp

<section class="dashboard-content">
    @if (session('message'))
        <div class="flash-card">{{ session('message') }}</div>
    @endif

    <style>
        .dealer-shell{display:grid;grid-template-columns:1.65fr 1fr;gap:24px}
        .dealer-topbar{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}
        .dealer-topbar p{color:var(--text-secondary);max-width:760px}
        .dealer-tabs{display:flex;gap:12px;flex-wrap:wrap}
        .dealer-tab{border:1px solid var(--border);background:var(--surface-solid);color:var(--text-secondary);padding:12px 18px;border-radius:999px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:10px}
        .dealer-tab.active,.dealer-tab:hover{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border-color:transparent}
        .dealer-tab .count{padding:4px 10px;border-radius:999px;background:rgba(255,255,255,.18);font-size:12px}
        .dealer-search{width:min(340px,100%)}
        .dealer-search input{width:100%;border:1px solid var(--border);background:var(--surface-solid);border-radius:18px;padding:14px 16px;font:inherit;color:var(--text-primary);outline:none}
        .dealer-search input:focus{border-color:var(--primary-light);box-shadow:0 0 0 4px rgba(79,70,229,.08)}
        .dealer-table-card,.dealer-panel{background:var(--surface);backdrop-filter:blur(12px);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
        .dealer-table-card{padding:24px}
        .dealer-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px}
        .dealer-mini{padding:18px;border-radius:18px;background:var(--surface-solid);border:1px solid var(--border)}
        .dealer-mini span{display:block;color:var(--text-muted);font-size:12px;text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px}
        .dealer-mini strong{font-size:28px;line-height:1.1}
        .dealer-table td{vertical-align:top}
        .dealer-meta{display:flex;flex-direction:column;gap:4px}
        .dealer-meta small{color:var(--text-muted)}
        .status-pill.rejected{color:#991b1b;background:rgba(239,68,68,.12)}
        .status-pill.approved{color:#065f46;background:rgba(16,185,129,.12)}
        .status-pill.pending{color:#92400e;background:rgba(245,158,11,.14)}
        .action-stack{display:flex;flex-wrap:wrap;gap:8px}
        .action-btn{border:none;border-radius:12px;padding:9px 12px;font-size:12px;font-weight:700;cursor:pointer}
        .action-btn.approve{background:rgba(16,185,129,.12);color:#047857}
        .action-btn.reject{background:rgba(239,68,68,.12);color:#b91c1c}
        .action-btn.pending{background:rgba(245,158,11,.16);color:#92400e}
        .action-btn.edit{background:rgba(79,70,229,.12);color:var(--primary)}
        .action-btn.view{background:rgba(148,163,184,.14);color:var(--text-secondary)}
        .dealer-panel{padding:24px;display:flex;flex-direction:column;gap:22px}
        .dealer-panel-header{display:flex;align-items:center;gap:16px}
        .dealer-panel-header img{width:72px;height:72px;border-radius:22px;object-fit:cover;border:3px solid rgba(79,70,229,.14)}
        .dealer-panel-header p,.detail-grid span,.detail-grid div{color:var(--text-secondary)}
        .panel-badges{display:flex;gap:10px;flex-wrap:wrap}
        .panel-chip{padding:8px 12px;border-radius:999px;background:var(--surface-solid);border:1px solid var(--border);font-size:12px;font-weight:700}
        .detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
        .detail-card,.dealer-form-card{padding:16px;border-radius:18px;background:var(--surface-solid);border:1px solid var(--border)}
        .detail-card strong{display:block;margin-bottom:6px;color:var(--text-primary)}
        .dealer-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
        .dealer-form-card label{display:block;margin-bottom:8px;font-size:13px;font-weight:700;color:var(--text-secondary)}
        .dealer-form-card input,.dealer-form-card select{width:100%;border:1px solid var(--border);border-radius:14px;background:#fff;padding:13px 14px;font:inherit;color:var(--text-primary);outline:none}
        .dealer-form-card input:focus,.dealer-form-card select:focus{border-color:var(--primary-light);box-shadow:0 0 0 4px rgba(79,70,229,.08)}
        .dealer-panel-actions{display:flex;flex-wrap:wrap;gap:10px}
        .primary-action.alt{background:var(--surface-solid);color:var(--text-secondary);box-shadow:none;border:1px solid var(--border)}
        .empty-note{padding:40px 18px;text-align:center;color:var(--text-muted)}
        @media (max-width:1200px){.dealer-shell{grid-template-columns:1fr}.dealer-panel{order:-1}}
        @media (max-width:768px){.detail-grid,.dealer-form{grid-template-columns:1fr}}
    </style>

    <div class="hero-card">
        <div>
            <div class="eyebrow">Dealer Control</div>
            <h1>Dealer approvals and profile management</h1>
            <p>Review new dealer registrations, move them between pending, approved, and rejected states, and edit profile details from one admin workspace.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Total Dealers</span><strong>{{ $counts['all'] }}</strong></div>
            <div class="hero-chip"><span>Pending</span><strong>{{ $counts['pending'] }}</strong></div>
            <div class="hero-chip"><span>Approved</span><strong>{{ $counts['approved'] }}</strong></div>
        </div>
    </div>

    <div class="dealer-summary">
        <div class="dealer-mini"><span>All Dealers</span><strong>{{ $counts['all'] }}</strong></div>
        <div class="dealer-mini"><span>Pending Approval</span><strong>{{ $counts['pending'] }}</strong></div>
        <div class="dealer-mini"><span>Approved</span><strong>{{ $counts['approved'] }}</strong></div>
        <div class="dealer-mini"><span>Rejected</span><strong>{{ $counts['rejected'] }}</strong></div>
    </div>

    <div class="dealer-shell">
        <div class="dealer-table-card">
            <div class="dealer-topbar">
                <div>
                    <h3>Dealer List</h3>
                    <p>Use the tabs to switch between all, pending, approved, and rejected dealers. Each row includes five quick actions: approve, reject, pending, edit, and view details.</p>
                </div>
                <div class="dealer-search">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name, username, email, or mobile">
                </div>
            </div>

            <div class="dealer-tabs" style="margin:20px 0 18px;">
                <button type="button" wire:click="setTab('all')" class="dealer-tab {{ $activeTab === 'all' ? 'active' : '' }}">All <span class="count">{{ $counts['all'] }}</span></button>
                <button type="button" wire:click="setTab('pending')" class="dealer-tab {{ $activeTab === 'pending' ? 'active' : '' }}">Pending <span class="count">{{ $counts['pending'] }}</span></button>
                <button type="button" wire:click="setTab('approved')" class="dealer-tab {{ $activeTab === 'approved' ? 'active' : '' }}">Approved <span class="count">{{ $counts['approved'] }}</span></button>
                <button type="button" wire:click="setTab('rejected')" class="dealer-tab {{ $activeTab === 'rejected' ? 'active' : '' }}">Rejected <span class="count">{{ $counts['rejected'] }}</span></button>
            </div>

            <div class="table-wrap">
                <table class="dealer-table">
                    <thead>
                        <tr>
                            <th>Dealer</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dealers as $dealer)
                            @php
                                $status = $statusResolver($dealer);
                                $statusClass = strtolower($status);
                                $avatarUrl = $dealer->avatar_path ? Storage::url($dealer->avatar_path) : 'https://i.pravatar.cc/60?img=' . (($dealer->id % 70) + 1);
                            @endphp
                            <tr wire:key="dealer-row-{{ $dealer->id }}">
                                <td>
                                    <div class="user-cell">
                                        <img src="{{ $avatarUrl }}" alt="{{ $dealer->name }}">
                                        <div class="dealer-meta">
                                            <span class="name">{{ $dealer->name }}</span>
                                            <small>{{ $dealer->username ?: 'No username' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="dealer-meta">
                                        <span>{{ $dealer->email ?: 'No email' }}</span>
                                        <small>{{ $dealer->mobile ?: 'No mobile' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-pill {{ $statusClass }}">
                                        <span class="dot-indicator"></span> {{ $status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-stack">
                                        <button type="button" wire:click="approveDealer({{ $dealer->id }})" class="action-btn approve">Approve</button>
                                        <button type="button" wire:click="rejectDealer({{ $dealer->id }})" class="action-btn reject">Reject</button>
                                        <button type="button" wire:click="markPending({{ $dealer->id }})" class="action-btn pending">Pending</button>
                                        <button type="button" wire:click="editDealer({{ $dealer->id }})" class="action-btn edit">Edit</button>
                                        <button type="button" wire:click="viewDealer({{ $dealer->id }})" class="action-btn view">View Details</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-note">No dealers found for this tab.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dealer-panel">
            @if ($selectedDealer)
                @php
                    $selectedStatus = $statusResolver($selectedDealer);
                    $selectedStatusClass = strtolower($selectedStatus);
                @endphp

                <div class="dealer-panel-header">
                    <img src="{{ $selectedAvatar }}" alt="{{ $selectedDealer->name }}">
                    <div>
                        <h3>{{ $selectedDealer->name }}</h3>
                        <p>{{ $selectedDealer->email ?: 'No email added' }}</p>
                    </div>
                </div>

                <div class="panel-badges">
                    <span class="status-pill {{ $selectedStatusClass }}"><span class="dot-indicator"></span>{{ $selectedStatus }}</span>
                    <span class="panel-chip">Group ID: {{ $selectedDealer->group_id }}</span>
                    <span class="panel-chip">Joined: {{ optional($selectedDealer->created_at)->format('d M Y') ?: '-' }}</span>
                </div>

                <div class="dealer-panel-actions">
                    <button type="button" wire:click="approveDealer({{ $selectedDealer->id }})" class="action-btn approve">Approve</button>
                    <button type="button" wire:click="rejectDealer({{ $selectedDealer->id }})" class="action-btn reject">Reject</button>
                    <button type="button" wire:click="markPending({{ $selectedDealer->id }})" class="action-btn pending">Pending</button>
                    <button type="button" wire:click="editDealer({{ $selectedDealer->id }})" class="action-btn edit">Edit</button>
                    <button type="button" wire:click="viewDealer({{ $selectedDealer->id }})" class="action-btn view">View Details</button>
                </div>

                @if ($panelMode === 'edit')
                    <form wire:submit="saveDealer" class="dealer-form">
                        <div class="dealer-form-card">
                            <label>Title</label>
                            <input type="text" wire:model.defer="title" placeholder="Mr / Ms / Dr">
                            @error('title') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="dealer-form-card">
                            <label>Username</label>
                            <input type="text" wire:model.defer="username" placeholder="Username">
                            @error('username') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="dealer-form-card">
                            <label>First Name</label>
                            <input type="text" wire:model.defer="firstname" placeholder="First name">
                            @error('firstname') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="dealer-form-card">
                            <label>Middle Name</label>
                            <input type="text" wire:model.defer="middlename" placeholder="Middle name">
                            @error('middlename') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="dealer-form-card">
                            <label>Last Name</label>
                            <input type="text" wire:model.defer="lastname" placeholder="Last name">
                            @error('lastname') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="dealer-form-card">
                            <label>Gender</label>
                            <select wire:model.defer="gender">
                                <option value="">Select gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                            @error('gender') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="dealer-form-card">
                            <label>Date of Birth</label>
                            <input type="date" wire:model.defer="date_of_birth">
                            @error('date_of_birth') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="dealer-form-card">
                            <label>Email</label>
                            <input type="email" wire:model.defer="email" placeholder="Email address">
                            @error('email') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="dealer-form-card">
                            <label>Mobile</label>
                            <input type="text" wire:model.defer="mobile" placeholder="Mobile number">
                            @error('mobile') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="dealer-form-card">
                            <label>Telephone</label>
                            <input type="text" wire:model.defer="telephone" placeholder="Telephone number">
                            @error('telephone') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="dealer-panel-actions" style="grid-column:1/-1;">
                            <button type="submit" class="primary-action">Save Dealer</button>
                            <button type="button" wire:click="viewDealer({{ $selectedDealer->id }})" class="primary-action alt">Cancel</button>
                        </div>
                    </form>
                @else
                    <div class="detail-grid">
                        <div class="detail-card"><strong>Username</strong><div>{{ $selectedDealer->username ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Mobile</strong><div>{{ $selectedDealer->mobile ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Telephone</strong><div>{{ $selectedDealer->telephone ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Gender</strong><div>{{ $selectedDealer->gender ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Date of Birth</strong><div>{{ optional($selectedDealer->date_of_birth)->format('d M Y') ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Activation Flag</strong><div>{{ $selectedDealer->activation ?: 'pending' }}</div></div>
                        <div class="detail-card"><strong>Created At</strong><div>{{ optional($selectedDealer->created_at)->format('d M Y h:i A') ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Last Updated</strong><div>{{ optional($selectedDealer->updated_at)->format('d M Y h:i A') ?: '-' }}</div></div>
                    </div>
                @endif
            @else
                <div class="empty-note">No dealer selected yet.</div>
            @endif
        </div>
    </div>
</section>
