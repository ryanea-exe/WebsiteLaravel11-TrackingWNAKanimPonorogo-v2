<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WNAController;
use App\Http\Controllers\UserController;

/* Route::get('/', function () {
    return view('welcome');
}); */

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
// LOGIN & LOGOUT
Route::get('/', [LoginController::class, 'index'])
    ->name('login');
Route::get('/login', [LoginController::class, 'index'])
    ->name('login.form');
Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::middleware('auth')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | SEMUA ROLE
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    // EDIT PROFILE
    Route::get('/profile/edit', [UserController::class, 'editProfile'])
        ->name('profile.edit');
    Route::post('/profile/update', [UserController::class, 'updateProfile'])
        ->name('profile.update');

    // WNA
    Route::get('/wna', [WNAController::class, 'index'])
        ->name('wna.index');
    Route::post('/wna/import', [WNAController::class, 'import'])
    ->name('wna.import');
    Route::post('/wna/store', [WNAController::class, 'store'])
        ->name('wna.store');
});
