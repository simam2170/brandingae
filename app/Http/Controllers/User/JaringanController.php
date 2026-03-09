<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class JaringanController extends Controller
{
    public function show($id)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $mitra = \App\Models\Mitra::with(['profile', 'bidangUsaha', 'layanan.reviews'])->findOrFail($id);

        // Fetch completed orders as portfolio items
        $portfolioRaw = \App\Models\Order::where('mitra_id', $id)
            ->completed()
            ->with(['layanan', 'review'])
            ->latest()
            ->get();

        // Group by service to avoid duplicate cards for the same service
        $portfolio = $portfolioRaw->groupBy('layanan_id')->map(function ($orders) {
            $firstOrder = $orders->first();
            return (object) [
                'layanan' => $firstOrder->layanan,
                'works' => $orders->map(function ($o) {
                    return (object) [
                        'image' => $o->bukti_selesai,
                        'rating' => $o->review ? $o->review->rating : null,
                        'review' => $o->review ? $o->review->review : null,
                        'date' => $o->created_at->format('d M Y')
                    ];
                }),
                'total_works' => $orders->count(),
                'avg_rating' => $orders->avg(fn($o) => $o->review ? $o->review->rating : null)
            ];
        });

        // Calculate average rating and count for this mitra
        $avgRating = Review::where('mitra_id', $id)->avg('rating') ?? 0;
        $reviewCount = Review::where('mitra_id', $id)->count();

        return view('user.mitra.show', compact('mitra', 'user', 'avgRating', 'reviewCount', 'portfolio'));
    }
}
