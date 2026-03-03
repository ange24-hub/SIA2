<?php

<<<<<<< HEAD
use App\Http\Controllers\ProfileController;
=======
<<<<<<< HEAD
use App\Http\Controllers\ProfileController;
=======
>>>>>>> f42dd7813cec1f027599f7df1a64340a774ccc85
>>>>>>> 43ec1191ab91e5c6e2926b6d1b1e32923f3b744c
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
<<<<<<< HEAD
=======
<<<<<<< HEAD
>>>>>>> 43ec1191ab91e5c6e2926b6d1b1e32923f3b744c

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
<<<<<<< HEAD
=======
=======
>>>>>>> f42dd7813cec1f027599f7df1a64340a774ccc85
>>>>>>> 43ec1191ab91e5c6e2926b6d1b1e32923f3b744c
