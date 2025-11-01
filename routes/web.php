<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;  // Uveri se da koristiš ispravan kontroler

// Početna stranica
Route::get('/', function () {
    return view('welcome');
});

// Stranica o nama
Route::get('/about', function () {
    return view('about');
});

// Stranica prodavnice
Route::get('/shop', function () {
    return view('shop');
});

// Kontakt stranica (GET metod)
Route::get('/contact', function () {
    return view('contact');
});

