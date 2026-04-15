<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems =  Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();
        return view('cart.index', compact('cartItems'));
    }
    public function add($id)
    {
        $product = Product::findOrFail($id);

        // تحقق إذا في stock
        if ($product->quantity <= 0) {
            return redirect()->back()->with('error', 'Product is out of stock!');
        }

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->first();

        if ($cart) {
            // تحقق إذا الكمية بالكارت أقل من الـ stock
            if ($cart->quantity >= $product->quantity) {
                return redirect()->back()->with('error', 'No more stock available!');
            }
            $cart->increment('quantity');
        } else {
            Cart::create([
                'user_id'    => Auth::id(),
                'product_id' => $id,
                'quantity'   => 1
            ]);
        }

     
        $product->decrement('quantity');

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function remove($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->first();

        if ($cartItem) {
           
            $product = Product::findOrFail($id);
            $product->increment('quantity', $cartItem->quantity);

            $cartItem->delete();
        }

        return redirect()->back()->with('success', 'Product removed from cart!');
    }
}
