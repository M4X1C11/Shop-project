<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductRepository
{
    private $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    // Test metoda
    public function test()
    {
        // samo za proveru da repo radi
        return "Repository radi!";
    }

    // Dohvati sve proizvode
    public function all()
    {
        return $this->productModel->all();
    }

    // Kreiranje novog proizvoda
    public function create(array $data)
    {
        if (isset($data['image'])) {
            $data['image'] = $data['image']->store('images', 'public');
        }

        return $this->productModel->create($data);
    }

    // Pronađi proizvod po id
    public function find($id)
    {
        return $this->productModel->find($id);
    }

    // Update proizvoda
    public function update($id, array $data)
    {
        $product = $this->find($id);
        if (!$product) return null;

        if (isset($data['image'])) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $data['image']->store('images', 'public');
        }

        $product->update($data);
        return $product;
    }

    // Brisanje proizvoda
    public function delete($id)
    {
        $product = $this->find($id);
        if (!$product) return false;

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        return $product->delete();
    }
}
