<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

	protected $guarded = [];

	public function category(){
		return $this->belongsTo(Category::class, 'category_id', 'id');
	}
    
	public function subcategory(){
		return $this->belongsTo(SubCategory::class, 'sub_category_id', 'id');
	}
    
	public function childcategory(){
		return $this->belongsTo(ChildCategory::class, 'child_category_id', 'id');
	}
    
	public function brand(){
		return $this->belongsTo(Brand::class, 'brand_id', 'id');
	}
    
}
