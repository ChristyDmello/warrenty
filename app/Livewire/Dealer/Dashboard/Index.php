<?php

namespace App\Livewire\Dealer\Dashboard;

use App\Models\WarrantyRegistration;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('Dealer.layouts.app')]
class Index extends Component
{
    public function logout(): mixed
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return $this->redirectRoute('dealer.login', navigate: true);
    }

    public function render()
    {
        $dealer = Auth::user();
        $baseQuery = WarrantyRegistration::query()->where('dealer_id', $dealer->id);

        return view('Dealer.dashboard.index', [
            'dealer' => $dealer,
            'totalWarranties' => (clone $baseQuery)->count(),
            'activeWarranties' => (clone $baseQuery)->where('status', 'active')->count(),
            'expiredWarranties' => (clone $baseQuery)->where('status', 'expired')->count(),
            'recentWarranties' => (clone $baseQuery)->latest()->take(5)->get(),
            'pageTitle' => 'Dealer Dashboard',
            'pageSubtitle' => 'overview',
        ]);
    }
}
