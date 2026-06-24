<?php

namespace App\Livewire\Dealer\Warranties;

use App\Models\WarrantyRegistration;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('Dealer.layouts.app')]
class Index extends Component
{
    public string $search = '';
    public string $status = 'all';
    public string $sort = 'desc';

    public function updated($name): void
    {
        if (! in_array($name, ['search', 'status', 'sort'], true)) {
            return;
        }
    }

    protected function query()
    {
        $query = WarrantyRegistration::query()->where('dealer_id', Auth::id());

        if ($this->search !== '') {
            $query->where(function ($builder): void {
                $builder->where('warranty_id', 'like', '%' . $this->search . '%')
                    ->orWhere('product_name', 'like', '%' . $this->search . '%')
                    ->orWhere('customer_name', 'like', '%' . $this->search . '%')
                    ->orWhere('customer_mobile_number', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->status !== 'all') {
            if ($this->status === 'approved') {
                $query->whereIn('status', ['active', 'expired']);
            } else {
                $query->where('status', $this->status);
            }
        }

        return $query->orderBy('created_at', $this->sort === 'asc' ? 'asc' : 'desc');
    }

    protected function approvalStatusFor(WarrantyRegistration $warranty): string
    {
        return match ($warranty->status) {
            'pending' => 'Pending',
            'rejected' => 'Rejected',
            default => 'Approved',
        };
    }

    protected function approvalStatusClassFor(WarrantyRegistration $warranty): string
    {
        return strtolower($this->approvalStatusFor($warranty));
    }

    protected function coverageStatusFor(WarrantyRegistration $warranty): string
    {
        return match ($warranty->status) {
            'expired' => 'Expired',
            'pending' => 'Pending',
            'rejected' => 'Rejected',
            default => 'Active',
        };
    }

    protected function coverageStatusClassFor(WarrantyRegistration $warranty): string
    {
        return match ($warranty->status) {
            'expired', 'rejected' => 'expired',
            'pending' => 'pending',
            default => 'active',
        };
    }

    public function render()
    {
        $warranties = $this->query()->get();

        return view('Dealer.warranties.index', [
            'dealer' => Auth::user(),
            'warranties' => $warranties,
            'counts' => [
                'all' => WarrantyRegistration::query()->where('dealer_id', Auth::id())->count(),
                'active' => WarrantyRegistration::query()->where('dealer_id', Auth::id())->where('status', 'active')->count(),
                'expired' => WarrantyRegistration::query()->where('dealer_id', Auth::id())->where('status', 'expired')->count(),
                'pending' => WarrantyRegistration::query()->where('dealer_id', Auth::id())->where('status', 'pending')->count(),
                'rejected' => WarrantyRegistration::query()->where('dealer_id', Auth::id())->where('status', 'rejected')->count(),
            ],
            'approvalResolver' => fn (WarrantyRegistration $warranty): string => $this->approvalStatusFor($warranty),
            'approvalClassResolver' => fn (WarrantyRegistration $warranty): string => $this->approvalStatusClassFor($warranty),
            'coverageResolver' => fn (WarrantyRegistration $warranty): string => $this->coverageStatusFor($warranty),
            'coverageClassResolver' => fn (WarrantyRegistration $warranty): string => $this->coverageStatusClassFor($warranty),
            'pageTitle' => 'Warranty List',
            'pageSubtitle' => 'manage registrations',
        ]);
    }
}
