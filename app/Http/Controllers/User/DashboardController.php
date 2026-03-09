<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Layanan;
use App\Models\Mitra;
use App\Models\Order;
use App\Models\User;
use App\Models\BidangUsaha;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private function getUser($id = null)
    {
        return Auth::user();
    }

    public function index()
    {
        $user = Auth::user();

        // Popular/Featured services - sort by average rating (desc)
        // Note: This needs the reviews relationship and some calculation, checking simple approach first
        // If reviews table is new, this might be empty, so fallback to random
        $popularServices = Layanan::with(['mitra.profile', 'reviews'])
            ->withCount('reviews')
            //->orderByDesc('reviews_avg_rating') // Requires more complex query or subquery
            ->inRandomOrder()
            ->take(5)
            ->get();

        $marketplaceServices = Layanan::with(['mitra.profile', 'reviews'])->latest()->take(10)->get();
        $featuredMitra = Mitra::with('profile')->inRandomOrder()->first();

        $mitraList = Mitra::with([
            'profile',
            'layanan' => function ($query) {
                $query->with('reviews');
            }
        ])->take(6)->get()->each(function ($mitra) {
            $mitra->review_count = \App\Models\Review::where('mitra_id', $mitra->id)->count();
            $mitra->avg_rating = \App\Models\Review::where('mitra_id', $mitra->id)->avg('rating') ?? 0;
        });

        // Recent orders for widget
        $recentOrders = [];

        if ($user) {
            $recentOrders = Order::where('user_id', $user->id)
                ->with(['layanan', 'mitra']) // Eager load
                ->latest()
                ->take(3)
                ->get();
        }

        $bidangUsaha = BidangUsaha::orderBy('nama')->get();

        return view('user.dashboard', compact('popularServices', 'marketplaceServices', 'featuredMitra', 'mitraList', 'recentOrders', 'user', 'bidangUsaha'));
    }
}
