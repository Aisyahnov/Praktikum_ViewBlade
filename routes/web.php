<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', function () {
    return view('settings.profile'); })->name('settings.profile');
    Route::get('settings/password', function () {
        return view('settings.password');
    })->name('settings.password');
    Route::get('settings/appearance', function () {
        return view('settings.appearance');
    })->name('settings.appearance');
});

Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');

require __DIR__.'/auth.php';