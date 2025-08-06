<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Brand;
use Str;
use File;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('backend.brand.index', [
            'show_data' => Brand::all(),
        ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.brand.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5140',
            'status' => 'nullable|boolean'
        ]);

        // dd($request->all());

        $data = $request->all();

        if($request->hasFile('image')){
            $image = $request->file('image');
            $name = 'brand_image-'.time().uniqid().rand(1111, 9999).'.'.$image->getClientOriginalExtension();
            $folder = 'uploads/brand/';
            $image->move($folder,$name);
            $data['image'] = $folder.$name;
        }

        $data['slug'] = Str::slug($request->name);
        $data['status'] = $request->status ?? 0;

        Brand::create($data);

        return redirect()->route('admin.brands.index')->with('message', 'Brand created successfully!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Brand $brand)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand)
    {
        $edit_data = $brand;
        return view('backend.brand.edit', compact('edit_data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5140',
            'status' => 'required|boolean'
        ]);

        // dd($request->all());

        $data = $request->all();

        if($request->hasFile('image')){
            if(File::exists($brand->image)){
                File::delete($brand->image);
            }
            $image = $request->file('image');
            $name = 'brand_image-'.time().uniqid().rand(1111, 9999).'.'.$image->getClientOriginalExtension();
            $folder = 'uploads/brand/';
            $image->move($folder,$name);
            $data['image'] = $folder.$name;
        }

        $data['slug'] = Str::slug($request->name);

        $brand->update($data);

        return redirect()->route('admin.brands.index')->with('message', 'Brand updated successfully!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        // dd($brand);
        if(file_exists($brand->image)){
            unlink($brand->image);
        }

        $brand->delete();
        return redirect()->back()->with('message', 'Brand deleted successfully!!');
    }
}
