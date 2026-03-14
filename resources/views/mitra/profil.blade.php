@extends('layouts.mitra')

@section('title', 'Profil Mitra')

@section('content')
    <div class="space-y-8">
        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Profil Mitra</h1>
                <p class="text-gray-500 mt-1">Kelola informasi profil dan branding studio Anda.</p>

                {{-- Rating Display --}}
                <div class="flex items-center gap-2 mt-2">
                    <div class="flex gap-0.5">
                        @for($s = 1; $s <= 5; $s++)
                            <svg class="w-4 h-4 {{ $s <= round($avgRating) ? 'text-yellow-400' : 'text-gray-200' }}"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <span
                        class="text-sm font-bold text-gray-700">{{ $reviewCount > 0 ? number_format($avgRating, 1) : '—' }}</span>
                    <span class="text-xs text-gray-400">({{ $reviewCount }} Ulasan Pelanggan)</span>
                </div>
            </div>

            {{-- Clickable Social Icons Preview --}}
            <div class="flex items-center gap-3 bg-white p-3 rounded-2xl border border-gray-100 shadow-sm">
                @php
                    $socials = [
                        ['id' => 'instagram', 'label' => 'Instagram', 'icon' => '<path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3h10zm-5 3.5A4.5 4.5 0 1016.5 12 4.51 4.51 0 0012 7.5zm0 7.4A2.9 2.9 0 1114.9 12 2.91 2.91 0 0112 14.9zm4.75-7.95a1.05 1.05 0 11-1.05-1.05 1.05 1.05 0 011.05 1.05z" />', 'color' => 'text-pink-600', 'bg' => 'bg-pink-50'],
                        ['id' => 'tiktok', 'label' => 'TikTok', 'icon' => '<path d="M21 8.6a5.5 5.5 0 01-4.8-2.8v8.3a6.1 6.1 0 11-5.3-6v3.3a2.9 2.9 0 102.1 2.8V2h3.2a5.5 5.5 0 005.8 5.6z" />', 'color' => 'text-gray-900', 'bg' => 'bg-gray-100'],
                        ['id' => 'youtube', 'label' => 'YouTube', 'icon' => '<path d="M23.5 6.2s-.2-1.6-.8-2.3c-.7-.8-1.4-.8-1.8-.9C18.3 2.8 12 2.8 12 2.8h0s-6.3 0-8.9.2c-.4 0-1.1.1-1.8.9C.7 4.6.5 6.2.5 6.2S.3 8.1.3 10v1.9c0 1.9.2 3.8.2 3.8s.2 1.6.8 2.3c.7.8 1.6.8 2 .9 1.5.1 8.7.2 8.7.2s6.3 0 8.9-.2c.4 0 1.1-.1 1.8-.9.6-.7.8-2.3.8-2.3s.2-1.9.2-3.8V10c0-1.9-.2-3.8-.2-3.8zM9.75 14.7V7.3l6.2 3.7-6.2 3.7z" />', 'color' => 'text-red-600', 'bg' => 'bg-red-50'],
                        ['id' => 'facebook', 'label' => 'Facebook', 'icon' => '<path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>', 'color' => 'text-blue-600', 'bg' => 'bg-blue-50', 'isStroke' => true],
                        ['id' => 'twitter', 'label' => 'X (Twitter)', 'icon' => '<path d="M18.2 2H21l-6.5 7.4L22 22h-6.8l-4.3-5.3L5.8 22H3l6.9-7.8L2 2h6.9l3.9 4.9L18.2 2z"/>', 'color' => 'text-gray-900', 'bg' => 'bg-gray-100', 'isStroke' => false],
                        ['id' => 'website', 'label' => 'Website', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />', 'color' => 'text-indigo-600', 'bg' => 'bg-indigo-50', 'isStroke' => true],
                    ];
                @endphp

                @foreach($socials as $social)
                    @php $link = $mitra->profile->{$social['id']} ?? null; @endphp
                    @if($link)
                        <a href="{{ $link }}" target="_blank"
                            class="p-2.5 rounded-xl {{ $social['bg'] }} {{ $social['color'] }} hover:scale-110 transition-all shadow-sm group relative"
                            title="Buka {{ $social['label'] }}">
                            <svg class="w-5 h-5" fill="{{ isset($social['isStroke']) ? 'none' : 'currentColor' }}"
                                stroke="{{ isset($social['isStroke']) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24">
                                {!! $social['icon'] !!}
                            </svg>
                        </a>
                    @else
                        <div class="p-2.5 rounded-xl bg-gray-50 text-gray-300 cursor-not-allowed group relative"
                            title="{{ $social['label'] }} belum diatur">
                            <svg class="w-5 h-5" fill="{{ isset($social['isStroke']) ? 'none' : 'currentColor' }}"
                                stroke="{{ isset($social['isStroke']) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24">
                                {!! $social['icon'] !!}
                            </svg>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        @if(session('success'))
            <div
                class="mb-6 p-4 bg-green-50 border-l-4 border-green-400 text-green-700 rounded-r-lg shadow-sm flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-500 flex-shrink-0" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="font-bold">Berhasil!</h3>
                    <p class="text-sm mt-1">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('mitra.profil.update') }}" method="POST" enctype="multipart/form-data"
                class="p-8 space-y-8">
                @csrf
                @method('PUT')

                <!-- Foto Profil -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Foto Profil
                    </h3>
                    <div class="flex items-center gap-6">
                        @if($mitra->profile && $mitra->profile->foto_profil)
                            <div class="relative group">
                                <img src="{{ asset('uploads/profile_photos/' . $mitra->profile->foto_profil) }}"
                                    class="h-24 w-24 rounded-full object-cover border-4 border-white shadow-lg"
                                    alt="Current Profile Photo">
                            </div>
                        @else
                            <div
                                class="h-24 w-24 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 border-4 border-white shadow-lg">
                                <svg class="h-12 w-12" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                        @endif

                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Upload Foto Baru</label>
                            <input type="file" name="foto_profil" id="foto_profil" accept="image/*"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-primary file:text-white hover:file:bg-primary/90 cursor-pointer border border-gray-200 rounded-xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                            <p class="mt-2 text-xs text-gray-500">JPG, PNG, GIF maks. 2MB.</p>
                            @error('foto_profil') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Data Diri Section -->
                    <div class="col-span-2 md:col-span-1 space-y-6">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Informasi Dasar
                        </h3>

                        <!-- Nama Mitra (Brand Name) -->
                        <div>
                            <label for="nama_mitra" class="block text-sm font-bold text-gray-700 mb-2">Nama Mitra /
                                Studio</label>
                            <input type="text" name="nama_mitra" id="nama_mitra"
                                value="{{ old('nama_mitra', $mitra->profile->nama_mitra ?? $mitra->name ?? '') }}"
                                class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-primary focus:ring-primary text-sm shadow-sm"
                                placeholder="Contoh: Digital Kreatif Studio">
                            @error('nama_mitra') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kota -->
                        <div>
                            <label for="kota" class="block text-sm font-bold text-gray-700 mb-2">Kota Domisili</label>
                            <input type="text" name="kota" id="kota" value="{{ old('kota', $mitra->profile->kota ?? '') }}"
                                class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-primary focus:ring-primary text-sm shadow-sm"
                                placeholder="Contoh: Jakarta Selatan">
                            @error('kota') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <!-- Bidang Usaha -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-3">Bidang Usaha (Pilih Sesuai)</label>
                            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                <div class="grid grid-cols-1 gap-3">
                                    @foreach($bidangUsaha as $usaha)
                                        <label
                                            class="flex items-center p-3 bg-white rounded-lg border border-gray-200 cursor-pointer hover:border-primary hover:bg-primary/5 transition-all group">
                                            <div class="flex items-center h-5">
                                                <input id="bidang_usaha_{{ $usaha->id }}" name="bidang_usaha[]" type="checkbox"
                                                    value="{{ $usaha->id }}" @if(in_array($usaha->id, old('bidang_usaha', $mitra->bidangUsaha->pluck('id')->toArray()))) checked @endif
                                                    class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary transition-colors">
                                            </div>
                                            <div class="ml-3 text-sm">
                                                <span
                                                    class="font-medium text-gray-700 group-hover:text-primary transition-colors">{{ $usaha->nama }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            @error('bidang_usaha') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="deskripsi" class="block text-sm font-bold text-gray-700 mb-2">Deskripsi
                                Singkat</label>
                            <textarea name="deskripsi" id="deskripsi" rows="4"
                                class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-primary focus:ring-primary text-sm shadow-sm"
                                placeholder="Jelaskan secara singkat tentang layanan dan keahlian Anda...">{{ old('deskripsi', $mitra->profile->deskripsi ?? '') }}</textarea>
                            @error('deskripsi') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Bank Details Section -->
                    <div class="col-span-2 md:col-span-1 space-y-6">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            Informasi Bank
                        </h3>
                        <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100 mb-6">
                            <p class="text-sm text-blue-800 leading-relaxed">
                                <span class="font-bold">Penting:</span> Masukkan detail rekening bank yang valid. Pendapatan
                                Anda akan ditransfer ke rekening ini secara otomatis.
                            </p>
                        </div>

                        <!-- Nama Bank -->
                        <div>
                            <label for="nama_bank" class="block text-sm font-bold text-gray-700 mb-2">Nama Bank</label>
                            <input type="text" name="nama_bank" id="nama_bank"
                                value="{{ old('nama_bank', $mitra->bank->nama_bank ?? '') }}"
                                class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-primary focus:ring-primary text-sm shadow-sm"
                                placeholder="Contoh: BCA, Mandiri, BRI">
                            @error('nama_bank') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nomor Rekening -->
                        <div>
                            <label for="nomor_rekening" class="block text-sm font-bold text-gray-700 mb-2">Nomor
                                Rekening</label>
                            <input type="text" name="nomor_rekening" id="nomor_rekening"
                                value="{{ old('nomor_rekening', $mitra->bank->nomor_rekening ?? '') }}"
                                class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-primary focus:ring-primary text-sm shadow-sm"
                                placeholder="Contoh: 1234567890">
                            @error('nomor_rekening') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Pemilik -->
                        <div>
                            <label for="nama_pemilik" class="block text-sm font-bold text-gray-700 mb-2">Nama Pemilik
                                Rekening</label>
                            <input type="text" name="nama_pemilik" id="nama_pemilik"
                                value="{{ old('nama_pemilik', $mitra->bank->nama_pemilik ?? '') }}"
                                class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-primary focus:ring-primary text-sm shadow-sm"
                                placeholder="Nama Lengkap Sesuai Buku Tabungan">
                            @error('nama_pemilik') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <hr class="border-gray-100 !my-8">

                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                            </svg>
                            Media Sosial & Website
                        </h3>

                        <div class="grid grid-cols-1 gap-6">
                            <!-- Instagram -->
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="relative group flex-1">
                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-pink-500 group-focus-within:scale-110 transition-transform">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3h10zm-5 3.5A4.5 4.5 0 1016.5 12 4.51 4.51 0 0012 7.5zm0 7.4A2.9 2.9 0 1114.9 12 2.91 2.91 0 0112 14.9zm4.75-7.95a1.05 1.05 0 11-1.05-1.05 1.05 1.05 0 011.05 1.05z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="instagram"
                                        value="{{ old('instagram', $mitra->profile->instagram ?? '') }}"
                                        class="w-full pl-12 pr-4 py-3 rounded-xl border-gray-200 focus:border-pink-400 focus:ring-pink-100 text-sm shadow-sm transition-all"
                                        placeholder="Link Profil Instagram">
                                </div>
                                <div class="w-full md:w-40 relative group">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="instagram_followers"
                                        value="{{ old('instagram_followers', $mitra->profile->instagram_followers ?? '') }}"
                                        class="w-full pl-10 pr-4 py-3 rounded-xl border-gray-200 focus:border-primary focus:ring-primary/10 text-sm shadow-sm transition-all"
                                        placeholder="Fol. (10K)">
                                </div>
                            </div>

                            <!-- TikTok -->
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="relative group flex-1">
                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-900 group-focus-within:scale-110 transition-transform">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M21 8.6a5.5 5.5 0 01-4.8-2.8v8.3a6.1 6.1 0 11-5.3-6v3.3a2.9 2.9 0 102.1 2.8V2h3.2a5.5 5.5 0 005.8 5.6z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="tiktok"
                                        value="{{ old('tiktok', $mitra->profile->tiktok ?? '') }}"
                                        class="w-full pl-12 pr-4 py-3 rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-100 text-sm shadow-sm transition-all"
                                        placeholder="Link Profil TikTok">
                                </div>
                                <div class="w-full md:w-40 relative group">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="tiktok_followers"
                                        value="{{ old('tiktok_followers', $mitra->profile->tiktok_followers ?? '') }}"
                                        class="w-full pl-10 pr-4 py-3 rounded-xl border-gray-200 focus:border-primary focus:ring-primary/10 text-sm shadow-sm transition-all"
                                        placeholder="Fol. (50K)">
                                </div>
                            </div>

                            <!-- YouTube -->
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="relative group flex-1">
                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-red-600 group-focus-within:scale-110 transition-transform">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M23.5 6.2s-.2-1.6-.8-2.3c-.7-.8-1.4-.8-1.8-.9C18.3 2.8 12 2.8 12 2.8h0s-6.3 0-8.9.2c-.4 0-1.1.1-1.8.9C.7 4.6.5 6.2.5 6.2S.3 8.1.3 10v1.9c0 1.9.2 3.8.2 3.8s.2 1.6.8 2.3c.7.8 1.6.8 2 .9 1.5.1 8.7.2 8.7.2s6.3 0 8.9-.2c.4 0 1.1-.1 1.8-.9.6-.7.8-2.3.8-2.3s.2-1.9.2-3.8V10c0-1.9-.2-3.8-.2-3.8zM9.75 14.7V7.3l6.2 3.7-6.2 3.7z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="youtube"
                                        value="{{ old('youtube', $mitra->profile->youtube ?? '') }}"
                                        class="w-full pl-12 pr-4 py-3 rounded-xl border-gray-200 focus:border-red-400 focus:ring-red-100 text-sm shadow-sm transition-all"
                                        placeholder="Link Channel YouTube">
                                </div>
                                <div class="w-full md:w-40 relative group">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="youtube_followers"
                                        value="{{ old('youtube_followers', $mitra->profile->youtube_followers ?? '') }}"
                                        class="w-full pl-10 pr-4 py-3 rounded-xl border-gray-200 focus:border-primary focus:ring-primary/10 text-sm shadow-sm transition-all"
                                        placeholder="Sub. (100K)">
                                </div>
                            </div>

                            <!-- Facebook -->
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="relative group flex-1">
                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-blue-600 group-focus-within:scale-110 transition-transform">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="facebook"
                                        value="{{ old('facebook', $mitra->profile->facebook ?? '') }}"
                                        class="w-full pl-12 pr-4 py-3 rounded-xl border-gray-200 focus:border-blue-400 focus:ring-blue-100 text-sm shadow-sm transition-all"
                                        placeholder="Link Profil/Halaman Facebook">
                                </div>
                                <div class="w-full md:w-40 relative group">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="facebook_followers"
                                        value="{{ old('facebook_followers', $mitra->profile->facebook_followers ?? '') }}"
                                        class="w-full pl-10 pr-4 py-3 rounded-xl border-gray-200 focus:border-primary focus:ring-primary/10 text-sm shadow-sm transition-all"
                                        placeholder="Fol. (10K)">
                                </div>
                            </div>

                            <!-- X (Twitter) -->
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="relative group flex-1">
                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-900 group-focus-within:scale-110 transition-transform">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M18.2 2H21l-6.5 7.4L22 22h-6.8l-4.3-5.3L5.8 22H3l6.9-7.8L2 2h6.9l3.9 4.9L18.2 2z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="twitter"
                                        value="{{ old('twitter', $mitra->profile->twitter ?? '') }}"
                                        class="w-full pl-12 pr-4 py-3 rounded-xl border-gray-200 focus:border-gray-600 focus:ring-gray-100 text-sm shadow-sm transition-all"
                                        placeholder="Link Profil X (Twitter)">
                                </div>
                                <div class="w-full md:w-40 relative group">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="twitter_followers"
                                        value="{{ old('twitter_followers', $mitra->profile->twitter_followers ?? '') }}"
                                        class="w-full pl-10 pr-4 py-3 rounded-xl border-gray-200 focus:border-primary focus:ring-primary/10 text-sm shadow-sm transition-all"
                                        placeholder="Fol. (10K)">
                                </div>
                            </div>

                            <!-- Website -->
                            <div class="relative group">
                                <span
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-blue-600 group-focus-within:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                                    </svg>
                                </span>
                                <input type="text" name="website"
                                    value="{{ old('website', $mitra->profile->website ?? '') }}"
                                    class="w-full pl-12 pr-4 py-3 rounded-xl border-gray-200 focus:border-blue-400 focus:ring-blue-100 text-sm shadow-sm transition-all"
                                    placeholder="Link Website Portofolio">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end pt-6 mt-6 border-t border-gray-100">
                    <button type="submit"
                        class="px-8 py-3 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all transform hover:-translate-y-0.5">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>

        {{-- AUTOMATIC PORTFOLIO HISTORY (ELITE HD POLISH) --}}
        <div
            class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/80 overflow-hidden relative">
            <div
                class="absolute top-0 right-0 p-32 bg-primary/5 rounded-full blur-[80px] -mr-20 -mt-20 pointer-events-none">
            </div>

            <div class="p-8 relative z-10">
                {{-- Header --}}
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                    <div class="flex items-start gap-4">
                        <div
                            class="p-3 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl border border-primary/10 text-primary mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3
                                class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-gray-900 to-gray-600">
                                Koleksi Karya Publik
                            </h3>
                            <p class="text-sm text-gray-500 mt-1.5 leading-relaxed max-w-lg">
                                Hasil kerja otentik dari pesanan yang telah Anda selesaikan. Tampil secara otomatis di
                                halaman profil publik Anda untuk memikat calon klien baru.
                            </p>
                        </div>
                    </div>
                    <div class="flex-shrink-0">
                        <span
                            class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-50 to-emerald-50 text-emerald-700 text-xs font-bold rounded-xl border border-emerald-100 shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ $portfolio->count() }} Karya Ditampilkan
                        </span>
                    </div>
                </div>

                {{-- Portfolio Grid --}}
                @if($portfolio->count() > 0)
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach($portfolio as $item)
                            <div
                                class="group relative aspect-[4/5] bg-gray-50 rounded-2xl overflow-hidden border border-gray-200/50 shadow-sm hover:shadow-xl transition-all duration-500">

                                {{-- Thumbnail --}}
                                <img src="{{ $item->layanan->thumbnail_url }}" alt="Hasil Kerja #{{ $item->order_number }}"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                                {{-- Hover Glass Overlay --}}
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-gray-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                </div>

                                {{-- Content Overlay --}}
                                <div
                                    class="absolute inset-0 flex flex-col justify-end p-5 opacity-0 group-hover:opacity-100 transition-all duration-500 translate-y-4 group-hover:translate-y-0">
                                    {{-- Category Badge --}}
                                    <div class="mb-2">
                                        <span
                                            class="inline-block px-2.5 py-1 backdrop-blur-md bg-white/20 border border-white/30 text-white text-[9px] font-bold tracking-wider uppercase rounded-lg">
                                            {{ $item->layanan->kategori }}
                                        </span>
                                    </div>

                                    <p class="text-sm font-bold text-white leading-tight line-clamp-2 mb-2">
                                        {{ $item->layanan->nama_layanan }}</p>

                                    <div class="flex items-center justify-between pt-3 border-t border-white/20">
                                        <div class="flex flex-col">
                                            <span class="text-[9px] text-gray-300 font-medium uppercase tracking-wide">ID
                                                Pesanan</span>
                                            <span class="text-[11px] font-mono text-white">#{{ $item->order_number }}</span>
                                        </div>
                                        @if($item->review)
                                            <div
                                                class="flex items-center gap-1 bg-white/10 backdrop-blur-sm px-2 py-1 rounded-lg border border-white/10">
                                                <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                                <span
                                                    class="text-white font-bold text-[11px]">{{ number_format($item->review->rating, 1) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    {{-- Premium Empty State --}}
                    <div
                        class="relative overflow-hidden rounded-2xl bg-gradient-to-b from-gray-50 to-white border border-dashed border-gray-200 p-12 text-center group">
                        <div
                            class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNlNWU3ZWIiLz48L3N2Zz4=')] opacity-40">
                        </div>

                        <div class="relative z-10 flex flex-col items-center">
                            <div
                                class="w-20 h-20 bg-white rounded-full shadow-[0_8px_30px_rgb(0,0,0,0.06)] flex items-center justify-center mb-5 border border-gray-50 group-hover:scale-110 transition-transform duration-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-300" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-800 mb-2">Tampilkan Reputasi Anda</h4>
                            <p class="text-sm text-gray-500 max-w-sm mx-auto leading-relaxed">
                                Karya akan otomatis muncul di sini setiap kali Anda menyelesaikan pesanan dengan mengunggah
                                hasil kerja. Mulai perjalanan karir Anda sekarang!
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection