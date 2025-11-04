<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\HomeController; 
use App\Http\Controllers\Admin\CategoryController; 
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CartController;
use App\Http\Controllers\Customer\HomeControllerCust;
use App\Http\Controllers\Customer\AuthControllerCust;
use App\Http\Controllers\Customer\CartControllerCust;
use App\Http\Controllers\Customer\CategoryControllerCust;
use App\Http\Controllers\Customer\ProductControllerCust;
use App\Http\Controllers\Customer\CustomerAccountController;
use App\Http\Controllers\Customer\OrderControllerCust;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Admin\ProfileController;



Route::get('/', function () {
    return view('welcome');
});

Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    
    // Guest routes
    Route::group(['middleware' => 'admin.guest'], function () {
        Route::get('/login', [AdminLoginController::class, 'index'])->name('login');
        Route::post('/authenticate', [AdminLoginController::class, 'authenticate'])->name('authenticate');
        
    });

    // Authenticated admin routes
    Route::group(['middleware' => 'admin.auth'], function () {
        Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
        Route::get('/logout', [HomeController::class, 'logout'])->name('logout');
        Route::resource('products', ProductController::class);
        Route::get('cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::post('cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
        Route::get('checkout', [CartController::class, 'checkout'])->name('cart.checkout');
        Route::post('checkout', [CartController::class, 'placeOrder'])->name('cart.placeOrder');
        // Orders
        Route::resource('orders', OrderController::class)->only(['index', 'show']);
        Route::post('orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

        // Categories CRUD
        Route::resource('categories', CategoryController::class);
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::resource('products', ProductController::class)->names('products');

    });
});


Route::prefix('customer')->name('customer.')->group(function () {

    // Homepage
    Route::get('/', [HomeControllerCust::class, 'index'])->name('home');

    // Auth routes
    Route::get('/login', [AuthControllerCust::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthControllerCust::class, 'login']);
    Route::get('/register', [AuthControllerCust::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthControllerCust::class, 'register']);
    Route::post('/logout', [AuthControllerCust::class, 'logout'])->name('logout');

    // Cart routes
    Route::get('/cart', [CartControllerCust::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartControllerCust::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartControllerCust::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartControllerCust::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [CartControllerCust::class, 'checkout'])->name('cart.checkout');

    // Place order
    Route::post('/place-order', [CartControllerCust::class, 'placeOrder'])->name('cart.placeOrder');


    // Single product details page
    Route::get('/product/{id}', [ProductControllerCust::class, 'show'])->name('product.show');
    Route::get('/account', [CustomerAccountController::class, 'index'])->name('account');
    Route::get('/account/edit', [CustomerAccountController::class, 'edit'])
    ->name('account.edit');

    Route::post('/account/update', [CustomerAccountController::class, 'update'])
    ->name('account.update');

    Route::get('/orders', [OrderControllerCust::class, 'index'])->name('orders');
    Route::get('/orders/{id}', [OrderControllerCust::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}', [CustomerAccountController::class, 'viewOrder'])
    ->name('orders.view');

    Route::get('/categories', [CategoryControllerCust::class, 'index'])->name('categories.index');
    Route::get('/category/{id}', [CategoryControllerCust::class, 'showProducts'])->name('category.products');

    Route::get('/products', [ProductControllerCust::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [ProductControllerCust::class, 'show'])->name('products.show');
    

// Inside your customer routes group (if you have one)
    Route::get('/product/{id}', [ProductController::class, 'show'])->name('productshow');
    Route::get('/search', [ProductControllerCust::class, 'search'])->name('search');
    // web.php

    Route::get('/account', [CustomerAccountController::class, 'index'])->name('account');
    Route::get('/account/edit', [CustomerAccountController::class, 'edit'])->name('account.edit');
    Route::post('/account/update', [CustomerAccountController::class, 'update'])->name('account.update');
});