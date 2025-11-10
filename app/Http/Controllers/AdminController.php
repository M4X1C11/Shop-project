<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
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
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products',
            'description' => 'nullable|string',
            'amount' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
        }

        Product::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'amount' => $validated['amount'],
            'price' => $validated['price'],
            'image' => $imagePath,
        ]);

        return redirect("/admin/products")->with('success', 'Proizvod uspešno dodat!');
    }

    // Prikaz svih proizvoda
    public function index()
    {
        $products = Product::all();
        return view('admin.products', compact('products'));
    }

    // Brisanje proizvoda
    public function delete($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Proizvod ne postoji!');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->back()->with('success', 'Proizvod obrisan!');
    }

    // Prikaz forme za edit proizvoda
    public function edit($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Proizvod ne postoji!');
        }

        // Sada šaljemo promenljivu $product (ne singleProduct)
        return view('admin.editProduct', compact('product'));
    }

    // Update proizvoda iz edit forme
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Proizvod ne postoji!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'description' => 'nullable|string',
            'amount' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image')->store('images', 'public');
        }

        $product->name = $validated['name'];
        $product->description = $validated['description'] ?? '';
        $product->amount = $validated['amount'];
        $product->price = $validated['price'];

        $product->save();

        return redirect("/admin/products")->with('success', 'Proizvod uspešno izmenjen!');
    }
}
