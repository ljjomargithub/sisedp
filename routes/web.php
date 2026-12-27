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

    Route::post('/password-update', [App\Http\Controllers\Profile::class, 'UpdatePassword'])->name('profile.PassUpdate');

    Route::put('/profile/photo', [App\Http\Controllers\Profile::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [App\Http\Controllers\Profile::class, 'destroyPhoto'])->name('profile.photo.destroy');

    Route::get('/teachers', [App\Http\Controllers\Profile::class, 'TeachersPage'])->name('allteachers');
    Route::post('/teachers', [App\Http\Controllers\Profile::class, 'SendLink'])->name('SendLink');

    Route::get('/students', [App\Http\Controllers\Student::class, 'index'])->name('allstudents');

