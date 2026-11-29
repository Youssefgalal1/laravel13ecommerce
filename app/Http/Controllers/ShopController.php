<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request){
        $query = Product::query()->where('status', 1);
        $sortBy = $request->input('sort_by', 'newest');
        $perPage = $request->input('per_page', 3);
        match ($sortBy) {
            'price_asc' => $query->orderBy('sale_price', 'asc'),
            'price_desc' => $query->orderBy('sale_price', 'desc'),
            'featured' => $query->orderBy('created_at', 'desc'),
            default => $query->orderBy('created_at', 'desc'),
        };
        if($request->filled('brand')){
            $brandIds = $request->input('brand',[]);
            $query->whereIn('brand_id',$brandIds);
        }
        if($request->filled('category')){
            $categoryIds = $request->input('category',[]);
            $query->whereIn('category_id',$categoryIds);
        }
        if($request->filled('min_price') && $request->filled('max_price')){
            $query->whereBetween('regular_price', [$request->input('min_price'), $request->input('max_price')]);
        }
        if($request->filled('search')){
            $searchTerm = $request->input('search');
            $query->where(function ($q) use($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                       ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }
        $products = $query->paginate($perPage)->withQueryString();
        $brands = Brand::withCount('products')->orderBy('name','asc')->get();
        $categories = Category::withCount('products')->orderBy('name','asc')->get();
        return view('shop.index', compact('products', 'brands','categories'));
    }
    public function productDetails(string $slug){
        $product = Product::where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 1)
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();
        return view('shop.product-details', compact('product', 'relatedProducts'));
    }
}
