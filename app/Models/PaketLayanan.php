<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketLayanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'layanan_id',
        'nama',
        'harga',
        'deskripsi',
    ];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}
