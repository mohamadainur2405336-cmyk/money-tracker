<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CategoryController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [TransactionController::class, 'dashboard'])->middleware('auth');
Route::get('/transactions', [TransactionController::class, 'index'])->middleware('auth');
Route::get('/transaction/create', [TransactionController::class, 'create'])->middleware('auth');
Route::post('/transaction/store', [TransactionController::class, 'store'])->middleware('auth');
Route::resource('categories', CategoryController::class);
Route::get('/budgets', [\App\Http\Controllers\TransactionController::class, 'budgets']);
Route::get('/settings', [\App\Http\Controllers\TransactionController::class, 'settings']);


Route::get('/analytics', [\App\Http\Controllers\TransactionController::class, 'analytics']);
Route::get('/categories', [\App\Http\Controllers\TransactionController::class, 'categories']);


Route::get('/dashboard', [TransactionController::class, 'dashboard'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
