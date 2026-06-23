<?php

namespace App\Livewire\Admin\Warranties;

use App\Models\WarrantyRegistration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('Admin.layouts.app')]
class Index extends Component
{
    use WithFileUploads;

    public string $activeTab = 'all';
    public string $search = '';
    public ?int $selectedWarrantyId = null;
    public string $panelMode = 'details';

    public string $product_serial_number = '';
    public string $product_name = '';
    public string $model_number = '';
    public string $customer_name = '';
    public string $customer_mobile_number = '';
    public string $customer_email = '';
    public ?string $purchase_date = null;
    public ?string $warranty_start_date = null;
    public ?string $warranty_end_date = null;
    public string $notes = '';
    public $invoice = null;

    public function mount(): void
    {
        $firstWarrantyId = WarrantyRegistration::query()->latest('id')->value('id');

        if ($firstWarrantyId) {
            $this->loadWarranty((int) $firstWarrantyId, 'details');
        }
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['all', 'pending', 'approved', 'rejected'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function viewWarranty(int $warrantyId): void
    {
        $this->loadWarranty($warrantyId, 'details');
    }

    public function editWarranty(int $warrantyId): void
    {
        $this->loadWarranty($warrantyId, 'edit');
    }

    public function approveWarranty(int $warrantyId): void
    {
        $warranty = $this->findWarrantyOrFail($warrantyId);
        $status = optional($warranty->warranty_end_date)->isPast() ? 'expired' : 'active';

        $warranty->update([
            'status' => $status,
        ]);

        $this->loadWarranty($warrantyId, $this->selectedWarrantyId === $warrantyId ? $this->panelMode : 'details');
        session()->flash('message', 'Warranty approved successfully.');
    }

    public function rejectWarranty(int $warrantyId): void
    {
        $warranty = $this->findWarrantyOrFail($warrantyId);

        $warranty->update([
            'status' => 'rejected',
        ]);

        $this->loadWarranty($warrantyId, $this->selectedWarrantyId === $warrantyId ? $this->panelMode : 'details');
        session()->flash('message', 'Warranty rejected successfully.');
    }

    public function markPending(int $warrantyId): void
    {
        $warranty = $this->findWarrantyOrFail($warrantyId);

        $warranty->update([
            'status' => 'pending',
        ]);

        $this->loadWarranty($warrantyId, $this->selectedWarrantyId === $warrantyId ? $this->panelMode : 'details');
        session()->flash('message', 'Warranty moved to pending.');
    }

    public function saveWarranty(): void
    {
        $warranty = $this->findWarrantyOrFail((int) $this->selectedWarrantyId);

        $validated = $this->validate([
            'product_serial_number' => ['required', 'string', 'max:120'],
            'product_name' => ['required', 'string', 'max:150'],
            'model_number' => ['nullable', 'string', 'max:120'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_mobile_number' => ['required', 'digits_between:10,15'],
            'customer_email' => ['nullable', 'email', 'max:120'],
            'purchase_date' => ['required', 'date'],
            'warranty_start_date' => ['required', 'date', 'after_or_equal:purchase_date'],
            'warranty_end_date' => ['required', 'date', 'after:warranty_start_date'],
            'notes' => ['nullable', 'string'],
            'invoice' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $payload = $validated;
        unset($payload['invoice']);

        if ($warranty->status !== 'rejected' && $warranty->status !== 'pending') {
            $payload['status'] = now()->parse($validated['warranty_end_date'])->isPast() ? 'expired' : 'active';
        }

        if ($this->invoice) {
            if ($warranty->invoice_path && Storage::disk('public')->exists($warranty->invoice_path)) {
                Storage::disk('public')->delete($warranty->invoice_path);
            }

            $path = $this->invoice->store('dealer/invoices', 'public');
            $payload['invoice_path'] = $path;
            $payload['invoice_name'] = basename($path);
        }

        $warranty->update($payload);

        $this->invoice = null;
        $this->loadWarranty($warranty->id, 'details');
        session()->flash('message', 'Warranty details updated successfully.');
    }

    public function logout(): mixed
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return $this->redirectRoute('admin.login', navigate: true);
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
            ->orderByRaw('CASE WHEN status = "pending" THEN 0 WHEN status = "rejected" THEN 2 ELSE 1 END')
            ->latest('id');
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

    protected function loadWarranty(int $warrantyId, string $mode = 'details'): void
    {
        $warranty = $this->findWarrantyOrFail($warrantyId);

        $this->selectedWarrantyId = $warranty->id;
        $this->panelMode = $mode;
        $this->product_serial_number = $warranty->product_serial_number;
        $this->product_name = $warranty->product_name;
        $this->model_number = (string) ($warranty->model_number ?? '');
        $this->customer_name = $warranty->customer_name;
        $this->customer_mobile_number = $warranty->customer_mobile_number;
        $this->customer_email = (string) ($warranty->customer_email ?? '');
        $this->purchase_date = optional($warranty->purchase_date)->format('Y-m-d');
        $this->warranty_start_date = optional($warranty->warranty_start_date)->format('Y-m-d');
        $this->warranty_end_date = optional($warranty->warranty_end_date)->format('Y-m-d');
        $this->notes = (string) ($warranty->notes ?? '');
        $this->invoice = null;
        $this->resetErrorBag();
    }

    protected function findWarrantyOrFail(int $warrantyId): WarrantyRegistration
    {
        return WarrantyRegistration::query()
            ->with('dealer')
            ->findOrFail($warrantyId);
    }

    protected function statusFor(WarrantyRegistration $warranty): string
    {
        return match ($warranty->status) {
            'rejected' => 'Rejected',
            'pending' => 'Pending',
            'expired' => 'Approved',
            default => 'Approved',
        };
    }

    public function render()
    {
        $warranties = $this->warrantyQuery()->get();

        $selectedWarranty = $this->selectedWarrantyId
            ? $warranties->firstWhere('id', $this->selectedWarrantyId) ?? $this->findWarrantyOrFail($this->selectedWarrantyId)
            : $warranties->first();

        return view('Admin.warranties.index', [
            'admin' => Auth::user(),
            'warranties' => $warranties,
            'counts' => $this->warrantyCounts(),
            'selectedWarranty' => $selectedWarranty,
            'pageTitle' => 'Warranties',
            'pageSubtitle' => 'approval and review',
            'statusResolver' => fn (WarrantyRegistration $warranty): string => $this->statusFor($warranty),
        ]);
    }
}
