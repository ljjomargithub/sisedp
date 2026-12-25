<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    echo "test";
});

Route::get('/another-test', function () {
    echo "test";
});


Auth::routes();

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    
    Route::get('/profile', [App\Http\Controllers\Profile::class, 'index'])->name('profile');
    Route::post('/profile', [App\Http\Controllers\Profile::class, 'update'])->name('profile.update');