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
            </div>

            {{-- NOTIFIKASI --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div class="p-6 border-b border-gray-50 dark:border-slate-700">
                    <h3 class="font-bold text-gray-800 dark:text-slate-100">Notifikasi</h3>
                </div>
                <div class="p-0">
                    <div class="p-6 flex gap-3 bg-blue-50/50 dark:bg-blue-900/10">
                        <div
                            class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800 dark:text-slate-200">Selesaikan Profil Anda</p>
                            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">Tambahkan nomor rekening agar admin bisa mentransfer
                                pendapatan Anda.</p>
                            <a href="{{ route('mitra.profil') }}"
                                class="text-xs font-bold text-primary mt-2 inline-block">Lengkapi Sekarang →</a>
                        </div>
                    </div>
                    <div class="p-6 flex gap-3 border-t border-gray-50 dark:border-slate-700">
                        <div
                            class="w-8 h-8 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800 dark:text-slate-200">Pembayaran Berhasil</p>
                            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">Pendapatan Rp 2.500.000 telah ditransfer ke rekening
                                Anda.</p>
                            <p class="text-[10px] text-gray-400 dark:text-slate-500 mt-1">Kemarin, 14:20</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
