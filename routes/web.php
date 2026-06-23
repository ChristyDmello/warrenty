<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Dealer\AuthController as DealerAuthController;
use App\Http\Controllers\Dealer\WarrantyExportController;
use App\Http\Controllers\Employee\AuthController as EmployeeAuthController;
use App\Livewire\Admin\Auth\Login as AdminLogin;
use App\Livewire\Admin\Dashboard\Index as AdminDashboard;
use App\Livewire\Admin\Dealers\Index as AdminDealers;
use App\Livewire\Admin\Employees\Index as AdminEmployees;
use App\Livewire\Admin\Profile\Index as AdminProfile;
use App\Livewire\Admin\Test\Index as AdminLivewireTest;
use App\Livewire\Admin\Warranties\Index as AdminWarranties;
use App\Livewire\Dealer\Dashboard\Index as DealerDashboard;
use App\Livewire\Dealer\Profile\Index as DealerProfile;
use App\Livewire\Dealer\Warranties\Create as DealerWarrantyCreate;
use App\Livewire\Dealer\Warranties\Index as DealerWarranties;
use App\Livewire\Employee\Dashboard\Index as EmployeeDashboard;
use App\Livewire\Employee\Dealers\Index as EmployeeDealers;
use App\Livewire\Employee\Employees\Index as EmployeeEmployees;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Dealer.home');
})->name('dealer.home');

Route::prefix('dealer')->name('dealer.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [DealerAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [DealerAuthController::class, 'login'])->name('login.submit');
        Route::get('/register', [DealerAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [DealerAuthController::class, 'register'])->name('register.submit');
    });

    Route::middleware(['auth', 'dealer'])->group(function (): void {
        Route::get('/dashboard', DealerDashboard::class)->name('dashboard');
        Route::get('/profile', DealerProfile::class)->name('profile');
        Route::get('/warranties', DealerWarranties::class)->name('warranties.index');
        Route::get('/warranties/create', DealerWarrantyCreate::class)->name('warranties.create');
        Route::get('/warranties/export/excel', [WarrantyExportController::class, 'excel'])->name('warranties.export.excel');
        Route::get('/warranties/export/pdf', [WarrantyExportController::class, 'pdf'])->name('warranties.export.pdf');
        Route::post('/logout', [DealerAuthController::class, 'logout'])->name('logout');
    });
});

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/livewire-test', AdminLivewireTest::class)->name('livewire-test');

    Route::middleware('guest')->group(function (): void {
        Route::get('/login', AdminLogin::class)->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
        Route::get('/dealers', AdminDealers::class)->name('dealers');
        Route::get('/employees', AdminEmployees::class)->name('employees');
        Route::get('/warranties', AdminWarranties::class)->name('warranties');
        Route::get('/profile', AdminProfile::class)->name('profile');
    });
});

Route::prefix('employee')->name('employee.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [EmployeeAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [EmployeeAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['auth', 'employee'])->group(function (): void {
        Route::get('/dashboard', EmployeeDashboard::class)->name('dashboard');
        Route::get('/dealers', EmployeeDealers::class)->middleware('module.permission:dealers,view')->name('dealers');
        Route::get('/employees', EmployeeEmployees::class)->middleware('module.permission:employees,view')->name('employees');
        Route::post('/logout', [EmployeeAuthController::class, 'logout'])->name('logout');
    });
});
