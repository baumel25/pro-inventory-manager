<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\LogoutController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\RackController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\OpeningBalanceItemsController;
use App\Http\Controllers\Api\StockInController;
use App\Http\Controllers\Api\StockOutController;
use App\Http\Controllers\Api\StockOpnameController;
use App\Http\Controllers\Api\StockCardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/register', RegisterController::class)->name('register');
Route::post('/login', LoginController::class)->name('login');

// Authenticated routes (all logged-in users)
Route::middleware('auth:api')->group(function () {

    // User info
    Route::get('/user', function (Request $request) {
        $user = $request->user();
        $role = $user->hasRole('admin') ? 'admin' : 'user';
        $user->setAttribute('role', $role);
        return $user;
    });

    // Profile management
    Route::get('/profile', [PersonalController::class, 'index']);
    Route::put('/profile', [PersonalController::class, 'updateProfile']);
    Route::put('/update-password', [PersonalController::class, 'updatePassword']);

    // Logout
    Route::post('/logout', LogoutController::class)->name('logout');

    // ----- CATEGORY ROUTES -----
    Route::get('/category', [CategoryController::class, 'index']);
    Route::get('/category/{id}', [CategoryController::class, 'show']);
    Route::post('/category', [CategoryController::class, 'store']);
    Route::middleware('role:admin')->group(function () {
        Route::put('/category/{id}', [CategoryController::class, 'update']);
        Route::delete('/category/{id}', [CategoryController::class, 'destroy']);
    });

    // ----- RACK ROUTES -----
    Route::get('/rack', [RackController::class, 'index']);
    Route::get('/rack/{id}', [RackController::class, 'show']);
    Route::post('/rack', [RackController::class, 'store']);
    Route::middleware('role:admin')->group(function () {
        Route::put('/rack/{id}', [RackController::class, 'update']);
        Route::delete('/rack/{id}', [RackController::class, 'destroy']);
    });

    // ----- ITEM ROUTES -----
    Route::get('/item', [ItemController::class, 'index']);
    Route::get('/item/{id}', [ItemController::class, 'show']);
    Route::post('/item', [ItemController::class, 'store']); // normal users can add
    Route::middleware('role:admin')->group(function () {
        Route::put('/item/{id}', [ItemController::class, 'update']);
        Route::delete('/item/{id}', [ItemController::class, 'destroy']);
    });

    // ----- OTHER RESOURCES -----
    Route::apiResource('/inventory', InventoryController::class);
    Route::apiResource('/opening-balance-items', OpeningBalanceItemsController::class);
    Route::apiResource('/stock-in', StockInController::class);
    Route::apiResource('/stock-out', StockOutController::class);
    Route::apiResource('/stock-opname', StockOpnameController::class);
    Route::apiResource('/stock-card', StockCardController::class);

    // Custom route
    Route::get('/stock-opname/{stock_opname}/book', [StockOpnameController::class, 'checkValueBook']);
});
