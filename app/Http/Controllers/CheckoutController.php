<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItems;
use App\Models\Orders;
use App\Models\Product;    
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $cartItems = session()->get('cart', []); 
        $orderItemsData = [];
        $totalPrice = 0;
        
        foreach ($cartItems as $cartItem) {
            $product = Product::find($cartItem['product_id'] ?? null);

            if (!$product) {
                continue; 
            }

            $quantity = $cartItem['quantity'] ?? 0;
            $itemPrice = $product->price; 
            
            $totalPrice += $itemPrice * $quantity;

            $orderItemsData[] = [
                'product_id' => $product->id, 
                'amount' => $quantity, 
                'price' => $itemPrice,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        if (empty($orderItemsData)) {
             return redirect()->back()->with('error', 'Korpa je prazna ili sadrži nevažeće proizvode.');
        }

        $order = Orders::create([
            'user_id' => auth()->id() ?? 1,
            'price' => $totalPrice, 
            'status' => 'Finished', 
        ]);
        
        $finalItemsData = array_map(function($item) use ($order) {
            $item['order_id'] = $order->id;
            return $item;
        }, $orderItemsData);

        OrderItems::insert($finalItemsData); 

        session()->forget('cart');

        return redirect('/')->with('success', 'Narudžbina uspešno završena!');
    }
}