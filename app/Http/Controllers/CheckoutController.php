<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function store()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty!');
        }

        $total = $cartItems->sum(fn($i) => $i->product->price * $i->quantity);

        $cartData = $cartItems->map(fn($i) => [
            'product_id'   => $i->product->id,
            'product_name' => $i->product->name,
            'price'        => $i->product->price,
            'quantity'     => $i->quantity,
        ])->toArray();

        Order::create([
            'user_id'   => Auth::id(),
            'total'     => $total,
            'status'    => 'pending',
            'cart_data' => $cartData,
        ]);

        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('home')->with('success', 'Order placed successfully!');
    }
}