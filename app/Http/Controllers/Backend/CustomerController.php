<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Customer;
use App\Services\ImageService;

class CustomerController extends Controller
{

    protected $service;

    public function __construct(ImageService $service){
        $this->service = $service;
    }

    public function index()
    {
        // $show_data = Customer::latest()->paginate(15);
        $show_data = Customer::latest()->get();
        return view('backend.customer.index', compact('show_data'));
    }

    public function create()
    {
        return view('backend.customer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|unique:customers,phone,',
            'address' => 'nullable|string|max:500',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5140',
            'status' => 'nullable|boolean',
        ]);

        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $this->service->imageStore($request, 'customer_image-', 'customer');
        }
        $data['status'] = $request->status ?? 0;

        Customer::create($data);

        return redirect()->route('admin.customers.index')->with('success', 'Customer created successfully.');
    }

    public function edit(Customer $customer)
    {
        $edit_data = $customer;
        return view('backend.customer.edit', compact('edit_data'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$customer->id,
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|unique:customers,phone,'.$customer->id,
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5140',
            'status' => 'nullable|boolean',
        ]);

        // dd($request->all());

        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $this->service->imageUpdate($request, 'customer_image-', 'customer', $customer->image);
        }

        $customer->update($data);

        return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $this->service->imageDelete($customer->image);
        $customer->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted successfully.');
    }

}
