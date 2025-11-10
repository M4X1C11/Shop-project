<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AdminController;

// -------------------------------------------
// Kontakt rute
// -------------------------------------------

// Forma za kontakt
Route::get('/contact', [ContactController::class, 'index']);

// Slanje kontakta
Route::post('/send-contact', [ContactController::class, 'sendContact']);

// Lista svih kontakata (admin)
Route::get('/admin/all-contacts', [ContactController::class, 'getAllContacts']);

// Edit kontakt
Route::get('/admin/edit-contact/{contact}', [ContactController::class, 'editContact']);

// Delete kontakt
Route::delete('/admin/delete-contact/{contact}', [ContactController::class, 'destroyContact']);


// -------------------------------------------
// Proizvodi (AdminController) rute
// -------------------------------------------

// Lista proizvoda (admin)
Route::get('/admin/products', [AdminController::class, 'index'])->name('admin.products');

// Dodaj proizvod
Route::get('/admin/add-product', [AdminController::class, 'create'])->name('admin.add-product');
Route::post('/admin/add-product', [AdminController::class, 'store'])->name('admin.add-product.store');

// Edit proizvod
Route::get('/admin/edit-product/{product}', [AdminController::class, 'edit']);

// Update proizvod
Route::put('/admin/update-product/{product}', [AdminController::class, 'update']);

// Delete proizvod
Route::delete('/admin/delete-product/{product}', [AdminController::class, 'delete']);


// -------------------------------------------
// Ostale rute (Shop, Welcome, About)
// -------------------------------------------

Route::get('/', [WelcomeController::class, 'index']);
Route::get('/welcome', [WelcomeController::class, 'index']);
Route::get('/shop', [ShopController::class, 'index']);
Route::view('/about', 'about');
