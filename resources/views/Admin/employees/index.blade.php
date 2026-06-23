<section class="dashboard-content">
    @if (session('message'))
        <div class="flash-card">{{ session('message') }}</div>
    @endif

    <style>
        .employee-shell{display:grid;grid-template-columns:1.65fr 1fr;gap:24px}
        .employee-topbar,.employee-panel-header,.permission-head{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}
        .employee-tabs,.employee-panel-actions,.permission-grid{display:flex;gap:12px;flex-wrap:wrap}
        .employee-tab{border:1px solid var(--border);background:var(--surface-solid);color:var(--text-secondary);padding:12px 18px;border-radius:999px;font-weight:700;cursor:pointer}
        .employee-tab.active,.employee-tab:hover{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border-color:transparent}
        .employee-table-card,.employee-panel,.permission-card,.employee-form-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
        .employee-table-card,.employee-panel{padding:24px}
        .employee-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px}
        .employee-mini{padding:18px;border-radius:18px;background:var(--surface-solid);border:1px solid var(--border)}
        .employee-mini span{display:block;color:var(--text-muted);font-size:12px;text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px}
        .employee-mini strong{font-size:28px}
        .employee-search input,.employee-form-card input,.employee-form-card select{width:100%;border:1px solid var(--border);border-radius:14px;background:#fff;padding:13px 14px;font:inherit;color:var(--text-primary);outline:none}
        .employee-search{width:min(340px,100%)}
        .employee-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
        .employee-form-card{padding:16px;background:var(--surface-solid)}
        .employee-form-card label{display:block;margin-bottom:8px;font-size:13px;font-weight:700;color:var(--text-secondary)}
        .permission-stack{display:grid;gap:14px}
        .permission-card{padding:16px;background:var(--surface-solid)}
        .permission-grid label{display:inline-flex;align-items:center;gap:8px;padding:8px 10px;border-radius:12px;background:rgba(79,70,229,.06)}
        .employee-meta{display:flex;flex-direction:column;gap:4px}
        .employee-meta small,.helper-text{color:var(--text-muted)}
        .status-pill.active{color:#065f46;background:rgba(16,185,129,.12)}
        .status-pill.inactive{color:#991b1b;background:rgba(239,68,68,.12)}
        @media (max-width:1200px){.employee-shell{grid-template-columns:1fr}.employee-panel{order:-1}}
        @media (max-width:768px){.employee-form{grid-template-columns:1fr}}
    </style>

    <div class="hero-card">
        <div>
            <div class="eyebrow">Employee Control</div>
            <h1>Employee creation and DB-driven module permissions</h1>
            <p>Create employees, update their details, activate or deactivate accounts, and assign permissions for the `dealers` and `employees` modules directly from records stored in the database.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Total Employees</span><strong>{{ $counts['all'] }}</strong></div>
            <div class="hero-chip"><span>Active</span><strong>{{ $counts['active'] }}</strong></div>
            <div class="hero-chip"><span>Inactive</span><strong>{{ $counts['inactive'] }}</strong></div>
        </div>
    </div>

    <div class="employee-summary">
        <div class="employee-mini"><span>All Employees</span><strong>{{ $counts['all'] }}</strong></div>
        <div class="employee-mini"><span>Active Employees</span><strong>{{ $counts['active'] }}</strong></div>
        <div class="employee-mini"><span>Inactive Employees</span><strong>{{ $counts['inactive'] }}</strong></div>
    </div>

    <div class="employee-shell">
        <div class="employee-table-card">
            <div class="employee-topbar">
                <div>
                    <h3>Employee List</h3>
                    <p class="helper-text">Select any employee to review details and permissions, or create a new employee from the panel.</p>
                </div>
                <div class="employee-search">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name, username, email, mobile">
                </div>
            </div>

            <div class="employee-tabs" style="margin:20px 0 18px;">
                <button type="button" wire:click="setTab('all')" class="employee-tab {{ $activeTab === 'all' ? 'active' : '' }}">All</button>
                <button type="button" wire:click="setTab('active')" class="employee-tab {{ $activeTab === 'active' ? 'active' : '' }}">Active</button>
                <button type="button" wire:click="setTab('inactive')" class="employee-tab {{ $activeTab === 'inactive' ? 'active' : '' }}">Inactive</button>
                <button type="button" wire:click="createEmployee" class="employee-tab">Create Employee</button>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $employee)
                            <tr wire:key="employee-row-{{ $employee->id }}">
                                <td>
                                    <div class="employee-meta">
                                        <span>{{ $employee->name }}</span>
                                        <small>{{ $employee->username ?: 'No username' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="employee-meta">
                                        <span>{{ $employee->email ?: 'No email' }}</span>
                                        <small>{{ $employee->mobile ?: 'No mobile' }}</small>
                                    </div>
                                </td>
                                <td><span class="status-pill {{ $employee->is_active ? 'active' : 'inactive' }}">{{ $employee->is_active ? 'Active' : 'Inactive' }}</span></td>
                                <td>
                                    <div class="employee-panel-actions">
                                        <button type="button" wire:click="viewEmployee({{ $employee->id }})" class="action-btn view">View</button>
                                        <button type="button" wire:click="editEmployee({{ $employee->id }})" class="action-btn edit">Edit</button>
                                        @if ($employee->is_active)
                                            <button type="button" wire:click="deactivateEmployee({{ $employee->id }})" class="action-btn reject">Deactivate</button>
                                        @else
                                            <button type="button" wire:click="activateEmployee({{ $employee->id }})" class="action-btn approve">Activate</button>
                                        @endif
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

        <div class="employee-panel">
            <div class="employee-panel-header">
                <div>
                    <h3>
                        @if ($panelMode === 'create')
                            Create Employee
                        @else
                            {{ $selectedEmployee?->name ?: 'Employee Details' }}
                        @endif
                    </h3>
                    <p class="helper-text">Personal details, login access, and module permissions are managed together here.</p>
                </div>
                @if ($selectedEmployee && $panelMode !== 'create')
                    <span class="status-pill {{ $selectedEmployee->is_active ? 'active' : 'inactive' }}">{{ $selectedEmployee->is_active ? 'Active' : 'Inactive' }}</span>
                @endif
            </div>

            @if ($panelMode === 'details' && $selectedEmployee)
                <div class="detail-grid">
                    <div class="detail-card"><strong>Username</strong><div>{{ $selectedEmployee->username ?: '-' }}</div></div>
                    <div class="detail-card"><strong>Email</strong><div>{{ $selectedEmployee->email ?: '-' }}</div></div>
                    <div class="detail-card"><strong>Mobile</strong><div>{{ $selectedEmployee->mobile ?: '-' }}</div></div>
                    <div class="detail-card"><strong>Telephone</strong><div>{{ $selectedEmployee->telephone ?: '-' }}</div></div>
                    <div class="detail-card"><strong>Gender</strong><div>{{ $selectedEmployee->gender ?: '-' }}</div></div>
                    <div class="detail-card"><strong>Date of Birth</strong><div>{{ optional($selectedEmployee->date_of_birth)->format('d M Y') ?: '-' }}</div></div>
                </div>

                <div class="permission-stack">
                    @foreach ($modules as $module)
                        <div class="permission-card">
                            <div class="permission-head">
                                <strong>{{ $module->name }}</strong>
                                <span class="helper-text">{{ $module->slug }}</span>
                            </div>
                            <div class="permission-grid">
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
            @else
                <form wire:submit="saveEmployee" class="employee-form">
                    <div class="employee-form-card"><label>Title</label><input type="text" wire:model.defer="title">@error('title') <span class="field-error">{{ $message }}</span> @enderror</div>
                    <div class="employee-form-card"><label>Username</label><input type="text" wire:model.defer="username">@error('username') <span class="field-error">{{ $message }}</span> @enderror</div>
                    <div class="employee-form-card"><label>First Name</label><input type="text" wire:model.defer="firstname">@error('firstname') <span class="field-error">{{ $message }}</span> @enderror</div>
                    <div class="employee-form-card"><label>Middle Name</label><input type="text" wire:model.defer="middlename">@error('middlename') <span class="field-error">{{ $message }}</span> @enderror</div>
                    <div class="employee-form-card"><label>Last Name</label><input type="text" wire:model.defer="lastname">@error('lastname') <span class="field-error">{{ $message }}</span> @enderror</div>
                    <div class="employee-form-card"><label>Email</label><input type="email" wire:model.defer="email">@error('email') <span class="field-error">{{ $message }}</span> @enderror</div>
                    <div class="employee-form-card"><label>Mobile</label><input type="text" wire:model.defer="mobile">@error('mobile') <span class="field-error">{{ $message }}</span> @enderror</div>
                    <div class="employee-form-card"><label>Telephone</label><input type="text" wire:model.defer="telephone">@error('telephone') <span class="field-error">{{ $message }}</span> @enderror</div>
                    <div class="employee-form-card"><label>Gender</label><select wire:model.defer="gender"><option value="">Select gender</option><option value="Male">Male</option><option value="Female">Female</option><option value="Other">Other</option></select>@error('gender') <span class="field-error">{{ $message }}</span> @enderror</div>
                    <div class="employee-form-card"><label>Date of Birth</label><input type="date" wire:model.defer="date_of_birth">@error('date_of_birth') <span class="field-error">{{ $message }}</span> @enderror</div>
                    <div class="employee-form-card"><label>Password {{ $panelMode === 'edit' ? '(leave blank to keep current)' : '' }}</label><input type="password" wire:model.defer="password">@error('password') <span class="field-error">{{ $message }}</span> @enderror</div>
                    <div class="employee-form-card"><label>Confirm Password</label><input type="password" wire:model.defer="password_confirmation">@error('password_confirmation') <span class="field-error">{{ $message }}</span> @enderror</div>

                    <div class="employee-form-card" style="grid-column:1/-1;">
                        <label>Module Permissions</label>
                        <div class="permission-stack">
                            @foreach ($modules as $module)
                                <div class="permission-card">
                                    <div class="permission-head">
                                        <strong>{{ $module->name }}</strong>
                                        <span class="helper-text">{{ $module->slug }}</span>
                                    </div>
                                    <div class="permission-grid">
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

                    <div class="employee-panel-actions" style="grid-column:1/-1;">
                        <button type="submit" class="primary-action">{{ $panelMode === 'create' ? 'Create Employee' : 'Save Employee' }}</button>
                        @if ($selectedEmployee)
                            <button type="button" wire:click="viewEmployee({{ $selectedEmployee->id }})" class="primary-action alt">Cancel</button>
                        @endif
                    </div>
                </form>
            @endif
        </div>
    </div>
</section>
