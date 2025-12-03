<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ShoppingCartController;

// -------------------------------------------
// JAVNE RUTE (Welcome)
// -------------------------------------------
Route::controller(WelcomeController::class)->group(function () {
    Route::get('/', 'index')->name('welcome');
    Route::get('/welcome', 'index');
});

// -------------------------------------------
// JAVNE RUTE (Shop)
// -------------------------------------------
Route::controller(ShopController::class)->group(function () {
    Route::get('/shop', 'index')->name('shop');
    Route::get('/products/{product}', [AdminController::class, 'permalink'])->name("products.permalink");
});




Route::middleware('auth')->group(function () {
    // Dodavanje proizvoda u korpu
    Route::post('/cart/add', [ShoppingCartController::class, 'AddToCart'])->name('cart.add');

    // Prikaz korpe
    Route::get('/cart', [ShoppingCartController::class, 'index'])->name('cart.index');

    // Checkout
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});
// -------------------------------------------
// JAVNE RUTE (About - statična stranica)
// -------------------------------------------
Route::view('/about', 'about')->name('about');

// -------------------------------------------
// JAVNE RUTE (Contact)
// -------------------------------------------
Route::controller(ContactController::class)->group(function () {
    // Forma za kontakt
    Route::get('/contact', 'index')->name('contact.form');
    // Slanje kontakta
    Route::post('/send-contact', 'sendContact')->name('contact.send');
});

// =============================================================
// ADMIN RUTE
// =============================================================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        // -------------------------------------------
        // Admin → Proizvodi
        // -------------------------------------------
        Route::controller(AdminController::class)
            ->name('products.') // prefix za imena ruta
            ->group(function () {
                Route::get('/products', 'index')->name('list');        // products.list
                Route::get('/add-product', 'create')->name('add');     // products.add
                Route::post('/add-product', 'store')->name('store');   // products.store
                Route::get('/edit-product/{product}', 'edit')->name('edit');     // products.edit
                Route::put('/update-product/{product}', 'update')->name('update'); // products.update
                Route::delete('/delete-product/{product}', 'delete')->name('delete'); // products.delete
            });

        // -------------------------------------------
        // Admin → Kontakti
        // -------------------------------------------
        Route::controller(ContactController::class)
            ->middleware('test') // samo ovaj blok ima dodatni middleware
            ->name('contacts.') // prefix za imena ruta
            ->group(function () {
                Route::get('/all-contacts', 'getAllContacts')->name('all');        // contacts.all
                Route::get('/edit-contact/{contact}', 'edit')->name('edit');        // contacts.edit
                Route::put('/update-contact/{contact}', 'update')->name('update');  // contacts.update
                Route::delete('/delete-contact/{contact}', 'destroy')->name('delete'); // contacts.delete
            });
    });
