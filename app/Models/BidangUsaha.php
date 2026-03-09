<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BidangUsaha extends Model
{
    use HasFactory;

    protected $table = 'bidang_usaha';

    protected $fillable = [
        'nama',
    ];

    public function mitras(): BelongsToMany
    {
        return $this->belongsToMany(Mitra::class, 'bidang_usaha_mitra');
    }
}
