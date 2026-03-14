<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderPost extends Model
{
    protected $fillable = [
        'order_id',
        'mitra_id',
        'platform',
        'post_link',
        'judul_konten',
        'keterangan',
        'tanggal_publish',
    ];

    protected $casts = [
        'tanggal_publish' => 'date',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    /**
     * Returns an embeddable URL from the stored post_link.
     * - YouTube: converts watch or short URLs to embed URL
     * - Instagram: returns the post URL with /embed suffix
     */
    public function getEmbedUrlAttribute(): ?string
    {
        $url = $this->post_link;

        if ($this->platform === 'youtube') {
            // Match various YouTube URL patterns
            preg_match(
                '/(?:youtube\.com\/(?:watch\?v=|shorts\/|embed\/)|youtu\.be\/)([A-Za-z0-9_\-]{11})/',
                $url,
                $matches
            );
            if (!empty($matches[1])) {
                return 'https://www.youtube.com/embed/' . $matches[1];
            }
        }

        if ($this->platform === 'instagram') {
            // Normalise: strip trailing slash, add /embed
            $url = rtrim($url, '/');
            return $url . '/embed';
        }

        return null;
    }
}
