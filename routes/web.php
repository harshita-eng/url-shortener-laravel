<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShortCodeController;
use App\Http\Controllers\dashboardController;

Route::get('/', function () {
    return view('login');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin'])->name('postlogin');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'postRegister'])->name('postregister');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');


Route::prefix('user')->middleware(['auth'])->group(function () 
{ 
    Route::get('/dasboard', [dashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/url-shortner', [ShortCodeController::class, 'createShortner'])->name('createshortner');
    Route::post('/store-url-shortner', [ShortCodeController::class, 'storeShortUrl'])->name('storeshortner');
    Route::get('/user-invite', [dashboardController::class, 'invite'])->name('invite');
    Route::post('/user-invite', [dashboardController::class, 'storeInvite'])->name('saveinvite');
});