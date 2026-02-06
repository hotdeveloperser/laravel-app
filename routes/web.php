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


/*
|--------------------------------------------------------------------------
| Головна
|--------------------------------------------------------------------------
*/

Route::get('/', [RestaurantController::class, 'index']);
Route::get('/restaurants/{id}', [RestaurantController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Кошик
|--------------------------------------------------------------------------
*/

Route::prefix('cart')->group(function () {

    Route::get('/{restaurant}', [CartController::class, 'show']);

    Route::post('/add/{restaurant}/{product}', [CartController::class, 'add']);
    Route::post('/remove/{restaurant}/{product}', [CartController::class, 'remove']);

});

/*
|--------------------------------------------------------------------------
| Замовлення + оплата
|--------------------------------------------------------------------------
*/

Route::prefix('order')->group(function () {

    Route::get('/{restaurant}/checkout', [OrderController::class, 'checkout']);
    Route::post('/{restaurant}/place', [OrderController::class, 'place']);

    Route::get('/pay/{order}', [PaymentController::class, 'pay']);
    Route::post('/pay/{order}', [PaymentController::class, 'process']);

});

/*
|--------------------------------------------------------------------------
| Курʼєрська частина
|--------------------------------------------------------------------------
*/

Route::prefix('courier')->group(function () {

    Route::get('/', [CourierController::class, 'index']);

    Route::post('/accept/{order}', [CourierController::class, 'acceptOrder']);

    Route::post('/complete/{order}', [CourierController::class, 'completeOrder']);

    Route::post('/rating', [CourierController::class, 'updateRating']);

});

/*
|--------------------------------------------------------------------------
| Авторизація + ролі
|--------------------------------------------------------------------------
*/

Route::get('/register', [AuthController::class,'registerForm'])->name('register');
Route::post('/register', [AuthController::class,'register']);

Route::get('/login', [AuthController::class,'loginForm'])->name('login');
Route::post('/login', [AuthController::class,'login']);

Route::post('/logout', [AuthController::class,'logout'])->name('logout');

/*
|-------------------------------------------------------------------------- 
| Центр підтримки
|-------------------------------------------------------------------------- 
*/

Route::middleware('auth')->group(function () {

    Route::get('/support', [SupportController::class, 'index'])
        ->name('support');

    Route::post('/support', [SupportController::class, 'store'])
        ->name('support.store');

});

/*
|-------------------------------------------------------------------------- 
| Кабінети по ролях
|-------------------------------------------------------------------------- 
*/

Route::middleware(['auth','role:client'])->group(function(){
    Route::get('/profile', function(){
        return view('client.profile');
    });
});

Route::middleware(['auth','role:courier'])
    ->prefix('courier')
    ->group(function(){

        Route::get('/', [CourierController::class,'dashboard'])
            ->name('courier.dashboard');

        Route::post('/online', [CourierController::class,'setOnline']);
        Route::post('/offline', [CourierController::class,'setOffline']);

        Route::post('/accept/{order}', [CourierController::class,'acceptOrder']);
        Route::post('/complete/{order}', [CourierController::class,'completeOrder']);
});

Route::middleware(['auth','role:restaurant'])->prefix('owner')->group(function(){

    Route::get('/', [RestaurantController::class,'dashboard'])->name('owner.dashboard');

    Route::post('/open', [RestaurantController::class,'open']);
    Route::post('/close', [RestaurantController::class,'close']);

    Route::get('/products', [RestaurantController::class,'products']);
    Route::post('/products/store', [RestaurantController::class,'storeProduct']);
    Route::post('/products/delete/{id}', [RestaurantController::class,'deleteProduct']);

    Route::get('/orders', [RestaurantController::class,'orders']);
    Route::post('/orders/accept/{order}', [RestaurantController::class,'acceptOrder']);

});


Route::middleware(['auth','role:admin'])->group(function(){

    Route::get('/admin', [AdminController::class,'index'])->name('admin');

    Route::post('/admin/support/{id}/approve', [AdminController::class,'approve']);
    Route::post('/admin/support/{id}/reject', [AdminController::class,'reject']);

    Route::post('/admin/user/{id}/role', [AdminController::class,'changeRole']);

});