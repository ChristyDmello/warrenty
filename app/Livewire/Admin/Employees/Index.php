<?php

namespace App\Livewire\Admin\Employees;

use App\Models\Module;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('Admin.layouts.app')]
class Index extends Component
{
    public string $activeTab = 'all';
    public string $search = '';
    public ?int $selectedEmployeeId = null;
    public string $panelMode = 'details';

    public string $title = '';
    public string $firstname = '';
    public string $middlename = '';
    public string $lastname = '';
    public string $username = '';
    public string $email = '';
    public string $mobile = '';
    public string $telephone = '';
    public ?string $gender = null;
    public ?string $date_of_birth = null;
    public string $password = '';
    public string $password_confirmation = '';
    public array $permissions = [];

    public function mount(): void
    {
        $this->permissions = $this->defaultPermissions();

        $firstEmployeeId = User::query()
            ->where('group_id', 2)
            ->orderByDesc('id')
            ->value('id');

        if ($firstEmployeeId) {
            $this->loadEmployee((int) $firstEmployeeId, 'details');
        }
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['all', 'active', 'inactive'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function viewEmployee(int $employeeId): void
    {
        $this->loadEmployee($employeeId, 'details');
    }

    public function editEmployee(int $employeeId): void
    {
        $this->loadEmployee($employeeId, 'edit');
    }

    public function createEmployee(): void
    {
        $this->resetForm();
        $this->selectedEmployeeId = null;
        $this->panelMode = 'create';
    }

    public function activateEmployee(int $employeeId): void
    {
        $employee = $this->findEmployeeOrFail($employeeId);

        $employee->update([
            'is_active' => 1,
            'activation' => 'approved',
            'updated_by' => Auth::id(),
        ]);

        $this->loadEmployee($employeeId, 'details');
        session()->flash('message', 'Employee activated successfully.');
    }

    public function deactivateEmployee(int $employeeId): void
    {
        $employee = $this->findEmployeeOrFail($employeeId);

        $employee->update([
            'is_active' => 0,
            'activation' => 'inactive',
            'updated_by' => Auth::id(),
        ]);

        $this->loadEmployee($employeeId, 'details');
        session()->flash('message', 'Employee deactivated successfully.');
    }

    public function saveEmployee(): void
    {
        $adminId = Auth::id();

        $validated = $this->validate([
            'title' => ['nullable', 'string', 'max:45'],
            'firstname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:45'],
            'lastname' => ['nullable', 'string', 'max:45'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($this->selectedEmployeeId)],
            'email' => ['nullable', 'email', 'max:45', Rule::unique('users', 'email')->ignore($this->selectedEmployeeId)],
            'mobile' => ['nullable', 'string', 'max:45'],
            'telephone' => ['nullable', 'string', 'max:45'],
            'gender' => ['nullable', 'string', 'max:45'],
            'date_of_birth' => ['nullable', 'date'],
            'password' => [$this->panelMode === 'create' ? 'required' : 'nullable', 'string', 'min:6', 'same:password_confirmation'],
            'password_confirmation' => [$this->panelMode === 'create' ? 'required' : 'nullable', 'string'],
        ], [
            'password.same' => 'Password confirmation does not match.',
        ]);

        if ($this->panelMode === 'create') {
            $employee = User::query()->create([
                'group_id' => 2,
                'title' => $validated['title'] ?: null,
                'firstname' => $validated['firstname'],
                'middlename' => $validated['middlename'] ?: null,
                'lastname' => $validated['lastname'] ?: null,
                'username' => $validated['username'],
                'email' => $validated['email'] ?: null,
                'mobile' => $validated['mobile'] ?: null,
                'telephone' => $validated['telephone'] ?: null,
                'gender' => $validated['gender'] ?: null,
                'date_of_birth' => $validated['date_of_birth'] ?: null,
                'password' => Hash::make($validated['password']),
                'is_active' => 1,
                'activation' => 'approved',
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ]);

            $this->syncPermissions($employee);
            $this->loadEmployee($employee->id, 'details');
            session()->flash('message', 'Employee created successfully.');

            return;
        }

        $employee = $this->findEmployeeOrFail((int) $this->selectedEmployeeId);

        $payload = [
            'title' => $validated['title'] ?: null,
            'firstname' => $validated['firstname'],
            'middlename' => $validated['middlename'] ?: null,
            'lastname' => $validated['lastname'] ?: null,
            'username' => $validated['username'],
            'email' => $validated['email'] ?: null,
            'mobile' => $validated['mobile'] ?: null,
            'telephone' => $validated['telephone'] ?: null,
            'gender' => $validated['gender'] ?: null,
            'date_of_birth' => $validated['date_of_birth'] ?: null,
            'updated_by' => $adminId,
        ];

        if ($validated['password'] !== '') {
            $payload['password'] = Hash::make($validated['password']);
        }

        $employee->update($payload);
        $this->syncPermissions($employee);
        $this->loadEmployee($employee->id, 'details');
        session()->flash('message', 'Employee details updated successfully.');
    }

    protected function employeeQuery(): Builder
    {
        return User::query()
            ->where('group_id', 2)
            ->when($this->activeTab === 'active', fn (Builder $query) => $query->where('is_active', 1))
            ->when($this->activeTab === 'inactive', fn (Builder $query) => $query->where(function (Builder $inner): void {
                $inner->whereNull('is_active')->orWhere('is_active', 0);
            }))
            ->when($this->search !== '', function (Builder $query): void {
                $term = '%' . trim($this->search) . '%';
                $query->where(function (Builder $searchQuery) use ($term): void {
                    $searchQuery->where('firstname', 'like', $term)
                        ->orWhere('lastname', 'like', $term)
                        ->orWhere('username', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('mobile', 'like', $term);
                });
            })
            ->latest('id');
    }

    protected function employeeCounts(): array
    {
        return [
            'all' => User::query()->where('group_id', 2)->count(),
            'active' => User::query()->where('group_id', 2)->where('is_active', 1)->count(),
            'inactive' => User::query()->where('group_id', 2)->where(function (Builder $query): void {
                $query->whereNull('is_active')->orWhere('is_active', 0);
            })->count(),
        ];
    }

    protected function loadEmployee(int $employeeId, string $mode = 'details'): void
    {
        $employee = $this->findEmployeeOrFail($employeeId);

        $this->selectedEmployeeId = $employee->id;
        $this->panelMode = $mode;
        $this->title = (string) ($employee->title ?? '');
        $this->firstname = (string) ($employee->firstname ?? '');
        $this->middlename = (string) ($employee->middlename ?? '');
        $this->lastname = (string) ($employee->lastname ?? '');
        $this->username = (string) ($employee->username ?? '');
        $this->email = (string) ($employee->email ?? '');
        $this->mobile = (string) ($employee->mobile ?? '');
        $this->telephone = (string) ($employee->telephone ?? '');
        $this->gender = $employee->gender;
        $this->date_of_birth = optional($employee->date_of_birth)->format('Y-m-d');
        $this->password = '';
        $this->password_confirmation = '';
        $this->permissions = $this->permissionsForEmployee($employee);
        $this->resetErrorBag();
    }

    protected function findEmployeeOrFail(int $employeeId): User
    {
        return User::query()->where('group_id', 2)->findOrFail($employeeId);
    }

    protected function permissionsForEmployee(User $employee): array
    {
        $permissions = $this->defaultPermissions();

        foreach ($employee->modulePermissions()->with('module')->get() as $permission) {
            if (! $permission->module) {
                continue;
            }

            $permissions[$permission->module->slug] = [
                'view' => (bool) $permission->can_view,
                'create' => (bool) $permission->can_create,
                'update' => (bool) $permission->can_update,
                'delete' => (bool) $permission->can_delete,
                'global' => (bool) $permission->can_global,
            ];
        }

        return $permissions;
    }

    protected function defaultPermissions(): array
    {
        return Module::query()
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get()
            ->mapWithKeys(fn (Module $module) => [
                $module->slug => [
                    'view' => false,
                    'create' => false,
                    'update' => false,
                    'delete' => false,
                    'global' => false,
                ],
            ])->all();
    }

    protected function syncPermissions(User $employee): void
    {
        $modules = Module::query()->where('is_active', 1)->get();

        foreach ($modules as $module) {
            $modulePermissions = $this->permissions[$module->slug] ?? [];

            $employee->modulePermissions()->updateOrCreate(
                ['module_id' => $module->id],
                [
                    'can_view' => ! empty($modulePermissions['view']),
                    'can_create' => ! empty($modulePermissions['create']),
                    'can_update' => ! empty($modulePermissions['update']),
                    'can_delete' => ! empty($modulePermissions['delete']),
                    'can_global' => ! empty($modulePermissions['global']),
                ]
            );
        }
    }

    protected function resetForm(): void
    {
        $this->title = '';
        $this->firstname = '';
        $this->middlename = '';
        $this->lastname = '';
        $this->username = '';
        $this->email = '';
        $this->mobile = '';
        $this->telephone = '';
        $this->gender = null;
        $this->date_of_birth = null;
        $this->password = '';
        $this->password_confirmation = '';
        $this->permissions = $this->defaultPermissions();
        $this->resetErrorBag();
    }

    public function render()
    {
        $employees = $this->employeeQuery()->get();
        $selectedEmployee = $this->selectedEmployeeId
            ? $employees->firstWhere('id', $this->selectedEmployeeId) ?? $this->findEmployeeOrFail($this->selectedEmployeeId)
            : $employees->first();

        return view('Admin.employees.index', [
            'admin' => Auth::user(),
            'employees' => $employees,
            'counts' => $this->employeeCounts(),
            'selectedEmployee' => $selectedEmployee,
            'modules' => Module::query()->where('is_active', 1)->orderBy('sort_order')->get(),
            'pageTitle' => 'Employees',
            'pageSubtitle' => 'permissions and management',
        ]);
    }
}
