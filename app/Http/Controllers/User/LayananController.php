<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Review;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function show($id)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $layanan = Layanan::with(['mitra.profile', 'reviews.user', 'reviews.mitra'])->findOrFail($id);

        // Calculate average rating and review count
        $avgRating = $layanan->reviews()->avg('rating') ?? 0;
        $reviewCount = $layanan->reviews()->count();

        // Dynamically extract packages from detail_klasifikasi
        $packages = [];
        $dk = $layanan->detail_klasifikasi ?? [];

        // Extract from "tipe"
        if (isset($dk['tipe']) && is_array($dk['tipe'])) {
            foreach ($dk['tipe'] as $index => $t) {
                if (!empty($t['nama'])) {
                    $key = 'tipe_' . $index;
                    $packages[$key] = [
                        'label' => $t['nama'],
                        'price' => (float) ($t['harga'] ?? 0),
                        'viewLabel' => $t['nama']
                    ];
                }
            }
        }

        // Extract from "platform_pricing"
        if (isset($dk['platform_pricing']) && is_array($dk['platform_pricing'])) {
            foreach ($dk['platform_pricing'] as $platform => $list) {
                if (is_array($list)) {
                    foreach ($list as $index => $t) {
                        if (!empty($t['nama'])) {
                            $key = strtolower($platform) . '_' . $index;
                            $label = $platform . ' - ' . $t['nama'];
                            $packages[$key] = [
                                'label' => $label,
                                'price' => (float) ($t['harga'] ?? 0),
                                'viewLabel' => $label
                            ];
                        }
                    }
                }
            }
        }

        // Fallback if no specific packages found but there is a base price
        if (empty($packages) && $layanan->harga > 0) {
            $packages['standard'] = [
                'label' => 'Standard',
                'price' => (float) $layanan->harga,
                'viewLabel' => 'Standard'
            ];
        }

        return view('user.layanan.show', compact('layanan', 'packages', 'user', 'avgRating', 'reviewCount'));
    }
}
