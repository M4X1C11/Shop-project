<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AdminController;

// -------------------------------------------
// JAVNE RUTE (Shop, Welcome, About)
// -------------------------------------------

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::get('/welcome', [WelcomeController::class, 'index']);
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::view('/about', 'about')->name('about');

// -------------------------------------------
// JAVNE RUTE (Kontakt)
// -------------------------------------------

// Forma za kontakt
Route::get('/contact', [ContactController::class, 'index'])->name('contact.form');

// Slanje kontakta
Route::post('/send-contact', [ContactController::class, 'sendContact'])->name('contact.send');


// -------------------------------------------
// ADMIN RUTE (Sve rute ovde su zaštićene)
// -------------------------------------------

// Ova grupa primenjuje:
// 1. 'auth' -> Korisnik mora biti prijavljen.
// 2. 'admin' -> Mora imati 'admin' rolu (tvoj AdminCheck::class).
// 3. 'prefix('admin')' -> Sve rute počinju sa /admin/...

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    // --- Rute za Proizvode (AdminController) ---

    // Lista proizvoda (admin)
    Route::get('/products', [AdminController::class, 'index'])->name('admin.products');

    // Dodaj proizvod (ISPRAVLJENI NAZIVI)
    Route::get('/add-product', [AdminController::class, 'create'])->name('admin.add-product');
    Route::post('/add-product', [AdminController::class, 'store'])->name('admin.add-product.store');

    // Edit proizvod (ISPRAVLJENI NAZIVI)
    Route::get('/edit-product/{product}', [AdminController::class, 'edit'])->name('admin.edit-product');
    Route::put('/update-product/{product}', [AdminController::class, 'update'])->name('admin.products.update');

    // Delete proizvod (ISPRAVLJENI NAZIVI)
    Route::delete('/delete-product/{product}', [AdminController::class, 'delete'])->name('admin.delete-product');


    // --- Rute za Kontakte (ContactController) ---

    // Lista svih kontakata (admin)
    // Ova ruta ima 'auth' i 'admin' iz grupe, i dodatno 'test' middleware
    Route::get('/all-contacts', [ContactController::class, 'getAllContacts'])
        ->middleware('test') // 'test' je alias za TestMiddleware
        ->name('admin.contacts');

    // Edit kontakt (ISPRAVLJENI NAZIVI)
    Route::get('/edit-contact/{contact}', [ContactController::class, 'editContact'])->name('admin.edit-contact');
    Route::put('/update-contact/{contact}', [ContactController::class, 'updateContact'])->name('admin.update-contact');

    // Delete kontakt (ISPRAVLJENI NAZIVI)
    Route::delete('/delete-contact/{contact}', [ContactController::class, 'destroyContact'])->name('admin.delete-contact');
});