<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;  // Uveri se da koristiš ispravan kontroler
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WelcomeController;





route::get('/contact', [ContactController::class, 'index']);
Route::get('/', [WelcomeController::class, 'index']);
route::get('/shop', [ShopController::class, 'index']);

Route::get('/welcome', [WelcomeController::class, 'index']);

Route::get("/admin/all-contacts", [ContactController::class, 'getAllContacts']);

Route::view('/about', 'about');