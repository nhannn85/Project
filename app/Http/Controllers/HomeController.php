<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::query()
            ->with('category')
            ->orderByDesc('id')
            ->get();

        $categories = Category::query()->orderBy('name')->get();

        return view('home', compact('products', 'categories'));
    }
}
