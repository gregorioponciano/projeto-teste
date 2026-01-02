<?php

use App\Http\Controllers\Auth\LoginController as AuthLoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ShowLoginController as AuthShowLoginController;
use App\Http\Controllers\Auth\ShowRegisterController;
use App\Http\Controllers\Auth\StoreRegisterController;
use App\Http\Controllers\DestroyUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShowProfileController;
use App\Http\Controllers\StoreUserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', AuthLoginController::class)->name('login');
Route::get('/login', AuthShowLoginController::class)->name('login.show');

Route::get('/register',  ShowRegisterController::class)->name('register.show');
Route::post('/register', StoreRegisterController::class)->name('register.store');

Route::get('/', HomeController::class)->name('home')->middleware('auth');

Route::get('/logout', LogoutController::class)->name('logout');

Route::get('/profile', ShowProfileController::class)->name('profile.show');

Route::put('/user/{id}', StoreUserController::class)->name('user.store')->middleware('auth');
Route::delete('/user/{id}', DestroyUserController::class)->name('user.destroy')->middleware('auth');


