<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    RestaurantController,
    CartController,
    OrderController,
    PaymentController,
    CourierController,
    AuthController,
    SupportController,
    AdminController,
    ClientController,
    UserController
};

/*
|--------------------------------------------------------------------------
| 🌍 ПУБЛІЧНА ЧАСТИНА
|--------------------------------------------------------------------------
*/

Route::controller(RestaurantController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/restaurants/{id}', 'show')->name('restaurants.show');
});


/*
|--------------------------------------------------------------------------
| 🔐 АВТОРИЗАЦІЯ
|--------------------------------------------------------------------------
*/

Route::controller(AuthController::class)->group(function () {
    Route::get('/register', 'registerForm')->name('register');
    Route::post('/register', 'register');

    Route::get('/login', 'loginForm')->name('login');
    Route::post('/login', 'login');

    Route::post('/logout', 'logout')->name('logout');
});


/*
|--------------------------------------------------------------------------
| 🛒 КОШИК
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('cart')
    ->name('cart.')
    ->controller(CartController::class)
    ->group(function () {

        Route::get('/{restaurant}', 'show')->name('show');
        Route::post('/add/{restaurant}/{product}', 'add')->name('add');
        Route::delete('/remove/{restaurant}/{product}', 'remove')->name('remove');
});


/*
|--------------------------------------------------------------------------
| 📦 ЗАМОВЛЕННЯ + 💳 ОПЛАТА
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('order')
    ->name('order.')
    ->group(function () {

        Route::controller(OrderController::class)->group(function () {
            Route::get('/{restaurant}/checkout', 'checkout')->name('checkout');
            Route::post('/{restaurant}/place', 'place')->name('place');
        });

        Route::controller(PaymentController::class)->group(function () {
            Route::get('/pay/{order}', 'pay')->name('payment.pay');
            Route::post('/pay/{order}', 'process')->name('payment.process');
        });
});


/*
|--------------------------------------------------------------------------
| 🎧 ПІДТРИМКА
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->controller(SupportController::class)
    ->group(function () {

        Route::get('/support', 'index')->name('support');
        Route::post('/support', 'store')->name('support.store');
});


/*
|--------------------------------------------------------------------------
| 👤 КЛІЄНТ
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:client'])
    ->prefix('client')
    ->name('client.')
    ->controller(ClientController::class)
    ->group(function(){

        Route::get('/', 'dashboard')->name('dashboard');
        Route::get('/profile', 'profile')->name('profile');
        Route::post('/profile/update', 'updateProfile')->name('profile.update');
});


/*
|--------------------------------------------------------------------------
| 🛵 КУРʼЄР
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:courier'])
    ->prefix('courier')
    ->name('courier.')
    ->controller(CourierController::class)
    ->group(function(){

        Route::get('/', 'dashboard')->name('dashboard');

        Route::post('/online', 'setOnline')->name('online');
        Route::post('/offline', 'setOffline')->name('offline');

        Route::post('/accept/{order}', 'acceptOrder')->name('accept');
        Route::post('/complete/{order}', 'completeOrder')->name('complete');
});


/*
|--------------------------------------------------------------------------
| 🏪 ЗАКЛАД (OWNER)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:restaurant'])
    ->prefix('owner')
    ->name('owner.')
    ->controller(RestaurantController::class)
    ->group(function(){

        Route::get('/', 'dashboard')->name('dashboard');

        Route::post('/open', 'open')->name('open');
        Route::post('/close', 'close')->name('close');

        Route::get('/products', 'products')->name('products');
        Route::post('/products', 'storeProduct')->name('products.store');
        Route::delete('/products/{id}', 'deleteProduct')->name('products.delete');

        Route::get('/orders', 'orders')->name('orders');
        Route::post('/orders/{order}/accept', 'acceptOrder')->name('orders.accept');
});


/*
|--------------------------------------------------------------------------
| 🛡 АДМІН
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->controller(AdminController::class)
    ->group(function(){

        Route::get('/', 'dashboard')->name('dashboard');
        Route::get('/requests', 'requests')->name('requests');

        Route::post('/support/{request}/approve', 'approve')->name('support.approve');
        Route::post('/support/{request}/reject', 'reject')->name('support.reject');
});

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->controller(UserController::class)
    ->group(function(){

        Route::get('/users', 'index')->name('users');
        Route::post('/users/{user}/role', 'changeRole')->name('users.changeRole');
});