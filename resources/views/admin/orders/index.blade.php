@extends('admin.layouts.app')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Orders</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage and fulfillment of orders.</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium uppercase">Total Orders</p>
                <p class="text-xl font-bold text-slate-800 dark:text-slate-100 mt-1">{{ number_format($stats['total']) }}</p>
            </div>
            <div class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium uppercase">Pending</p>
                <p class="text-xl font-bold text-orange-600 mt-1">{{ number_format($stats['pending']) }}</p>
            </div>
            <div class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium uppercase">Processing</p>
                <p class="text-xl font-bold text-blue-600 mt-1">{{ number_format($stats['processing']) }}</p>
            </div>
            <div class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium uppercase">Completed</p>
                <p class="text-xl font-bold text-emerald-600 mt-1">{{ number_format($stats['completed']) }}</p>
            </div>
        </div>

        <!-- Filters -->
        <div
            class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col sm:flex-row gap-4 justify-between items-center">
            <div class="flex gap-2 w-full sm:w-auto overflow-x-auto pb-2 sm:pb-0">
                <button
                    class="px-4 py-2 rounded-lg bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 text-sm font-medium whitespace-nowrap">All
                    Orders</button>
                <button
                    class="px-4 py-2 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 text-sm font-medium whitespace-nowrap">Pending</button>
                <button
                    class="px-4 py-2 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 text-sm font-medium whitespace-nowrap">Processing</button>
                <button
                    class="px-4 py-2 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 text-sm font-medium whitespace-nowrap">Completed</button>
            </div>
            <div class="relative w-full sm:w-64">
                <input type="text" placeholder="Search orders..."
                    class="w-full pl-10 pr-4 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400">
                <div class="absolute left-3 top-2.5 text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Orders List -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                    <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 font-medium border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="px-6 py-4">Order ID</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse($orders as $order)
                            <tr
                                class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors {{ $order->status === 'direview' ? 'bg-orange-50/10 dark:bg-orange-950/20' : '' }}">
                                <td class="px-6 py-4 font-medium text-slate-900 dark:text-slate-100">#{{ $order->order_number }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="text-slate-700 dark:text-slate-300">{{ $order->user->name ?? 'User' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-500 dark:text-slate-400">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-4 font-bold text-slate-800 dark:text-slate-100">Rp
                                    {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusClasses = [
                                            'menunggu_pembayaran' => 'bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-400',
                                            'direview' => 'bg-orange-100 dark:bg-orange-900/20 text-orange-700 dark:text-orange-400',
                                            'diproses' => 'bg-blue-100 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400',
                                            'selesai' => 'bg-emerald-100 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400',
                                            'ditolak' => 'bg-red-100 dark:bg-red-900/20 text-red-700 dark:text-red-400',
                                            'dibatalkan' => 'bg-gray-100 dark:bg-gray-900 text-gray-500 dark:text-gray-400',
                                        ];
                                        $statusLabels = [
                                            'menunggu_pembayaran' => 'Pending Pay',
                                            'direview' => 'Reviewing',
                                            'diproses' => 'Processing',
                                            'selesai' => 'Completed',
                                            'ditolak' => 'Rejected',
                                            'dibatalkan' => 'Cancelled',
                                        ];
                                    @endphp
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$order->status] ?? 'bg-gray-100 dark:bg-gray-900 text-gray-700 dark:text-gray-400' }}">
                                        {{ $statusLabels[$order->status] ?? $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end items-center gap-3">
                                        @if($order->status === 'direview')
                                            <div x-data="{ confirming: null }" class="flex items-center gap-2">
                                                {{-- Reject --}}
                                                <form action="{{ route('admin.orders.reject', $order->id) }}" method="POST"
                                                    x-ref="rejectForm{{ $order->id }}" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="catatan_admin" value="Ditolak dari halaman index.">
                                                    <button type="button"
                                                        @click="if(confirm('Tolak pesanan ini?')) $refs.rejectForm{{ $order->id }}.submit()"
                                                        class="p-1.5 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors"
                                                        title="Reject">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                </form>

                                                {{-- Approve --}}
                                                <form action="{{ route('admin.orders.approve', $order->id) }}" method="POST"
                                                    x-ref="approveForm{{ $order->id }}" class="inline">
                                                    @csrf
                                                    <button type="button"
                                                        @click="if(confirm('Setujui pesanan ini?')) $refs.approveForm{{ $order->id }}.submit()"
                                                        class="p-1.5 text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 rounded-lg transition-colors"
                                                        title="Approve">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            class="p-1.5 text-slate-400 hover:text-primary-600 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-lg transition-colors"
                                            title="View Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">No orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
