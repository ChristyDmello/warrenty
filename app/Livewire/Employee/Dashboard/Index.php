<?php

namespace App\Livewire\Employee\Dashboard;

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
        return view('Employee.dashboard.index', [
            'employee' => Auth::user(),
            'pageTitle' => 'Employee Dashboard',
            'pageSubtitle' => 'overview',
        ]);
    }
}
