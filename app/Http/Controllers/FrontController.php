<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->where('is_available', true)->paginate(6);

        return view('home.index', compact('products'));
    }
}
