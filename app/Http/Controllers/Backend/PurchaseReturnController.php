<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use DB;

class PurchaseReturnController extends Controller
{

    public function getPurchasesBySupplier($supplierId)
    {
        $purchases = Purchase::where('supplier_id', $supplierId)
            ->select('id', 'invoice_no', 'purchase_date')
            ->orderBy('purchase_date', 'desc')
            ->get();

        return response()->json($purchases);
    }

    public function getPurchaseProducts($purchaseId)
    {
        $purchase = Purchase::with('items.product')->findOrFail($purchaseId);
        return view('backend.purchase-return.partials.purchase_products', compact('purchase'));
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $show_data = PurchaseReturn::with('supplier', 'purchase')->latest()->get();
        return view('backend.purchase-return.index', compact('show_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = \App\Models\Supplier::all();
        $purchases = \App\Models\Purchase::all();
        $products = \App\Models\Product::all();
        return view('backend.purchase-return.create', compact('suppliers', 'purchases', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'       => 'required|exists:suppliers,id',
            'purchase_id'       => 'required|exists:purchases,id',
            'return_date'       => 'required|date',
            'note'              => 'nullable|string|max:255',
            'products'          => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.price'      => 'required|numeric|min:0',
        ]);

        // dd($request->all());

        DB::beginTransaction();

        try {

            // Filter only products where quantity is given and > 0
            $filteredProducts = collect($request->products)->filter(function ($product) {
                return isset($product['quantity']) && $product['quantity'] > 0;
            });

            if ($filteredProducts->isEmpty()) {
                return back()->withErrors(['products' => 'At least one product must have quantity greater than 0.'])->withInput();
            }

            $return = PurchaseReturn::create([
                'supplier_id' => $request->supplier_id,
                'purchase_id' => $request->purchase_id,
                'return_date' => $request->return_date,
                'note'        => $request->note,
                'total_amount'=> collect($request->products)->sum(function ($item) {
                    return $item['quantity'] * $item['price'];
                }),
            ]);

            foreach ($filteredProducts as $item) {
                PurchaseReturnItem::create([
                    'purchase_return_id' => $return->id,
                    'product_id'         => $item['product_id'],
                    'quantity'           => $item['quantity'],
                    'price'              => $item['price'],
                    'subtotal'           => $item['quantity'] * $item['price'],
                ]);

                // Decrease product stock
                $product = Product::find($item['product_id']);
                $product->stock -= $item['quantity'];
                $product->save();
            }

            DB::commit();
            return redirect()->route('admin.purchase-returns.index')->with('success', 'Purchase return created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $return = PurchaseReturn::with('items.product', 'supplier', 'purchase')->findOrFail($id);
        return view('backend.purchase-return.show', compact('return'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $return = PurchaseReturn::findOrFail($id);
        // $return->items()->delete();
        $return->delete();

        return redirect()->back()->with('success', 'Purchase return deleted successfully.');
    }
}
