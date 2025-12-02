<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveProduct;
use App\Models\Product;
use App\Repositories\ProductRepository;
use Illuminate\Http\Request;

class AdminController extends Controller
{

  public function index()
    {
        $products = $this->productRepo->all();
        return view('admin.products', compact('products'));
    }


public function permalink(Product $product)
{
   return view('permalink', compact('product'));
}



  private $productRepo;

    public function __construct(ProductRepository $productRepo)
    {
        $this->productRepo = $productRepo;
    }

    public function create()
    {
        return view('admin.add-product');
    }

    public function store(SaveProduct $request)
    {
        $this->productRepo->create($request->validated() + ['image' => $request->file('image') ?? null]);
        return redirect("/admin/products")->with('success', 'Proizvod uspešno dodat!');
    }







    
    public function delete($id)
    {
        $deleted = $this->productRepo->delete($id);
        if (!$deleted) {
            return redirect()->back()->with('error', 'Proizvod ne postoji!');
        }
        return redirect()->back()->with('success', 'Proizvod obrisan!');
    }

    public function edit($id)
    {
        $product = $this->productRepo->find($id);
        if (!$product) {
            return redirect()->back()->with('error', 'Proizvod ne postoji!');
        }
        return view('admin.editProduct', compact('product'));
    }

    public function update(SaveProduct $request, $id)
    {
        $this->productRepo->update($id, $request->validated() + ['image' => $request->file('image') ?? null]);
        return redirect("/admin/products")->with('success', 'Proizvod uspešno izmenjen!');
    }
}
