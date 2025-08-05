<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

// Redirect homepage to product index
Route::get('/', function () {
    return redirect()->route('product.index');
});

// Breeze dashboard (optional, still works)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ✅ PRODUCT ROUTES - Now protected behind auth
Route::middleware(['auth'])->group(function () {
    Route::resource('/product', ProductController::class); // auto registers 7 routes in product controller (index, create, store, show, edit, update, destroy)
    
    // Breeze profile settings routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Breeze auth (login, register, logout)
require __DIR__.'/auth.php';
