<?php

namespace App\Http\Controllers;

use App\Exports\ProductExport;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use FFI\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function products(Request $request){
        $query = Product::with('brand','category');
        if($request->filled('search')){
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where("name","like","%{$search}%")
                ->orWhere("SKU","like","%{$search}%");
            });
        }
        if($request->filled('category')){
            $query->where('category_id',$request->input('category'));
        }
        if($request->filled('brand')){
            $query->where('brand_id',$request->input('brand'));
        }
        if($request->filled('status') && $request->input('status') != null){
            $query->where('status',$request->input('status'));
        }
        if($request->filled('sort_by') && $request->input('sort_by') != null){
            $query->orderBy($request->input('sort_by'),$request->input('sort_order'));
        }else{
            $query->orderBy('created_at','DESC');
        }
        $products = $query->paginate(10)->withQueryString();
        $categories = Category::select('id','name')->orderBy('name')->get();
        $brands = Brand::select('id','name')->orderBy('name')->get();
        return view('admin.products',compact('products','categories','brands'));
    }
    public function productCreate(){
        $categories = Category::select('id','name')->orderBy('name')->get();
        $brands = Brand::select('id','name')->orderBy('name')->get();
        return view('admin.product-create',compact('categories','brands'));
    }
    public function productStore(Request $request){
        $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'slug' => ['required', 'string', 'max:255', 'unique:products,slug'],
        'short_description' => ['nullable', 'string', 'max:255'],
        'information' => ['nullable', 'string'],
        'description' => ['nullable', 'string'],
        'regular_price' => ['required', 'numeric', 'between:0,99999999.99', 'decimal:0,2'],
        'sale_price' => ['nullable', 'numeric', 'between:0,99999999.99', 'decimal:0,2', 'lte:regular_price'],
        'SKU' => ['required', 'string', 'max:255', 'unique:products,SKU'],
        'stock_status' => ['sometimes', 'required', 'in:instock,outofstock'],
        'featured' => ['sometimes', 'boolean'],
        'quantity' => ['sometimes', 'required', 'integer', 'min:0', 'max:4294967295'],
        'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
        'status' => ['sometimes', 'required', 'boolean'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->slug = $request->slug;
        $product->short_description = $request->short_description;
        $product->information = $request->information;
        $product->description = $request->description;
        $product->regular_price = $request->regular_price;
        $product->sale_price = $request->sale_price;
        $product->SKU = $request->SKU;
        $product->stock_status = $request->stock_status;
        $product->featured = $request->featured;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->status = $request->status;

        $current_timestamp = Carbon::now()->timestamp;
        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = $current_timestamp . '.' . $image->extension();
            $this->resizeAndSaveImage($image, $imageName, 'uploads/products', 570, 604);
            $this->resizeAndSaveImage($image, $imageName, 'uploads/products/thumbnails', 270, 303);
            $product->image = $imageName;
        }

        $gallary_arr = array();
        $gallary_images = "";
        $counter = 1 ;

        if($request->hasFile('images')){
            $allowedFileExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $files = $request->file('images');
            foreach($files as $file){
                $extension = $file->getClientOriginalExtension();
                $check = in_array($extension, $allowedFileExtensions);
                if($check){
                    $imageName = $current_timestamp . '_' . $counter . '.' . $extension;
                    $this->resizeAndSaveImage($file, $imageName, 'uploads/products', 570, 604);
                    $this->resizeAndSaveImage($file, $imageName, 'uploads/products/thumbnails', 270, 303);
                    array_push($gallary_arr, $imageName);
                    $counter++;
                }
            }    
            $gallary_images = implode(',', $gallary_arr);
        }
        $product->images = $gallary_images;
        $product->save();
        return redirect()->route('admin.products')->with('success', 'Product created successfully.');
    }
    public function productEdit($id){
        $product = Product::findOrFail($id);
        $categories = Category::select('id','name')->orderBy('name')->get();
        $brands = Brand::select('id','name')->orderBy('name')->get();
        return view('admin.product-edit',compact('categories','brands','product'));
    }
    public function productUpdate(Request $request,$id){
        $product = Product::findOrFail($id);
        $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'slug' => ['required', 'string', 'max:255', 'unique:products,slug,' . $product->id],
        'short_description' => ['nullable', 'string', 'max:255'],
        'information' => ['nullable', 'string'],
        'description' => ['nullable', 'string'],
        'regular_price' => ['required', 'numeric', 'between:0,99999999.99', 'decimal:0,2'],
        'sale_price' => ['nullable', 'numeric', 'between:0,99999999.99', 'decimal:0,2', 'lte:regular_price'],
        'SKU' => ['required', 'string', 'max:255', 'unique:products,SKU,' . $product->id],
        'stock_status' => ['sometimes', 'required', 'in:instock,outofstock'],
        'featured' => ['sometimes', 'boolean'],
        'quantity' => ['sometimes', 'required', 'integer', 'min:0', 'max:4294967295'],
        'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
        'status' => ['sometimes', 'required', 'boolean'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $product->name = $request->name;
        $product->slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
        $product->short_description = $request->short_description;
        $product->information = $request->information;
        $product->description = $request->description;
        $product->regular_price = $request->regular_price;
        $product->sale_price = $request->sale_price;
        $product->SKU = $request->SKU;
        $product->stock_status = $request->stock_status;
        $product->featured = $request->featured;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->status = $request->status;

        $current_timestamp = Carbon::now()->timestamp;
        if($request->hasFile('image')){
            if($product->image && File::exists(public_path('uploads/products/' . $product->image))){
                File::delete(public_path('uploads/products/' . $product->image));
            }
            if($product->image && File::exists(public_path('uploads/products/thumbnails/' . $product->image))){
                File::delete(public_path('uploads/products/thumbnails/' . $product->image));
            }
            $image = $request->file('image');
            $imageName = $current_timestamp . '.' . $image->extension();
            $this->resizeAndSaveImage($image, $imageName, 'uploads/products', 570, 604);
            $this->resizeAndSaveImage($image, $imageName, 'uploads/products/thumbnails', 270, 303);
            $product->image = $imageName;
        }

        if ($request->hasFile('images')) {
            $newImages = [];
            $counter = 1;
            foreach ($request->file('images') as $file) {
                $imageName = $current_timestamp . '_' . $counter . '.' . $file->extension();
                $this->resizeAndSaveImage($file, $imageName, 'uploads/products', 570, 604);
                $this->resizeAndSaveImage($file, $imageName, 'uploads/products/thumbnails', 270, 303);
                $newImages[] = $imageName;
                $counter++;
            }

            // حذف القديمة بعد نجاح حفظ الجديدة
            if ($product->images) {
                foreach (explode(',', $product->images) as $old) {
                    File::delete(public_path('uploads/products/' . $old));
                    File::delete(public_path('uploads/products/thumbnails/' . $old));
                }
            }

            $product->images = implode(',', $newImages);
        }
        $product->save();
        return redirect()->route('admin.products')->with('success', 'Product updated successfully.');
    }
    public function resizeAndSaveImage($image, $imageName, $folder , $width, $height)
    {
        $imagePath = public_path($folder);
        if(!file_exists($imagePath)){
            mkdir($imagePath, 0755, true);
        }
        Image::decode($image)->resize($width,$height)->save($imagePath . '/' . $imageName);
    }
    public function productDelete($id){
        $product = Product::findOrFail($id);
        // امسح الصورة الأصلية
        if ($product->image && File::exists(public_path('uploads/products/' . $product->image))) {
            File::delete(public_path('uploads/products/' . $product->image));
            // @unlink(public_path('uploads/products/' . $product->image));
        }
        if ($product->image && File::exists(public_path('uploads/products/thumbnails/' . $product->image))) {
            File::delete(public_path('uploads/products/thumbnails/' . $product->image));
        }
        if ($product->images) {
            foreach(explode(',', $product->images) as $image){
                if (File::exists(public_path('uploads/products/' . $image))) {
                    File::delete(public_path('uploads/products/' . $image));
                }
                if (File::exists(public_path('uploads/products/thumbnails/' . $image))) {
                    File::delete(public_path('uploads/products/thumbnails/' . $image));
                }
            }
            // @unlink(public_path('uploads/products/' . $product->image));
        }
        $product->delete();
        return back()->with('success', 'Product deleted successfully');
    }
    public function productBulkDelete(Request $request){
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:products,id'
        ]);
            $ids = $request->ids;
            $products = Product::whereIn('id', $ids)->get();
            foreach ($products as $product) {
                // Delete main image
                if ($product->image && File::exists(public_path('uploads/products/' . $product->image))) {
                    File::delete(public_path('uploads/products/' . $product->image));
                }
                // Delete thumbnail
                if ($product->image && File::exists(public_path('uploads/products/thumbnails/' . $product->image))) {
                    File::delete(public_path('uploads/products/thumbnails/' . $product->image));
                }
                // Delete additional images
                if ($product->images) {
                    foreach(explode(',', $product->images) as $image){
                        if (File::exists(public_path('uploads/products/' . $image))) {
                            File::delete(public_path('uploads/products/' . $image));
                        }
                        if (File::exists(public_path('uploads/products/thumbnails/' . $image))) {
                            File::delete(public_path('uploads/products/thumbnails/' . $image));
                        }
                    }
                }
            }
            Product::destroy($ids);
            return back()->with('success', count($ids) . 'Products deleted successfully');
    }
    public function productExport(){
        return Excel::download(new ProductExport,'products.xlsx');
    }
}
