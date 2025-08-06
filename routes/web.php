<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\RegisterController;
use App\Http\Controllers\Frontend\{HomeController, CartController, CheckoutController,OrderController};
// use App\Http\Controllers\{BrandController, CategoryController, SubCategoryController, ChildCategoryController, ProductController};
use App\Http\Controllers\Backend\{BranchController, BrandController, CategoryController, SubCategoryController, ChildCategoryController, ProductController, SupplierController, PurchaseController, PurchaseReturnController, CustomerController, SalesController};


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route::middleware('auth')->group(function () {
//     Route::controller(CheckoutController::class)->group(function(){
// 		Route::get('/checkout', 'checkoutForm')->name('checkout');
// 	});
// 	Route::controller(OrderController::class)->group(function(){
// 		Route::post('/order/save', 'orderSave')->name('order.save');
// 	});
// });

require __DIR__.'/auth.php';




// Route::get('/', [HomeController::class, 'index'])->name('index');

// Route::controller(CartController::class)->group(function(){
// 	Route::post('add-to-cart', 'addToCart')->name('cart.add');
// 	Route::get('cart', 'getCart')->name('cart');
// 	Route::post('cart/update', 'updateCart')->name('cart.update');
// 	Route::post('cart/remove', 'removeCart')->name('cart.remove');
// 	Route::post('cart/clear', 'clearCart')->name('cart.clear');
// });


Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('admin.guest')->group(function () {
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [LoginController::class, 'login']);
        Route::get('register', [RegisterController::class, 'showRegisterForm'])->name('register');
        Route::post('register', [RegisterController::class, 'register']);
    });

    Route::middleware('admin.auth')->group(function () {
        Route::get('dashboard', fn () => view('admin.dashboard'))->name('dashboard');
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    });
});

Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function(){
	// ajax
	Route::get('get-subcategories/{category_id}', [SubCategoryController::class, 'getSubCategories']);
	Route::post('get-childcategories', [SubCategoryController::class, 'getChildCategories']);

	Route::get('/get-purchases-by-supplier/{id}', [PurchaseReturnController::class, 'getPurchasesBySupplier']);
	Route::get('/get-purchase-products/{id}', [PurchaseReturnController::class, 'getPurchaseProducts']);


	// Route::resource('brands', BrandController::class);
	// Route::resource('categories', CategoryController::class);
	// Route::resource('subcategories', SubCategoryController::class);
	// Route::resource('childcategories', ChildCategoryController::class);
	// Route::resource('products', ProductController::class);

	Route::resource('branches', BranchController::class);
	Route::resource('brands', BrandController::class);
	Route::resource('categories', CategoryController::class);
	Route::resource('products', ProductController::class);
	Route::resource('suppliers', SupplierController::class);
	Route::resource('purchases', PurchaseController::class);
	Route::resource('purchase-returns', PurchaseReturnController::class);
	Route::resource('customers', CustomerController::class);
	Route::resource('sales', SalesController::class);


});


