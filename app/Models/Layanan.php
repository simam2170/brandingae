<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'mitra_id',
        'nama_layanan',
        'kategori',
        'klasifikasi',
        'detail_klasifikasi',
        'harga',
        'estimasi_hari',
        'deskripsi',
        'thumbnail',
        'status',
    ];

    protected $casts = [
        'detail_klasifikasi' => 'array',
    ];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function paket()
    {
        return $this->hasMany(PaketLayanan::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'layanan_branding_id');
    }

    public function getCompletedOrdersCountAttribute()
    {
        return $this->orders()->where('status', 'selesai')->count();
    }

    /**
     * Get the thumbnail URL (local file or external URL).
     */
    public function getThumbnailUrlAttribute(): string
    {
        if (!$this->thumbnail) {
            return 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=400&q=80';
        }

        // If it's already a full URL, return as-is
        if (str_starts_with($this->thumbnail, 'http')) {
            return $this->thumbnail;
        }

        // Otherwise it's a local file
        return asset('uploads/layanan/' . $this->thumbnail);
    }
}
