<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
     public function index()
     {
            $categories = Category::all();
            $productsWithoutCategory = Product::whereNull('category_id')->get();
            $products = Product::latest()->get();

            return view('home',compact('categories','productsWithoutCategory','products'));

     }
}
