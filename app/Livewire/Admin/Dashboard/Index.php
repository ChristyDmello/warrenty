<?php

namespace App\Livewire\Admin\Dashboard;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('Admin.layouts.app')]
class Index extends Component
{
    public function logout(): mixed
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return $this->redirectRoute('admin.login', navigate: true);
    }

    public function render()
    {
        return view('Admin.dashboard.index', [
            'admin' => Auth::user(),
        ]);
    }
}
