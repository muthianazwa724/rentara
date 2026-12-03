<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'item_id',
        'event_id',
        'start_date',
        'end_date',
        'delivery_method',
        'distance_km',
        'delivery_address',
        'contract_agreed',
        'base_price',
        'discount_amount',
        'deposit_amount', // Sekarang digunakan untuk menyimpan Biaya Admin Rp 2.500
        'shipping_cost',
        'total_price',
        'dp_amount',
        'payment_method',
        'payment_proof',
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

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}