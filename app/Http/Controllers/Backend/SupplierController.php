<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Supplier;

class SupplierController extends Controller
{
    
    public function index()
    {
        $show_data = Supplier::latest()->get();
        return view('backend.supplier.index', compact('show_data'));
    }

    public function create()
    {
        return view('backend.supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'company_name' => 'nullable|string|max:191',
            'email' => 'nullable|email|max:191',
            'phone' => 'required|string|max:20|unique:suppliers,phone',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:191',
            'country' => 'nullable|string|max:191',
            'status' => 'required|boolean',
        ]);


        Supplier::create($request->all());

        return redirect()->route('admin.suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function edit(Supplier $supplier)
    {
        $edit_data = $supplier;
        return view('backend.supplier.edit', compact('edit_data'));
    }

    public function update(Request $request,Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'company_name' => 'nullable|string|max:191',
            'email' => 'nullable|email|max:191',
            'phone' => 'required|string|max:20|unique:suppliers,phone,' . $supplier->id,
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:191',
            'country' => 'nullable|string|max:191',
            'status' => 'required|boolean',
        ]);


        $supplier->update($request->all());

        return redirect()->route('admin.suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('admin.suppliers.index')->with('success', 'Supplier deleted successfully.');
    }

}
