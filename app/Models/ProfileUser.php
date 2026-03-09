<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileUser extends Model
{
    use HasFactory;

    protected $table = 'profile_users';

    protected $fillable = [
        'user_id',
        'nama_user',
        'handphone',
        'deskripsi_user',
        'bidang',
        'foto_profil_user',
    ];

    protected $casts = [
        'bidang' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
