<?php

namespace App\Livewire\Admin\Employees;

use App\Models\Module;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('Admin.layouts.app')]
class Show extends Component
{
    public ?User $employee = null;

    public bool $isEditing = false;
    public bool $isCreating = false;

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

    public function mount(?int $employeeId = null): void
    {
        $this->permissions = $this->defaultPermissions();

        if ($employeeId) {
            $this->employee = $this->findEmployeeOrFail($employeeId);
            $this->fillForm($this->employee);
            return;
        }

        $this->isCreating = true;
        $this->isEditing = true;
    }

    public function editEmployee(): void
    {
        if (! $this->employee) {
            return;
        }

        $this->isEditing = true;
    }

    public function cancelEdit(): mixed
    {
        if ($this->isCreating) {
            return $this->redirectRoute('admin.employees', navigate: true);
        }

        $this->isEditing = false;
        $this->fillForm($this->employee?->fresh());

        return null;
    }

    public function activateEmployee(): void
    {
        if (! $this->employee) {
            return;
        }

        $this->employee->update([
            'is_active' => 1,
            'activation' => 'approved',
            'updated_by' => Auth::id(),
        ]);

        $this->employee = $this->employee->fresh();
        session()->flash('message', 'Employee activated successfully.');
    }

    public function deactivateEmployee(): void
    {
        if (! $this->employee) {
            return;
        }

        $this->employee->update([
            'is_active' => 0,
            'activation' => 'inactive',
            'updated_by' => Auth::id(),
        ]);

        $this->employee = $this->employee->fresh();
        session()->flash('message', 'Employee deactivated successfully.');
    }

    public function saveEmployee(): mixed
    {
        $validated = $this->validate([
            'title' => ['nullable', 'string', 'max:45'],
            'firstname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:45'],
            'lastname' => ['nullable', 'string', 'max:45'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($this->employee?->id)],
            'email' => ['nullable', 'email', 'max:45', Rule::unique('users', 'email')->ignore($this->employee?->id)],
            'mobile' => ['nullable', 'string', 'max:45'],
            'telephone' => ['nullable', 'string', 'max:45'],
            'gender' => ['nullable', 'string', 'max:45'],
            'date_of_birth' => ['nullable', 'date'],
            'password' => [$this->isCreating ? 'required' : 'nullable', 'string', 'min:6', 'same:password_confirmation'],
            'password_confirmation' => [$this->isCreating ? 'required' : 'nullable', 'string'],
        ], [
            'password.same' => 'Password confirmation does not match.',
        ]);

        $adminId = Auth::id();

        if ($this->isCreating) {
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

            session()->flash('message', 'Employee created successfully.');

            return $this->redirectRoute('admin.employees.show', ['employeeId' => $employee->id], navigate: true);
        }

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

        $this->employee?->update($payload);
        $this->syncPermissions($this->employee);

        $this->employee = $this->employee?->fresh();
        $this->isEditing = false;
        $this->fillForm($this->employee);
        session()->flash('message', 'Employee details updated successfully.');

        return null;
    }

    protected function findEmployeeOrFail(int $employeeId): User
    {
        return User::query()->where('group_id', 2)->findOrFail($employeeId);
    }

    protected function fillForm(?User $employee): void
    {
        if (! $employee) {
            return;
        }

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

    protected function syncPermissions(?User $employee): void
    {
        if (! $employee) {
            return;
        }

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

    public function render()
    {
        return view('Admin.employees.show', [
            'admin' => Auth::user(),
            'employee' => $this->employee,
            'modules' => Module::query()->where('is_active', 1)->orderBy('sort_order')->get(),
            'pageTitle' => $this->isCreating ? 'Create Employee' : 'Employee Details',
            'pageSubtitle' => $this->isCreating ? 'new employee record' : ($this->employee?->name ?? 'employee'),
        ]);
    }
}
