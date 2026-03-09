<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LayananController extends Controller
{
    public function index()
    {
        $mitra = Auth::guard('mitra')->user();

        $layanan = $mitra->layanan()
            ->with(['reviews'])
            ->latest()
            ->get()
            ->map(function ($item) {
                return $this->formatLayanan($item);
            });

        return view('mitra.layanan', compact('layanan', 'mitra'));
    }

    public function store(Request $request)
    {
        Log::info('Layanan Store Request:', $request->all());

        try {
            $request->validate([
                'nama_layanan' => 'required|string|max:255',
                'klasifikasi' => 'required|string|in:berita,sosmed,ads_digital,consulting',
                'harga' => 'required|numeric|min:0',
                'estimasi_hari' => 'required|integer|min:1',
                'deskripsi' => 'nullable|string',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
                'thumbnail_url' => 'nullable|url',
            ]);

            $mitra = Auth::guard('mitra')->user();

            // Handle thumbnail
            $thumbnailValue = null;
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = time() . '_' . $file->getClientOriginalName();
                // Ensure directory exists
                $uploadPath = public_path('uploads/layanan');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                $file->move($uploadPath, $filename);
                $thumbnailValue = $filename;
            } elseif ($request->filled('thumbnail_url')) {
                $thumbnailValue = $request->thumbnail_url;
            }

            // Build detail_klasifikasi from request
            $detailKlasifikasi = $this->buildDetailKlasifikasi($request);

            // Map klasifikasi key to readable label for kategori column
            $kategoriMap = [
                'berita' => 'Berita',
                'sosmed' => 'Sosial Media',
                'ads_digital' => 'Ads Digital',
                'consulting' => 'Consulting',
            ];

            $layanan = $mitra->layanan()->create([
                'nama_layanan' => $request->nama_layanan,
                'kategori' => $kategoriMap[$request->klasifikasi] ?? $request->klasifikasi,
                'klasifikasi' => $request->klasifikasi,
                'detail_klasifikasi' => $detailKlasifikasi,
                'harga' => $request->harga,
                'estimasi_hari' => $request->estimasi_hari,
                'deskripsi' => $request->deskripsi,
                'thumbnail' => $thumbnailValue,
                'status' => 'aktif',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Layanan berhasil ditambahkan.',
                'layanan' => $this->formatLayanan($layanan),
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error store layanan: ', $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error store layanan: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, Layanan $layanan)
    {
        // Ownership check
        if ($layanan->mitra_id !== Auth::guard('mitra')->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $request->validate([
                'nama_layanan' => 'required|string|max:255',
                'klasifikasi' => 'nullable|string|in:berita,sosmed,ads_digital,consulting',
                'kategori' => 'nullable|string|max:100',
                'harga' => 'required|numeric|min:0',
                'estimasi_hari' => 'required|integer|min:1',
                'deskripsi' => 'nullable|string',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
                'thumbnail_url' => 'nullable|url',
                'status' => 'nullable|in:aktif,nonaktif',
            ]);

            // Handle thumbnail
            $thumbnailValue = $layanan->thumbnail;
            if ($request->hasFile('thumbnail')) {
                // Delete old local thumb
                if ($thumbnailValue && !str_starts_with($thumbnailValue, 'http')) {
                    $oldPath = public_path('uploads/layanan/' . $thumbnailValue);
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
                $file = $request->file('thumbnail');
                $filename = time() . '_' . $file->getClientOriginalName();
                $uploadPath = public_path('uploads/layanan');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                $file->move($uploadPath, $filename);
                $thumbnailValue = $filename;
            } elseif ($request->filled('thumbnail_url')) {
                $thumbnailValue = $request->thumbnail_url;
            }

            // Build detail_klasifikasi if provided
            $detailKlasifikasi = $layanan->detail_klasifikasi ?? ['info' => [], 'tipe' => [], 'platform_pricing' => []];
            if ($request->has('detail_klasifikasi')) {
                $detailKlasifikasi = $this->buildDetailKlasifikasi($request);
            }

            $kategoriMap = [
                'berita' => 'Berita',
                'sosmed' => 'Sosial Media',
                'ads_digital' => 'Ads Digital',
                'consulting' => 'Consulting',
            ];

            $newKlasifikasi = $request->klasifikasi ?? $layanan->klasifikasi;
            $newKategori = $request->kategori
                ?? ($newKlasifikasi ? ($kategoriMap[$newKlasifikasi] ?? $newKlasifikasi) : $layanan->kategori);

            $layanan->update([
                'nama_layanan' => $request->nama_layanan,
                'kategori' => $newKategori,
                'klasifikasi' => $newKlasifikasi,
                'detail_klasifikasi' => $detailKlasifikasi,
                'harga' => $request->harga,
                'estimasi_hari' => $request->estimasi_hari,
                'deskripsi' => $request->deskripsi,
                'thumbnail' => $thumbnailValue,
                'status' => $request->status ?? $layanan->status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Layanan berhasil diperbarui.',
                'layanan' => $this->formatLayanan($layanan->fresh()),
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error update layanan: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Layanan $layanan)
    {
        // Ownership check
        if ($layanan->mitra_id !== Auth::guard('mitra')->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Delete local thumbnail if exists
        if ($layanan->thumbnail && !str_starts_with($layanan->thumbnail, 'http')) {
            $path = public_path('uploads/layanan/' . $layanan->thumbnail);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $layanan->delete();

        return response()->json(['success' => true, 'message' => 'Layanan berhasil dihapus.']);
    }

    /**
     * Format a Layanan model instance for JSON response.
     */
    private function formatLayanan(Layanan $item): array
    {
        $dk = $item->detail_klasifikasi ?? [];

        // Normalize detail_klasifikasi so Alpine.js never gets null values
        $info = $dk['info'] ?? [];
        $tipe = $dk['tipe'] ?? [];
        $platformPricing = $dk['platform_pricing'] ?? [];

        // Ensure JSON encodes info and platform_pricing as objects if empty
        if (empty($info)) {
            $info = (object) [];
        }
        if (empty($platformPricing)) {
            $platformPricing = (object) [];
        }
        // tipe must always be an array
        if (!is_array($tipe)) {
            $tipe = [];
        }

        return [
            'id' => $item->id,
            'nama_layanan' => $item->nama_layanan,
            'kategori' => $item->kategori,
            'klasifikasi' => $item->klasifikasi,
            'detail_klasifikasi' => [
                'info' => $info,
                'tipe' => $tipe,
                'platform_pricing' => $platformPricing,
            ],
            'harga' => $item->harga,
            'estimasi_hari' => $item->estimasi_hari,
            'deskripsi' => $item->deskripsi,
            'thumbnail' => $item->thumbnail_url, // uses the accessor
            'status' => $item->status,
            'avg_rating' => $item->reviews->avg('rating') ?? 0,
            'review_count' => $item->reviews->count(),
        ];
    }

    /**
     * Build detail_klasifikasi array from request data.
     */
    private function buildDetailKlasifikasi(Request $request): array
    {
        $raw = $request->input('detail_klasifikasi', []);

        $info = [];
        if (isset($raw['info']) && is_array($raw['info'])) {
            foreach ($raw['info'] as $key => $values) {
                $info[$key] = is_array($values) ? array_values($values) : [];
            }
        }

        $tipe = [];
        if (isset($raw['tipe']) && is_array($raw['tipe'])) {
            foreach ($raw['tipe'] as $t) {
                if (!empty($t['nama'])) {
                    $tipe[] = [
                        'nama' => $t['nama'],
                        'harga' => (float) ($t['harga'] ?? 0),
                    ];
                }
            }
        }

        $platformPricing = [];
        if (isset($raw['platform_pricing']) && is_array($raw['platform_pricing'])) {
            foreach ($raw['platform_pricing'] as $platform => $list) {
                if (is_array($list)) {
                    $platformPricing[$platform] = [];
                    foreach ($list as $t) {
                        if (!empty($t['nama'])) {
                            $platformPricing[$platform][] = [
                                'nama' => $t['nama'],
                                'harga' => (float) ($t['harga'] ?? 0),
                            ];
                        }
                    }
                }
            }
        }

        return [
            'info' => $info,
            'tipe' => $tipe,
            'platform_pricing' => $platformPricing,
        ];
    }
}
