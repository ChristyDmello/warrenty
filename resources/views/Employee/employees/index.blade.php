<section class="dashboard-content">
    <div class="hero-card">
        <div class="eyebrow">Employees Module</div>
        <h1>Employee access for employees</h1>
        <p class="helper">This module is visible because the employee has `view` access for the `employees` module in the database.</p>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->username ?: '-' }}</td>
                        <td>{{ $item->email ?: '-' }}</td>
                        <td>{{ $item->is_active ? 'Active' : 'Inactive' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No employees found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
