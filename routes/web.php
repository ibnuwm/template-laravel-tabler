<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthenticationController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login', [AuthenticationController::class, 'login'])->name('auth.login')->middleware('is.authenticated');
Route::post('/login', [AuthenticationController::class, 'loginProcess'])->name('auth.login.process');

Route::group(['middleware' => 'authenticated'], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('logout', [AuthenticationController::class, 'logout'])->name('auth.logout');
});
