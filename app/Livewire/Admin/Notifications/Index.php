<?php

namespace App\Livewire\Admin\Notifications;

use App\Models\User;
use App\Models\WarrantyRegistration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('Admin.layouts.app')]
class Index extends Component
{
    protected function pendingDealers()
    {
        return User::query()
            ->where('group_id', 3)
            ->where(function (Builder $query): void {
                $query->where('activation', 'pending')
                    ->orWhere(function (Builder $fallbackQuery): void {
                        $fallbackQuery->where(function (Builder $emptyQuery): void {
                            $emptyQuery->whereNull('activation')
                                ->orWhere('activation', '');
                        })->where(function (Builder $inactiveQuery): void {
                            $inactiveQuery->whereNull('is_active')
                                ->orWhere('is_active', 0);
                        });
                    });
            })
            ->latest('id')
            ->get();
    }

    protected function pendingWarranties()
    {
        return WarrantyRegistration::query()
            ->with('dealer')
            ->where('status', 'pending')
            ->latest('id')
            ->get();
    }

    public function render()
    {
        $pendingDealers = $this->pendingDealers();
        $pendingWarranties = $this->pendingWarranties();

        return view('Admin.notifications.index', [
            'admin' => Auth::user(),
            'pendingDealers' => $pendingDealers,
            'pendingWarranties' => $pendingWarranties,
            'notificationCount' => $pendingDealers->count() + $pendingWarranties->count(),
            'pageTitle' => 'Notifications',
            'pageSubtitle' => 'pending approvals',
        ]);
    }
}
