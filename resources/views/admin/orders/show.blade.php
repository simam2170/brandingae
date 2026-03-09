@extends('admin.layouts.app')

@section('content')
    <div class="space-y-6">
        <!-- Breadcrumb & Actions -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.orders.index') }}"
                    class="p-2 border border-slate-200 rounded-lg text-slate-500 hover:bg-slate-50 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Order #{{ $order->order_number }}</h1>
                    <p class="text-sm text-slate-500 flex items-center gap-2">
                        Placed on {{ $order->created_at->format('d M Y, H:i') }}
                        <span class="w-1 h-1 rounded-full bg-slate-400"></span>
                        @php
                            $statusClasses = [
                                'menunggu_pembayaran' => 'text-slate-600',
                                'direview' => 'text-orange-600',
                                'diproses' => 'text-blue-600',
                                'selesai' => 'text-emerald-600',
                                'ditolak' => 'text-red-600',
                                'dibatalkan' => 'text-gray-500',
                            ];
                        @endphp
                        <span class="{{ $statusClasses[$order->status] ?? 'text-slate-600' }} font-medium capitalize">{{ str_replace('_', ' ', $order->status) }}</span>
                    </p>
                </div>
            </div>
            
            @if($order->status === 'direview')
            <div class="flex gap-2" x-data="{ showReject: false, showApprove: false }">
                <button @click="showReject = true"
                    class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition-colors shadow-sm">
                    Reject Order
                </button>
                <button @click="showApprove = true"
                    class="px-4 py-2 bg-primary-600 rounded-lg text-sm font-medium text-white hover:bg-primary-700 transition-colors shadow-sm shadow-primary-200">
                    Approve Order
                </button>

                <!-- Approve Modal -->
                <div x-show="showApprove" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" x-cloak>
                    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6" @click.away="showApprove = false">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Setujui Pesanan</h3>
                        <form action="{{ route('admin.orders.approve', $order->id) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Admin (Opsional)</label>
                                <textarea name="catatan_admin" class="w-full rounded-lg border-slate-200 text-sm focus:ring-primary-500" rows="3" placeholder="Tambahkan instruksi atau catatan..."></textarea>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="showApprove = false" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg">Batal</button>
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 rounded-lg">Konfirmasi Setuju</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Reject Modal -->
                <div x-show="showReject" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" x-cloak>
                    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6" @click.away="showReject = false">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Tolak Pesanan</h3>
                        <form action="{{ route('admin.orders.reject', $order->id) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-slate-700 mb-1">Alasan Penolakan <span class="text-red-500">*</span></label>
                                <textarea name="catatan_admin" required class="w-full rounded-lg border-slate-200 text-sm focus:ring-red-500" rows="3" placeholder="Berikan alasan mengapa pesanan ditolak..."></textarea>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="showReject = false" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg">Batal</button>
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg">Konfirmasi Tolak</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Order Items & Payment Proof -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-200">
                        <h2 class="font-bold text-slate-800">Order Items</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-100">
                                <tr>
                                    <th class="px-6 py-4">Product</th>
                                    <th class="px-6 py-4 text-center">Qty</th>
                                    <th class="px-6 py-4 text-right">Price</th>
                                    <th class="px-6 py-4 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 rounded-lg bg-slate-100 flex items-center justify-center overflow-hidden">
                                                <img src="{{ $item->layanan->thumbnail_url }}" alt="" class="w-full h-full object-cover">
                                            </div>
                                            <div>
                                                <p class="font-medium text-slate-900">{{ $item->layanan->nama_layanan ?? 'Deleted Service' }}</p>
                                                <p class="text-xs text-slate-500">{{ $item->jenis_layanan }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">{{ $item->qty }}</td>
                                    <td class="px-6 py-4 text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right font-medium">Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-slate-50">
                                <tr>
                                    <td colspan="3"
                                        class="px-6 py-3 text-right text-slate-800 font-bold border-t border-slate-200">
                                        Total</td>
                                    <td
                                        class="px-6 py-3 text-right font-bold text-lg text-primary-600 border-t border-slate-200">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Payment Proof Display --}}
                @if($order->bukti_pembayaran)
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-200">
                        <h2 class="font-bold text-slate-800">Bukti Pembayaran</h2>
                    </div>
                    <div class="p-6">
                        @if(Str::endsWith($order->bukti_pembayaran, '.pdf'))
                            <div class="flex items-center gap-4 p-4 border border-slate-100 rounded-xl bg-slate-50">
                                <div class="w-12 h-12 bg-red-100 text-red-600 flex items-center justify-center rounded-lg font-bold">PDF</div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-slate-800">File Bukti Pembayaran (PDF)</p>
                                    <p class="text-xs text-slate-500">{{ $order->bukti_pembayaran }}</p>
                                </div>
                                <a href="{{ asset('uploads/payment_proofs/' . $order->bukti_pembayaran) }}" target="_blank" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Lihat File</a>
                            </div>
                        @else
                            <div class="rounded-xl overflow-hidden border border-slate-100 max-w-md mx-auto">
                                <img src="{{ asset('uploads/payment_proofs/' . $order->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="w-full h-auto cursor-pointer" onclick="window.open(this.src)">
                            </div>
                            <p class="text-center text-xs text-slate-400 mt-2 italic">Klik gambar untuk memperbesar</p>
                        @endif
                    </div>
                </div>
                @endif
                
                @if($order->catatan_admin)
                <div class="bg-white rounded-xl border border-red-200 shadow-sm p-6 bg-red-50/10">
                    <h2 class="font-bold text-slate-800 mb-2">Catatan Admin</h2>
                    <p class="text-sm text-slate-600">{{ $order->catatan_admin }}</p>
                </div>
                @endif
            </div>

            <!-- Customer & Info -->
            <div class="space-y-6">
                <!-- Customer -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h2 class="font-bold text-slate-800 mb-4">Customer Details</h2>
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-sm uppercase">
                            {{ substr($order->user->name ?? 'U', 0, 1) }}{{ substr($order->user->name ?? 'S', 1, 1) }}
                        </div>
                        <div>
                            <p class="font-medium text-slate-900">{{ $order->user->name ?? 'Deleted User' }}</p>
                            <p class="text-xs text-slate-500">Member since {{ $order->user->created_at->format('M Y') }}</p>
                        </div>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span class="text-slate-600 truncate">{{ $order->user->email ?? '-' }}</span>
                        </div>
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                </path>
                            </svg>
                            <span class="text-slate-600">{{ $order->user->whatsapp ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Mitra Info -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h2 class="font-bold text-slate-800 mb-4">Mitra (Partner)</h2>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-sm">
                            {{ substr($order->mitra->profile->nama_mitra ?? $order->mitra->name ?? 'M', 0, 1) }}
                        </div>
                        <div>
                            <p class="font-medium text-slate-900">{{ $order->mitra->profile->nama_mitra ?? $order->mitra->name ?? 'Deleted Mitra' }}</p>
                            <p class="text-xs text-slate-500">Partner Professional</p>
                        </div>
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h2 class="font-bold text-slate-800 mb-4">Payment Information</h2>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm text-slate-500">Payment Method</span>
                        <span class="text-sm font-medium text-slate-800 uppercase">{{ str_replace('_', ' ', $order->metode_pembayaran) }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm text-slate-500">Amount</span>
                        <span class="text-sm font-bold text-slate-800">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="mt-4 p-3 rounded-lg border {{ $order->bukti_pembayaran ? 'bg-emerald-50 border-emerald-100' : 'bg-slate-50 border-slate-100' }}">
                        <div class="flex items-center gap-2 text-sm">
                            <div class="w-2 h-2 rounded-full {{ $order->bukti_pembayaran ? 'bg-emerald-500' : 'bg-slate-400' }}"></div>
                            <span class="font-medium {{ $order->bukti_pembayaran ? 'text-emerald-700' : 'text-slate-700' }}">
                                {{ $order->bukti_pembayaran ? 'Bukti Bayar Tersedia' : 'Belum Ada Bukti Bayar' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
