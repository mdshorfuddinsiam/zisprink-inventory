<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $show_data = Purchase::with('supplier', 'branch')->latest()->get();
        return view('backend.purchase.index', compact('show_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.purchase.create', [
            'suppliers' => \App\Models\Supplier::all(),
            'branches' => \App\Models\Branch::all(),
            'products' => \App\Models\Product::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'branch_id' => 'required|exists:branches,id',
            'purchase_date' => 'required|date',
            'invoice_no' => 'required|unique:purchases,invoice_no',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
            'status' => 'required|string|in:paid,unpaid',
        ]);

        try {
            DB::beginTransaction();

            $purchase = Purchase::create([
                'supplier_id' => $request->supplier_id,
                'branch_id' => $request->branch_id,
                'purchase_date' => $request->purchase_date,
                'invoice_no' => $request->invoice_no,
                'total_amount' => collect($request->products)->sum(function ($item) {
                    return $item['quantity'] * $item['unit_price'];
                }),
                'note' => $request->note,
                'status' => $request->status,
            ]);

            foreach ($request->products as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['quantity'] * $item['unit_price'],
                ]);

                // Optional: Increase product stock
                $product = Product::find($item['product_id']);
                if ($product) {
                    $product->increment('stock', $item['quantity']);
                } else {
                    throw new \Exception("Product not found with ID: " . $item['product_id']);
                }
            }

            DB::commit();

            return redirect()->route('admin.purchases.index')->with('success', 'Purchase created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();

            // Log the error
            Log::error('Purchase creation failed: ' . $e->getMessage());

            return redirect()->route('admin.purchases.index')->with('error', 'Something went wrong!');
            // return redirect()->route('admin.purchases.index')->with('error', 'Something went wrong!'.$e->getMessage());
        }

        
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        $purchase->delete();

        return redirect()->route('admin.purchases.index')->with('success', 'Purchase deleted successfully.');
    }
}
