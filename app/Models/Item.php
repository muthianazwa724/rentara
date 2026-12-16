<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'description',
        'latitude',
        'longitude',
        'image',
        'price_per_day',
        'stock',
        'deposit',
        'status',
        'promotion_status',
        'promotion_proof',
        'promoted_until',
        'rent_count',
        'qr_code',
        'is_student_special',
    ];

    protected $casts = [
        'promoted_until' => 'datetime',
    ];

    public function isPromoted(): bool
    {
        return $this->promotion_status === 'aktif'
            && $this->promoted_until
            && $this->promoted_until->isFuture();
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}