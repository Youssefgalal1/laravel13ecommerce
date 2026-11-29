<?php

namespace App\Http\Controllers;

use App\Facades\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('cart.index');
    }

    public function add_to_cart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        Cart::instance('cart')->add($request->product_id, $request->name, $request->qty, $request->price)->associate('App\Models\Product');
        return back()->with('success','the product added to cart successfully');
    }

    public function update_cart(Request $request)
    {
        $request->validate([
            'rowId' => 'required|string',
            'qty' => 'required|integer|min:-1',
        ]);

        Cart::instance('cart')->update($request->rowId, $request->qty);
        return back()->with('success','the product updated to cart successfully');
    }

    public function remove_from_cart(Request $request)
    {
        $request->validate([
            'rowId' => 'required|string',
        ]);

        Cart::instance('cart')->remove($request->rowId);
        return back()->with('success','the product removed from cart successfully');
    }

    public function destroy_cart()
    {
        Cart::instance('cart')->destroy();
        return back()->with('success','the cart has been cleared successfully');
    }
}
