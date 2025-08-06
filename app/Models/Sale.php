<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    
	protected $guarded = [];

	// protected $fillable = [
 //        'branch_id', 'customer_id', 'invoice_no', 'sale_date',
 //        'subtotal', 'discount', 'grand_total',
 //        'payment_method', 'paid_amount', 'due_amount', 'note'
 //    ];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

}
