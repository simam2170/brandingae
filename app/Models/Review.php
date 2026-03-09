<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mitra_id',
        'layanan_id',
        'order_id',
        'rating',
        'review',
        'custom_response',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
