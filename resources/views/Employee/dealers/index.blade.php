<section class="dashboard-content">
    <div class="hero-card">
        <div class="eyebrow">Dealers Module</div>
        <h1>Dealer access for employees</h1>
        <p class="helper">This module is visible because the employee has `view` access for the `dealers` module in the database.</p>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Dealer</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Mobile</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dealers as $dealer)
                    <tr>
                        <td>{{ $dealer->name }}</td>
                        <td>{{ $dealer->username ?: '-' }}</td>
                        <td>{{ $dealer->email ?: '-' }}</td>
                        <td>{{ $dealer->mobile ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No dealers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
