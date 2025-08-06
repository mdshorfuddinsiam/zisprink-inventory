<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ChildCategory;
use App\Models\SubCategory;
use App\Models\Category;
use App\Services\ImageService;
use Str;

class ChildCategoryController extends Controller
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
        $categories = Category::whereStatus(1)->orderBy('name', 'asc')->get();
        $subcategories = SubCategory::whereStatus(1)->orderBy('name', 'asc')->get();
        $show_data = ChildCategory::with('subcategory')->get();
        return view('backend.childcategory.index', compact('show_data', 'categories', 'subcategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'sub_category_id' => 'required|integer|exists:sub_categories,id',
            'name' => 'required|string|max:255|unique:child_categories,name',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5140',
            'status' => 'nullable|boolean'
        ]);

        // dd($request->all());

        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $this->service->imageStore($request, 'subcategory_image-', 'subcategory');
        }

        $data['slug'] = Str::slug($request->name);
        $data['status'] = $request->status ?? 0;

        ChildCategory::create($data);

        return redirect()->route('admin.childcategories.index')->with('success', 'Child-Category created successfully!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(ChildCategory $childcategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ChildCategory $childcategory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ChildCategory $childcategory)
    {
        $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'sub_category_id' => 'required|integer|exists:sub_categories,id',
            'name' => 'required|string|max:255|unique:sub_categories,name,'.$childcategory->id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5140',
            'status' => 'required|boolean'
        ]);

        // dd($request->all());

        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $this->service->imageUpdate($request, 'subcategory_image-', 'subcategory', $childcategory->image);
        }

        $data['slug'] = Str::slug($request->name);

        $childcategory->update($data);

        // return redirect()->route('admin.categories.index')->with('message', 'Category updated successfully!!');
        return redirect()->route('admin.childcategories.index')->with('info', 'Child-Category updated successfully!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ChildCategory $childcategory)
    {
        $this->service->imageDelete($childcategory->image);
        $childcategory->delete();
        return redirect()->back()->with('success', 'Child-Category deleted successfully!!');
    }
}
