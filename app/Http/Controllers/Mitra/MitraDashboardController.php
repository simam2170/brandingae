<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MitraDashboardController extends Controller
{
    public function index()
    {
        $mitra = Auth::guard('mitra')->user()->load('profile');
        $mitraId = $mitra->id;

        $stats = [
            'total_masuk' => \App\Models\Order::where('mitra_id', $mitraId)->count(),
            'direview' => \App\Models\Order::where('mitra_id', $mitraId)->where('status', 'direview')->count(),
            'diproses' => \App\Models\Order::where('mitra_id', $mitraId)->where('status', 'diproses')->count(),
            'selesai' => \App\Models\Order::where('mitra_id', $mitraId)->where('status', 'selesai')->count(),
            'ditolak' => \App\Models\Order::where('mitra_id', $mitraId)->where('status', 'ditolak')->count(),
        ];

        $recentOrders = \App\Models\Order::where('mitra_id', $mitraId)
            ->with(['layanan'])
            ->latest()
            ->take(5)
            ->get();

        return view('mitra.dashboard', compact('mitra', 'stats', 'recentOrders'));
    }
}
