@extends('layouts.mitra')

@section('title', 'Dashboard Mitra')

@section('content')
    <div class="space-y-8">
        {{-- WELCOME HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-slate-100">Dashboard {{ $mitra->name ?? 'Username' }}</h1>
                <p class="text-gray-500 dark:text-slate-400 mt-1">Halo {{ $mitra->name ?? 'Username' }}, berikut adalah ringkasan performa
                    Anda.</p>
            </div>
            <div class="flex items-center gap-3">
                <span
                    class="px-3 py-1 bg-green-100 dark:bg-green-900/20 text-green-700 dark:text-green-400 text-xs font-bold rounded-full border border-green-200 dark:border-green-800 flex items-center gap-1.5">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    Status: Online
                </span>
            </div>
        </div>

        {{-- STATS CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 hover:shadow-md transition-shadow">
                <div class="p-3 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 w-fit rounded-xl mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 dark:text-slate-400">Total Pesanan Masuk</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-slate-100 mt-1">{{ number_format($stats['total_masuk']) }}</h3>
            </div>

            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 hover:shadow-md transition-shadow">
                <div class="p-3 bg-yellow-50 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400 w-fit rounded-xl mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 dark:text-slate-400">Sedang Diproses</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-slate-100 mt-1">{{ number_format($stats['diproses']) }}</h3>
            </div>

            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 hover:shadow-md transition-shadow">
                <div class="p-3 bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 w-fit rounded-xl mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 dark:text-slate-400">Pesanan Selesai</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-slate-100 mt-1">{{ number_format($stats['selesai']) }}</h3>
            </div>

            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 hover:shadow-md transition-shadow">
                <div class="p-3 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 w-fit rounded-xl mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="currentColor" fill-rule="evenodd"
                            d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12L5.47 6.53a.75.75 0 0 1 0-1.06"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 dark:text-slate-400">Pesanan Ditolak</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-slate-100 mt-1">{{ number_format($stats['ditolak']) }}</h3>
            </div>
        </div>

        {{-- RECENT ACTIVITIES / NOTIFICATIONS --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- PESANAN TERBARU --}}
            <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div class="p-6 border-b border-gray-50 dark:border-slate-700 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 dark:text-slate-100">Pesanan Masuk Terbaru</h3>
                    <a href="{{ route('mitra.pesanan', $mitra->id ?? 0) }}"
                        class="text-sm font-semibold text-primary hover:underline">Lihat Semua</a>
                </div>
                <div class="divide-y divide-gray-50 dark:divide-slate-700">
                    @forelse($recentOrders as $order)
                        <div class="p-6 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-slate-900/50 transition-colors">
                            <div class="w-12 h-12 bg-gray-100 dark:bg-slate-900 rounded-xl flex items-center justify-center text-gray-400 dark:text-slate-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <h4 class="font-bold text-gray-800 dark:text-slate-100">{{ $order->layanan->nama_layanan ?? 'Pesanan' }}</h4>
                                    <span class="px-2 py-0.5">
                                        @php
                                            $statusClasses = [
                                                'direview' => 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 border-blue-100 dark:border-blue-900/30',
                                                'diproses' => 'bg-yellow-50 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400 border-yellow-100 dark:border-yellow-900/30',
                                                'selesai' => 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 border-green-100 dark:border-green-900/30',
                                                'ditolak' => 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 border-red-100 dark:border-red-900/30',
                                            ];
                                            $class = $statusClasses[$order->status] ?? 'bg-gray-50 dark:bg-slate-900 text-gray-500 dark:text-slate-400 border-gray-100 dark:border-slate-800';
                                        @endphp
                                        <span
                                            class="px-2.5 py-1 rounded-full text-[11px] font-bold border uppercase {{ $class }}">
                                            {{ $order->status }}
                                        </span>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Order #{{ $order->order_number }} •
                                    {{ $order->created_at->diffForHumans() }}</p>
                            </div>
                            <a href="{{ route('mitra.pesanan.show', $order->id) }}"
                                class="p-2 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg transition-colors text-gray-400 hover:text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    @empty
                        <div class="p-6 text-center text-gray-500 dark:text-slate-400 text-sm">Belum ada pesanan terbaru.</div>
                    @endforelse
                </div>
            </div>            {{-- NOTIFIKASI --}}
            <div x-data="{ showAllNotifModal: false }"
                 class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden flex flex-col">

                {{-- Card Header --}}
                <div class="p-6 border-b border-gray-50 dark:border-slate-700 flex justify-between items-center shrink-0">
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-gray-800 dark:text-slate-100">Notifikasi</h3>
                        @if($mitra->unreadNotifications->count() > 0)
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white text-[10px] font-bold">
                                {{ $mitra->unreadNotifications->count() > 9 ? '9+' : $mitra->unreadNotifications->count() }}
                            </span>
                        @endif
                    </div>
                    @if($mitra->unreadNotifications->count() > 0)
                        <form method="POST" action="{{ route('mitra.notifications.markAsRead') }}">
                            @csrf
                            <button type="submit" class="text-xs text-primary hover:underline font-medium">Tandai Semua Dibaca</button>
                        </form>
                    @endif
                </div>

                {{-- Notification List --}}
                <div class="divide-y divide-gray-50 dark:divide-slate-700/50 overflow-y-auto" style="max-height: 440px;">
                    @forelse($mitra->notifications()->take(5)->get() as $notification)
                        @php $isUnread = is_null($notification->read_at); @endphp
                        <a href="{{ $notification->data['url'] ?? '#' }}"
                            class="flex gap-3 p-5 transition-all relative
                                {{ $isUnread
                                    ? 'bg-primary/5 dark:bg-primary/10 border-l-4 border-l-primary hover:bg-primary/10 dark:hover:bg-primary/20'
                                    : 'hover:bg-gray-50 dark:hover:bg-slate-700/40 border-l-4 border-l-transparent' }}">

                            {{-- Icon --}}
                            <div class="mt-0.5 w-9 h-9 rounded-xl flex items-center justify-center shrink-0
                                {{ $isUnread ? 'bg-primary/10 text-primary dark:text-primary-400' : 'bg-gray-100 dark:bg-slate-700 text-gray-400 dark:text-slate-500' }}">
                                @if(isset($notification->data['icon']) && $notification->data['icon'] == 'currency-dollar')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                @elseif(isset($notification->data['icon']) && $notification->data['icon'] == 'clock')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                @endif
                            </div>

                            {{-- Content --}}
                            <div class="flex-1 min-w-0">
                                <p class="text-sm {{ $isUnread ? 'font-bold text-gray-800 dark:text-slate-100' : 'font-medium text-gray-600 dark:text-slate-300' }}">
                                    {{ $notification->data['title'] ?? $notification->data['message'] ?? 'Notifikasi' }}
                                </p>
                                @if(isset($notification->data['title']))
                                    <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5 line-clamp-2">
                                        {{ $notification->data['message'] }}
                                    </p>
                                @endif
                                <p class="text-[11px] text-gray-400 dark:text-slate-500 mt-1.5 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>

                            {{-- Unread dot --}}
                            @if($isUnread)
                                <div class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0 animate-pulse"></div>
                            @endif
                        </a>
                    @empty
                        <div class="flex flex-col items-center justify-center py-16 text-center px-6">
                            <div class="w-14 h-14 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mb-3 text-gray-300 dark:text-slate-500">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </div>
                            <p class="text-sm font-medium text-gray-600 dark:text-slate-300">Belum ada notifikasi</p>
                            <p class="text-xs text-gray-400 dark:text-slate-500 mt-1">Aktivitas terbaru akan muncul di sini.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Card Footer: Lihat Semua --}}
                <div class="p-4 border-t border-gray-50 dark:border-slate-700 mt-auto">
                    <button @click="showAllNotifModal = true" type="button"
                        class="w-full py-2 text-center text-sm font-semibold text-primary dark:text-primary-400 hover:bg-primary/5 dark:hover:bg-primary/10 rounded-xl transition-colors focus:outline-none">
                        Lihat semua notifikasi →
                    </button>
                </div>

                {{-- FLOATING MODAL: All Notifications --}}
                <div x-show="showAllNotifModal" x-cloak
                     class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
                    <div @click.away="showAllNotifModal = false"
                         x-transition:enter="ease-out duration-300"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="ease-in duration-200"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="relative w-full max-w-2xl bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 flex flex-col max-h-[85vh] overflow-hidden">

                        {{-- Modal Header --}}
                        <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700 flex justify-between items-center shrink-0 bg-gray-50 dark:bg-slate-900/30">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Semua Notifikasi</h3>
                                <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">Riwayat semua aktivitas akun Anda</p>
                            </div>
                            <div class="flex items-center gap-3">
                                @if($mitra->unreadNotifications->count() > 0)
                                    <form method="POST" action="{{ route('mitra.notifications.markAsRead') }}">
                                        @csrf
                                        <button type="submit" class="text-sm font-medium text-primary hover:text-primary/80 transition-colors">
                                            Tandai Semua Dibaca
                                        </button>
                                    </form>
                                @endif
                                <button @click="showAllNotifModal = false"
                                    class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-300 p-2 rounded-xl hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- Modal Body (Scrollable) --}}
                        <div class="overflow-y-auto flex-1 p-3 space-y-2">
                            @forelse($mitra->notifications()->latest()->take(20)->get() as $notification)
                                @php $isUnread = is_null($notification->read_at); @endphp
                                <a href="{{ $notification->data['url'] ?? '#' }}"
                                    class="flex items-start gap-4 p-4 rounded-xl border transition-all hover:shadow-sm relative
                                        {{ $isUnread
                                            ? 'bg-primary/5 dark:bg-primary/10 border-primary/20 dark:border-primary/30'
                                            : 'bg-white dark:bg-slate-800/50 border-gray-100 dark:border-slate-700 hover:border-gray-200 dark:hover:border-slate-600' }}">

                                    <div class="rounded-xl w-10 h-10 flex items-center justify-center shrink-0 mt-0.5
                                        {{ $isUnread ? 'bg-primary/10 text-primary dark:text-primary-400' : 'bg-gray-100 dark:bg-slate-700 text-gray-400 dark:text-slate-500' }}">
                                        @if(isset($notification->data['icon']) && $notification->data['icon'] == 'currency-dollar')
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        @elseif(isset($notification->data['icon']) && $notification->data['icon'] == 'clock')
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        @endif
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm {{ $isUnread ? 'font-bold text-gray-800 dark:text-slate-100' : 'font-medium text-gray-600 dark:text-slate-300' }}">
                                            {{ $notification->data['title'] ?? $notification->data['message'] ?? 'Notifikasi' }}
                                        </p>
                                        @if(isset($notification->data['title']))
                                            <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5 line-clamp-2">
                                                {{ $notification->data['message'] }}
                                            </p>
                                        @endif
                                        <p class="text-xs text-gray-400 dark:text-slate-500 mt-2 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ $notification->created_at->diffForHumans() }}
                                        </p>
                                    </div>

                                    @if($isUnread)
                                        <div class="w-2.5 h-2.5 rounded-full bg-primary absolute top-4 right-4 animate-pulse"></div>
                                    @endif
                                </a>
                            @empty
                                <div class="flex flex-col items-center justify-center py-16 text-center">
                                    <div class="w-16 h-16 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mb-4 text-gray-300 dark:text-slate-500">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                    </div>
                                    <p class="font-semibold text-gray-700 dark:text-slate-300">Belum ada notifikasi</p>
                                    <p class="text-sm text-gray-400 dark:text-slate-500 mt-1">Aktivitas terbaru akan muncul di sini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
