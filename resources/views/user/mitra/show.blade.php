@extends('layouts.user')
@section('title', $mitra->profile->nama_mitra ?? $mitra->name)
@section('content')

    <div class="mx-auto space-y-8 max-w-7xl">

        {{-- BREADCRUMB --}}
        <nav class="flex text-sm text-gray-500">
            <a href="{{ route('user.dashboard') }}" class="transition-colors hover:text-primary">Dashboard</a>
            <span class="mx-2">/</span>
            <span class="font-medium text-gray-800">{{ $mitra->profile->nama_mitra ?? $mitra->name }}</span>
        </nav>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

            {{-- LEFT COLUMN: PROVIDER INFO --}}
            <div class="space-y-6 lg:col-span-1 lg:sticky lg:top-28 self-start">
                <!-- Profile Card -->
                <div class="p-6 text-center bg-white border border-gray-100 shadow-sm rounded-xl">
                    <div
                        class="relative w-32 h-32 mx-auto mb-4 overflow-hidden bg-gray-100 border-4 border-white rounded-full shadow-md">
                        @php
                            $foto = $mitra->profile->foto_profil ?? null;
                            $nama = $mitra->profile->nama_mitra ?? $mitra->name;
                        @endphp
                        @if($foto)
                            <img src="{{ asset('uploads/profile_photos/' . $foto) }}"
                                alt="{{ $nama }}" class="w-full h-full object-cover"
                                onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($nama) }}&background=4ade80&color=fff'">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($nama) }}&background=4ade80&color=fff"
                                alt="{{ $nama }}" class="w-full h-full object-cover">
                        @endif
                    </div>

                    <h1 class="text-xl font-bold text-gray-900">{{ $nama }}</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ $mitra->email ?? 'Partner Profesional' }}</p>

                    <div class="flex items-center justify-center gap-1.5 mt-3">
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
                        <span class="text-sm text-gray-400">({{ $reviewCount }} Ulasan)</span>
                    </div>

                    {{-- Social Media Links --}}
                    @php
                        $socials = [
                            ['id' => 'instagram', 'label' => 'Instagram', 'icon' => '<path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3h10zm-5 3.5A4.5 4.5 0 1016.5 12 4.51 4.51 0 0012 7.5zm0 7.4A2.9 2.9 0 1114.9 12 2.91 2.91 0 0112 14.9zm4.75-7.95a1.05 1.05 0 11-1.05-1.05 1.05 1.05 0 011.05 1.05z" />', 'color' => 'text-pink-600', 'bg' => 'bg-pink-50'],
                            ['id' => 'tiktok', 'label' => 'TikTok', 'icon' => '<path d="M21 8.6a5.5 5.5 0 01-4.8-2.8v8.3a6.1 6.1 0 11-5.3-6v3.3a2.9 2.9 0 102.1 2.8V2h3.2a5.5 5.5 0 005.8 5.6z" />', 'color' => 'text-gray-900', 'bg' => 'bg-gray-100'],
                            ['id' => 'youtube', 'label' => 'YouTube', 'icon' => '<path d="M23.5 6.2s-.2-1.6-.8-2.3c-.7-.8-1.4-.8-1.8-.9C18.3 2.8 12 2.8 12 2.8h0s-6.3 0-8.9.2c-.4 0-1.1.1-1.8.9C.7 4.6.5 6.2.5 6.2S.3 8.1.3 10v1.9c0 1.9.2 3.8.2 3.8s.2 1.6.8 2.3c.7.8 1.6.8 2 .9 1.5.1 8.7.2 8.7.2s6.3 0 8.9-.2c.4 0 1.1-.1 1.8-.9.6-.7.8-2.3.8-2.3s.2-1.9.2-3.8V10c0-1.9-.2-3.8-.2-3.8zM9.75 14.7V7.3l6.2 3.7-6.2 3.7z" />', 'color' => 'text-red-600', 'bg' => 'bg-red-50'],
                            ['id' => 'facebook', 'label' => 'Facebook', 'icon' => '<path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>', 'color' => 'text-blue-600', 'bg' => 'bg-blue-50', 'isStroke' => true],
                            ['id' => 'website', 'label' => 'Website', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9-9c1.657 0 3 2.239 3 5s-1.343 5-3 5m0-10c-1.657 0-3 2.239-3 5s1.343 5 3 5m-9 0a9 9 0 010-18" />', 'color' => 'text-blue-600', 'bg' => 'bg-blue-50', 'isStroke' => true],
                        ];
                    @endphp

                    @if($mitra->profile->instagram || $mitra->profile->tiktok || $mitra->profile->youtube || $mitra->profile->website)
                        <div class="flex flex-wrap items-center justify-center gap-4 mt-6">
                            @foreach($socials as $social)
                                @php 
                                    $link = $mitra->profile->{$social['id']} ?? null;
                                    $followers = $mitra->profile->{$social['id'] . '_followers'} ?? null;
                                @endphp
                                @if($link)
                                    <div class="flex flex-col items-center gap-2 group">
                                        <a href="{{ $link }}" target="_blank" 
                                           class="p-2.5 rounded-xl {{ $social['bg'] }} {{ $social['color'] }} hover:scale-110 transition-all shadow-sm group-hover:shadow-md"
                                           title="Buka {{ $social['label'] }}">
                                            <svg class="w-5 h-5" fill="{{ isset($social['isStroke']) ? 'none' : 'currentColor' }}" stroke="{{ isset($social['isStroke']) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24">
                                                {!! $social['icon'] !!}
                                            </svg>
                                        </a>
                                        <div class="flex items-center justify-center min-h-[22px]">
                                            @if($followers)
                                                <span class="text-[10px] font-bold text-gray-500 bg-gray-50 px-2.5 py-0.5 rounded-full border border-gray-100 shadow-sm">
                                                    {{ $followers }}
                                                </span>
                                            @elseif($social['id'] == 'website')
                                                <span class="text-[9px] font-black text-blue-500 bg-blue-50 px-2.5 py-0.5 rounded-full border border-blue-100 uppercase tracking-tighter shadow-sm">
                                                    Link
                                                </span>
                                            @else
                                                <div class="w-2 h-0.5 bg-gray-100 rounded-full"></div> {{-- Neat separator for others --}}
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                </div>

                <!-- About Card -->
                <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
                    <h3 class="mb-4 font-bold text-gray-900">Tentang Kami</h3>
                    <p class="text-sm leading-relaxed text-gray-600">
                        {{ $mitra->profile->deskripsi ?? 'Penyedia layanan branding dan digital marketing profesional.' }}
                    </p>
                    
                    @if($mitra->bidangUsaha && $mitra->bidangUsaha->count() > 0)
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach($mitra->bidangUsaha as $usaha)
                                <span class="px-2 py-1 bg-gray-50 text-gray-500 text-[10px] font-bold rounded border border-gray-100 uppercase">
                                    {{ $usaha->nama }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-4 pt-4 border-t border-gray-50 text-sm text-gray-500">
                        <p class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $mitra->profile->kota ?? 'Indonesia' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: TABS (SERVICES, PORTFOLIO, REVIEWS) --}}
            <div class="lg:col-span-2 shadow-sm rounded-3xl bg-white border border-gray-100 overflow-hidden" 
                 x-data="{ activeTab: 'layanan' }">
                
                {{-- TAB NAVIGATION --}}
                <div class="flex items-center gap-8 px-8 border-b border-gray-100 bg-gray-50/50">
                    <button @click="activeTab = 'layanan'" 
                            :class="activeTab === 'layanan' ? 'text-primary border-primary font-bold' : 'text-gray-400 border-transparent hover:text-gray-600'"
                            class="py-5 text-sm transition-all border-b-2 outline-none flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        Layanan Kami
                    </button>
                    <button @click="activeTab = 'portfolio'" 
                            :class="activeTab === 'portfolio' ? 'text-indigo-600 border-indigo-600 font-bold' : 'text-gray-400 border-transparent hover:text-gray-600'"
                            class="py-5 text-sm transition-all border-b-2 outline-none flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Portofolio
                    </button>
                    <button @click="activeTab = 'reviews'" 
                            :class="activeTab === 'reviews' ? 'text-yellow-600 border-yellow-600 font-bold' : 'text-gray-400 border-transparent hover:text-gray-600'"
                            class="py-5 text-sm transition-all border-b-2 outline-none flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                        Ulasan ({{ $reviewCount }})
                    </button>
                </div>

                {{-- TAB CONTENT --}}
                <div class="p-8">
                    
                    {{-- TAB 1: LAYANAN --}}
                    <div x-show="activeTab === 'layanan'" x-transition:enter="transition ease-out duration-300 transform opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0 text-gray-800">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            @forelse($mitra->layanan as $layanan)
                                <div class="group relative bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-2xl hover:border-primary/20 transition-all duration-500">
                                    <div class="aspect-video overflow-hidden">
                                        <img src="{{ $layanan->thumbnail_url }}" 
                                             alt="{{ $layanan->nama_layanan }}"
                                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    </div>
                                    <div class="p-5">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">{{ $layanan->kategori ?? 'Layanan' }}</span>
                                            <div class="flex items-center gap-1">
                                                <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                                <span class="text-xs font-bold text-gray-600">{{ number_format($layanan->reviews->avg('rating') ?? 0, 1) }}</span>
                                            </div>
                                        </div>
                                        <h3 class="font-bold text-gray-900 group-hover:text-primary transition-colors mb-3 line-clamp-1">{{ $layanan->nama_layanan }}</h3>
                                        <div class="flex items-center justify-between mt-auto">
                                            <div class="flex flex-col">
                                                <span class="text-[10px] text-gray-400 uppercase font-bold tracking-tight">Mulai dari</span>
                                                <span class="text-lg font-black text-gray-900">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</span>
                                            </div>
                                            <a href="{{ route('user.layanan.show', $layanan->id) }}" 
                                               class="px-4 py-2 bg-gray-900 text-white text-xs font-bold rounded-xl group-hover:bg-primary transition-all shadow-lg hover:shadow-primary/30">
                                                Detail Layanan
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full py-20 text-center">
                                    <div class="p-6 bg-gray-50 rounded-full w-fit mx-auto mb-4"><svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg></div>
                                    <p class="text-gray-500 font-medium">Belum ada layanan yang ditawarkan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- TAB 2: PORTFOLIO --}}
                    <div x-show="activeTab === 'portfolio'" x-transition:enter="transition ease-out duration-300 transform opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" 
                         x-data="{ 
                            openModal: false, 
                            activeWorks: [], 
                            currentIndex: 0, 
                            activeTitle: '', 
                            activeAvgRating: '',
                            next() { this.currentIndex = (this.currentIndex + 1) % this.activeWorks.length },
                            prev() { this.currentIndex = (this.currentIndex - 1 + this.activeWorks.length) % this.activeWorks.length }
                         }" 
                         style="display: none;">
                        
                        @if($portfolio->count() > 0)
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                                @foreach($portfolio as $item)
                                    <div @click="openModal = true; activeWorks = {{ Js::from($item->works) }}; currentIndex = 0; activeTitle = {{ Js::from($item->layanan->nama_layanan) }}; activeAvgRating = {{ Js::from(number_format($item->avg_rating, 1)) }}"
                                         class="group cursor-pointer relative aspect-square bg-white rounded-[2.5rem] overflow-hidden border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                                        
                                        {{-- Service Thumbnail as cover --}}
                                        <img src="{{ $item->layanan->thumbnail_url }}" 
                                             alt="{{ $item->layanan->nama_layanan }}"
                                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                        
                                        {{-- Elite Floating Badge --}}
                                        <div class="absolute top-4 right-4 px-4 py-2 bg-white/90 backdrop-blur-md rounded-2xl shadow-lg border border-white/50 z-10 flex flex-col items-center">
                                            <span class="text-[14px] font-black text-gray-900 leading-none">{{ $item->total_works }}</span>
                                            <span class="text-[8px] font-bold text-gray-400 uppercase tracking-tighter">Karya</span>
                                        </div>

                                        {{-- Glassmorphism Overlay --}}
                                        <div class="absolute inset-x-0 bottom-0 p-6 bg-gradient-to-t from-black/90 via-black/40 to-transparent flex flex-col justify-end">
                                            <p class="text-[10px] font-bold text-indigo-300 uppercase tracking-[0.2em] mb-1">{{ $item->layanan->kategori }}</p>
                                            <h4 class="text-white font-black text-lg leading-tight line-clamp-1 mb-3">{{ $item->layanan->nama_layanan }}</h4>
                                            
                                            <div class="pt-4 border-t border-white/10 flex items-center justify-between">
                                                <div class="flex items-center gap-1.5 px-3 py-1 bg-white/10 backdrop-blur-md rounded-full border border-white/20">
                                                    <div class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></div>
                                                    <span class="text-[10px] font-bold text-white uppercase tracking-wider">Tap to View</span>
                                                </div>
                                                @if($item->avg_rating)
                                                    <div class="flex items-center gap-1 bg-yellow-400 px-2 py-0.5 rounded-lg text-black text-[10px] font-black shadow-sm">
                                                        <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                                        {{ number_format($item->avg_rating, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Carousel Lightbox Modal --}}
                            <div x-show="openModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/95 backdrop-blur-xl" 
                                 @click.away="openModal = false" x-transition style="display: none;">
                                <div class="relative max-w-6xl w-full bg-white rounded-[3rem] overflow-hidden shadow-2xl flex flex-col lg:flex-row h-[90vh] lg:h-auto">
                                    
                                    {{-- LEFT: Gallery/Carousel --}}
                                    <div class="lg:w-2/3 bg-gray-100 flex items-center justify-center relative p-6">
                                        {{-- Image Counter --}}
                                        <div class="absolute top-6 left-6 z-10 px-4 py-2 bg-black/50 backdrop-blur-md rounded-full text-white text-xs font-black">
                                            Karya <span x-text="currentIndex + 1"></span> / <span x-text="activeWorks.length"></span>
                                        </div>

                                        <button @click="openModal = false" class="absolute top-6 right-6 z-10 p-3 bg-black/10 hover:bg-black/20 text-gray-800 rounded-full transition-all">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>

                                        {{-- Navigation Buttons --}}
                                        <template x-if="activeWorks.length > 1">
                                            <div class="contents">
                                                <button @click="prev()" class="absolute left-4 z-10 p-4 bg-white/20 hover:bg-white/40 text-white rounded-full backdrop-blur-md border border-white/20 transition-all">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7" /></svg>
                                                </button>
                                                <button @click="next()" class="absolute right-4 z-10 p-4 bg-white/20 hover:bg-white/40 text-white rounded-full backdrop-blur-md border border-white/20 transition-all">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" /></svg>
                                                </button>
                                            </div>
                                        </template>

                                        <div class="w-full h-full flex items-center justify-center">
                                            <img :src="'{{ asset('uploads/completion_proofs/') }}/' + activeWorks[currentIndex]?.image" 
                                                 class="max-w-full max-h-[70vh] object-contain rounded-2xl shadow-2xl transition-all duration-500">
                                        </div>
                                    </div>

                                    {{-- RIGHT: Details --}}
                                    <div class="lg:w-1/3 p-10 flex flex-col bg-white overflow-y-auto">
                                        <span class="text-xs font-black text-indigo-600 uppercase tracking-[0.3em] mb-4">Galeri Layanan</span>
                                        <h4 class="text-3xl font-black text-gray-900 mb-6 leading-[1.1]" x-text="activeTitle"></h4>
                                        
                                        {{-- Rating Summary for this item --}}
                                        <div class="p-6 bg-indigo-50/50 rounded-[2rem] border border-indigo-100 mb-8 items-center justify-center text-center">
                                            <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-2">Rating Rata-rata</p>
                                            <div class="flex items-center justify-center gap-3">
                                                <div class="flex text-yellow-500">
                                                    <template x-for="i in 5">
                                                        <svg class="w-5 h-5" :class="i <= Math.round(activeAvgRating) ? 'fill-current' : 'text-gray-200'" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                                    </template>
                                                </div>
                                                <span class="text-2xl font-black text-gray-900" x-text="activeAvgRating"></span>
                                            </div>
                                        </div>

                                        {{-- Current Work Info --}}
                                        <div class="mb-8 space-y-4">
                                            <p class="text-[10px] uppercase font-black text-gray-400 tracking-widest px-1">Karya yang sedang dilihat :</p>
                                            <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100 italic text-gray-600 text-sm font-medium leading-relaxed">
                                                <span x-text="activeWorks[currentIndex]?.review || 'Pelanggan sangat puas dengan hasil kerja ini.'"></span>
                                            </div>
                                            <div class="flex items-center justify-between px-1">
                                                <div class="flex items-center gap-2">
                                                    <template x-for="r in 5">
                                                        <svg class="w-3 h-3" :class="r <= activeWorks[currentIndex]?.rating ? 'text-yellow-400' : 'text-gray-200'" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                                    </template>
                                                </div>
                                                <span class="text-[10px] font-black text-gray-400" x-text="activeWorks[currentIndex]?.date"></span>
                                            </div>
                                        </div>

                                        <div class="mt-auto pt-8 border-t border-gray-100 flex flex-col gap-4">
                                            <button @click="openModal = false" class="w-full py-4 bg-gray-900 border-2 border-gray-900 text-white font-black rounded-2xl hover:bg-transparent hover:text-gray-900 transition-all duration-300">
                                                Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="py-20 text-center">
                                <div class="p-6 bg-gray-50 rounded-full w-fit mx-auto mb-4"><svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>
                                <p class="text-gray-500 font-medium">Belum ada portofolio yang ditampilkan.</p>
                            </div>
                        @endif
                    </div>

                    {{-- TAB 3: REVIEWS --}}
                    <div x-show="activeTab === 'reviews'" x-transition:enter="transition ease-out duration-300 transform opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                        @php 
                            $allReviews = $mitra->layanan->flatMap->reviews->sortByDesc('created_at'); 
                            $avgRating = $allReviews->avg('rating') ?? 0;
                            $count = $allReviews->count();
                        @endphp

                        @if($count > 0)
                            {{-- Rating Summary Header --}}
                            <div class="flex flex-col md:flex-row gap-10 p-8 bg-gray-50 border border-gray-100 rounded-3xl mb-10 items-center">
                                <div class="text-center md:border-r md:border-gray-200 md:pr-10">
                                    <div class="text-6xl font-black text-gray-900 mb-2">{{ number_format($avgRating, 1) }}</div>
                                    <div class="flex justify-center text-yellow-500 mb-2">
                                        @for($i=1; $i<=5; $i++)
                                            <svg class="w-5 h-5 {{ $i <= round($avgRating) ? 'fill-current' : 'text-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                    <div class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ $count }} Total Ulasan</div>
                                </div>
                                <div class="flex-1 space-y-2 w-full max-w-xs">
                                    @for($s=5; $s>=1; $s--)
                                        @php 
                                            $sCount = $allReviews->where('rating', $s)->count(); 
                                            $pct = $count > 0 ? ($sCount / $count) * 100 : 0;
                                        @endphp
                                        <div class="flex items-center gap-4">
                                            <span class="text-xs font-bold text-gray-500 w-3">{{ $s }}</span>
                                            <div class="flex-1 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                                <div class="h-full bg-yellow-400 rounded-full" style="width: {{ $pct }}%"></div>
                                            </div>
                                            <span class="text-[10px] font-bold text-gray-400 w-8 text-right">{{ $sCount }}</span>
                                        </div>
                                    @endfor
                                </div>
                            </div>

                            <div class="space-y-8">
                                @foreach($allReviews as $rev)
                                    <div class="group">
                                        <div class="flex items-start gap-4 mb-4">
                                            {{-- Elegant Avatar --}}
                                            <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 font-black text-xl shadow-sm">
                                                {{ substr($rev->user->name, 0, 1) }}
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <h5 class="text-sm font-black text-gray-900">{{ $rev->user->name }}</h5>
                                                        <div class="flex items-center gap-2">
                                                            <div class="flex text-yellow-400">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    <svg class="w-3 h-3 {{ $i <= $rev->rating ? 'fill-current' : 'text-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                                @endfor
                                                            </div>
                                                            <span class="text-[10px] text-gray-400 font-bold">•</span>
                                                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $rev->created_at->diffForHumans() }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="ml-16 p-6 bg-white border border-gray-100 rounded-[2rem] shadow-sm relative group-hover:shadow-md transition-all duration-300">
                                            {{-- Triangle Pointer --}}
                                            <div class="absolute -top-2 left-6 w-4 h-4 bg-white border-l border-t border-gray-100 rotate-45"></div>
                                            
                                            <div class="mb-4 flex items-center gap-2 px-3 py-1.5 bg-gray-50 rounded-xl border border-gray-100 w-fit">
                                                <span class="text-[9px] font-black text-gray-400 uppercase tracking-tighter">Membeli:</span>
                                                <span class="text-[10px] font-bold text-gray-700">{{ $rev->layanan->nama_layanan }}</span>
                                            </div>
                                            
                                            <p class="text-sm text-gray-700 leading-relaxed font-medium">
                                                {{ $rev->review }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="py-24 text-center">
                                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Belum Ada Ulasan</h3>
                                <p class="text-gray-500 max-w-xs mx-auto text-sm">Mitra ini belum menerima ulasan dari pelanggan. Jadilah yang pertama memberikan apresiasi!</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection