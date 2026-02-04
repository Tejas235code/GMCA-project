<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UgStudController;

/* =====================
   PUBLIC ROUTES
===================== */

// Home page
Route::get('/', function () {
    return view('index');
});

// Login (manual)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

// Register
Route::get('/register', function () {
    return view('auth.register');
});

Route::post('/register', [AuthController::class, 'register']);

// Photo Login
Route::post('/photo-login', [AuthController::class, 'photoLogin']);

// Static pages
Route::get('/about', fn () => view('about'));
Route::get('/services', fn () => view('services'));
Route::get('/contact', fn () => view('contact'));

/* =====================
   LOGOUT
===================== */

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
});

/* =====================
   AUTH PROTECTED ROUTES
===================== */

Route::middleware('auth')->group(function () {

    Route::get('/calc', function () {
        return view('calculator');
    });

    Route::get('/ug-form', [UgStudController::class, 'create']);
    Route::post('/ug-store', [UgStudController::class, 'store']);
    Route::get('/ug-list', [UgStudController::class, 'index']);
    Route::get('/ug-edit/{id}', [UgStudController::class, 'edit']);
    Route::post('/ug-update/{id}', [UgStudController::class, 'update']);
    Route::get('/ug-delete/{id}', [UgStudController::class, 'destroy']);
});
