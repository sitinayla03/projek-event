<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CheckinController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [PublicEventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [PublicEventController::class, 'show'])->whereNumber('event')->name('events.show');
Route::get('/calendar', [PublicEventController::class, 'calendar'])->name('calendar');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Peserta
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}/qr', [TicketController::class, 'qr'])->name('tickets.qr');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/events/{event}/register', [TicketController::class, 'store'])->name('tickets.store');
    Route::post('/tickets/{ticket}/cancel', [TicketController::class, 'cancel'])->name('tickets.cancel');
    Route::post('/events/{event}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// Admin & Panitia
Route::middleware(['auth', 'role:admin,panitia'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('events', AdminEventController::class)->except('show');

    Route::get('events/{event}/checkin', [CheckinController::class, 'index'])->name('checkin');
    Route::post('events/{event}/checkin', [CheckinController::class, 'scan'])->name('checkin.scan');

    Route::get('reports', [ReportController::class, 'index'])->name('reports');
    Route::get('reports/{event}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('reports/{event}/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('reports/{event}/excel', [ReportController::class, 'excel'])->name('reports.excel');

    Route::middleware('role:admin')->group(function () {
        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::get('logs', [ActivityLogController::class, 'index'])->name('logs');
    });
});
