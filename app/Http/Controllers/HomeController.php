<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_available', true)
                                  ->inRandomOrder()
                                  ->take(6)
                                  ->get();
                                  
        $categories = Category::all();
        
        return view('home', compact('featuredProducts', 'categories'));
    }
    
    public function about()
    {
        return view('about');
    }
}