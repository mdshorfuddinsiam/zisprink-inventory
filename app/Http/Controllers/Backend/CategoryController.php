<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Branch;
use App\Services\ImageService;
use Str;

class CategoryController extends Controller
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
        $branches = Branch::whereStatus(1)->orderBy('name', 'asc')->get();
        $show_data = Category::with('branch')->latest()->get();
        return view('backend.category.index', compact('show_data', 'branches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.category.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5140',
            'status' => 'nullable|boolean',
            'branch_id' => 'nullable|exists:branches,id'    // gpt
        ]);

        // dd($request->all());

        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $this->service->imageStore($request, 'category_image-', 'category');
        }

        $data['slug'] = Str::slug($request->name);
        $data['status'] = $request->status ?? 0;

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        // $edit_data = $category;
        // return view('backend.category.edit', compact('edit_data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$category->id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5140',
            'status' => 'required|boolean',
            'branch_id' => 'nullable|exists:branches,id'    // gpt
        ]);

        // dd($request->all());

        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $this->service->imageUpdate($request, 'category_image-', 'category', $category->image);
        }

        $data['slug'] = Str::slug($request->name);

        $category->update($data);

        // return redirect()->route('admin.categories.index')->with('message', 'Category updated successfully!!');
        return redirect()->route('admin.categories.index')->with('info', 'Category updated successfully!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $this->service->imageDelete($category->image);
        $category->delete();
        return redirect()->back()->with('success', 'Category deleted successfully!!');
    }
}
