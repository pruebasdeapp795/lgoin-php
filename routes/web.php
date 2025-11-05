<?php

use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\UserLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/login/admin', [AdminLoginController::class, 'showLoginForm'])->name('login.admin');
Route::post('/login/admin', [AdminLoginController::class, 'login']); 
Route::post('/logout/admin', [AdminLoginController::class, 'logout'])->name('logout.admin');


Route::get('/login/user', [UserLoginController::class, 'showLoginForm'])->name('login.user');
Route::post('/login/user', [UserLoginController::class, 'login']);
Route::post('/logout/user', [UserLoginController::class, 'logout'])->name('logout.user');

Route::middleware(['role:admin,admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});
Route::middleware(['role:user,user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');
});



Route::get('/', function () {
    return view('inicio.index');
});