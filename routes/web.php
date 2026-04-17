<?php

use App\Http\Controllers\ProfileController;
use App\Http\Livewire\Vendor\VendorDashboard;
use App\Http\Livewire\Vendor\ProductManagement;
use App\Http\Livewire\Vendor\OrderManagement;
use App\Http\Livewire\Vendor\WalletManagement;
use App\Http\Livewire\Vendor\ReviewManagement;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Vendor Routes
    Route::middleware(['role:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
        Route::get('/dashboard', VendorDashboard::class)->name('dashboard');
        Route::get('/products', ProductManagement::class)->name('products');
        Route::get('/orders', OrderManagement::class)->name('orders');
        Route::get('/wallet', WalletManagement::class)->name('wallet');
        Route::get('/reviews', ReviewManagement::class)->name('reviews');
    });
});

// Vendor Registration Route
Route::get('/become-vendor', function () {
    return view('vendor.register');
})->middleware('auth')->name('vendor.register');

Route::post('/become-vendor', [App\Http\Controllers\VendorController::class, 'register'])
    ->middleware('auth')->name('vendor.register.submit');

require __DIR__.'/auth.php';