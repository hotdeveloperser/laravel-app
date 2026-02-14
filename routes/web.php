<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;

/*
|--------------------------------------------------------------------------
| ГОЛОВНА (СПИСОК ЗАКЛАДІВ)
|--------------------------------------------------------------------------
*/

Route::get('/', [RestaurantController::class, 'index'])->name('home');
Route::get('/restaurants/{id}', [RestaurantController::class, 'show'])->name('restaurants.show');


/*
|--------------------------------------------------------------------------
| КОШИК (тільки для авторизованих)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('cart')->group(function () {

    Route::get('/{restaurant}', [CartController::class, 'show'])->name('cart.show');

    Route::post('/add/{restaurant}/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/remove/{restaurant}/{product}', [CartController::class, 'remove'])->name('cart.remove');

});


/*
|--------------------------------------------------------------------------
| ЗАМОВЛЕННЯ + ОПЛАТА (тільки для авторизованих)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('order')->group(function () {

    Route::get('/{restaurant}/checkout', [OrderController::class, 'checkout'])->name('order.checkout');
    Route::post('/{restaurant}/place', [OrderController::class, 'place'])->name('order.place');

    Route::get('/pay/{order}', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::post('/pay/{order}', [PaymentController::class, 'process'])->name('payment.process');

});


/*
|--------------------------------------------------------------------------
| АВТОРИЗАЦІЯ
|--------------------------------------------------------------------------
*/

Route::get('/register', [AuthController::class,'registerForm'])->name('register');
Route::post('/register', [AuthController::class,'register']);

Route::get('/login', [AuthController::class,'loginForm'])->name('login');
Route::post('/login', [AuthController::class,'login']);

Route::post('/logout', [AuthController::class,'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| ЦЕНТР ПІДТРИМКИ
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/support', [SupportController::class, 'index'])->name('support');
    Route::post('/support', [SupportController::class, 'store'])->name('support.store');

});


/*
|--------------------------------------------------------------------------
| КЛІЄНТ
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:client'])
    ->prefix('client')
    ->name('client.')
    ->group(function(){

        Route::get('/', [ClientController::class,'dashboard'])
            ->name('dashboard');

        Route::get('/profile', [ClientController::class,'profile'])
            ->name('profile');

        Route::post('/profile/update', [ClientController::class,'updateProfile'])
            ->name('profile.update');

});

/* Зручні редіректи */
Route::middleware(['auth','role:client'])->group(function () {

    Route::get('/profile', function () {
        return redirect()->route('client.profile');
    });

    Route::get('/dashboard', function () {
        return redirect()->route('client.dashboard');
    });

});


/*
|--------------------------------------------------------------------------
| КУРʼЄР
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:courier'])
    ->prefix('courier')
    ->name('courier.')
    ->group(function(){

        Route::get('/', [CourierController::class,'dashboard'])
            ->name('dashboard');

        Route::post('/online', [CourierController::class,'setOnline'])
            ->name('online');

        Route::post('/offline', [CourierController::class,'setOffline'])
            ->name('offline');

        Route::post('/accept/{order}', [CourierController::class,'acceptOrder'])
            ->name('accept');

        Route::post('/complete/{order}', [CourierController::class,'completeOrder'])
            ->name('complete');

});


/*
|--------------------------------------------------------------------------
| ЗАКЛАД (OWNER)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:restaurant'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function(){

        Route::get('/', [RestaurantController::class,'dashboard'])
            ->name('dashboard');

        Route::post('/open', [RestaurantController::class,'open'])->name('open');
        Route::post('/close', [RestaurantController::class,'close'])->name('close');

        Route::get('/products', [RestaurantController::class,'products'])->name('products');
        Route::post('/products/store', [RestaurantController::class,'storeProduct'])->name('products.store');
        Route::post('/products/delete/{id}', [RestaurantController::class,'deleteProduct'])->name('products.delete');

        Route::get('/orders', [RestaurantController::class,'orders'])->name('orders');
        Route::post('/orders/accept/{order}', [RestaurantController::class,'acceptOrder'])->name('orders.accept');

});


/*
|--------------------------------------------------------------------------
| АДМІН
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function(){

        Route::get('/', [AdminController::class,'dashboard'])
            ->name('dashboard');

        Route::get('/requests', [AdminController::class,'requests'])
            ->name('requests');

        Route::get('/users', [AdminController::class,'users'])
            ->name('users');

        Route::post('/support/{request}/approve', [AdminController::class,'approve'])
            ->name('support.approve');

        Route::post('/support/{request}/reject', [AdminController::class,'reject'])
            ->name('support.reject');

        Route::post('/users/{user}/role', [AdminController::class,'changeRole'])
            ->name('users.changeRole');
});
