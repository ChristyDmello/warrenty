<?php

namespace App\Livewire\Admin\Dashboard;

use App\Models\User;
use App\Models\WarrantyRegistration;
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
            'stats' => [
                'dealers' => User::query()->where('group_id', 3)->count(),
                'pendingDealers' => User::query()->where('group_id', 3)->where(function ($query): void {
                    $query->where('activation', 'pending')
                        ->orWhere(function ($fallback): void {
                            $fallback->where(function ($empty): void {
                                $empty->whereNull('activation')->orWhere('activation', '');
                            })->where(function ($inactive): void {
                                $inactive->whereNull('is_active')->orWhere('is_active', 0);
                            });
                        });
                })->count(),
                'employees' => User::query()->where('group_id', 2)->count(),
                'activeEmployees' => User::query()->where('group_id', 2)->where('is_active', 1)->count(),
                'warranties' => WarrantyRegistration::query()->count(),
                'pendingWarranties' => WarrantyRegistration::query()->where('status', 'pending')->count(),
                'approvedWarranties' => WarrantyRegistration::query()->whereIn('status', ['active', 'expired'])->count(),
                'rejectedWarranties' => WarrantyRegistration::query()->where('status', 'rejected')->count(),
            ],
            'recentDealers' => User::query()->where('group_id', 3)->latest('id')->limit(5)->get(),
            'recentEmployees' => User::query()->where('group_id', 2)->latest('id')->limit(5)->get(),
            'recentWarranties' => WarrantyRegistration::query()->with('dealer')->latest('id')->limit(5)->get(),
        ]);
    }
}
