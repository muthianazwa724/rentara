<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'item_id',
        'start_date',
        'end_date',
        'delivery_method',
        'delivery_address',
        'contract_agreed',
        'base_price',
        'discount_amount',
        'deposit_amount',
        'shipping_cost',
        'total_price',
        'dp_amount',
        'fine_amount',
        'status',
        'rejection_reason',
        'photo_before',
        'photo_after',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}