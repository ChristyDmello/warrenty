<section class="dashboard-content">
    @if (session('message'))
        <div class="flash-card">{{ session('message') }}</div>
    @endif

    <div class="hero-card">
        <div>
            <div class="eyebrow">Register New Warranty</div>
            <h1>Create a new warranty record</h1>
            <p>Fill in the product and customer information, upload the invoice, and the system will auto-generate a unique warranty ID for the registration.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Auto Warranty ID</span><strong>{{ $previewWarrantyId }}</strong></div>
            <div class="hero-chip"><span>Dealer</span><strong>{{ $dealer->business_name ?: $dealer->name }}</strong></div>
            <div class="hero-chip"><span>Validation</span><strong>Enabled</strong></div>
        </div>
    </div>

    <div class="chart-card">
        <form wire:submit="save" class="warranty-form-grid" enctype="multipart/form-data">
            <div class="form-card"><label>Product Serial Number</label><input type="text" wire:model.defer="product_serial_number" placeholder="Enter serial number">@error('product_serial_number') <span class="field-error">{{ $message }}</span> @enderror</div>
            <div class="form-card"><label>Product Name</label><input type="text" wire:model.defer="product_name" placeholder="Enter product name">@error('product_name') <span class="field-error">{{ $message }}</span> @enderror</div>
            <div class="form-card"><label>Model Number</label><input type="text" wire:model.defer="model_number" placeholder="Enter model number">@error('model_number') <span class="field-error">{{ $message }}</span> @enderror</div>
            <div class="form-card"><label>Customer Name</label><input type="text" wire:model.defer="customer_name" placeholder="Enter customer name">@error('customer_name') <span class="field-error">{{ $message }}</span> @enderror</div>
            <div class="form-card"><label>Customer Mobile Number</label><input type="text" wire:model.defer="customer_mobile_number" placeholder="Enter customer mobile number">@error('customer_mobile_number') <span class="field-error">{{ $message }}</span> @enderror</div>
            <div class="form-card"><label>Customer Email</label><input type="email" wire:model.defer="customer_email" placeholder="Enter customer email">@error('customer_email') <span class="field-error">{{ $message }}</span> @enderror</div>
            <div class="form-card"><label>Purchase Date</label><input type="date" wire:model.defer="purchase_date">@error('purchase_date') <span class="field-error">{{ $message }}</span> @enderror</div>
            <div class="form-card"><label>Warranty Start Date</label><input type="date" wire:model.defer="warranty_start_date">@error('warranty_start_date') <span class="field-error">{{ $message }}</span> @enderror</div>
            <div class="form-card"><label>Warranty End Date</label><input type="date" wire:model.defer="warranty_end_date">@error('warranty_end_date') <span class="field-error">{{ $message }}</span> @enderror</div>
            <div class="form-card"><label>Upload Invoice / Bill</label><input type="file" wire:model="invoice" accept=".jpg,.jpeg,.png,.pdf">@error('invoice') <span class="field-error">{{ $message }}</span> @enderror</div>
            <div class="form-card full-span"><label>Notes</label><textarea wire:model.defer="notes" placeholder="Add product, service, or warranty notes"></textarea>@error('notes') <span class="field-error">{{ $message }}</span> @enderror</div>
            <div class="form-actions full-span">
                <button type="submit" class="primary-action">Register Warranty</button>
                <a href="{{ route('dealer.warranties.index') }}" class="secondary-action">Back to List</a>
            </div>
        </form>
    </div>
</section>
