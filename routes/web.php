<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;  // Uveri se da koristiš ispravan kontroler
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AdminController;



route::get('/contact', [ContactController::class, 'index']);
Route::get('/', [WelcomeController::class, 'index']);
route::get('/shop', [ShopController::class, 'index']);

Route::get('/welcome', [WelcomeController::class, 'index']);

Route::get("/admin/all-contacts", [ContactController::class, 'getAllContacts']);
Route::post("/send-contact", [ContactController::class, 'sendContact']);
Route::view('/about', 'about');



Route::get('/admin/add-product', [AdminController::class, 'create'])->name('admin.add-product');
Route::post('/admin/add-product', [AdminController::class, 'store'])->name('admin.add-product.store');






Route::get('/admin/products', [AdminController::class, 'index'])->name('admin.products');
