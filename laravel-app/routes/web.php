<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/users', [DashboardController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [DashboardController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [DashboardController::class, 'destroy'])->name('users.destroy');
});
