<?php

use App\Http\Controllers\GrantController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GrantController::class, 'home'])->name('home');
Route::get('/hibah', [GrantController::class, 'publik'])->name('hibah');

Route::get('/login', [LoginController::class, 'form'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// hanya bisa dibuka setelah login
Route::middleware('auth')->group(function () {
    Route::resource('admin/hibah', GrantController::class)
        ->except('show')
        ->parameters(['hibah' => 'grant'])
        ->names('admin.hibah');
});