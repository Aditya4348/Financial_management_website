<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth;
use App\Http\Controllers\admin;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\user\UserController;


Route::resource('login', Auth::class);
Route::get('/', [Auth::class, 'index']);
Route::post('/login', [Auth::class, 'store'])->name('login.store');
Route::post('/logout', [Auth::class, 'logout'])->name('logout');



// Group route dengan middleware Auth dan Role
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->group(function () {
    Route::resource('admin', admin::class);
    Route::resource('transaksi', TransaksiController::class);
    Route::resource('setting', SettingsController::class)->parameter('setting', 'user');
})->name('admin');


Route::middleware(['auth', 'role:User'])->prefix('User')->group(function () {

    // Page Dashboard
    Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');

    // page histori
    Route::get('/histori', [UserController::class, 'indexHistori'])->name('user.histori');
    Route::get('/histori/{id}', [UserController::class, 'editHistori'])->name('user.histori.edit');
    Route::put('/histori/{id}/edit', [UserController::class, 'updateHistori'])->name('user.histori.update');
    Route::delete('/histori/{id}/Delete', [UserController::class, 'destroyHistori'])->name('user.histori.destroy');

    // Page Transaksi
    Route::get('/transaksi/{id}', [UserController::class, 'createTransaksi'])->name('user.Transaksi.create');
    Route::post('/transaksi/create', [UserController::class, 'storeTransaksi'])->name('user.Transaksi.store');

    
    // Page Transaksi
    Route::get('/Settings/{id}', [UserController::class, 'showSettings'])->name('user.Setting.show');
    Route::Put('/Settings/edit/{id}', [UserController::class, 'updateSettings'])->name('user.Setting.update');

    
})->name('user');


