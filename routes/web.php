<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MintaController;
use App\Models\Guru; 
use App\Models\Admin; 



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
// dasgboard
Route::get('dashboard_guru', [DashboardController::class, 'index'])->name('dashboard.guru');

//minta
Route::post('/minta', [MintaController::class, 'store'])->name('minta');


// regis

Route::get('/register', [RegisterController::class, 'showForm']);
Route::post('/register', [RegisterController::class, 'register']);

// login
Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);



// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
