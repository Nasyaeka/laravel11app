<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthNewController;
use App\Http\Controllers\MenuProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProfileController;

// ---------------- GUEST ROUTES ----------------
Route::middleware('guest')->group(function () {

    // LOGIN
    Route::get('/login', [AuthNewController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthNewController::class,'login'])->name('login.post');

    // REGISTER
    Route::get('/register', [AuthNewController::class,'showRegister'])->name('register');
    Route::post('/register', [AuthNewController::class,'register'])->name('register.post');
});

// ---------------- LOGOUT ----------------
Route::middleware('auth')->post('/logout', [AuthNewController::class,'logout'])->name('logout');

// ---------------- PUBLIC ROUTES ----------------
Route::get('/', function () {
    $bestProducts = \App\Models\MenuProduct::where('sold','>',1)->orderByDesc('sold')->get();
    $newProducts = \App\Models\MenuProduct::latest()->take(6)->get();
    $discountProducts = \App\Models\MenuProduct::where('discount_percent','>',0)->get();
    return view('home', compact('bestProducts','newProducts','discountProducts'));
})->name('home');

Route::get('/about', fn() => view('about'))->name('about');
Route::resource('menu-products', MenuProductController::class);

// Menu Products (index & show)
Route::get('/menu-products', [MenuProductController::class,'index'])->name('menu-products.index');
Route::get('/menu-products/{id}', [MenuProductController::class,'show'])->name('menu-products.show');

// Categories
Route::get('/category-ingco', fn() => view('category.ingco',['products'=>\App\Models\MenuProduct::all()]))->name('category.main');
Route::get('/category-ingco/{slug}', function($slug){
    $categories = ['power-tools'=>'Power Tools','hand-tools'=>'Hand Tools','air-tools'=>'Air Tools'];
    if(!isset($categories[$slug])) abort(404);
    $category = $categories[$slug];
    $products = \App\Models\MenuProduct::where('category',$category)->get();
    return view('category.products', compact('products','category','slug'));
})->name('category.products');

// ---------------- PROTECTED ROUTES ----------------
Route::middleware('auth')->group(function() {

    Route::prefix('profile')->group(function() {
        Route::get('/', [ProfileController::class, 'show'])->name('profile.show');
        Route::post('/identity', [ProfileController::class, 'updateIdentity'])->name('profile.updateIdentity');
        Route::post('/photo', [ProfileController::class, 'updatePhoto'])->name('profile.updatePhoto'); // route khusus upload foto
        Route::post('/address', [ProfileController::class, 'updateAddress'])->name('profile.updateAddress');
    });


    // Cart
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('cart.index');
        Route::post('/add', [CartController::class, 'add'])->name('cart.add');
        Route::delete('/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
        Route::post('/update/{id}', [CartController::class, 'update'])->name('cart.update');
        Route::post('/clear', [CartController::class, 'clear'])->name('cart.clear');
        Route::post('/checkout', [TransactionController::class, 'checkoutCart'])->name('cart.checkout');
    });

    // Transactions / Checkout
    Route::get('/checkout', [TransactionController::class, 'checkout'])->name('transactions.checkout');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/checkout/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::post('/checkout/{transaction}/confirm', [TransactionController::class, 'confirmPayment'])->name('transactions.confirm');
    Route::get('/transactions', [TransactionController::class, 'history'])->name('transactions.history');
});
