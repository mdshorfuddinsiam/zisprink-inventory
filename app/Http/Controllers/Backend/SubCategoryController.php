<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\SubCategory;
use App\Models\ChildCategory;
use App\Services\ImageService;
use Str;

class SubCategoryController extends Controller
{
    protected $service;

    public function __construct(ImageService $service){
        $this->service = $service;
    }

    // --------- ajax ----------
    public function getSubCategories(Request $request)
    {
        $data = SubCategory::where('category_id', $request->category_id)->whereStatus(1)->get();
        return response()->json([
            'data' => $data,
        ]);
    }
    public function getChildCategories(Request $request)
    {
        // dd($request->all());
        $data = ChildCategory::where('sub_category_id', $request->sub_category_id)->whereStatus(1)->get();
        return response()->json([
            'data' => $data,
        ]);
    }



    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::whereStatus(1)->orderBy('name', 'asc')->get();
        $show_data = SubCategory::with('category')->get();
        return view('backend.subcategory.index', compact('show_data', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $categories = Category::whereStatus(1)->orderBy('name', 'asc')->get();
        // return view('backend.subcategory.index', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:255|unique:sub_categories,name',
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

        SubCategory::create($data);

        return redirect()->route('admin.subcategories.index')->with('success', 'Sub-Category created successfully!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(SubCategory $subcategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SubCategory $subcategory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SubCategory $subcategory)
    {
        $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:255|unique:sub_categories,name,'.$subcategory->id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5140',
            'status' => 'required|boolean'
        ]);

        // dd($request->all());

        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $this->service->imageStore($request, 'subcategory_image-', 'subcategory', $subcategory->image);
        }

        $data['slug'] = Str::slug($request->name);

        $subcategory->update($data);

        // return redirect()->route('admin.categories.index')->with('message', 'Category updated successfully!!');
        return redirect()->route('admin.subcategories.index')->with('info', 'Sub-Category updated successfully!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SubCategory $subcategory)
    {
        $this->service->imageDelete($subcategory->image);
        $subcategory->delete();
        return redirect()->back()->with('success', 'Sub-Category deleted successfully!!');
    }
}
