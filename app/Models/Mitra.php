<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Mitra extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guard = 'mitra';

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'balance',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function bidangUsaha(): BelongsToMany
    {
        return $this->belongsToMany(BidangUsaha::class, 'bidang_usaha_mitra');
    }

    public function profile()
    {
        return $this->hasOne(ProfileMitra::class);
    }

    public function bank()
    {
        return $this->hasOne(BankMitra::class);
    }

    public function layanan()
    {
        return $this->hasMany(Layanan::class);
    }
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new \App\Notifications\MitraResetPasswordNotification($token));
    }
}
