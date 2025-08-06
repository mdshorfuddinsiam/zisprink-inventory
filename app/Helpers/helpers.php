<?php

if(!function_exists('cart_total')){
	function cart_total(){
		$total = 0;
		if(session()->has('cart')){
			$cart = session()->get('cart');
			foreach($cart as $row){
				$total += $row['price'] * $row['quantity'];
			}
		}
		return $total;
	}
}

if(!function_exists('cart_count')){
	function cart_count(){
		$total = 0;
		if(session()->has('cart')){
			$cart = session()->get('cart');
			foreach($cart as $row){
				$total += 1;
			}
		}
		return $total;
	}
}