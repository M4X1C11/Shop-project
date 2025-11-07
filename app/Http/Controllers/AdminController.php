<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Prikaz forme za dodavanje proizvoda
    public function create()
    {
        return view('admin.add-product');
    }

    // Snimanje proizvoda iz forme
public function store(Request $request)
{
    // ✅ Validacija podataka iz forme
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'amount' => 'required|integer|min:0',
        'price' => 'required|numeric|min:0',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    // ✅ Ako postoji slika, snimamo je u folder public/images
    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('images', 'public');
    }

    // ✅ Snimanje proizvoda u bazu
    \App\Models\Product::create([
        'name' => $validated['name'],
        'description' => $validated['description'] ?? '',
        'amount' => $validated['amount'],
        'price' => $validated['price'],
        'image' => $imagePath,
    ]);

    // ✅ Nakon snimanja, preusmeri korisnika nazad sa porukom
    return redirect()->back()->with('success', 'Proizvod uspešno dodat!');

//nije nesto radilo pa sam stiklirao dok sam proveravao da znam :)

}

    // Prikaz svih proizvoda u tabeli
public function index()
{
    // Dohvati sve proizvode iz baze
    $products = Product::all();

    // Prosledi proizvode u view 'admin.products'
    return view('admin.products', compact('products'));
}

}