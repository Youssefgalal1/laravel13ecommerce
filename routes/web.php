<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WishlistController;
use App\Http\Middleware\AuthAdmin;
use Illuminate\Support\Facades\Route;






// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[HomeController::class,'index'])->name('home.index');
Route::get('/shop',[ShopController::class,'index'])->name('shop.index');
Route::get('/shop/{slug}',[ShopController::class,'productDetails'])->name('shop.product.details');
Route::post('/cart/add',[CartController::class,'add_to_cart'])->name('cart.add');
Route::get('/cart',[CartController::class,'index'])->name('cart.index');
Route::put('/cart/update',[CartController::class,'update_cart'])->name('cart.update');
Route::delete('/cart/remove',[CartController::class,'remove_from_cart'])->name('cart.remove');
Route::delete('/cart/destroy',[CartController::class,'destroy_cart'])->name('cart.destroy');

Route::get('/wishlist',[WishlistController::class,'index'])->name('wishlist.index');
Route::post('/wishlist/add',[WishlistController::class,'add_to_wishlist'])->name('wishlist.add');
Route::delete('/wishlist/remove/{rowId}',[WishlistController::class,'remove_from_wishlist'])->name('wishlist.remove');
Route::delete('/wishlist/destroy',[WishlistController::class,'destroy_wishlist'])->name('wishlist.destroy');
Route::post('/wishlist/move-to-cart/{rowId}',[WishlistController::class,'move_to_cart'])->name('wishlist.move.to.cart');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/users',[UserController::class,'index'])->name('users.index');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware([AuthAdmin::class])->group(function(){
    // Brand Routes
    Route::get('/admin',[AdminController::class,'index'])->name('admin.index');
    Route::get('/admin/brands',[AdminController::class,'brands'])->name('admin.brands');
    Route::get('/admin/brand-create',[AdminController::class,'brandCreate'])->name('admin.brand.create');
    Route::post('/admin/brand-store',[AdminController::class,'brandStore'])->name('admin.brand.store');
    Route::get('/admin/brand-edit/{id}',[AdminController::class,'brandEdit'])->name('admin.brand.edit');
    Route::put('/admin/brand-update/{brand}',[AdminController::class,'brandUpdate'])->name('admin.brand.update');
    Route::delete('/admin/brand-delete/{brand}',[AdminController::class,'brandDelete'])->name('admin.brand.delete');
    // Category Routes
    Route::get('/admin/categories',[AdminController::class,'categories'])->name('admin.categories');
    Route::get('/admin/category-create',[AdminController::class,'categoryCreate'])->name('admin.category.create');
    Route::post('/admin/category-store',[AdminController::class,'categoryStore'])->name('admin.category.store');
    Route::get('/admin/category-edit/{id}',[AdminController::class,'categoryEdit'])->name('admin.category.edit');
    Route::put('/admin/category-update/{category}',[AdminController::class,'categoryUpdate'])->name('admin.category.update');
    Route::delete('/admin/category-delete/{category}',[AdminController::class,'categoryDelete'])->name('admin.category.delete');
    // Product routes
    Route::get('/admin/products',[ProductController::class,'products'])->name('admin.products');
    Route::get('/admin/product-create',[ProductController::class,'productCreate'])->name('admin.product.create');
    Route::post('/admin/product-store',[ProductController::class,'productStore'])->name('admin.product.store');
    Route::get('/admin/product-edit/{id}',[ProductController::class,'productEdit'])->name('admin.product.edit');
    Route::put('/admin/product-update/{id}',[ProductController::class,'productUpdate'])->name('admin.product.update');
    Route::delete('/admin/product-delete/{id}',[ProductController::class,'productDelete'])->name('admin.product.delete');
    Route::delete('/admin/products-bulk-delete',[ProductController::class,'productBulkDelete'])->name('admin.products.bulk.delete');
    Route::get('/admin/product-export',[ProductController::class,'productExport'])->name('admin.product.export');

    Route::get('/admin/coupons',[CouponController::class,'coupons'])->name('admin.coupons');
    Route::get('/admin/coupon-add',[CouponController::class,'coupon_add'])->name('admin.coupon.add');
    Route::post('/admin/coupon-store',[CouponController::class,'coupon_store'])->name('admin.coupon.store');
    Route::get('/admin/coupon-edit/{coupon}',[CouponController::class,'coupon_edit'])->name('admin.coupon.edit');
    Route::put('/admin/coupon-update/{coupon}',[CouponController::class,'coupon_update'])->name('admin.coupon.update');
    Route::delete('/admin/coupon-delete/{coupon}',[CouponController::class,'coupon_delete'])->name('admin.coupon.delete');
});

require __DIR__.'/auth.php';
