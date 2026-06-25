<?php

namespace App\Livewire\Admin\Warranties;

use App\Models\WarrantyRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('Admin.layouts.app')]
class Show extends Component
{
    use WithFileUploads;

    public WarrantyRegistration $warranty;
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
    public $invoice = null;

    public function mount(int $warrantyId): void
    {
        $this->warranty = $this->findWarrantyOrFail($warrantyId);
        $this->fillForm($this->warranty);
    }

    public function editWarranty(): void
    {
        $this->isEditing = true;
    }

    public function cancelEdit(): void
    {
        $this->isEditing = false;
        $this->invoice = null;
        $this->fillForm($this->warranty->fresh());
    }

    public function approveWarranty(): void
    {
        if ($this->warranty->status !== 'pending') {
            return;
        }

        $status = optional($this->warranty->warranty_end_date)->isPast() ? 'expired' : 'active';

        $this->warranty->update([
            'status' => $status,
        ]);

        $this->warranty = $this->warranty->fresh();
        session()->flash('message', 'Warranty approved successfully.');
        $this->dispatch('toast', type: 'success', message: 'Warranty approved successfully.');
    }

    public function rejectWarranty(): void
    {
        if ($this->warranty->status !== 'pending') {
            return;
        }

        $this->warranty->update([
            'status' => 'rejected',
        ]);

        $this->warranty = $this->warranty->fresh();
        session()->flash('message', 'Warranty rejected successfully.');
        $this->dispatch('toast', type: 'success', message: 'Warranty rejected successfully.');
    }

    public function saveWarranty(): void
    {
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

        if ($this->warranty->status !== 'rejected' && $this->warranty->status !== 'pending') {
            $payload['status'] = now()->parse($validated['warranty_end_date'])->isPast() ? 'expired' : 'active';
        }

        if ($this->invoice) {
            if ($this->warranty->invoice_path && Storage::disk('public')->exists($this->warranty->invoice_path)) {
                Storage::disk('public')->delete($this->warranty->invoice_path);
            }

            $path = $this->invoice->store('dealer/invoices', 'public');
            $payload['invoice_path'] = $path;
            $payload['invoice_name'] = basename($path);
        }

        $this->warranty->update($payload);
        $this->warranty = $this->warranty->fresh();
        $this->invoice = null;
        $this->isEditing = false;
        $this->fillForm($this->warranty);

        session()->flash('message', 'Warranty details updated successfully.');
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
        $this->resetErrorBag();
    }

    protected function findWarrantyOrFail(int $warrantyId): WarrantyRegistration
    {
        return WarrantyRegistration::query()->with('dealer')->findOrFail($warrantyId);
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
        return view('Admin.warranties.show', [
            'admin' => Auth::user(),
            'warranty' => $this->warranty,
            'approvalLabel' => $this->approvalStatusFor($this->warranty),
            'approvalClass' => $this->approvalStatusClassFor($this->warranty),
            'coverageLabel' => $this->coverageStatusFor($this->warranty),
            'coverageClass' => $this->coverageStatusClassFor($this->warranty),
            'pageTitle' => 'Warranty Details',
            'pageSubtitle' => $this->warranty->warranty_id,
        ]);
    }
}
