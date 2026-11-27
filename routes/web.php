<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConcertController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketCategoryController;
use Illuminate\Support\Facades\Route;

// Public Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Public Concert Catalog
Route::get('/concerts', [ConcertController::class, 'index'])->name('concerts.index');

// Admin-only Concert & Ticket Category CRUD (placed before /concerts/{concert})
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/concerts/create', [ConcertController::class, 'create'])->name('concerts.create');
    Route::post('/concerts', [ConcertController::class, 'store'])->name('concerts.store');
    Route::get('/concerts/{concert}/edit', [ConcertController::class, 'edit'])->name('concerts.edit');
    Route::put('/concerts/{concert}', [ConcertController::class, 'update'])->name('concerts.update');
    Route::delete('/concerts/{concert}', [ConcertController::class, 'destroy'])->name('concerts.destroy');

    Route::resource('ticket-categories', TicketCategoryController::class)->except(['show']);
});

Route::get('/concerts/{concert}', [ConcertController::class, 'show'])->name('concerts.show');

// Authenticated Routes (user, petugas, admin)
Route::middleware(['auth', 'role:user,petugas,admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my');
    Route::put('/orders/{order}/confirm-payment', [OrderController::class, 'confirmPayment'])->name('orders.confirm-payment');
    Route::put('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Staff Routes (admin & petugas) - report registered BEFORE orders/{order}
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/orders/report', [OrderController::class, 'report'])->name('orders.report');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::put('/orders/{order}/check-in', [OrderController::class, 'checkIn'])->name('orders.check-in');
});

Route::get('/orders/{order}', [OrderController::class, 'show'])
    ->middleware(['auth', 'role:user,petugas,admin'])
    ->name('orders.show');
