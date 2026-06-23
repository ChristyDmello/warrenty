<?php

namespace App\Livewire\Employee\Dealers;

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
        return view('Employee.dealers.index', [
            'employee' => Auth::user(),
            'dealers' => User::query()->where('group_id', 3)->latest('id')->get(),
            'pageTitle' => 'Dealers',
            'pageSubtitle' => 'module access',
        ]);
    }
}
