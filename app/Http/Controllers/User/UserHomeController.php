<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class UserHomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('category')->take(8)->get();
        $categories = Category::withCount('products')->take(6)->get();
        
        return view('user.home', compact('featuredProducts', 'categories'));
    }
}

