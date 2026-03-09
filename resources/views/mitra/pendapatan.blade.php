@extends('layouts.mitra')

@section('title', 'Pendapatan Mitra')

@section('content')
    <div class="space-y-8" x-data="{ showWithdrawModal: false }">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Pendapatan saya</h1>
                <p class="text-gray-500 mt-1">Pantau penghasilan dan riwayat penarikan dana Anda.</p>
            </div>
            <div class="flex items-center gap-3">
                <button @click="showWithdrawModal = true"
                    class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Tarik Uang
                </button>
            </div>
        </div>

        {{-- HIGHLIGHT STATS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group">
                <div
                    class="absolute -right-4 -top-4 w-24 h-24 bg-primary/5 rounded-full group-hover:scale-110 transition-transform">
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Saldo Utama (Dapat Ditarik)</p>
                <h3 class="text-3xl font-black text-gray-800 mt-2">Rp {{ number_format($data->saldo_utama, 0, ',', '.') }}
                </h3>
                <p class="text-xs text-gray-400 mt-2 italic">
                    Total hasil kerja yang belum ditarik
                </p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group">
                <div
                    class="absolute -right-4 -top-4 w-24 h-24 bg-yellow-400/5 rounded-full group-hover:scale-110 transition-transform">
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Permintaan Penarikan (Pending)</p>
                <h3 class="text-3xl font-black text-gray-800 mt-2">Rp
                    {{ number_format($data->saldo_tertahan, 0, ',', '.') }}</h3>
                <div class="mt-2 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full animate-pulse"></span>
                    <p class="text-[10px] text-gray-500 font-medium italic">Menunggu verifikasi admin untuk transfer</p>
                </div>
            </div>

            <div class="bg-primary p-8 rounded-2xl shadow-lg shadow-primary/20 relative overflow-hidden group">
                <div
                    class="absolute right-0 top-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 group-hover:scale-110 transition-transform">
                </div>
                <p class="text-xs font-bold text-white/70 uppercase tracking-wider">Telah Berhasil Ditarik</p>
                <h3 class="text-3xl font-black text-white mt-2">Rp {{ number_format($data->saldo_dibayarkan, 0, ',', '.') }}
                </h3>
                <p class="text-xs text-white/80 font-bold mt-4">
                    Total penghasilan yang sudah anda terima
                </p>
            </div>
        </div>

        {{-- RIWAYAT TRANSFER --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50">
                <h3 class="font-bold text-gray-800">Riwayat Penarikan Dana</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase">Tanggal</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase">Rekening Tujuan</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($data->riwayat as $trx)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-gray-800">{{ $trx->created_at->format('d M Y') }}</p>
                                    <p class="text-[10px] text-gray-400">{{ $trx->created_at->format('H:i') }} WIB</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-xs font-bold text-gray-700">{{ $trx->bank_name }}</p>
                                    <p class="text-[10px] text-gray-500">{{ $trx->account_number }} - {{ $trx->account_name }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusLabel = [
                                            'pending' => ['bg-orange-50 text-orange-600 border-orange-100', 'PENDING'],
                                            'approved' => ['bg-green-50 text-green-600 border-green-100', 'BERHASIL'],
                                            'rejected' => ['bg-red-50 text-red-600 border-red-100', 'DITOLAK'],
                                        ];
                                        $label = $statusLabel[$trx->status] ?? ['bg-gray-50 text-gray-600 border-gray-100', strtoupper($trx->status)];
                                    @endphp
                                    <div class="flex flex-col gap-1">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-[10px] font-bold border uppercase w-fit {{ $label[0] }}">
                                            {{ $label[1] }}
                                        </span>
                                        @if($trx->bukti_transfer)
                                            <a href="{{ asset('uploads/transfer_proofs/' . $trx->bukti_transfer) }}" target="_blank"
                                                class="text-[9px] text-primary hover:underline flex items-center gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                Lihat Bukti Transfer
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="font-black text-gray-800">Rp
                                        {{ number_format($trx->amount, 0, ',', '.') }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">Belum ada riwayat penarikan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- WITHDRAW MODAL --}}
        <div x-show="showWithdrawModal"
            class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">
            <div class="bg-white w-full max-w-md rounded-3xl p-8 shadow-2xl" @click.away="showWithdrawModal = false">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Tarik Dana</h3>
                    <button @click="showWithdrawModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('mitra.withdraw') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="p-4 bg-primary/5 rounded-2xl border border-primary/10">
                        <p class="text-xs font-bold text-primary uppercase tracking-wider mb-1">Saldo Tersedia</p>
                        <p class="text-2xl font-black text-gray-800">Rp {{ number_format($data->saldo_utama, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Jumlah Penarikan</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-gray-400">Rp</span>
                            <input type="number" name="amount" required min="10000" max="{{ $data->saldo_utama }}"
                                placeholder="Contoh: 100000"
                                class="w-full pl-12 pr-4 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-primary font-bold text-gray-800">
                        </div>
                        <p class="text-[10px] text-gray-500 italic">*Minimal penarikan Rp 10.000</p>
                    </div>

                    <div class="p-4 bg-gray-50 rounded-2xl space-y-2">
                        <p class="text-xs font-bold text-gray-700">Rekening Tujuan (Otomatis):</p>
                        @if($mitra->bank)
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-white rounded-lg border border-gray-100 flex items-center justify-center font-black text-primary text-xs">
                                    {{ substr($mitra->bank->nama_bank, 0, 3) }}
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-800">{{ $mitra->bank->nomor_rekening }}</p>
                                    <p class="text-[10px] text-gray-500">{{ $mitra->bank->nama_pemilik_rekening }}</p>
                                </div>
                            </div>
                        @else
                            <p class="text-xs text-red-500 italic">Informasi bank belum lengkap. Silakan lengkapi di profil.</p>
                        @endif
                    </div>

                    <button type="submit" {{ !$mitra->bank ? 'disabled' : '' }}
                        class="w-full py-4 bg-primary text-white font-bold rounded-2xl shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                        Kirim Permintaan Penarikan
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection