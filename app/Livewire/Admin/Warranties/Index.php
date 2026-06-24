<?php

namespace App\Livewire\Admin\Warranties;

use App\Models\WarrantyRegistration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('Admin.layouts.app')]
class Index extends Component
{
    public string $activeTab = 'all';
    public string $search = '';
    public string $dateFrom = '';
    public string $dateTo = '';
    public string $sort = 'desc';

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['all', 'pending', 'approved', 'rejected'], true)) {
            $this->activeTab = $tab;
        }
    }

    protected function warrantyQuery(): Builder
    {
        return WarrantyRegistration::query()
            ->with('dealer')
            ->when($this->activeTab === 'pending', fn (Builder $query) => $query->where('status', 'pending'))
            ->when($this->activeTab === 'approved', fn (Builder $query) => $query->whereIn('status', ['active', 'expired']))
            ->when($this->activeTab === 'rejected', fn (Builder $query) => $query->where('status', 'rejected'))
            ->when($this->search !== '', function (Builder $query): void {
                $term = '%' . trim($this->search) . '%';
                $query->where(function (Builder $searchQuery) use ($term): void {
                    $searchQuery->where('warranty_id', 'like', $term)
                        ->orWhere('product_name', 'like', $term)
                        ->orWhere('customer_name', 'like', $term)
                        ->orWhere('product_serial_number', 'like', $term);
                });
            })
            ->when($this->dateFrom !== '', fn (Builder $query) => $query->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo !== '', fn (Builder $query) => $query->whereDate('created_at', '<=', $this->dateTo))
            ->orderByRaw('CASE WHEN status = "pending" THEN 0 WHEN status = "rejected" THEN 2 ELSE 1 END')
            ->orderBy('created_at', $this->sort === 'asc' ? 'asc' : 'desc');
    }

    protected function warrantyCounts(): array
    {
        return [
            'all' => WarrantyRegistration::query()->count(),
            'pending' => WarrantyRegistration::query()->where('status', 'pending')->count(),
            'approved' => WarrantyRegistration::query()->whereIn('status', ['active', 'expired'])->count(),
            'rejected' => WarrantyRegistration::query()->where('status', 'rejected')->count(),
        ];
    }

    protected function statusFor(WarrantyRegistration $warranty): string
    {
        return match ($warranty->status) {
            'rejected' => 'Rejected',
            'pending' => 'Pending',
            default => 'Approved',
        };
    }

    public function render()
    {
        return view('Admin.warranties.index', [
            'admin' => Auth::user(),
            'warranties' => $this->warrantyQuery()->get(),
            'counts' => $this->warrantyCounts(),
            'pageTitle' => 'Warranties',
            'pageSubtitle' => 'approval and review',
            'statusResolver' => fn (WarrantyRegistration $warranty): string => $this->statusFor($warranty),
        ]);
    }
}
