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
        'image',
        'price_per_day',
        'deposit',
        'status', // menunggu_persetujuan, tersedia, disewa, perawatan, rusak, ditolak
        'rent_count',
        'qr_code',
        'is_student_special',
    ];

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