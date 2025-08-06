<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\ChildCategory;
use App\Models\Brand;
use App\Services\ImageService;
use Str;

class ProductController extends Controller
{
    protected $service;

    public function __construct(ImageService $service){
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $show_data = Product::with('category', 'subcategory', 'brand')->latest()->get();
        return view('backend.product.index', compact('show_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::whereStatus(1)->get();
        $subcategories = SubCategory::whereStatus(1)->get();
        $childcategories = ChildCategory::whereStatus(1)->get();
        $brands = Brand::whereStatus(1)->get();
        return view('backend.product.create', compact('categories', 'subcategories', 'childcategories', 'brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'child_category_id' => 'nullable|exists:child_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'name' => 'required|string|max:255|unique:products,name',
            'price' => 'required|numeric',
            'old_price' => 'nullable|numeric',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|unique:products,sku',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $this->service->imageStore($request, 'product_image-', 'product');
        }

        $data['slug'] = Str::slug($data['name']);
        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::whereStatus(1)->get();
        $subcategories = SubCategory::whereStatus(1)->get();
        $childcategories = ChildCategory::whereStatus(1)->get();
        $brands = Brand::whereStatus(1)->get();
        $edit_data = $product;
        return view('backend.product.edit', compact('edit_data', 'categories', 'subcategories', 'childcategories', 'brands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'child_category_id' => 'nullable|exists:child_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'name' => 'required|string|max:255|unique:products,name,'.$product->id,
            'price' => 'required|numeric',
            'old_price' => 'nullable|numeric',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|unique:products,sku',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
        ]);


        // dd($request->all());

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $this->service->imageUpdate($request, 'product_image-', 'product', $product->image);
        }

        $data['slug'] = Str::slug($data['name']);
        $product->update($data);

        return redirect()->route('admin.products.index')->with('info', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->service->imageDelete($product->image);
        $product->delete();

        return redirect()->back()->with('success', 'Product deleted successfully!!');
    }
}
