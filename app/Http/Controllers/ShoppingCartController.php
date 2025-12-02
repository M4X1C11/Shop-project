<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use Illuminate\Support\Facades\Session;
use App\Models\Product;

class ShoppingCartController extends Controller
{
    public function index()
    {
        // Dohvati korpu iz sesije ili prazan niz ako ne postoji
        $cart = Session::get('cart', []);

        return view('cart', ['cart' => $cart]);
    }

    public function addToCart(AddToCartRequest $request)
    {
        // Dohvati proizvod iz baze
        $product = Product::where(['id' => $request->id])->first();

        // Proveri da li ima dovoljno na stanju
        if ($product->amount < $request->amount) {
            return redirect()->back()->withErrors(['amount' => 'Not enough stock available.']);
        }

        // Dodaj proizvod u sesiju pod ključem 'cart' sa imenom i količinom
        Session::push('cart', [
            'product_id' => $product->id,
            'name' => $product->name,
            'amount' => $request->amount,
        ]);

        // Preusmeri na prikaz korpe
        return redirect()->route('cart.index');
    }
}
