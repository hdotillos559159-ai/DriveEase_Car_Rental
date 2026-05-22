<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RentalController as AdminRentalController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboard;
use App\Http\Controllers\Staff\RentalController as StaffRentalController;
use App\Http\Controllers\Staff\PaymentController as StaffPaymentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Http\Controllers\Staff\ProfileController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (!Auth::check()) {
        return view('welcome'); // your landing page
    }

    return match (Auth::user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'staff' => redirect()->route('staff.dashboard'),
        'customer' => redirect()->route('customer.dashboard'),
        default => view('welcome'),
    };
})->name('home');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        Route::resource('cars', CarController::class);

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create-staff', [UserController::class, 'createStaff'])->name('users.create-staff');
        Route::post('/users/store-staff', [UserController::class, 'storeStaff'])->name('users.store-staff');
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/rentals', [AdminRentalController::class, 'index'])->name('rentals.index');
        Route::get('/rentals/create', [AdminRentalController::class, 'create'])->name('rentals.create');
        Route::post('/rentals', [AdminRentalController::class, 'store'])->name('rentals.store');
        Route::get('/rentals/{rental}', [AdminRentalController::class, 'show'])->name('rentals.show');
        Route::patch('/rentals/{rental}/return', [AdminRentalController::class, 'returnCar'])->name('rentals.return');

        // Rentals are not deletable from the UI; keep this route configured to avoid 404s if a delete request is sent.
        Route::delete('/rentals/{rental}', [AdminRentalController::class, 'destroy'])->name('rentals.destroy');

        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/create', [AdminPaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments', [AdminPaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
        Route::patch('/payments/{payment}/mark-paid', [AdminPaymentController::class, 'markPaid'])->name('payments.markPaid');

        // Admin bookings routes
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
        Route::patch('/bookings/{booking}/return', [BookingController::class, 'returnCar'])->name('bookings.return');
        Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
        Route::get('/reports/rentals', [ReportController::class, 'rentals'])->name('reports.rentals');
        Route::get('/reports/cars', [ReportController::class, 'cars'])->name('reports.cars');
        Route::get('/reports/customers', [ReportController::class, 'customers'])->name('reports.customers');

    });

/*
|--------------------------------------------------------------------------
| STAFF
|--------------------------------------------------------------------------
*/
Route::prefix('staff')
    ->name('staff.')
    ->middleware(['auth', 'role:staff'])
    ->group(function () {

        Route::get('/dashboard', [StaffDashboard::class, 'index'])->name('dashboard');

        // Staff bookings management
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
        Route::patch('/bookings/{booking}/return', [BookingController::class, 'returnCar'])->name('bookings.return');
        Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');


        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/rentals', [StaffRentalController::class, 'index'])->name('rentals.index');
        Route::get('/rentals/create', [StaffRentalController::class, 'create'])->name('rentals.create');
        Route::post('/rentals', [StaffRentalController::class, 'store'])->name('rentals.store');
        Route::get('/rentals/{rental}', [StaffRentalController::class, 'show'])->name('rentals.show');
        Route::patch('/rentals/{rental}/return', [StaffRentalController::class, 'returnCar'])->name('rentals.return');

        Route::get('/payments', [StaffPaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [StaffPaymentController::class, 'show'])->name('payments.show');
        Route::patch('/payments/{payment}/mark-paid', [StaffPaymentController::class, 'markPaid'])->name('payments.markPaid');
    });

/*
|--------------------------------------------------------------------------
| CUSTOMER
|--------------------------------------------------------------------------
*/
Route::prefix('customer')
    ->name('customer.')
    ->middleware(['auth', 'role:customer'])
    ->group(function () {

        Route::get('/dashboard', [CustomerDashboard::class, 'index'])->name('dashboard');

        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/create/{car}', [BookingController::class, 'create'])->name('bookings.create');
        Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
        Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::patch('/bookings/{booking}/return', [BookingController::class, 'returnCar'])->name('bookings.return');

        Route::get('/payments', [CustomerPaymentController::class, 'index'])->name('payments.index');

        Route::get('/payments/{payment}', [CustomerPaymentController::class, 'show'])->name('payments.show');
        Route::patch('/payments/{payment}/pay', [CustomerPaymentController::class, 'pay'])->name('payments.pay');
    });