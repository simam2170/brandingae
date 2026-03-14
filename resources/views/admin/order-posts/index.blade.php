@extends('layouts.admin')
@section('title', 'Laporan Konten')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan Konten</h1>
            <p class="text-sm text-gray-500 mt-0.5">Data postingan video yang telah dipublish oleh mitra</p>
        </div>
        <span class="px-4 py-1.5 rounded-full bg-primary/10 text-primary text-sm font-bold">
            {{ $posts->total() }} Postingan
        </span>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-100">
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">#</th>
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Mitra</th>
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">User / Pesanan</th>
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Layanan</th>
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Platform</th>
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Judul Konten</th>
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Publish</th>
                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 text-gray-400 font-bold text-xs">{{ $loop->iteration + ($posts->currentPage() - 1) * $posts->perPage() }}</td>

                            {{-- Mitra --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary font-bold text-sm shrink-0">
                                        {{ substr($post->mitra->name ?? 'M', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-sm">{{ $post->mitra->name ?? '-' }}</p>
                                        <p class="text-xs text-gray-400">{{ $post->mitra->email ?? '' }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- User & Order --}}
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800 text-sm">{{ $post->order->user->name ?? '-' }}</p>
                                <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $post->order->order_number ?? '' }}</p>
                            </td>

                            {{-- Layanan --}}
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-700 font-medium max-w-[160px] truncate">
                                    {{ $post->order->layanan->nama_layanan ?? '-' }}
                                </p>
                            </td>

                            {{-- Platform --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase
                                    {{ $post->platform === 'youtube' ? 'bg-red-50 text-red-600 border border-red-100' : 'bg-pink-50 text-pink-600 border border-pink-100' }}">
                                    @if($post->platform === 'youtube')
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.2s-.2-1.6-.8-2.3c-.7-.8-1.4-.8-1.8-.9C18.3 2.8 12 2.8 12 2.8s-6.3 0-8.9.2c-.4 0-1.1.1-1.8.9C.7 4.6.5 6.2.5 6.2S.3 8.1.3 10v1.9c0 1.9.2 3.8.2 3.8s.2 1.6.8 2.3c.7.8 1.6.8 2 .9 1.5.1 8.7.2 8.7.2s6.3 0 8.9-.2c.4 0 1.1-.1 1.8-.9.6-.7.8-2.3.8-2.3s.2-1.9.2-3.8V10c0-1.9-.2-3.8-.2-3.8zM9.75 14.7V7.3l6.2 3.7-6.2 3.7z"/></svg>
                                        YouTube
                                    @else
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3h10zm-5 3.5A4.5 4.5 0 1016.5 12 4.51 4.51 0 0012 7.5zm0 7.4A2.9 2.9 0 1114.9 12 2.91 2.91 0 0112 14.9zm4.75-7.95a1.05 1.05 0 11-1.05-1.05 1.05 1.05 0 011.05 1.05z"/></svg>
                                        Instagram
                                    @endif
                                </span>
                            </td>

                            {{-- Judul --}}
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-700 max-w-[180px] truncate">
                                    {!! $post->judul_konten ?: '<span class="text-gray-300 italic">—</span>' !!}
                                </p>
                                @if($post->keterangan)
                                    <p class="text-xs text-gray-400 mt-0.5 max-w-[180px] truncate">{{ $post->keterangan }}</p>
                                @endif
                            </td>

                            {{-- Tanggal Publish --}}
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-700">{{ $post->tanggal_publish->format('d M Y') }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $post->created_at->diffForHumans() }}</p>
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4">
                                <a href="{{ $post->post_link }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-white
                                        {{ $post->platform === 'youtube' ? 'bg-red-500 hover:bg-red-600' : 'bg-gradient-to-r from-pink-500 to-purple-500 hover:from-pink-600 hover:to-purple-600' }}
                                        transition-all shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    Buka
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.882v6.236a1 1 0 01-1.447.894L15 14M4 6h8a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z"/></svg>
                                </div>
                                <p class="font-semibold text-gray-600">Belum ada laporan konten</p>
                                <p class="text-sm text-gray-400 mt-1">Data akan muncul setelah mitra menambahkan link postingan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($posts->hasPages())
            <div class="px-6 py-4 border-t border-gray-50">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
