<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    
	public function index(){
		$products = Product::whereStatus(1)->get();

		// dd($products->toArray());

		return view('frontend.index', compact('products'));
		// return view('frontend.layouts.master');
	}

}
