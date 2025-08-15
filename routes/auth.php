<?php

// use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', fn() => view('layouts.app.auth.login'))->name('login');
});
