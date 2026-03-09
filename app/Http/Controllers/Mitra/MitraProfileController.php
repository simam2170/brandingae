<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MitraProfileController extends Controller
{
    public function edit()
    {
        $mitra = Auth::guard('mitra')->user()->load('profile', 'bank', 'bidangUsaha');
        $bidangUsaha = \App\Models\BidangUsaha::all();

        // Fetch completed orders as portfolio items
        $portfolio = \App\Models\Order::where('mitra_id', $mitra->id)
            ->completed()
            ->with(['layanan', 'review'])
            ->latest()
            ->get();

        // Calculate rating stats for this mitra
        $avgRating = \App\Models\Review::where('mitra_id', $mitra->id)->avg('rating') ?? 0;
        $reviewCount = \App\Models\Review::where('mitra_id', $mitra->id)->count();

        return view('mitra.profil', compact('mitra', 'bidangUsaha', 'avgRating', 'reviewCount', 'portfolio'));
    }

    public function update(Request $request)
    {
        $mitra = Auth::guard('mitra')->user();

        $request->validate([
            // Profile fields
            'nama_mitra' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kota' => 'nullable|string|max:255',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bidang_usaha' => 'array',
            'bidang_usaha.*' => 'exists:bidang_usaha,id',

            // Social Media
            'instagram' => 'nullable|string|max:255',
            'tiktok' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
            'instagram_followers' => 'nullable|string|max:255',
            'tiktok_followers' => 'nullable|string|max:255',
            'youtube_followers' => 'nullable|string|max:255',
            'facebook_followers' => 'nullable|string|max:255',
            'twitter_followers' => 'nullable|string|max:255',

            // Bank fields
            'nama_bank' => 'nullable|string|max:255',
            'nomor_rekening' => 'nullable|string|max:255',
            'nama_pemilik' => 'nullable|string|max:255',
        ]);

        // --- Handle Profile Update ---
        $profileData = $request->only(['nama_mitra', 'deskripsi', 'kota', 'instagram', 'tiktok', 'youtube', 'facebook', 'twitter', 'website', 'instagram_followers', 'tiktok_followers', 'youtube_followers', 'facebook_followers', 'twitter_followers']);

        // Handle File Upload
        if ($request->hasFile('foto_profil')) {
            // Delete old photo if exists in profile
            if ($mitra->profile && $mitra->profile->foto_profil && file_exists(public_path('uploads/profile_photos/' . $mitra->profile->foto_profil))) {
                unlink(public_path('uploads/profile_photos/' . $mitra->profile->foto_profil));
            }

            $file = $request->file('foto_profil');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile_photos'), $filename);
            $profileData['foto_profil'] = $filename;
        }

        $mitra->profile()->updateOrCreate(
            ['mitra_id' => $mitra->id],
            $profileData
        );

        // --- Handle Bidang Usaha Update ---
        if ($request->has('bidang_usaha')) {
            $mitra->bidangUsaha()->sync($request->bidang_usaha);
        } else {
            // If no checkbox is selected, detach all
            $mitra->bidangUsaha()->detach();
        }

        // --- Handle Bank Update ---
        $bankData = $request->only(['nama_bank', 'nomor_rekening', 'nama_pemilik']);

        // Only update bank if any bank data is provided or if we want to allow clearing it
        // For now, let's update/create if any field is present in the request (even if null/empty, though validation handles requiredness if needed)
        // Since fields are nullable, we can just updateOrCreate.
        $mitra->bank()->updateOrCreate(
            ['mitra_id' => $mitra->id],
            $bankData
        );

        return redirect()->route('mitra.profil')->with('success', 'Profil dan informasi bank berhasil diperbarui.');
    }
}
