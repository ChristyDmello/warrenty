<section class="dashboard-content">
    <div class="hero-card">
        <div>
            <div class="eyebrow">Admin Alerts</div>
            <h1>Pending approval notifications</h1>
            <p>Review new dealer registrations and warranty submissions that still need admin action.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Total Alerts</span><strong>{{ $notificationCount }}</strong></div>
            <div class="hero-chip"><span>Dealer Requests</span><strong>{{ $pendingDealers->count() }}</strong></div>
            <div class="hero-chip"><span>Warranty Requests</span><strong>{{ $pendingWarranties->count() }}</strong></div>
        </div>
    </div>

    <div class="bottom-grid">
        <div class="table-card">
            <div class="card-header"><h3>Pending Dealer Requests</h3></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Dealer</th><th>Contact</th><th>Submitted</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse ($pendingDealers as $dealer)
                            <tr>
                                <td>{{ $dealer->name }}</td>
                                <td>{{ $dealer->email ?: ($dealer->mobile ?: '-') }}</td>
                                <td>{{ optional($dealer->created_at)->format('d M Y h:i A') ?: '-' }}</td>
                                <td><a href="{{ route('admin.dealers.show', $dealer->id) }}" class="view-all">Open</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-note">No pending dealer requests.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="table-card">
            <div class="card-header"><h3>Pending Warranty Requests</h3></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Warranty</th><th>Dealer</th><th>Submitted</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse ($pendingWarranties as $warranty)
                            <tr>
                                <td>{{ $warranty->warranty_id }}</td>
                                <td>{{ $warranty->dealer?->name ?: '-' }}</td>
                                <td>{{ optional($warranty->created_at)->format('d M Y h:i A') ?: '-' }}</td>
                                <td><a href="{{ route('admin.warranties.show', $warranty->id) }}" class="view-all">Open</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-note">No pending warranty requests.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
