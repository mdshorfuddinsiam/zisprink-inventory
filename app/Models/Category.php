<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    
    // protected $fillable = [
    //     'name', 'slug', 'description', 'image', 'status', 'branch_id'
    // ];
	protected $guarded = [];


    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    
}
