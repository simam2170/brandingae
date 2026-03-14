<?php

namespace App\Http\Controllers;

use App\Models\BidangUsaha;
use App\Models\Layanan;
use App\Models\Mitra;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $bidangUsahaId = $request->input('bidang_usaha');
        $tab = $request->input('tab', 'layanan'); // Default tab: layanan

        // --- Search Mitra ---
        $mitras = Mitra::whereIn('status', ['active', 'approved', 'aktif'])
            ->when($query, function ($q) use ($query) {
                $q->where(function ($inner) use ($query) {
                    $inner->where('name', 'like', "%{$query}%")
                        ->orWhereHas('profile', function ($subQ) use ($query) {
                            $subQ->where('nama_mitra', 'like', "%{$query}%")
                                ->orWhere('deskripsi', 'like', "%{$query}%");
                        });
                });
            })
            ->when($bidangUsahaId, function ($q) use ($bidangUsahaId) {
                $q->whereHas('bidangUsaha', function ($subQ) use ($bidangUsahaId) {
                    $subQ->where('bidang_usaha.id', $bidangUsahaId);
                });
            })
            ->with(['profile', 'bidangUsaha', 'layanan.reviews'])
            ->paginate(12, ['*'], 'mitra_page')
            ->withQueryString();

        // --- Search Layanan ---
        $layanan = Layanan::with(['mitra.profile', 'reviews'])
            ->when($query, function ($q) use ($query) {
                $q->where(function ($inner) use ($query) {
                    $inner->where('nama_layanan', 'like', "%{$query}%")
                        ->orWhere('kategori', 'like', "%{$query}%")
                        ->orWhere('deskripsi', 'like', "%{$query}%")
                        ->orWhereRaw('LOWER(detail_klasifikasi) like LOWER(?)', ["%{$query}%"]);
                });
            })
            ->when($bidangUsahaId, function ($q) use ($bidangUsahaId) {
                $q->whereHas('mitra', function ($subQ) use ($bidangUsahaId) {
                    $subQ->whereHas('bidangUsaha', function ($inner) use ($bidangUsahaId) {
                        $inner->where('bidang_usaha.id', $bidangUsahaId);
                    });
                });
            })
            ->where('status', 'aktif')
            ->paginate(12, ['*'], 'layanan_page')
            ->withQueryString();

        $bidangUsaha = BidangUsaha::orderBy('nama')->get();

        return view('search.index', compact(
            'mitras',
            'layanan',
            'bidangUsaha',
            'query',
            'bidangUsahaId',
            'tab'
        ));
    }
}
