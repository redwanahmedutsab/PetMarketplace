<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Pet Marketplace
|--------------------------------------------------------------------------
|
| Prefix: /api  (set in bootstrap/app.php)
|
| Middleware aliases (registered in bootstrap/app.php):
|   auth.jwt  →  App\Http\Middleware\JwtMiddleware
|   role      →  App\Http\Middleware\RoleMiddleware
|
*/

// ─── Public Auth Routes ───────────────────────────────────────────────────────

Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('register',        [AuthController::class, 'register'])->name('register');
    Route::post('login',           [AuthController::class, 'login'])->name('login');
    Route::post('forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
    Route::post('reset-password',  [AuthController::class, 'resetPassword'])->name('reset-password');
});

// ─── Authenticated Routes ─────────────────────────────────────────────────────

Route::middleware('auth.jwt')->group(function () {

    // Auth management
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('logout',  [AuthController::class, 'logout'])->name('logout');
        Route::post('refresh', [AuthController::class, 'refresh'])->name('refresh');
        Route::get('me',       [AuthController::class, 'me'])->name('me');
    });

    /*
    |----------------------------------------------------------------------
    | Phase 2 routes will be added here:
    |   - User profile (GET/PUT /user/profile)
    |   - Products (GET /products, GET /products/{slug})
    |   - Categories (GET /categories)
    |----------------------------------------------------------------------
    */

    /*
    |----------------------------------------------------------------------
    | Phase 3 routes will be added here:
    |   - Cart (GET/POST/PUT/DELETE /cart)
    |   - Orders (POST /orders, GET /orders)
    |----------------------------------------------------------------------
    */

    /*
    |----------------------------------------------------------------------
    | Phase 4–5 Admin routes (protected by role:admin middleware)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Phase 4: listing management, user management
        // Phase 5: dashboard
    });

});
