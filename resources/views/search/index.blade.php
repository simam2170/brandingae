@extends('layouts.user')

@section('title', 'Cari Mitra & Layanan')

@section('content')
<div class="space-y-8">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-slate-100">Hasil Pencarian</h1>
        <p class="text-gray-500 dark:text-slate-400 mt-1">
            @if($query)
                Hasil untuk "<strong class="text-gray-700 dark:text-slate-200">{{ $query }}</strong>"
            @else
                Semua mitra & layanan tersedia
            @endif
        </p>
    </div>

    {{-- SEARCH BAR + FILTER --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-4">
        <form action="{{ route('search') }}" method="GET" class="flex flex-col md:flex-row gap-3 items-stretch md:items-center">
            <input type="hidden" name="tab" value="{{ $tab }}">
            {{-- Search Input --}}
            <div class="flex-1 flex items-center gap-3 bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-700 rounded-xl px-4 py-2.5 focus-within:ring-2 focus-within:ring-primary/20 focus-within:border-primary transition-all">
                <svg class="h-4 w-4 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="q" value="{{ $query }}" placeholder="Cari mitra atau nama layanan..."
                    class="flex-1 bg-transparent border-none focus:ring-0 text-sm text-gray-700 dark:text-slate-200 placeholder-gray-400 outline-none">
            </div>

            {{-- Bidang Usaha Filter --}}
            <select name="bidang_usaha" onchange="this.form.submit()"
                class="w-full md:w-56 border border-gray-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-sm bg-gray-50 dark:bg-slate-900 dark:text-slate-200 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none">
                <option value="">Semua Bidang Usaha</option>
                @foreach($bidangUsaha as $usaha)
                    <option value="{{ $usaha->id }}" {{ $bidangUsahaId == $usaha->id ? 'selected' : '' }}>
                        {{ $usaha->nama }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                class="px-6 py-2.5 bg-primary text-white rounded-xl text-sm font-bold hover:bg-primary/90 transition-all flex-shrink-0">
                Cari
            </button>
        </form>

        {{-- Active Filters --}}
        @if($query || $bidangUsahaId)
        <div class="flex flex-wrap gap-2 mt-3">
            @if($query)
            <a href="{{ route('search', array_filter(['bidang_usaha' => $bidangUsahaId, 'tab' => $tab])) }}"
                class="inline-flex items-center gap-1.5 px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-semibold">
                "{{ $query }}"
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </a>
            @endif
            @if($bidangUsahaId)
            <a href="{{ route('search', array_filter(['q' => $query, 'tab' => $tab])) }}"
                class="inline-flex items-center gap-1.5 px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-semibold">
                {{ $bidangUsaha->firstWhere('id', $bidangUsahaId)?->nama }}
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </a>
            @endif
        </div>
        @endif
    </div>

    {{-- TABS --}}
    <div class="border-b border-gray-200 dark:border-slate-700">
        <nav class="flex gap-1">
            <a href="{{ route('search', array_merge(request()->query(), ['tab' => 'layanan'])) }}"
                class="px-5 py-3 text-sm font-bold border-b-2 transition-colors {{ $tab === 'layanan' ? 'border-primary text-primary' : 'border-transparent text-gray-500 dark:text-slate-400 hover:text-gray-700' }}">
                Layanan
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs {{ $tab === 'layanan' ? 'bg-primary/10 text-primary' : 'bg-gray-100 dark:bg-slate-700 text-gray-500 dark:text-slate-400' }}">
                    {{ $layanan->total() }}
                </span>
            </a>
            <a href="{{ route('search', array_merge(request()->query(), ['tab' => 'mitra'])) }}"
                class="px-5 py-3 text-sm font-bold border-b-2 transition-colors {{ $tab === 'mitra' ? 'border-primary text-primary' : 'border-transparent text-gray-500 dark:text-slate-400 hover:text-gray-700' }}">
                Mitra
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs {{ $tab === 'mitra' ? 'bg-primary/10 text-primary' : 'bg-gray-100 dark:bg-slate-700 text-gray-500 dark:text-slate-400' }}">
                    {{ $mitras->total() }}
                </span>
            </a>
        </nav>
    </div>

    {{-- LAYANAN TAB --}}
    @if($tab === 'layanan')
        @if($layanan->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($layanan as $item)
                <a href="{{ route('user.layanan.show', $item->id) }}"
                    class="group bg-white dark:bg-slate-800 rounded-[24px] border border-gray-200/80 dark:border-slate-700 shadow-sm flex flex-col h-full hover:border-primary transition-all duration-300 hover:shadow-[0_20px_50px_rgba(0,0,0,0.1)]">
                    {{-- Thumbnail --}}
                    <div class="aspect-[16/10] overflow-hidden bg-gray-50 dark:bg-slate-900 border-b border-gray-100 dark:border-slate-700/50">
                        <img src="{{ $item->thumbnail_url }}" alt="{{ $item->nama_layanan }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>

                    <div class="p-6 flex flex-col flex-grow">
                        {{-- Top Meta --}}
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="text-[10px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-[0.2em] truncate">
                                {{ $item->mitra?->profile?->nama_mitra ?? $item->mitra?->name ?? 'Mitra' }}
                            </span>
                            @if($item->reviews->avg('rating') > 0)
                                <div class="flex items-center gap-1.5 px-2 py-1 rounded-lg bg-yellow-50 dark:bg-yellow-400/5 border border-yellow-100/50 dark:border-yellow-400/10">
                                    <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                    <span class="text-[11px] font-black text-yellow-700 dark:text-yellow-400">{{ number_format($item->reviews->avg('rating'), 1) }}</span>
                                </div>
                            @endif
                        </div>

                        <h3 class="text-[16px] font-extrabold text-gray-900 dark:text-slate-100 line-clamp-2 leading-tight group-hover:text-primary transition-colors mb-5">
                            {{ $item->nama_layanan }}
                        </h3>

                        {{-- Price Footer - Integrated --}}
                        <div class="mt-auto pt-5 border-t border-gray-100 dark:border-slate-700/50 flex items-center justify-between">
                            <div class="flex flex-col">
                                <span class="text-[9px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-[0.1em] mb-1">Mulai dari</span>
                                <span class="text-[17px] font-black text-primary tracking-tight">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </span>
                            </div>
                            @if($item->estimasi_hari)
                                <div class="px-3 py-1.5 rounded-[12px] bg-gray-50 dark:bg-slate-900 border border-gray-200/50 dark:border-slate-800 flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <span class="text-[10px] font-extrabold text-gray-600 dark:text-slate-400 tracking-tight">{{ $item->estimasi_hari }} Hari</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            <div class="mt-8">{{ $layanan->links() }}</div>
        @else
            <div class="text-center py-20 bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700">
                <div class="mx-auto h-16 w-16 rounded-2xl bg-gray-50 dark:bg-slate-900 flex items-center justify-center mb-4">
                    <svg class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-700 dark:text-slate-300">Tidak ada layanan ditemukan</h3>
                <p class="mt-1 text-sm text-gray-400">Coba kata kunci lain atau cari mitra secara langsung.</p>
                <a href="{{ route('search', array_merge(request()->query(), ['tab' => 'mitra'])) }}"
                    class="mt-4 inline-flex items-center px-5 py-2.5 bg-primary text-white text-sm font-bold rounded-xl hover:bg-primary/90 transition-all">
                    Lihat Mitra
                </a>
            </div>
        @endif
    @endif

    {{-- MITRA TAB --}}
    @if($tab === 'mitra')
        @if($mitras->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($mitras as $mitra)
                @if($mitra->profile) {{-- Filter mitigating empty cards --}}
                <div class="group bg-white dark:bg-slate-800 rounded-[24px] border border-gray-200/80 dark:border-slate-700 shadow-sm flex flex-col h-full transition-all duration-300 hover:shadow-[0_20px_50px_rgba(0,0,0,0.1)] overflow-hidden">
                    <div class="p-6 flex flex-col flex-grow">
                        {{-- Top Section with Primary Link --}}
                        <a href="{{ route('user.mitra', $mitra->id) }}" class="flex items-start gap-5 mb-5 group/main">
                            {{-- Avatar --}}
                            <div class="flex-shrink-0">
                                @if($mitra->profile->foto_profil)
                                    <img src="{{ asset('uploads/profile_photos/' . $mitra->profile->foto_profil) }}"
                                        class="h-16 w-16 rounded-[18px] object-cover ring-2 ring-gray-100 dark:ring-slate-700 shadow-sm group-hover/main:scale-105 transition-transform duration-300" alt="">
                                @else
                                    <div class="h-16 w-16 rounded-[18px] bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-700 flex items-center justify-center text-primary font-black text-2xl group-hover/main:scale-105 transition-transform duration-300">
                                        {{ strtoupper(substr($mitra->profile->nama_mitra ?? $mitra->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0 flex-grow pt-1">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <h3 class="text-[16px] font-extrabold text-gray-900 dark:text-slate-100 truncate group-hover/main:text-primary transition-colors tracking-tight">
                                        {{ $mitra->profile->nama_mitra ?? $mitra->name }}
                                    </h3>
                                    @php
                                        $allReviews = $mitra->layanan->flatMap->reviews;
                                        $avgRating = $allReviews->avg('rating');
                                    @endphp
                                    @if($avgRating > 0)
                                        <div class="flex items-center gap-1.5 px-2 py-1 rounded-lg bg-yellow-50 dark:bg-yellow-400/5 border border-yellow-100/50 dark:border-yellow-400/10">
                                            <svg class="w-3 w-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                            <span class="text-[11px] font-black text-yellow-700 dark:text-yellow-400">{{ number_format($avgRating, 1) }}</span>
                                        </div>
                                    @endif
                                </div>
                                @if($mitra->profile->kota)
                                    <p class="text-[10px] font-extrabold text-gray-400 dark:text-slate-500 uppercase tracking-[0.15em]">
                                        {{ $mitra->profile->kota }}
                                    </p>
                                @endif
                            </div>
                        </a>

                        {{-- Description --}}
                        <div class="flex-grow mb-6">
                            <p class="text-[12px] text-gray-600 dark:text-slate-400 line-clamp-3 leading-relaxed">
                                "{{ $mitra->profile->deskripsi ?? 'Profesional branding untuk kesuksesan jangka panjang bisnis Anda.' }}"
                            </p>
                        </div>

                        {{-- Social Row - Aesthetic with Followers --}}
                        @php
                            $socials = [
                                ['id' => 'instagram', 'label' => 'IG', 'color' => 'hover:text-pink-500', 'bg' => 'hover:bg-pink-50', 'icon' => '<path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3h10zm-5 3.5A4.5 4.5 0 1016.5 12 4.51 4.51 0 0012 7.5zm0 7.4A2.9 2.9 0 1114.9 12 2.91 2.91 0 0112 14.9zm4.75-7.95a1.05 1.05 0 11-1.05-1.05 1.05 1.05 0 011.05 1.05z" />'],
                                ['id' => 'tiktok', 'label' => 'TK', 'color' => 'hover:text-black dark:hover:text-white', 'bg' => 'hover:bg-gray-100 dark:hover:bg-slate-700', 'icon' => '<path d="M21 8.6a5.5 5.5 0 01-4.8-2.8v8.3a6.1 6.1 0 11-5.3-6v3.3a2.9 2.9 0 102.1 2.8V2h3.2a5.5 5.5 0 005.8 5.6z" />'],
                                ['id' => 'youtube', 'label' => 'YT', 'color' => 'hover:text-red-600', 'bg' => 'hover:bg-red-50', 'icon' => '<path d="M23.5 6.2s-.2-1.6-.8-2.3c-.7-.8-1.4-.8-1.8-.9C18.3 2.8 12 2.8 12 2.8h0s-6.3 0-8.9.2c-.4 0-1.1.1-1.8.9C.7 4.6.5 6.2.5 6.2S.3 8.1.3 10v1.9c0 1.9.2 3.8.2 3.8s.2 1.6.8 2.3c.7.8 1.6.8 2 .9 1.5.1 8.7.2 8.7.2s6.3 0 8.9-.2c.4 0 1.1-.1 1.8-.9.6-.7.8-2.3.8-2.3s.2-1.9.2-3.8V10c0-1.9-.2-3.8-.2-3.8zM9.75 14.7V7.3l6.2 3.7-6.2 3.7z" />'],
                                ['id' => 'website', 'label' => 'Web', 'color' => 'hover:text-primary', 'bg' => 'hover:bg-primary/5', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />', 'stroke' => true],
                            ];
                        @endphp
                        @if($mitra->profile->instagram || $mitra->profile->tiktok || $mitra->profile->youtube || $mitra->profile->website)
                            <div class="flex flex-wrap items-center gap-3 pt-5 border-t border-gray-100/80 dark:border-slate-700/50 mt-auto">
                                @foreach($socials as $social)
                                    @php 
                                        $link = $mitra->profile->{$social['id']} ?? null; 
                                        $followers = $mitra->profile->{$social['id'].'_followers'} ?? null;
                                    @endphp
                                    @if($link)
                                        <a href="{{ $link }}" target="_blank" 
                                            class="flex items-center gap-2 group/social transition-all duration-300">
                                            <div class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 {{ $social['bg'] }} {{ $social['color'] }} transition-all duration-300 group-hover/social:scale-110">
                                                <svg class="w-4 h-4" fill="{{ isset($social['stroke']) ? 'none' : 'currentColor' }}" stroke="{{ isset($social['stroke']) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24">
                                                    {!! $social['icon'] !!}
                                                </svg>
                                            </div>
                                            @if($followers)
                                                <div class="flex flex-col -space-y-1">
                                                    <span class="text-[9px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-tighter">{{ $social['label'] }}</span>
                                                    <span class="text-[10px] font-bold text-gray-600 dark:text-slate-300 tracking-tight group-hover/social:text-primary transition-colors">
                                                        {{ is_numeric($followers) ? number_format($followers, 0, ',', '.') : $followers }}
                                                    </span>
                                                </div>
                                            @endif
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
                @endif
                @endforeach
            </div>
            <div class="mt-8">{{ $mitras->links() }}</div>
        @else
            <div class="text-center py-20 bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700">
                <div class="mx-auto h-16 w-16 rounded-2xl bg-gray-50 dark:bg-slate-900 flex items-center justify-center mb-4">
                    <svg class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-700 dark:text-slate-300">Tidak ada mitra ditemukan</h3>
                <p class="mt-1 text-sm text-gray-400">Coba ubah kata kunci atau pilih bidang usaha lain.</p>
                <a href="{{ route('search') }}" class="mt-4 inline-flex items-center px-5 py-2.5 bg-primary text-white text-sm font-bold rounded-xl hover:bg-primary/90 transition-all">
                    Lihat Semua
                </a>
            </div>
        @endif
    @endif

</div>
@endsection