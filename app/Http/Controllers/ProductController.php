<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_visible', true);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Мы используем paginate, чтобы метод ->links() заработал
        $products = $query->paginate(8); 
        
        return view('shop.index', compact('products'));
    }
}
