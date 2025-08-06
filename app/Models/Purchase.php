<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    
	// protected $fillable = [
 //        'supplier_id', 'branch_id', 'purchase_date', 'invoice_no', 'total_amount', 'note'
 //    ];
	protected $guarded = [];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }
}
