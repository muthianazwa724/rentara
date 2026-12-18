<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'item_id',
        'quantity',
        'event_id',
        'start_date',
        'end_date',
        'total_days',
        'delivery_method',
        'distance_km',
        'delivery_address',
        'base_price',
        'discount_amount',
        'admin_fee',
        'shipping_cost',
        'total_price',
        'dp_amount',
        'deposit_amount',
        'payment_method',
        'payment_proof',
        'contract_agreed',
        'status',
        'rejection_reason',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}