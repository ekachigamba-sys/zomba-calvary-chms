<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KioskController;
use App\Http\Controllers\Portal\ChildController;
use App\Http\Controllers\Portal\DashboardController;
use App\Http\Controllers\Portal\EventController;
use App\Http\Controllers\Portal\GivingController;
use App\Http\Controllers\Portal\ProfileController;
use App\Http\Controllers\Portal\ScheduleController;
use App\Http\Controllers\Portal\SubscriptionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StatementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/calendar', [HomeController::class, 'calendar'])->name('calendar');
Route::post('/plan-a-visit', [HomeController::class, 'visit'])->middleware('throttle:5,1')->name('visit.store');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::middleware('auth')->prefix('portal')->name('portal.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');

    Route::get('/giving', [GivingController::class, 'index'])->name('giving');
    Route::post('/giving', [GivingController::class, 'store'])->name('giving.store');
    Route::get('/statements/{year}', [StatementController::class, 'portalDownload'])->name('statements.download');

    Route::get('/events', [EventController::class, 'index'])->name('events');
    Route::post('/events/{event}/rsvp', [EventController::class, 'rsvp'])->name('events.rsvp');
    Route::post('/events/{event}/cancel', [EventController::class, 'cancel'])->name('events.cancel');

    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
    Route::post('/schedule/{assignment}/respond', [ScheduleController::class, 'respond'])->name('schedule.respond');

    Route::get('/lists', [SubscriptionController::class, 'index'])->name('lists');
    Route::put('/lists', [SubscriptionController::class, 'update'])->name('lists.update');

    Route::get('/children', [ChildController::class, 'index'])->name('children');
    Route::get('/children/create', [ChildController::class, 'create'])->name('children.create');
    Route::post('/children', [ChildController::class, 'store'])->name('children.store');
    Route::get('/children/{child}/edit', [ChildController::class, 'edit'])->name('children.edit');
    Route::put('/children/{child}', [ChildController::class, 'update'])->name('children.update');
    Route::delete('/children/{child}', [ChildController::class, 'destroy'])->name('children.destroy');
});

Route::middleware(['auth', 'staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/reports/export/{type}', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/statements/{member}/{year}', [StatementController::class, 'download'])->name('statements.download');
    Route::post('/statements/{member}/{year}/email', [StatementController::class, 'email'])->name('statements.email');
    Route::post('/statements/email-all/{year}', [StatementController::class, 'emailAll'])->name('statements.email-all');
});

Route::middleware(['auth', 'staff'])->prefix('kiosk')->name('kiosk.')->group(function () {
    Route::get('/', [KioskController::class, 'index'])->name('index');
    Route::post('/children/{child}/check-in', [KioskController::class, 'checkIn'])->name('check-in');
    Route::post('/check-ins/{checkIn}/check-out', [KioskController::class, 'checkOut'])->name('check-out');
    Route::get('/check-ins/{checkIn}/badge', [KioskController::class, 'badge'])->name('badge');
});
