<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\UmkmController;

Route::get('/', [UmkmController::class, 'home'])->name('home');
Route::get('/direktori', [UmkmController::class, 'index'])->name('umkm.index');
Route::get('/umkm/{umkm}', [UmkmController::class, 'show'])->name('umkm.show');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/umkm');
    Route::resource('umkm', AdminUmkmController::class)->except('show');
});
