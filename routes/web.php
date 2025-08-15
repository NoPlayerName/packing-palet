<?php

use App\Livewire\Dashboard\Dashboard;
use Illuminate\Support\Facades\Route;


// Route::get('/', Dashboard::class)->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/', fn() => view('layouts.app.home'))
        ->name('home');
});
// Route::get('/', fn() => view('layouts.app.home'))
//     ->name('home');



require __DIR__ . '/auth.php';
