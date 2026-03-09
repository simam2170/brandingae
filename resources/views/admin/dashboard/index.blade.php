@extends('admin.layouts.app')

@section('content')
    <div class="space-y-6">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div
                class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-400 px-4 py-3 rounded-lg flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div
                class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-400 px-4 py-3 rounded-lg flex items-center gap-3">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Page Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Dashboard</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Overview of your platform's performance.</p>
            </div>
            <div class="flex gap-2">
                <button
                    class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
                    Download Report
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Clients -->
            <div
                class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Mitra</p>
                        <p class="text-2xl font-bold text-slate-800 dark:text-slate-100 mt-1">
                            {{ number_format($totalMitras) }}</p>
                    </div>
                    <div
                        class="p-3 rounded-full bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 group-hover:bg-primary-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                            </path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-emerald-500 font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        +12%
                    </span>
                    <span class="text-slate-400 dark:text-slate-500 ml-2">from last month</span>
                </div>
            </div>

            <!-- Total Users -->
            <div
                class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Users</p>
                        <p class="text-2xl font-bold text-slate-800 dark:text-slate-100 mt-1">
                            {{ number_format($totalUsers) }}</p>
                    </div>
                    <div
                        class="p-3 rounded-full bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 group-hover:bg-blue-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-emerald-500 font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        +5%
                    </span>
                    <span class="text-slate-400 dark:text-slate-500 ml-2">from last month</span>
                </div>
            </div>

            <!-- Total Orders -->
            <div
                class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Orders</p>
                        <p class="text-2xl font-bold text-slate-800 dark:text-slate-100 mt-1">
                            {{ number_format($totalOrders) }}</p>
                    </div>
                    <div
                        class="p-3 rounded-full bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400 group-hover:bg-orange-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-red-500 font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                        </svg>
                        -2%
                    </span>
                    <span class="text-slate-400 dark:text-slate-500 ml-2">from last month</span>
                </div>
            </div>

            <!-- Total Transactions -->
            <div
                class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Revenue</p>
                        <p class="text-2xl font-bold text-slate-800 dark:text-slate-100 mt-1">Rp
                            {{ number_format($totalRevenue, 0, ',', '.') }}
                        </p>
                    </div>
                    <div
                        class="p-3 rounded-full bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 group-hover:bg-emerald-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-emerald-500 font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        +8%
                    </span>
                    <span class="text-slate-400 dark:text-slate-500 ml-2">from last month</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Orders -->
            <div
                class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
                <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100">Recent Orders</h2>
                    <a href="#" class="text-sm font-medium text-primary-600 hover:text-primary-700">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                        <thead
                            class="bg-slate-50 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 font-medium border-b border-slate-100 dark:border-slate-700">
                            <tr>
                                <th class="px-6 py-4">Order ID</th>
                                <th class="px-6 py-4">Mitra</th>
                                <th class="px-6 py-4">Product</th>
                                <th class="px-6 py-4">Amount</th>
                                <th class="px-6 py-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                            @forelse($recentOrders as $order)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-slate-100">
                                        #{{ $order->order_number }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-xs font-bold text-slate-600 dark:text-slate-300">
                                                {{ substr($order->mitra->name ?? 'M', 0, 1) }}
                                            </div>
                                            <span
                                                class="font-medium text-slate-700 dark:text-slate-300">{{ $order->mitra->name ?? 'Unknown' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">{{ $order->layanan->nama_layanan ?? 'Custom Service' }}</td>
                                    <td class="px-6 py-4 font-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $statusClasses = [
                                                'direview' => 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400',
                                                'diproses' => 'bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400',
                                                'selesai' => 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400',
                                                'ditolak' => 'bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400',
                                            ];
                                            $class = $statusClasses[$order->status] ?? 'bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-400';
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $class }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-400 dark:text-slate-500 italic">No
                                        orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Registration Requests -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Requests Panel -->
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
                    <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                        <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100">Mitra Requests</h2>
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 dark:bg-orange-900/20 text-orange-700 dark:text-orange-400">
                            {{ $pendingCount ?? 0 }} Pending
                        </span>
                    </div>
                    <div class="divide-y divide-slate-50 dark:divide-slate-700">
                        @forelse($mitras->where('status', 'pending')->take(3) as $mitra)
                            <div class="p-4 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                <div class="flex items-start gap-4">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($mitra->name) }}&background=random"
                                        class="w-10 h-10 rounded-full" alt="">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100 truncate">
                                            {{ $mitra->name }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $mitra->email }} •
                                            {{ $mitra->created_at->diffForHumans() }}
                                        </p>
                                        <div class="mt-3 flex gap-2">
                                            <form action="{{ route('admin.mitra.approve', $mitra->id) }}" method="POST"
                                                class="flex-1">
                                                @csrf
                                                <button type="submit"
                                                    class="w-full px-3 py-1.5 bg-primary-600 text-white text-xs font-medium rounded-lg hover:bg-primary-700 transition-colors shadow-sm shadow-primary-200">
                                                    Accept
                                                </button>
                                            </form>
                                            <button
                                                class="flex-1 px-3 py-1.5 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 text-xs font-medium rounded-lg hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors">
                                                Reject
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center">
                                <p class="text-sm text-slate-500 dark:text-slate-400">No pending mitra requests</p>
                            </div>
                        @endforelse
                    </div>
                    <div class="p-4 border-t border-slate-100 dark:border-slate-700">
                        <button class="w-full text-center text-sm font-medium text-primary-600 hover:text-primary-700">
                            View All Requests
                        </button>
                    </div>
                </div>

                <!-- Notifications Preview -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-md font-bold text-slate-800 dark:text-slate-100">Latest Notifications</h2>
                    </div>
                    <div class="space-y-4">
                        <div class="flex gap-3">
                            <div class="mt-0.5 w-2 h-2 rounded-full bg-blue-500 shrink-0"></div>
                            <div>
                                <p class="text-sm text-slate-700 dark:text-slate-300 leading-snug">System maintenance
                                    scheduled for tonight at
                                    02:00 AM.</p>
                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">1 hour ago</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="mt-0.5 w-2 h-2 rounded-full bg-primary-500 shrink-0"></div>
                            <div>
                                <p class="text-sm text-slate-700 dark:text-slate-300 leading-snug">New feature "User
                                    Reports" is now available.
                                </p>
                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">5 hours ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection