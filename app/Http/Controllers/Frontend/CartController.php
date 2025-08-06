<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    
	public function addToCart(Request $request){
		// dd($request->all());

		$product = Product::findOrFail($request->id);
		// dd($product);
		$cart = session()->get('cart', []);
		// dd($cart);

		if(isset($cart[$product->id])){
			$cart[$product->id]['quantity']++; 
			// $cart[$product->id]['quantity'] = $cart[$product->id]['quantity'] + 1; 
		}
		else{
			$cart[$product->id] = [
				'id' => $product->id,
				'name' => $product->name,
				'price' => $product->price,
				'quantity' => 1,
				'options' => [
					'image' => $product->image,
				]
			];
		}

		session()->put('cart', $cart);

		return response()->json([
			'success' => 'Product added to cart!!',
		]);
	}

	public function getCart(){
		$cart = session('cart', []);
		// dd($cart);

		// $total = 0;
		// if(session()->has('cart')){
		// // if(isset($cart) && !empty($)){
		// 	foreach($cart as $row){
		// 		$total += $row['price'] * $row['quantity'];
		// 	}	
		// }
		// // dd($total);

		// dd(cart_total());

		return view('frontend.pages.cart', compact('cart'));
	}

	public function updateCart(Request $request){
		// dd($request->all());

		// $product = Product::findOrFail($request->id);
		$cart = session()->get('cart', []);
		if(isset($cart[$request->id])){
			$cart[$request->id]['quantity'] = $request->quantity;
			session()->put('cart', $cart);
			return response()->json([
				'success' => 'Cart updated successfully!!',
				'update_data' => $cart[$request->id],
				'data' => $cart,
				'mini_cart_html' => view('frontend.layouts.partials.cart_mini', ['cart' => $cart])->render(),
			], 200);
		}

		return response()->json(['error' => 'Product not found in cart'], 404);
	}

	public function removeCart(Request $request){
		// dd($request->all());

		$cart = session()->get('cart', []);
		if(isset($cart[$request->id])){
			unset($cart[$request->id]);
			session()->put('cart', $cart);
			return response()->json([
				'success' => 'Cart item remove successfully!!',
				'data' => $cart,
				'mini_cart_html' => view('frontend.layouts.partials.cart_mini', ['cart' => $cart])->render(),
			], 200);
		}

		return response()->json(['error' => 'Product not found in cart'], 404);
	}

	public function clearCart(Request $request)
	{
		// dd($request->all());
		// dd($request->ajax());

		if($request->ajax()){
			if(session()->has('cart')){
				session()->forget('cart');
			}

			return response()->json([
	            'status' => 'success',
	            'message' => 'Cart has been cleared.',
	        ]);
		}

		return response()->json([
	        'status' => 'error',
	        'message' => 'Invalid request.',
	    ]);
	}

}
