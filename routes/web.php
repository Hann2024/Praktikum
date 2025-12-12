<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\ProductController;

// =======================================================
//  ROUTE PORTOFOLIO + CRUD PRODUCT
// =======================================================

// 1. HOME diarahkan ke /product (sesuai permintaan)
Route::get('/', function () {
    return redirect('/product');
})->name('home');

// 2. ABOUT Page
Route::view('/about', 'about')->name('about');

// 3. CONTACT Page
Route::view('/contact', 'contact')->name('contact');

// 4. CRUD PRODUCT ROUTES
Route::resource('/product', ProductController::class);


// =======================================================
//  ROUTE BAWAAN (Dashboard, Settings, dll.)
// =======================================================

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    
    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
