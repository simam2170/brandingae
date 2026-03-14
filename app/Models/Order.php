<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'mitra_id',
        'layanan_branding_id',
        'paket',
        'jumlah',
        'total_harga',
        'status',
        'total',
        'metode_pembayaran',
        'expired_at',
        'catatan',
        'whatsapp',
        'reviewed_at',
        'bukti_pembayaran',
        'catatan_admin',
        'bukti_selesai',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'reviewed_at' => 'datetime',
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
        return $this->belongsTo(Layanan::class, 'layanan_branding_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'pesanan_id'); // Assuming foreign key is pesanan_id based on UserOrderController
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'order_id');
    }

    public function orderPost()
    {
        return $this->hasOne(OrderPost::class);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'selesai')->whereNotNull('bukti_selesai');
    }

    public function isExpired()
    {
        return $this->expired_at && $this->expired_at->isPast();
    }
}
