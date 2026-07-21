<?php

use App\Http\Controllers\Auth\SessionAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StockMovementController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Settings\SettingsController;
use App\Http\Controllers\Settings\ProfileSettingsController;
use App\Http\Controllers\Settings\NotificationSettingsController;
use Illuminate\Support\Facades\Storage;


use Inertia\Inertia;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => Inertia::render('Auth/Auth', [
        'mode' => 'login',
    ]))->name('login');

    Route::get('/register', fn () => Inertia::render('Auth/Auth', [
        'mode' => 'register',
    ]))->name('register');

    Route::post('/login', [SessionAuthController::class, 'login']);
    Route::post('/register', [SessionAuthController::class, 'register']);
});


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/categories', fn () => Inertia::render('Categories'))->name('categories');
    Route::get('/suppliers', fn () => Inertia::render('Suppliers'))->name('suppliers');
    Route::get('/products', fn () => Inertia::render('Products'))->name('products');
    Route::get('/stock-movement', fn () => Inertia::render('StockMovement'))->name('stock-movement');

    Route::get('/settings', [
        SettingsController::class,
        'index',
    ])->name('settings.index');

    Route::get('/settings/users/{user}', [
        SettingsController::class,
        'edit',
    ])->name('settings.users.edit');

    Route::post('/settings/users/{user}/profile', [
        ProfileSettingsController::class,
        'update',
    ])->name('settings.profile.update');

    Route::patch('/settings/users/{user}/notifications', [
        NotificationSettingsController::class,
        'update',
    ])->name('settings.notifications.update');

    Route::post('/logout', [SessionAuthController::class, 'logout'])->name('logout');
    Route::get('/stock-movements/list', [StockMovementController::class, 'index']);
    Route::post('/stock-in', [StockMovementController::class, 'stockIn']);
    Route::post('/stock-out', [StockMovementController::class, 'stockOut']);
    Route::get('/products/{product}/history', [StockMovementController::class, 'history']);

    Route::get('/stock-movements/statistics', [StockMovementController::class, 'statistics']);
    Route::get('/stock-movements/list', [StockMovementController::class, 'index']);
    Route::get('/stock-movements/export', [StockMovementController::class, 'export']);
    Route::post('/stock-movements/import', [StockMovementController::class, 'import']);
    Route::get('/stock-movements/statistics', [StockMovementController::class, 'statistics']);

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/send-password-reset', [UserController::class, 'sendPasswordReset'])
        ->name('users.send-password-reset');

    Route::get('/debug/profile-photo', function () {
        $user = auth()->user();

        return response()->json([
            'profile_photo_path' => $user?->profile_photo_path,
            'file_exists' => $user?->profile_photo_path
                ? Storage::disk('public')->exists($user->profile_photo_path)
                : false,
            'storage_url' => $user?->profile_photo_path
                ? Storage::disk('public')->url($user->profile_photo_path)
                : null,
            'public_link_exists' => is_link(public_path('storage')),
        ]);
    })->middleware('auth');
});


