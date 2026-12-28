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

Route::middleware(['auth', 'role:3'])->group(function () {

    //Route::get('/student', [App\Http\Controllers\Student::class, 'home'])->name('student');
    Route::get('/ojt', [App\Http\Controllers\Student::class, 'ojtform'])->name('ojt');
    Route::post('/ojt', [App\Http\Controllers\Student::class, 'addOJT'])->name('addojt');
    Route::get('/ojtmoa', [App\Http\Controllers\Student::class, 'exportOJTMOA'])->name('word.ojtmoa');
    

});


Route::middleware(['auth', 'role:1'])->group(function () {
    
    Route::post('/teachers', [App\Http\Controllers\Profile::class, 'SendLink'])->name('SendLink');
    Route::get('/students', [App\Http\Controllers\Student::class, 'index'])->name('allstudents');
    Route::get('/students/ojt', [App\Http\Controllers\Student::class, 'ojtlist'])->name('students.ojt'); 
    
    
});

Route::middleware(['auth', 'role:1,2'])->group(function () {
    Route::get('/teachers', [App\Http\Controllers\Profile::class, 'TeachersPage'])->name('allteachers');
}); 

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');  
Route::get('/profile', [App\Http\Controllers\Profile::class, 'index'])->name('profile');
Route::post('/profile', [App\Http\Controllers\Profile::class, 'update'])->name('profile.update');
Route::put('/profile/photo', [App\Http\Controllers\Profile::class, 'updatePhoto'])->name('profile.photo.update');
Route::post('/password-update', [App\Http\Controllers\Profile::class, 'UpdatePassword'])->name('profile.PassUpdate');
Route::delete('/profile/photo', [App\Http\Controllers\Profile::class, 'destroyPhoto'])->name('profile.photo.destroy');