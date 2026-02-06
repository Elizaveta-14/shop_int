<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index() {
        $products = Product::where('is_visible', true)->get();
        return view('shop.index', compact('products'));
    }

    public function addToCart($id) {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = ["name" => $product->name, "quantity" => 1, "price" => $product->price];
        }
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Товар добавлен!');
    }

    public function showCart() { return view('shop.cart'); }

    public function showCheckout() { return view('shop.checkout'); }

    public function storeOrder(Request $request) {
        $request->validate(['customer_name' => 'required', 'phone' => 'required']);
        $cart = session()->get('cart');

        if(!$cart) return redirect('/');

        foreach($cart as $id => $details) {
            DB::table('orders')->insert([
                'user_id' => 1, 
                'product_id' => $id,
                'customer_name' => $request->customer_name,
                'phone' => $request->phone,
                'status' => 'new',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        session()->forget('cart');
        return redirect()->route('thanks');
    }
}
