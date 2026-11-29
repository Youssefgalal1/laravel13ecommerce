<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class AdminController extends Controller
{
    public function index(){
        return view('admin.index');
    }

    public function brands(){
        $query = Brand::query();
        if($search = request('search')){
            $query->where('name','LIKE',"%{$search}%");
        }
        if(request()->filled('status')){
            $query->where('status', request('status'));
        } 

        $brands = $query->orderBy('id','ASC')->paginate(10)->withQueryString();
        return view('admin.brands',compact('brands'));
    }

    public function brandCreate(){
        return view('admin.brand-create');
    }

    public function GenerateThumbnailImage($image, $imageName, $folder, $width = 124, $height = 124)
    {
       $thumbnailPath = public_path($folder . "/thumbnails");
       if(!file_exists($thumbnailPath)){
        mkdir($thumbnailPath,0755,true);
       }
       Image::decode($image)->resize($width,$height)->save($thumbnailPath . '/' .$imageName);
    }

    public function brandStore(Request $request){
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'slug'   => 'nullable|string|max:255|unique:brands,slug', // غيّر categories لاسم الجدول الصح
            'image'  => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
            'status' => 'nullable',
        ]);
        // 2. Handle file upload (لو فيه صورة مثلاً)
        if ($request->hasFile('image')) {
            $imageName = time() . "_" . uniqid() . "." . $request->image->extension();
            $request->image->move(public_path('uploads/brands'), $imageName);
            $validated['image'] = $imageName;
        }
        $validated['slug'] = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
        $validated['status'] = $request->has('status') ? 1 : 0;
        // 3. Create the record
        $brand = Brand::create($validated);
        $this->GenerateThumbnailImage(public_path('uploads/brands/' . $imageName),$imageName,"uploads/brands",124,124);
        // 4. Return response
        return redirect()->route('admin.brands')->with('success', 'Brand added successfuly');
    }


    public function brandEdit($id){
        $brand = Brand::findOrFail($id);
        return view('admin.brand-edit',compact('brand'));
    }

    public function brandUpdate(Request $request,Brand $brand)
    {
        // 1. Validation
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'slug'   => 'nullable|string|max:255|unique:brands,slug,' . $brand->id,
            'image'  => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
            'status' => 'nullable',
        ]);

        // 2. Handle file upload (لو فيه صورة جديدة)
        if ($request->hasFile('image')) {
            // امسح الصورة القديمة لو موجودة
            if ($brand->image && File::exists(public_path('uploads/brands/' . $brand->image))) {
                File::delete(public_path('uploads/brands/' . $brand->image));
            }
                // امسح الـ Thumbnail القديم كمان
            if ($brand->image && File::exists(public_path('uploads/brands/thumbnails/' . $brand->image))) {
                File::delete(public_path('uploads/brands/thumbnails/' . $brand->image));
            }

            $imageName = time() . "_" . uniqid() . "." . $request->image->extension();
            $request->image->move(public_path('uploads/brands'), $imageName);
            $validated['image'] = $imageName;

            // اعمل thumbnail للصورة الجديدة بس
            $this->GenerateThumbnailImage(public_path('uploads/brands/' . $imageName),$imageName,"uploads/brands",124,124);
        }

        $validated['slug'] = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
        $validated['status'] = $request->has('status') ? 1 : 0;

        // 3. Update the record (مش create!)
        $brand->update($validated);

        // 4. Return response
        return redirect()->route('admin.brands')->with('success', 'Brand updated successfully');
    }

    public function brandDelete(Brand $brand){
        // امسح الصورة الأصلية
        if ($brand->image && File::exists(public_path('uploads/brands/' . $brand->image))) {
            File::delete(public_path('uploads/brands/' . $brand->image));
            // @unlink(public_path('uploads/brands/' . $brand->image));
        }

        // امسح الـ Thumbnail كمان
        if ($brand->image && File::exists(public_path('uploads/brands/thumbnails/' . $brand->image))) {
            File::delete(public_path('uploads/brands/thumbnails/' . $brand->image));
        }
        $brand->delete();
        return back()->with('success', 'Brand deleted successfully');
    }

    public function categories(){
        $query = Category::query();
        if($search = request('search')){
            $query->where('name','LIKE',"%{$search}%");
        }
        if(request()->filled('status')){
            $query->where('status', request('status'));
        } 

        $categories = $query->orderBy('id','DESC')->paginate(10)->withQueryString();
        return view('admin.categories',compact('categories'));
    }

    public function categoryCreate(){
        $parentCategories = Category::where('parent_id',null)->orderby('name','ASC')->get();
        return view('admin.category-create',compact('parentCategories'));
    }

    //                  <--------------------------categoryStore-------------------------->
    public function categoryStore(Request $request){
            // 1. Validation
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'slug'   => 'nullable|string|max:255|unique:categories,slug', // غيّر categories لاسم الجدول الصح
            'parent_id' => 'nullable|exists:categories,id',
            'image'  => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
            'status' => 'nullable',
        ]);

        // 2. Handle file upload (لو فيه صورة مثلاً)
        if ($request->hasFile('image')) {
            $imageName = time() . "_" . uniqid() . "." . $request->image->extension();
            $request->image->move(public_path('uploads/categories'), $imageName);
            $validated['image'] = $imageName;
        }
        $validated['slug'] = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
        $validated['status'] = $request->has('status') ? 1 : 0;
        // 3. Create the record
        $category = Category::create($validated);
        $this->GenerateThumbnailImage(public_path('uploads/categories/' . $imageName),$imageName,"uploads/categories",124,124);
        // 4. Return response
        return redirect()->route('admin.categories')->with('success', 'Category added successfuly');
    }
    //                  <--------------------------categoryEdit-------------------------->
    public function categoryEdit($id){
        $category = Category::findOrFail($id);
        $parentCategories = Category::where('parent_id',null)->where('id','!=',$category->id)->orderby('name','ASC')->get();
        return view('admin.category-edit',compact('category','parentCategories'));
    }
    //                  <--------------------------categoryUpdate-------------------------->
    public function categoryUpdate(Request $request, Category $category)
    {
        // 1. Validation
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'slug'   => 'nullable|string|max:255|unique:categories,slug,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id',
            'image'  => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
            'status' => 'nullable',
        ]);

        // 2. Handle file upload (لو فيه صورة جديدة)
        if ($request->hasFile('image')) {
            // امسح الصورة القديمة لو موجودة
            if ($category->image && File::exists(public_path('uploads/categories/' . $category->image))) {
                File::delete(public_path('uploads/categories/' . $category->image));
            }
                // امسح الـ Thumbnail القديم كمان
            if ($category->image && File::exists(public_path('uploads/categories/thumbnails/' . $category->image))) {
                File::delete(public_path('uploads/categories/thumbnails/' . $category->image));
            }

            $imageName = time() . "_" . uniqid() . "." . $request->image->extension();
            $request->image->move(public_path('uploads/categories'), $imageName);
            $validated['image'] = $imageName;
            $category->update($validated);
            // اعمل thumbnail للصورة الجديدة بس
            $this->GenerateThumbnailImage(public_path('uploads/categories/' . $imageName),$imageName,"uploads/categories",124,124);
            return redirect()->route('admin.categories')->with('success', 'Category updated successfuly');
        }
    }

    public function categoryDelete(Category $category){
        // امسح الصورة الأصلية
        if ($category->image && File::exists(public_path('uploads/categories/' . $category->image))) {
            File::delete(public_path('uploads/categories/' . $category->image));
            // @unlink(public_path('uploads/categories/' . $category->image));
        }

        // امسح الـ Thumbnail كمان
        if ($category->image && File::exists(public_path('uploads/categories/thumbnails/' . $category->image))) {
            File::delete(public_path('uploads/categories/thumbnails/' . $category->image));
        }
        $category->delete();
        return back()->with('success', 'Category deleted successfully');
    }

}