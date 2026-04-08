<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('index');
Route::get('/services', [App\Http\Controllers\HomeController::class, 'services'])->name('services');
Route::get('/about', [App\Http\Controllers\HomeController::class, 'about'])->name('about');
Route::get('/contact', [App\Http\Controllers\HomeController::class, 'contact'])->name('contact');


//products
Route::get('products/product-single/{id}', [App\Http\Controllers\Products\ProductsController::class, 'singleProduct'])->name('product.single');
Route::post('products/product-single/{id}', [App\Http\Controllers\Products\ProductsController::class, 'addCart'])->name('add.cart');
Route::get('products/cart', [App\Http\Controllers\Products\ProductsController::class, 'cart'])->name('cart')->middleware('auth:web');
Route::get('products/cart-delete/{id}', [App\Http\Controllers\Products\ProductsController::class, 'deleteProductCart'])->name('cart.product.delete');

// checkout
Route::post('products/prepare-checkout', [App\Http\Controllers\Products\ProductsController::class, 'prepareCheckout'])->name('prepare.checkout');
Route::get('products/checkout', [App\Http\Controllers\Products\ProductsController::class, 'checkout'])->name('checkout')->middleware('check.price');
Route::post('products/checkout', [App\Http\Controllers\Products\ProductsController::class, 'storeCheckout'])->name('process.checkout')->middleware('check.price');

//pay and success page
Route::get('products/pay', [App\Http\Controllers\Products\ProductsController::class, 'payWithPaypal'])->name('products.pay')->middleware('check.price');
Route::get('products/success', [App\Http\Controllers\Products\ProductsController::class, 'success'])->name('products.pay.success')->middleware('check.price');


//booking
Route::post('products/booking', [App\Http\Controllers\Products\ProductsController::class, 'BookTables'])->name('booking.tables');

//menu
Route::get('products/menu', [App\Http\Controllers\Products\ProductsController::class, 'menu'])->name('products.menu');



//users pages
Route::get('user/orders', [App\Http\Controllers\Users\UsersController::class, 'displayOrders'])->name('users.orders')->middleware('auth:web');
Route::get('user/bookings', [App\Http\Controllers\Users\UsersController::class, 'displayBookings'])->name('users.bookings')->middleware('auth:web');

//write reviews
Route::get('user/write-review', [App\Http\Controllers\Users\UsersController::class, 'writeReview'])->name('write.reviews')->middleware('auth:web');
Route::Post('user/write-review', [App\Http\Controllers\Users\UsersController::class, 'processWriteReview'])->name('process.write.review')->middleware('auth:web');

//Admin
Route::get('admin/login', [App\Http\Controllers\Admins\AdminsController::class, 'viewLogin'])->name('view.login')->middleware('check.auth');
Route::post('admin/login', [App\Http\Controllers\Admins\AdminsController::class, 'checkLogin'])->name('check.login');
Route::get('admin/index', [App\Http\Controllers\Admins\AdminsController::class, 'index'])->name('admins.dashboard')->middleware('auth:admin');


Route::get('admin/all-admins', [App\Http\Controllers\Admins\AdminsController::class, 'displayAllAdmins'])->name('all.admins')->middleware('auth:admin');
Route::get('admin/create-admins', [App\Http\Controllers\Admins\AdminsController::class, 'createAdmins'])->name('create.admins')->middleware('auth:admin');
Route::post('admin/create-admins', [App\Http\Controllers\Admins\AdminsController::class, 'storeAdmins'])->name('store.admins')->middleware('auth:admin');

//order
Route::get('admin/all-orders', [App\Http\Controllers\Admins\AdminsController::class, 'displayAllOrder'])->name('all.orders')->middleware('auth:admin');
Route::get('admin/edit-orders/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'editOrders'])->name('edit.orders')->middleware('auth:admin');
Route::post('admin/edit-orders/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'updateOrders'])->name('update.orders')->middleware('auth:admin');
Route::get('admin/delete-orders/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'deleteOrders'])->name('delete.orders')->middleware('auth:admin');

//product
Route::get('admin/all-product', [App\Http\Controllers\Admins\AdminsController::class, 'displayAllProduct'])->name('all.product')->middleware('auth:admin');
Route::get('admin/create-product', [App\Http\Controllers\Admins\AdminsController::class, 'createProduct'])->name('create.products')->middleware('auth:admin');
Route::post('admin/create-product', [App\Http\Controllers\Admins\AdminsController::class, 'storeProduct'])->name('store.products')->middleware('auth:admin');
Route::get('admin/delete-product/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'deleteProduct'])->name('delete.products')->middleware('auth:admin');

//booking
Route::get('admin/all-bookings', [App\Http\Controllers\Admins\AdminsController::class, 'displayBooking'])->name('all.booking')->middleware('auth:admin');
Route::get('admin/edit-bookings/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'editBooking'])->name('edit.booking')->middleware('auth:admin');
Route::post('admin/edit-bookings/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'updateBooking'])->name('update.booking')->middleware('auth:admin');
Route::get('admin/delete-bookings/{id}', [App\Http\Controllers\Admins\AdminsController::class, 'deleteBooking'])->name('delete.booking')->middleware('auth:admin');

