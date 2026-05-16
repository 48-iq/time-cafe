<?php

use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SecurityController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', '/settings/account');

    Route::get('settings/account', [ProfileController::class, 'edit'])->name('settings.account.edit');
    Route::patch('settings/account', [ProfileController::class, 'update'])->name('settings.account.update');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::delete('settings/account', [ProfileController::class, 'destroy'])->name('settings.account.destroy');

    Route::get('settings/security', [SecurityController::class, 'edit'])->name('security.edit');

    Route::put('settings/password', [SecurityController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('user-password.update');

    Route::inertia('settings/appearance', 'settings/Appearance')->name('appearance.edit');
});
