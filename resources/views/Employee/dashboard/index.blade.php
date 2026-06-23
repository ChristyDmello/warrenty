<section class="dashboard-content">
    @if (session('message'))
        <div class="flash-card">{{ session('message') }}</div>
    @endif

    <div class="hero-card">
        <div class="eyebrow">Employee Dashboard</div>
        <h1>Welcome, {{ $employee->name }}</h1>
        <p>Only modules assigned in the database are shown in the sidebar. Right now this employee flow supports the `Dealers` and `Employees` modules with per-module permissions like view, create, update, delete, and global.</p>
    </div>
</section>
