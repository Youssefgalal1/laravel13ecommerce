<?php

namespace App\Http\Controllers;

use App\Facades\Cart;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        return view('wishlist.index');
    }

    public function add_to_wishlist(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'name' => 'required|string',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0'
        ]);

        Cart::instance('wishlist')->add($request->product_id, $request->name, $request->qty, $request->price)
        ->associate('App\Models\Product');

        return back()->with(['message' => 'Item added to wishlist successfully.']);
    }

    public function remove_from_wishlist($rowId)
    {
        Cart::instance('wishlist')->remove($rowId);

        return back()->with(['message' => 'Item removed from wishlist successfully.']);
    }

    public function destroy_wishlist()
    {
        Cart::instance('wishlist')->destroy();

        return back()->with(['message' => 'Wishlist cleared successfully.']);
    }

    public function move_to_cart($rowId)
    {
        $item = Cart::instance('wishlist')->content()->get($rowId);

        if ($item) {
            Cart::instance('wishlist')->remove($rowId);
            Cart::instance('cart')->add($item->id, $item->name, $item->qty, $item->price)
                ->associate('App\Models\Product');

            return back()->with(['message' => 'Item moved to cart successfully.']);
        }

        return back()->with(['error' => 'Item not found in wishlist.']);
    }
}
