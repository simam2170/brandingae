<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankMitra extends Model
{
    use HasFactory;

    protected $table = 'bank_mitras';

    protected $fillable = [
        'mitra_id',
        'nama_bank',
        'nomor_rekening',
        'nama_pemilik',
    ];

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }
}
