<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminNotificationController;
use App\Http\Controllers\BuyerNotificationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\DeveloperCategoryController;
use App\Http\Controllers\DeveloperDashboardController;
use App\Http\Controllers\DeveloperDirectoryController;
use App\Http\Controllers\DeveloperNotificationController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


// Home/Index
Route::get('/', function () {
    return view('home.index');
})->name('home.index');

// About Page
Route::get('/about', function () {
    return view('about.about');
})->name('about.about');

// Categories Page
Route::get('/categories', [CategoryController::class, 'index'])->name('categories');

// Single Category page
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

// Explore Developers Directory & Public Profile
Route::get('/developers', [DeveloperDirectoryController::class, 'index'])->name('developers.index');
Route::get('/developers/{id}', [DeveloperDirectoryController::class, 'show'])->name('developers.show');

// Profile Page
Route::get('/profile', [UserController::class, 'edit'])->middleware('auth:test')->name('profile');

Route::put('/profile/update/{id}', [UserController::class, 'update'])->middleware('auth:test')->name('profile.update');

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


// Project routes

Route::middleware('auth:test')->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages/start', [MessageController::class, 'start'])->name('messages.start');
    Route::get('/messages/{conversation}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}', [MessageController::class, 'reply'])->name('messages.reply');

    // Buyer Notification Routes
    Route::get('/buyer/notifications', [BuyerNotificationController::class, 'index'])->name('buyer.notifications.index');
    Route::post('/buyer/notifications/{id}/read', [BuyerNotificationController::class, 'markAsRead'])->name('buyer.notifications.read');
    Route::post('/buyer/notifications/read-all', [BuyerNotificationController::class, 'markAllAsRead'])->name('buyer.notifications.read-all');
    Route::delete('/buyer/notifications/{id}', [BuyerNotificationController::class, 'destroy'])->name('buyer.notifications.destroy');
    Route::get('/buyer/notifications/{id}/click', [BuyerNotificationController::class, 'click'])->name('buyer.notifications.click');
});

Route::middleware('developer')->group(function () {
    Route::resource('/projects', ProjectController::class)->only([
        'create',
        'store',
        'edit',
        'update',
        'destroy'
    ]);

    // Developer routes
    Route::get('/developer/dashboard', [DeveloperDashboardController::class, 'index'])->name('developer.dashboard');

    // My Projects Route
    Route::get('/developer/projects', [ProjectController::class, 'myProjects'])->name('developer.projects.index');

    Route::get('/developer/categories/suggest', [DeveloperCategoryController::class, 'create'])->name('developer.categories.suggest');

    Route::post('/developer/categories/suggest', [DeveloperCategoryController::class, 'store'])->name('developer.categories.suggest.store');

    // Developer Notifications
    Route::get('/developer/notifications', [DeveloperNotificationController::class, 'index'])->name('developer.notifications.index');
    Route::post('/developer/notifications/{id}/read', [DeveloperNotificationController::class, 'markAsRead'])->name('developer.notifications.read');
    Route::post('/developer/notifications/read-all', [DeveloperNotificationController::class, 'markAllAsRead'])->name('developer.notifications.read-all');
    Route::delete('/developer/notifications/{id}', [DeveloperNotificationController::class, 'destroy'])->name('developer.notifications.destroy');
    Route::get('/developer/notifications/{id}/click', [DeveloperNotificationController::class, 'click'])->name('developer.notifications.click');
});

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');

Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('project.show');


// Admin Login
Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'adminlogin'])->name('admin.login.action');

// Admin Protected Routes (DevMarket Lite Control Center)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    // Category Management
    Route::post('categories/{category}/status', [CategoryController::class, 'updateStatus'])->name('categories.update-status');
    Route::resource('categories', CategoryController::class);

    // Project Status Management
    Route::post('projects/{project}/status', [ProjectController::class, 'updateStatus'])->name('projects.update-status');

    // Notification Management
    Route::post('notifications/{id}/read', [AdminNotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('notifications/read-all', [AdminNotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('notifications/{id}', [AdminNotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('notifications/{id}/click', [AdminNotificationController::class, 'click'])->name('notifications.click');

    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});
