<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class WelcomeController extends Controller
{
 public function index()
{

$sat = date('H');


   // Uzmi poslednjih 6 proizvoda
        $products = Product::orderBy('created_at', 'desc')->take(6)->get();



    

    $trenutnoVreme = date('H:i:s'); // veliko H = 24h format
    return view('welcome', compact('trenutnoVreme', 'sat', 'products', ));

   

 
}
}
