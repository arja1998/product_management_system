<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CategoryController;




/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Authenticated Routes (User + Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    | Product Routes
    | Users:
    |  - Create product
    |  - View products
    |  - View product details
    |
    | Admin:
    |  - Full access via policy
    */
    Route::resource('products', ProductController::class);
    Route::patch('/products/{product}/status', [ProductController::class, 'toggleStatus'])
    ->name('products.status');

   

});

/*
|--------------------------------------------------------------------------
| Admin Routes (ADMIN ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])
  
    ->group(function () {

        /*
        | User Management
        */
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::post('/users/{user}/toggle', [UserController::class, 'toggle'])
            ->name('users.toggle');

        /*
        | Category Management
        */
        Route::get('/categories', [CategoryController::class,'index'])
            ->name('categories.index');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');
    });
