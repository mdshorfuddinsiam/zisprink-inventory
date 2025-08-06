<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Area;
use App\Models\ShippingAddress;
use App\Models\Order;
use App\Models\OrderItem;
use DB;

class OrderController extends Controller
{
    
	public function orderSave(Request $request){
		$request->validate([
	        'name' => 'required|string|max:255',
	        'phone' => 'required|string|max:20',
	        'email' => 'nullable|email|string|max:20',
	        'address' => 'required|string',
	        'area_id' => 'required|exists:areas,id',
	        'note' => 'nullable|string',
	        'payment_method' => 'required|in:cod,bank,check,paypal',
	    ]);

		// dd($request->all());

		$userId = auth()->user()->id;
		$area = Area::findOrFail($request->area_id);
		$subtotal = cart_total();
		$total = cart_total() + $area->charge;
		$cart = session()->get('cart');

		// dd($cart);

		try{
			DB::beginTransaction();

			$shippingAddress = ShippingAddress::create([
				'user_id' => $userId,
				'name' => $request->name,
		        'phone' => $request->phone,
		        'email' => $request->email,
		        'address' => $request->address,
			]);

			$order = Order::create([
				'user_id' => $userId,
				'shipping_address_id' => $shippingAddress->id,
				'subtotal' => $subtotal,
				'shipping_charge' => $area->charge,
				'total' => $total,
				'note' => $request->note,
				'payment_method' => $request->payment_method,
			]);

			foreach($cart as $key => $row){
				$orderItem = OrderItem::create([
					'order_id' => $order->id,
					'product_id' => $key,
					'quantity' => $row['quantity'],
					'price' => $row['price'],
				]);
			}

			DB::commit();
			session()->forget('cart');

			return redirect('/')->with('success', 'Order save successfully!!');
		} 
		catch (\Exception $e){
			DB::rollback();

			\Log::error('Order placement failed'. $e->getMessage());

			return back()->with('error', 'Something went wrong while placing the order. Please try again.');
		}
	}

}
