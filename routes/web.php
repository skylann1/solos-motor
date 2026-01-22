<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\IndexController;
// use App\Http\Controllers\MotorController;
// use App\Http\Controllers\CostumerController;

// // Grouping dengan middleware page.sequence
// Route::middleware('page.sequence')->group(function () {
//     Route::get('/', [IndexController::class, 'index'])->name('index');
//     Route::get('/motor', [MotorController::class, 'index'])->name('motor');
//     Route::get('/costumer', [CostumerController::class, 'index'])->name('costumer');
// });


// // Rute untuk halaman motor
// Route::get('/motor', [MotorController::class, 'index'])->name('motor');

// // Rute untuk halaman costumer
// Route::get('/costumer', [CostumerController::class, 'index'])->name('costumer');

// // Rute untuk menyimpan data pelanggan
// Route::post('/costumer', [CostumerController::class, 'store'])->name('costumer.store');

// // Rute untuk menyimpan data motor
// Route::post('/motor/store', [MotorController::class, 'store'])->name('motor.store');

// Route::view('/done', 'done')->name('done');


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\CostumerController;
use App\Http\Controllers\ContactController;

// Grouping dengan middleware page.sequence
Route::middleware('page.sequence')->group(function () {
    Route::get('/', [IndexController::class, 'index'])->name('index');
    Route::get('/motor', [MotorController::class, 'index'])->name('motor');
    Route::get('/costumer', [CostumerController::class, 'index'])->name('costumer');
});



// Rute untuk menyimpan data pelanggan dan motor
Route::post('/costumer', [CostumerController::class, 'store'])->name('costumer.store');
Route::post('/motor/store', [MotorController::class, 'store'])->name('motor.store');

// Rute untuk halaman done (sukses)
Route::view('/done', 'done')->name('done');


route::get('/login', function () {
    return view('auth.login');
})->name('login');

route::get('/register', function () {
    return view('auth.register');
})->name('register');

route::get('/informasikami', function () {
    return view('informasi');
})->name('informasi');

route::get("/kontak", function () {
    return view('kontak');
})->name('kontak');

//API Google 
Route::get('/auth/redirect', [CostumerController::class, 'redirect'])->name('auth.redirect');
Route::get('/auth/redirect', [CostumerController::class, 'redirect'])->name('auth.redirect');
Route::get('/auth/google/callback', [CostumerController::class, 'callback'])->name('auth.callback');
// Logout 
Route::post('/logout', [CostumerController::class, 'logout'])->name('logout');

Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.store');
