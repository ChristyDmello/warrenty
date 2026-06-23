<?php

namespace App\Livewire\Dealer\Warranties;

use App\Models\WarrantyRegistration;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('Dealer.layouts.app')]
class Create extends Component
{
    use WithFileUploads;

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
    public string $previewWarrantyId = '';

    public function mount(): void
    {
        $this->previewWarrantyId = $this->generateWarrantyId();
    }

    public function save(): mixed
    {
        $dealer = Auth::user();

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
        ], [
            'customer_mobile_number.digits_between' => 'Customer mobile number should be between 10 and 15 digits.',
            'warranty_start_date.after_or_equal' => 'Warranty start date must be on or after purchase date.',
            'warranty_end_date.after' => 'Warranty end date must be after the warranty start date.',
        ]);

        $warrantyId = $this->generateUniqueWarrantyId();
        $invoicePath = $this->invoice ? $this->invoice->store('dealer/invoices', 'public') : null;

        WarrantyRegistration::query()->create([
            'dealer_id' => $dealer->id,
            'warranty_id' => $warrantyId,
            'product_serial_number' => $validated['product_serial_number'],
            'product_name' => $validated['product_name'],
            'model_number' => $validated['model_number'] ?: null,
            'customer_name' => $validated['customer_name'],
            'customer_mobile_number' => $validated['customer_mobile_number'],
            'customer_email' => $validated['customer_email'] ?: null,
            'purchase_date' => $validated['purchase_date'],
            'warranty_start_date' => $validated['warranty_start_date'],
            'warranty_end_date' => $validated['warranty_end_date'],
            'invoice_path' => $invoicePath,
            'invoice_name' => $invoicePath ? basename($invoicePath) : null,
            'notes' => $validated['notes'] ?: null,
            'status' => now()->parse($validated['warranty_end_date'])->isPast() ? 'expired' : 'active',
        ]);

        session()->flash('message', 'Warranty registered successfully. Warranty ID: ' . $warrantyId);

        $this->reset([
            'product_serial_number',
            'product_name',
            'model_number',
            'customer_name',
            'customer_mobile_number',
            'customer_email',
            'purchase_date',
            'warranty_start_date',
            'warranty_end_date',
            'notes',
            'invoice',
        ]);

        $this->previewWarrantyId = $this->generateWarrantyId();

        return $this->redirectRoute('dealer.warranties.index', navigate: true);
    }

    public function logout(): mixed
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return $this->redirectRoute('dealer.login', navigate: true);
    }

    protected function generateWarrantyId(): string
    {
        $dealerCode = str_pad((string) Auth::id(), 4, '0', STR_PAD_LEFT);

        return 'WAR-' . now()->format('Ymd') . '-' . $dealerCode . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }

    protected function generateUniqueWarrantyId(): string
    {
        do {
            $candidate = $this->generateWarrantyId();
        } while (WarrantyRegistration::query()->where('warranty_id', $candidate)->exists());

        return $candidate;
    }

    public function render()
    {
        return view('Dealer.warranties.create', [
            'dealer' => Auth::user(),
            'pageTitle' => 'Register Warranty',
            'pageSubtitle' => 'new registration',
        ]);
    }
}
