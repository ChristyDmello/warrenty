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
            .panel-icon-actions{display:flex;gap:10px;flex-wrap:wrap}
            .icon-action{width:44px;height:44px;display:inline-flex;align-items:center;justify-content:center;border-radius:14px;border:1px solid var(--border);background:var(--surface-solid);color:var(--text-primary);font-size:16px}
            .icon-action:hover{background:rgba(252,165,165,.18);color:var(--primary)}
            .back-link{display:inline-flex;align-items:center;gap:8px;color:var(--text-secondary);font-weight:700;padding:10px 14px;border-radius:14px;background:var(--surface-solid);border:1px solid var(--border);width:max-content}
            .back-link:hover{color:var(--text-primary)}
            .record-subtitle{color:var(--text-muted);margin-top:4px}
            .permission-stack{display:grid;gap:14px}
            .permission-card{padding:16px;background:var(--surface-solid);border:1px solid var(--border);border-radius:18px}
            .permission-grid{display:flex;gap:12px;flex-wrap:wrap}
            .permission-grid label{display:inline-flex;align-items:center;gap:8px;padding:8px 10px;border-radius:12px;background:rgba(79,70,229,.06)}
            .section-title{font-size:15px;font-weight:800;margin-bottom:2px}
            @media (max-width:900px){.record-hero,.record-meta{grid-template-columns:1fr}}
            @media (max-width:768px){.details-shell{grid-template-columns:1fr}}
        </style>

        <div class="record-shell">
            <a href="{{ route('admin.employees') }}" class="back-link">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Employee List</span>
            </a>

            <div class="record-hero">
                <div>
                    <h3>{{ $employee?->name ?: 'Create Employee' }}</h3>
                    <p class="record-subtitle">{{ $employee ? 'Update profile details and permissions.' : 'Add a new employee account with module permissions.' }}</p>
                    @if ($employee)
                        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;">
                            <span class="status-pill {{ $employee->is_active ? 'active' : 'inactive' }}">{{ $employee->is_active ? 'Active' : 'Inactive' }}</span>
                        </div>
                    @endif
                </div>
                <div class="panel-icon-actions">
                    @if ($employee && ! $isEditing)
                        <button type="button" wire:click="editEmployee" class="icon-action" aria-label="Edit employee">
                            <i class="fas fa-pen"></i>
                        </button>
                        @if ($employee->is_active)
                            <button type="button" wire:click="deactivateEmployee" class="icon-action" aria-label="Deactivate employee">
                                <i class="fas fa-user-slash"></i>
                            </button>
                        @else
                            <button type="button" wire:click="activateEmployee" class="icon-action" aria-label="Activate employee">
                                <i class="fas fa-user-check"></i>
                            </button>
                        @endif
                    @endif
                </div>
            </div>

            @if ($employee)
                <div class="record-meta">
                    <div class="record-chip"><span>Username</span><strong>{{ $employee->username ?: '-' }}</strong></div>
                    <div class="record-chip"><span>Email</span><strong>{{ $employee->email ?: '-' }}</strong></div>
                    <div class="record-chip"><span>Mobile</span><strong>{{ $employee->mobile ?: '-' }}</strong></div>
                </div>
            @endif

            @if ($isEditing)
                <form wire:submit="saveEmployee" class="warranty-form-grid">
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
                <div class="form-card"><label>Password {{ $employee ? '(leave blank to keep current)' : '' }}</label><input type="password" wire:model.defer="password">@error('password') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Confirm Password</label><input type="password" wire:model.defer="password_confirmation">@error('password_confirmation') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card full-span">
                    <label>Module Permissions</label>
                    <div class="permission-stack">
                        @foreach ($modules as $module)
                            <div class="permission-card">
                                <strong>{{ $module->name }}</strong>
                                <div class="permission-grid" style="margin-top:12px;">
                                    @foreach (['view', 'create', 'update', 'delete', 'global'] as $ability)
                                        <label>
                                            <input type="checkbox" wire:model.defer="permissions.{{ $module->slug }}.{{ $ability }}">
                                            {{ ucfirst($ability) }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="form-actions full-span">
                    <button type="submit" class="primary-action">{{ $employee ? 'Save Changes' : 'Create Employee' }}</button>
                    <button type="button" wire:click="cancelEdit" class="secondary-action">Cancel</button>
                </div>
                </form>
            @elseif ($employee)
                <div>
                    <div class="section-title">Employee Details</div>
                    <p class="record-subtitle">Core profile information and permissions presented in a cleaner admin view.</p>
                </div>
                <div class="details-shell">
                <div class="detail-card"><strong>Username</strong><div>{{ $employee->username ?: '-' }}</div></div>
                <div class="detail-card"><strong>Email</strong><div>{{ $employee->email ?: '-' }}</div></div>
                <div class="detail-card"><strong>Mobile</strong><div>{{ $employee->mobile ?: '-' }}</div></div>
                <div class="detail-card"><strong>Telephone</strong><div>{{ $employee->telephone ?: '-' }}</div></div>
                <div class="detail-card"><strong>Gender</strong><div>{{ $employee->gender ?: '-' }}</div></div>
                <div class="detail-card"><strong>Date of Birth</strong><div>{{ optional($employee->date_of_birth)->format('d M Y') ?: '-' }}</div></div>
                </div>

                <div class="permission-stack">
                    @foreach ($modules as $module)
                        <div class="permission-card">
                            <strong>{{ $module->name }}</strong>
                            <div class="permission-grid" style="margin-top:12px;">
                                @foreach (['view', 'create', 'update', 'delete', 'global'] as $ability)
                                    <label>
                                        <input type="checkbox" disabled {{ ! empty($permissions[$module->slug][$ability]) ? 'checked' : '' }}>
                                        {{ ucfirst($ability) }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
