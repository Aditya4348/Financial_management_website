<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth;
use App\Http\Controllers\admin;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\SettingsController;


Route::resource('login', Auth::class);
Route::get('/', [Auth::class, 'index']);
Route::post('/', [Auth::class, 'store'])->name('login.store');
Route::post('/logout', [Auth::class, 'logout'])->name('logout');



// Group route dengan middleware Auth dan Role
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->group(function () {
    Route::resource('admin', admin::class);
    Route::resource('transaksi', TransaksiController::class);
    Route::resource('setting', SettingsController::class)->parameter('setting', 'user');
})->name('admin');



// User Dashboard Routes
Route::prefix('User')->name('user.')->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    Route::get('/history', function () {
        return view('user.history');
    })->name('history');

    Route::get('/settings', function () {
        return view('user.settings');
    })->name('settings');

    Route::get('/transaksi', function () {
        return view('user.transaksi');
    })->name('transaksi');
});
