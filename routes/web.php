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
Route::get('/contact', [ContactController::class, 'index'])->name('contact.form');

// Slanje kontakta
Route::post('/send-contact', [ContactController::class, 'sendContact'])->name('contact.send');

// Lista svih kontakata (admin)
Route::get('/admin/all-contacts', [ContactController::class, 'getAllContacts'])->name('admin.contacts');

// Edit kontakt
Route::get('/admin/edit-contact/{contact}', [ContactController::class, 'editContact'])->name('admin.editContact');
Route::put('/admin/update-contact/{contact}', [ContactController::class, 'updateContact'])->name('admin.updateContact');

// Delete kontakt
Route::delete('/admin/delete-contact/{contact}', [ContactController::class, 'destroyContact'])->name('admin.deleteContact');


// -------------------------------------------
// Proizvodi (AdminController) rute
// -------------------------------------------

// Lista proizvoda (admin)
Route::get('/admin/products', [AdminController::class, 'index'])->name('admin.products');

// Dodaj proizvod
Route::get('/admin/add-product', [AdminController::class, 'create'])->name('admin.addProduct');
Route::post('/admin/add-product', [AdminController::class, 'store'])->name('admin.addProduct.store');

// Edit proizvod
Route::get('/admin/edit-product/{product}', [AdminController::class, 'edit'])->name('admin.editProduct');

// Update proizvod
Route::put('/admin/update-product/{product}', [AdminController::class, 'update'])->name('admin.updateProduct');

// Delete proizvod
Route::delete('/admin/delete-product/{product}', [AdminController::class, 'delete'])->name('admin.deleteProduct');


// -------------------------------------------
// Ostale rute (Shop, Welcome, About)
// -------------------------------------------

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::get('/welcome', [WelcomeController::class, 'index']);
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::view('/about', 'about')->name('about');
