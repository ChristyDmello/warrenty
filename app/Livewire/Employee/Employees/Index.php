<?php

namespace App\Livewire\Employee\Employees;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('Employee.layouts.app')]
class Index extends Component
{
    public function logout(): mixed
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return $this->redirectRoute('employee.login', navigate: true);
    }

    public function render()
    {
        return view('Employee.employees.index', [
            'employee' => Auth::user(),
            'employees' => User::query()->where('group_id', 2)->latest('id')->get(),
            'pageTitle' => 'Employees',
            'pageSubtitle' => 'module access',
        ]);
    }
}
