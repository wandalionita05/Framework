<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// ------------------------------
// 1. ROUTE DASAR
// ------------------------------
Route::get('/', function () {
    return view('home');
})->name('home');

// ------------------------------
// 2. ROUTE DENGAN NAMA (named route)
// ------------------------------
Route::get('/profile', function () {
    return view('profile');
})->name('profile');

// ------------------------------
// 3. ROUTE DENGAN PARAMETER
// ------------------------------
Route::get('/produk/{nama}', function ($nama) {
    return view('produk', ['namaProduk' => $nama]);
})->name('produk.detail');

// ------------------------------
// 4. GROUPING ROUTE
// ------------------------------
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/laporan', function () {
        return view('admin.laporan');
    })->name('admin.laporan');
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/about', [HomeController::class, 'about']);

// Route::get('/', function () {
//     return view('welcome');
// });
