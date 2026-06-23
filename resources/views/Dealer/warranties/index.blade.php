<section class="dashboard-content">
    @if (session('message'))
        <div class="flash-card">{{ session('message') }}</div>
    @endif

    <div class="hero-card">
        <div>
            <div class="eyebrow">Warranty List</div>
            <h1>Manage registered warranties</h1>
            <p>Search by warranty ID, product name, or customer name, filter by status, sort by date, and open a record for detailed review or editing.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Total</span><strong>{{ $counts['all'] }}</strong></div>
            <div class="hero-chip"><span>Active</span><strong>{{ $counts['active'] }}</strong></div>
            <div class="hero-chip"><span>Expired / Pending</span><strong>{{ $counts['expired'] + $counts['pending'] }}</strong></div>
        </div>
    </div>

    <div class="count-grid">
        <div class="mini-card"><span>All Registered</span><strong>{{ $counts['all'] }}</strong></div>
        <div class="mini-card"><span>Active</span><strong>{{ $counts['active'] }}</strong></div>
        <div class="mini-card"><span>Expired</span><strong>{{ $counts['expired'] }}</strong></div>
        <div class="mini-card"><span>Pending</span><strong>{{ $counts['pending'] }}</strong></div>
    </div>

    <div class="list-shell">
        <div class="table-card">
            <div class="dealer-toolbar">
                <div>
                    <h3>Warranty Records</h3>
                    <p class="hint-text">Use the controls below to filter and export your registrations.</p>
                </div>
                <a href="{{ route('dealer.warranties.create') }}" class="primary-action">Add Warranty</a>
            </div>

            <div class="filters" style="margin:18px 0;">
                <input type="text" wire:model.live.debounce.300ms="search" class="filter-select" placeholder="Search by ID, product, customer">
                <select wire:model.live="status" class="filter-select">
                    <option value="all">All Status</option>
                    <option value="active">Active</option>
                    <option value="expired">Expired</option>
                    <option value="pending">Pending</option>
                </select>
                <select wire:model.live="sort" class="filter-select">
                    <option value="desc">Newest First</option>
                    <option value="asc">Oldest First</option>
                </select>
                <a href="{{ route('dealer.warranties.export.excel', ['search' => $search, 'status' => $status, 'sort' => $sort]) }}" class="secondary-action">Export Excel</a>
                <a href="{{ route('dealer.warranties.export.pdf', ['search' => $search, 'status' => $status, 'sort' => $sort]) }}" target="_blank" class="secondary-action">Export PDF</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Warranty</th>
                            <th>Product</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($warranties as $warranty)
                            <tr wire:key="warranty-row-{{ $warranty->id }}" wire:click="viewWarranty({{ $warranty->id }})" style="cursor:pointer;">
                                <td>{{ $warranty->warranty_id }}<br><span class="meta-soft">{{ $warranty->product_serial_number }}</span></td>
                                <td>{{ $warranty->product_name }}<br><span class="meta-soft">{{ $warranty->model_number ?: 'No model' }}</span></td>
                                <td>{{ $warranty->customer_name }}<br><span class="meta-soft">{{ $warranty->customer_mobile_number }}</span></td>
                                <td><span class="status-pill {{ $warranty->status }}">{{ ucfirst($warranty->status) }}</span></td>
                                <td>{{ optional($warranty->created_at)->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-note">No warranties match the current search or filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="chart-card warranty-panel">
            @if ($selectedWarranty)
                <div class="panel-top">
                    <div>
                        <h3>{{ $selectedWarranty->warranty_id }}</h3>
                        <p class="hint-text">{{ $selectedWarranty->product_name }} for {{ $selectedWarranty->customer_name }}</p>
                    </div>
                    <div class="panel-actions">
                        <button type="button" wire:click="editWarranty({{ $selectedWarranty->id }})" class="primary-action">Edit Warranty</button>
                        @if ($selectedWarranty->invoice_path)
                            <a href="{{ Storage::url($selectedWarranty->invoice_path) }}" target="_blank" class="secondary-action">View Invoice</a>
                        @endif
                    </div>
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
                            <button type="button" wire:click="viewWarranty({{ $selectedWarranty->id }})" class="secondary-action">Cancel</button>
                        </div>
                    </form>
                @else
                    <div class="detail-grid">
                        <div class="detail-card"><strong>Product Serial Number</strong><div>{{ $selectedWarranty->product_serial_number }}</div></div>
                        <div class="detail-card"><strong>Product Name</strong><div>{{ $selectedWarranty->product_name }}</div></div>
                        <div class="detail-card"><strong>Model Number</strong><div>{{ $selectedWarranty->model_number ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Status</strong><div><span class="status-pill {{ $selectedWarranty->status }}">{{ ucfirst($selectedWarranty->status) }}</span></div></div>
                        <div class="detail-card"><strong>Customer Name</strong><div>{{ $selectedWarranty->customer_name }}</div></div>
                        <div class="detail-card"><strong>Customer Mobile</strong><div>{{ $selectedWarranty->customer_mobile_number }}</div></div>
                        <div class="detail-card"><strong>Customer Email</strong><div>{{ $selectedWarranty->customer_email ?: '-' }}</div></div>
                        <div class="detail-card"><strong>Purchase Date</strong><div>{{ optional($selectedWarranty->purchase_date)->format('d M Y') }}</div></div>
                        <div class="detail-card"><strong>Warranty Start Date</strong><div>{{ optional($selectedWarranty->warranty_start_date)->format('d M Y') }}</div></div>
                        <div class="detail-card"><strong>Warranty End Date</strong><div>{{ optional($selectedWarranty->warranty_end_date)->format('d M Y') }}</div></div>
                        <div class="detail-card full-span"><strong>Notes</strong><div>{{ $selectedWarranty->notes ?: 'No notes added.' }}</div></div>
                    </div>
                @endif
            @else
                <div class="empty-note">Select a warranty from the list to view details here.</div>
            @endif
        </div>
    </div>
</section>
