<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


// Home/Index

Route::get('/', function () {
    return view('home.index');
})->name('home.index');


// Currency & Region Preferences
Route::get('/currency/meta', [CurrencyController::class, 'meta'])->name('currency.meta');
Route::post('/currency/preference', [CurrencyController::class, 'updatePreference'])->name('currency.preference');



// User Registration
Route::resource('user', UserController::class)->only(['create', 'store'])->names([
    'create' => 'user.register',
    'store' => 'user.store'
]);

// 3-Step Registration & OTP Routes
Route::post('/user/verify-otp', [UserController::class, 'verifyOtp'])->name('user.verify.otp');
Route::post('/user/complete-registration', [UserController::class, 'completeRegistration'])->name('user.complete.registration');
Route::post('/user/resend-otp', [UserController::class, 'resendOtp'])->name('user.resend.otp');


// User Login

Route::get('/login', [UserController::class, 'login'])->name('login');

// Login Action
Route::post('/login', [UserController::class, 'loginStore'])
    ->name('login.action');

// Logout
Route::get('/logout', [UserController::class, 'logout'])
    ->name('logout');

// Google Authentication Route
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
Route::get('/auth/google/role', [GoogleController::class, 'roleSelection'])->name('user.google.role');
Route::post('/auth/google/role', [GoogleController::class, 'storeRole'])->name('user.google.role.store');


// Admin Login
Route::get('/admin/login', [AdminController::class, 'login'])
    ->name('admin.login');
