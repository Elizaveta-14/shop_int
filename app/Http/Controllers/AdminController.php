<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;

class AdminController extends Controller
{
    public function index() { return view('admin.index'); }

    public function orders() {
        $orders = DB::table('orders')
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->select('orders.*', 'products.name as product_name')
            ->orderBy('orders.created_at', 'desc')->get();
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $id) {
        DB::table('orders')->where('id', $id)->update(['status' => $request->status]);
        return back()->with('success', 'Статус обновлен');
    }

    public function profile() { return view('admin.profile', ['user' => auth()->user()]); }

    public function updateProfile(Request $request) {
        $user = auth()->user();
        $request->validate(['name' => 'required', 'password' => 'nullable|min:6|confirmed']);
        $user->name = $request->name;
        if ($request->password) { $user->password = Hash::make($request->password); }
        $user->save();
        return back()->with('success', 'Профиль обновлен');
    }

    public function users() {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request) {
        $request->validate(['name' => 'required', 'email' => 'required|email|unique:users,email', 'password' => 'required|min:6', 'role' => 'required']);
        User::create(['name' => $request->name, 'email' => $request->email, 'password' => Hash::make($request->password), 'role' => $request->role]);
        return back()->with('success', 'Сотрудник создан');
    }

    public function products() {
        $products = Product::all();
        return view('admin.products', compact('products'));
    }

    public function storeProduct(Request $request) {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $path
        ]);

        return back()->with('success', 'Товар добавлен');
    }

    public function deleteProduct($id) {
        Product::destroy($id);
        return back()->with('success', 'Удалено');
    }
}
