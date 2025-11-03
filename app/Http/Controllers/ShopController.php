<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
     public function index()
    {
$products = [ 
    'iPhone 15', 'iPhone 16', 'iPhone17', 'Samsung s23', 'Samsung s22 ultra'
];
        return view('shop', compact('products'));

    }
}
