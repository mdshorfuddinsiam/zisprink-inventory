<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Area;

class CheckoutController extends Controller
{
    
	public function checkoutForm(){
		$cart = session()->get('cart', []);
		$areas = Area::whereStatus(1)->get();
		return view('frontend.pages.checkout', compact('cart', 'areas'));
	}

    
}
