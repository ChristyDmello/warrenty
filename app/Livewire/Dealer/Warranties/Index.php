<?php

namespace App\Livewire\Dealer\Warranties;

use App\Models\WarrantyRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('Dealer.layouts.app')]
class Index extends Component
{
    use WithFileUploads;

    public string $search = '';
    public string $status = 'all';
    public string $sort = 'desc';
    public ?int $selectedWarrantyId = null;
    public bool $isEditing = false;
    public string $product_serial_number = '';
    public string $product_name = '';
    public string $model_number = '';
    public string $customer_name = '';
    public string $customer_mobile_number = '';
    public string $customer_email = '';
    public string $purchase_date = '';
    public string $warranty_start_date = '';
    public string $warranty_end_date = '';
    public string $notes = '';
    public ?string $currentInvoicePath = null;
    public $invoice = null;

    public function mount(): void
    {
        $firstId = $this->query()->value('id');

        if ($firstId) {
            $this->viewWarranty((int) $firstId);
        }
    }

    public function updated($name): void
    {
        if (in_array($name, ['search', 'status', 'sort'], true)) {
            $this->selectedWarrantyId = null;
            $firstId = $this->query()->value('id');
            if ($firstId) {
                $this->viewWarranty((int) $firstId);
            }
        }
    }

    public function viewWarranty(int $warrantyId): void
    {
        $warranty = $this->findWarranty($warrantyId);
        $this->selectedWarrantyId = $warranty->id;
        $this->isEditing = false;
        $this->fillForm($warranty);
    }

    public function editWarranty(int $warrantyId): void
    {
        $this->viewWarranty($warrantyId);
        $this->isEditing = true;
    }

    public function saveWarranty(): void
    {
        $warranty = $this->findWarranty((int) $this->selectedWarrantyId);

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
        $payload['status'] = now()->parse($validated['warranty_end_date'])->isPast() ? 'expired' : 'active';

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
        $this->viewWarranty($warranty->id);
        session()->flash('message', 'Warranty updated successfully.');
    }

    public function logout(): mixed
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return $this->redirectRoute('dealer.login', navigate: true);
    }

    protected function query()
    {
        $query = WarrantyRegistration::query()->where('dealer_id', Auth::id());

        if ($this->search !== '') {
            $query->where(function ($builder): void {
                $builder->where('warranty_id', 'like', '%' . $this->search . '%')
                    ->orWhere('product_name', 'like', '%' . $this->search . '%')
                    ->orWhere('customer_name', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->status !== 'all') {
            $query->where('status', $this->status);
        }

        return $query->orderBy('created_at', $this->sort === 'asc' ? 'asc' : 'desc');
    }

    protected function findWarranty(int $warrantyId): WarrantyRegistration
    {
        return WarrantyRegistration::query()
            ->where('dealer_id', Auth::id())
            ->findOrFail($warrantyId);
    }

    protected function fillForm(WarrantyRegistration $warranty): void
    {
        $this->product_serial_number = $warranty->product_serial_number;
        $this->product_name = $warranty->product_name;
        $this->model_number = (string) ($warranty->model_number ?? '');
        $this->customer_name = $warranty->customer_name;
        $this->customer_mobile_number = $warranty->customer_mobile_number;
        $this->customer_email = (string) ($warranty->customer_email ?? '');
        $this->purchase_date = optional($warranty->purchase_date)->format('Y-m-d') ?: '';
        $this->warranty_start_date = optional($warranty->warranty_start_date)->format('Y-m-d') ?: '';
        $this->warranty_end_date = optional($warranty->warranty_end_date)->format('Y-m-d') ?: '';
        $this->notes = (string) ($warranty->notes ?? '');
        $this->currentInvoicePath = $warranty->invoice_path;
    }

    public function render()
    {
        $warranties = $this->query()->get();
        $selectedWarranty = $this->selectedWarrantyId ? $warranties->firstWhere('id', $this->selectedWarrantyId) : $warranties->first();

        return view('Dealer.warranties.index', [
            'dealer' => Auth::user(),
            'warranties' => $warranties,
            'selectedWarranty' => $selectedWarranty,
            'counts' => [
                'all' => WarrantyRegistration::query()->where('dealer_id', Auth::id())->count(),
                'active' => WarrantyRegistration::query()->where('dealer_id', Auth::id())->where('status', 'active')->count(),
                'expired' => WarrantyRegistration::query()->where('dealer_id', Auth::id())->where('status', 'expired')->count(),
                'pending' => WarrantyRegistration::query()->where('dealer_id', Auth::id())->where('status', 'pending')->count(),
            ],
            'pageTitle' => 'Warranty List',
            'pageSubtitle' => 'manage registrations',
        ]);
    }
}
