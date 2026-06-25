<section class="dashboard-content">
    <div class="chart-card warranty-panel">
        <style>
            .record-shell{display:flex;flex-direction:column;gap:22px}
            .record-hero{display:grid;grid-template-columns:minmax(0,1.3fr) auto;gap:18px;align-items:start;padding:22px;border-radius:22px;background:linear-gradient(135deg,rgba(79,70,229,.08),rgba(255,255,255,.82));border:1px solid rgba(99,102,241,.16)}
            .record-meta{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
            .record-chip{padding:14px 16px;border-radius:18px;background:rgba(255,255,255,.92);border:1px solid var(--border)}
            .record-chip span{display:block;font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px}
            .record-chip strong{font-size:16px}
            .details-shell{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
            .panel-icon-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center;justify-content:flex-end}
            .icon-action{height:44px;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:0 16px;border-radius:14px;border:1px solid var(--border);background:var(--surface-solid);color:var(--text-primary);font-size:14px;font-weight:700}
            .icon-action:hover{background:rgba(252,165,165,.18);color:var(--primary)}
            .icon-action.edit-only,.icon-action.invoice-only{width:44px;padding:0;font-size:16px}
            .icon-action.approve-action{background:rgba(220,252,231,.9);border-color:rgba(134,239,172,.9);color:#166534}
            .icon-action.approve-action:hover{background:rgba(187,247,208,.95);color:#166534}
            .icon-action.reject-action{background:rgba(254,226,226,.92);border-color:rgba(252,165,165,.92);color:#b91c1c}
            .icon-action.reject-action:hover{background:rgba(254,202,202,.96);color:#991b1b}
            .back-link{display:inline-flex;align-items:center;gap:8px;color:var(--text-secondary);font-weight:700;padding:10px 14px;border-radius:14px;background:var(--surface-solid);border:1px solid var(--border);width:max-content}
            .back-link:hover{color:var(--text-primary)}
            .record-subtitle{color:var(--text-muted);margin-top:4px}
            .section-title{font-size:15px;font-weight:800;margin-bottom:2px}
            @media (max-width:900px){.record-hero,.record-meta{grid-template-columns:1fr}}
            @media (max-width:768px){.details-shell{grid-template-columns:1fr}}
        </style>

        <div class="record-shell">
            <a href="{{ route('admin.warranties') }}" class="back-link">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Warranty List</span>
            </a>

            <div class="record-hero">
                <div>
                    <h3>{{ $warranty->warranty_id }}</h3>
                    <p class="record-subtitle">{{ $warranty->product_name }} for {{ $warranty->customer_name }}</p>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;">
                        <span class="status-pill {{ $approvalClass }}">{{ $approvalLabel }}</span>
                        @if ($approvalLabel !== $coverageLabel)
                            <span class="status-pill {{ $coverageClass }}">{{ $coverageLabel }}</span>
                        @endif
                    </div>
                </div>
                <div class="panel-icon-actions">
                    <button type="button" wire:click="editWarranty" class="icon-action edit-only" aria-label="Edit warranty">
                        <i class="fas fa-pen"></i>
                    </button>
                    @if ($warranty->status === 'pending')
                        <button type="button" wire:click="approveWarranty" class="icon-action approve-action" aria-label="Approve warranty">
                            <i class="fas fa-check-circle"></i>
                            <span>Approve</span>
                        </button>
                        <button type="button" wire:click="rejectWarranty" class="icon-action reject-action" aria-label="Reject warranty">
                            <i class="fas fa-times-circle"></i>
                            <span>Reject</span>
                        </button>
                    @endif
                    @if ($warranty->invoice_path)
                        <a href="{{ Storage::url($warranty->invoice_path) }}" target="_blank" class="icon-action invoice-only" aria-label="View invoice">
                            <i class="fas fa-file-invoice"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="record-meta">
                <div class="record-chip"><span>Dealer</span><strong>{{ $warranty->dealer?->name ?: '-' }}</strong></div>
                <div class="record-chip"><span>Purchase Date</span><strong>{{ optional($warranty->purchase_date)->format('d M Y') ?: '-' }}</strong></div>
                <div class="record-chip"><span>Warranty Ends</span><strong>{{ optional($warranty->warranty_end_date)->format('d M Y') ?: '-' }}</strong></div>
            </div>

            @if ($isEditing)
                <form wire:submit="saveWarranty" class="warranty-form-grid" enctype="multipart/form-data">
                <div class="form-card"><label>Product Serial Number</label><input type="text" wire:model.defer="product_serial_number">@error('product_serial_number') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Product Name</label><input type="text" wire:model.defer="product_name">@error('product_name') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Model Number</label><input type="text" wire:model.defer="model_number">@error('model_number') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Customer Name</label><input type="text" wire:model.defer="customer_name">@error('customer_name') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Customer Mobile Number</label><input type="text" wire:model.defer="customer_mobile_number">@error('customer_mobile_number') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Customer Email</label><input type="email" wire:model.defer="customer_email">@error('customer_email') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Purchase Date</label><input type="date" wire:model.defer="purchase_date">@error('purchase_date') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Warranty Start Date</label><input type="date" wire:model.defer="warranty_start_date">@error('warranty_start_date') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Warranty End Date</label><input type="date" wire:model.defer="warranty_end_date">@error('warranty_end_date') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Replace Invoice / Bill</label><input type="file" wire:model="invoice" accept=".jpg,.jpeg,.png,.pdf">@error('invoice') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card full-span"><label>Notes</label><textarea wire:model.defer="notes"></textarea>@error('notes') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-actions full-span">
                    <button type="submit" class="primary-action">Save Changes</button>
                    <button type="button" wire:click="cancelEdit" class="secondary-action">Cancel</button>
                </div>
                </form>
            @else
                <div>
                    <div class="section-title">Warranty Details</div>
                    <p class="record-subtitle">A cleaner summary of the registered product, customer, and coverage information.</p>
                </div>
                <div class="details-shell">
                <div class="detail-card"><strong>Dealer</strong><div>{{ $warranty->dealer?->name ?: '-' }}</div></div>
                <div class="detail-card"><strong>Dealer Email</strong><div>{{ $warranty->dealer?->email ?: '-' }}</div></div>
                <div class="detail-card"><strong>Product Serial Number</strong><div>{{ $warranty->product_serial_number }}</div></div>
                <div class="detail-card"><strong>Product Name</strong><div>{{ $warranty->product_name }}</div></div>
                <div class="detail-card"><strong>Model Number</strong><div>{{ $warranty->model_number ?: '-' }}</div></div>
                <div class="detail-card"><strong>Customer Name</strong><div>{{ $warranty->customer_name }}</div></div>
                <div class="detail-card"><strong>Customer Mobile</strong><div>{{ $warranty->customer_mobile_number }}</div></div>
                <div class="detail-card"><strong>Customer Email</strong><div>{{ $warranty->customer_email ?: '-' }}</div></div>
                <div class="detail-card"><strong>Purchase Date</strong><div>{{ optional($warranty->purchase_date)->format('d M Y') }}</div></div>
                <div class="detail-card"><strong>Warranty Period</strong><div>{{ optional($warranty->warranty_start_date)->format('d M Y') }} to {{ optional($warranty->warranty_end_date)->format('d M Y') }}</div></div>
                <div class="detail-card full-span"><strong>Notes</strong><div>{{ $warranty->notes ?: 'No notes added.' }}</div></div>
                <div class="detail-card full-span"><strong>Current Record State</strong><div>{{ $approvalLabel }} | {{ $coverageLabel }}</div></div>
                </div>
            @endif
        </div>
    </div>
</section>
