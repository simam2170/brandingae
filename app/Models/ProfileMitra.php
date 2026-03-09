<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileMitra extends Model
{
    use HasFactory;

    protected $table = 'profile_mitras';

    protected $fillable = [
        'mitra_id',
        'nama_mitra',
        'deskripsi',
        'foto_profil',
        'kota',
        'instagram',
        'tiktok',
        'youtube',
        'facebook',
        'twitter',
        'website',
        'instagram_followers',
        'tiktok_followers',
        'youtube_followers',
        'facebook_followers',
        'twitter_followers',
    ];

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }
}
