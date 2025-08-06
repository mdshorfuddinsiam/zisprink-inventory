<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChildCategory extends Model
{
    
	protected $guarded = [];

	public function subcategory(){
		return $this->belongsTo(SubCategory::class, 'sub_category_id', 'id');
	}

}
