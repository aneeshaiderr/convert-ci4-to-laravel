<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\DiscountController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/room', [FrontendController::class, 'room'])->name('room');
Route::get('/news', [FrontendController::class, 'news'])->name('news');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/auth', function () {
    return view('auth.combined');
})->name('auth.combined');

// Super Admin Only Routes
Route::middleware(['auth', 'verified', 'is.super.admin'])->group(function () {
    Route::resource('hotels', HotelController::class);
    Route::get('hotels-data', [HotelController::class, 'dataTable'])->name('hotels.data');
    Route::resource('permissions', PermissionController::class)->except(['show', 'edit', 'update']);
    Route::get('/analytics', function () {
        return view('analytics');
    })->name('analytics');
    Route::get('/setting', function () {
        return view('setting');
    })->name('setting');
});

// Staff and Super Admin Routes
Route::middleware(['auth', 'verified', 'is.staff.or.admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::get('users-data', [UserController::class, 'dataTable'])->name('users.dataTable');
    Route::resource('rooms', RoomController::class);
    Route::get('rooms-data', [RoomController::class, 'dataTable'])->name('rooms.data');
    Route::resource('services', ServiceController::class)->except(['show']);
    Route::get('services-data', [ServiceController::class, 'dataTable'])->name('services.data');
    Route::resource('discounts', DiscountController::class);
    Route::get('discounts-data', [DiscountController::class, 'dataTable'])->name('discounts.data');
});

// Authenticated User Routes (All roles)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::resource('reservations', ReservationController::class);
    Route::get('reservations-data', [ReservationController::class, 'dataTable'])->name('reservations.data');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
