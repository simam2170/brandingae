@extends('layouts.mitra')

@section('title', 'Detail Pesanan #' . $order->order_number)

@section('content')
    <div class="space-y-8" x-data="{ 
                        files: [],
                        addFiles(e) {
                            const newFiles = Array.from(e.target.files);
                            this.files = [...this.files, ...newFiles];
                        },
                        removeFile(index) {
                            this.files = this.files.filter((_, i) => i !== index);
                        }
                    }">
        {{-- BACK BUTTON & STATUS --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('mitra.pesanan') }}"
                    class="p-2 bg-white border border-gray-100 rounded-xl text-gray-400 hover:text-primary transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Pesanan #{{ $order->order_number }}</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Dipesan pada
                        {{ $order->created_at->format('d M Y, H:i') }} WIB
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @php
                    $statusClasses = [
                        'direview' => 'bg-blue-50 text-blue-600 border-blue-100',
                        'diproses' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
                        'selesai' => 'bg-green-50 text-green-600 border-green-100',
                        'ditolak' => 'bg-red-50 text-red-600 border-red-100',
                    ];
                    $statusLabels = [
                        'direview' => 'Direview Admin',
                        'diproses' => 'Sedang Dikerjakan',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Ditolak',
                    ];
                @endphp
                <span
                    class="px-4 py-1.5 rounded-full text-xs font-bold border uppercase {{ $statusClasses[$order->status] ?? 'bg-gray-50 text-gray-500 border-gray-100' }}">
                    {{ $statusLabels[$order->status] ?? $order->status }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- LEFT COLUMN: ORDER INFO --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- USER INFO & NOTES --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Informasi User & Pesanan
                        </h3>
                        @if($order->user->whatsapp)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->user->whatsapp) }}" target="_blank"
                                class="inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-bold hover:bg-emerald-100 transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.937 3.659 1.433 5.632 1.434h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                                </svg>
                                Hubungi User
                            </a>
                        @endif
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                            <div class="w-12 h-12 bg-white border border-gray-100 rounded-full overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($order->user->name ?? 'User') }}&background=random"
                                    class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">
                                    {{ $order->user->name ?? 'User' }}
                                </h4>
                                <p class="text-xs text-gray-500">{{ $order->user->email ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Catatan dari
                                    User</h4>
                                <div
                                    class="p-4 bg-yellow-50/50 border border-yellow-100 rounded-xl text-sm text-gray-700 leading-relaxed italic">
                                    "{{ $order->catatan ?? 'Tidak ada catatan.' }}"
                                </div>
                            </div>
                            @if($order->catatan_admin)
                                <div>
                                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Instruksi Admin
                                    </h4>
                                    <div
                                        class="p-4 bg-primary/5 border border-primary/10 rounded-xl text-sm text-gray-700 leading-relaxed">
                                        {{ $order->catatan_admin }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ORDER ITEMS TABLE --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-50">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Daftar Pekerjaan
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-gray-50/50 text-gray-400">
                                    <th class="px-6 py-4 font-black uppercase tracking-widest text-[10px]">Layanan</th>
                                    <th class="px-6 py-4 font-black uppercase tracking-widest text-[10px]">Paket</th>
                                    <th class="px-6 py-4 font-black uppercase tracking-widest text-[10px] text-center">Qty
                                    </th>
                                    <th class="px-6 py-4 font-black uppercase tracking-widest text-[10px] text-right">Harga
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden shrink-0">
                                                    <img src="{{ $item->layanan->thumbnail_url }}"
                                                        class="w-full h-full object-cover">
                                                </div>
                                                <span
                                                    class="font-bold text-gray-800 text-xs">{{ $item->layanan->nama_layanan ?? 'N/A' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded text-[10px] font-bold uppercase">{{ $item->jenis_layanan }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center font-bold text-gray-800">{{ $item->qty }}</td>
                                        <td class="px-6 py-4 text-right font-bold text-gray-800">Rp
                                            {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50/50 border-t border-gray-100">
                                <tr>
                                    <td colspan="3"
                                        class="px-6 py-4 text-right font-bold text-gray-500 uppercase text-[10px]">Total
                                        Pendapatan</td>
                                    <td class="px-6 py-4 text-right font-black text-primary text-base">Rp
                                        {{ number_format($order->total, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- UPLOAD AREA --}}
                @if($order->status == 'diproses')
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                Upload Hasil Pekerjaan
                            </h3>
                            <span class="text-xs text-gray-400 font-medium">Bisa upload gambar, PDF, ZIP</span>
                        </div>
                        {{-- FILE SELECTION --}}
                        <div class="p-6">
                            <form action="{{ route('mitra.pesanan.complete', $order->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="space-y-6">
                                    <div class="relative group">
                                        <input type="file" name="bukti_selesai" required
                                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                            onchange="document.getElementById('file-name-display').innerText = this.files[0].name; document.getElementById('file-name-display').classList.remove('hidden')">
                                        <div
                                            class="p-10 border-2 border-dashed border-gray-200 rounded-2xl flex flex-col items-center justify-center gap-4 group-hover:border-primary/50 group-hover:bg-primary/5 transition-all">
                                            <div
                                                class="w-16 h-16 bg-primary/10 text-primary rounded-2xl flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                </svg>
                                            </div>
                                            <div class="text-center">
                                                <p class="font-bold text-gray-800">Klik untuk pilih bukti pekerjaan selesai</p>
                                                <p id="file-name-display" class="hidden text-sm text-primary font-bold mt-2">
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit"
                                        class="w-full py-4 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-primary/90 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        Selesaikan Pesanan & Kirim Bukti
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-12 text-center">
                            @if($order->status == 'direview')
                                <div
                                    class="w-20 h-20 bg-blue-50 text-blue-300 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-800">Menunggu Review Admin</h3>
                                <p class="text-gray-500 mt-2 max-w-sm mx-auto">Silahkan tunggu admin mereview pesanan. Fitur upload
                                    akan tersedia setelah pesanan diproses.</p>
                            @else
                                <div
                                    class="w-20 h-20 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-800">Pekerjaan Selesai</h3>
                                <p class="text-gray-500 mt-2 max-w-sm mx-auto">Pesanan ini telah selesai atau ditolak, sehingga
                                    fitur upload tidak lagi tersedia.</p>

                                @if($order->bukti_selesai)
                                    <div class="mt-8 p-4 bg-green-50 rounded-xl border border-green-100 inline-block">
                                        <p class="text-xs font-bold text-green-600 uppercase mb-2">Bukti Pekerjaan Terkirim</p>
                                        <a href="{{ asset('uploads/completion_proofs/' . $order->bukti_selesai) }}" target="_blank"
                                            class="flex items-center gap-3 bg-white p-3 rounded-lg border border-green-200 hover:shadow-md transition-all group">
                                            <div
                                                class="w-10 h-10 bg-green-100 text-green-600 rounded-lg flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </div>
                                            <div class="text-left">
                                                <p class="text-sm font-bold text-gray-800 group-hover:text-green-700 transition-colors">
                                                    Lihat Bukti Pekerjaan</p>
                                                <p class="text-xs text-green-500">Klik untuk melihat file</p>
                                            </div>
                                        </a>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            {{-- RIGHT COLUMN: HELP --}}
            <div class="space-y-8">
                {{-- HELP CARD --}}
                <div class="bg-primary rounded-2xl p-6 text-white shadow-lg shadow-primary/20 relative overflow-hidden">
                    <div class="absolute -right-8 -bottom-8 opacity-20 transform rotate-12">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg relative z-10">Butuh Bantuan?</h3>
                    <p class="text-sm text-white/80 mt-2 relative z-10 leading-relaxed">Hubungi admin jika Anda mengalami
                        kesulitan dalam pengerjaan atau upload file.</p>
                    <a href="#"
                        class="mt-4 inline-block px-6 py-2 bg-white text-primary font-bold text-sm rounded-xl relative z-10 hover:bg-gray-50 transition-colors">
                        Chat Admin
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection