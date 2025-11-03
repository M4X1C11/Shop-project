<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
 public function index()
{

$sat = date('H');

    $trenutnoVreme = date('H:i:s'); // veliko H = 24h format
    return view('welcome', compact('trenutnoVreme', 'sat'));
}
}
