@extends('admin.layouts.app')

@section('content')
    <div class="space-y-6">
        <!-- Breadcrumb & Actions -->
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.users.index') }}"
                class="flex items-center text-sm text-slate-500 hover:text-slate-700 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Users
            </a>
            <div class="flex gap-2">
                @if($user->status == 'active')
                    <form action="{{ route('admin.users.block', $user->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition-colors shadow-sm">
                            Block User Account
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.users.unblock', $user->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-emerald-600 rounded-lg text-sm font-medium text-white hover:bg-emerald-700 transition-colors shadow-sm shadow-emerald-200">
                            Unblock User Account
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Profile Card -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <div class="flex flex-col items-center text-center">
                        @if($user->profile && $user->profile->foto_profil_user)
                            <img src="{{ asset('uploads/profile_photos/' . $user->profile->foto_profil_user) }}"
                                class="w-32 h-32 rounded-full ring-4 ring-slate-50 object-cover" alt="">
                        @else
                            <div class="w-32 h-32 rounded-full ring-4 ring-slate-50 bg-slate-100 flex items-center justify-center text-slate-400 font-bold text-3xl">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                        <h2 class="mt-4 text-xl font-bold text-slate-800">{{ $user->name }}</h2>
                        <p class="text-slate-500 text-sm">Registered Customer</p>
                        <div class="mt-4">
                            @if($user->status == 'active')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                                    Active Account
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                    {{ ucfirst($user->status) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6 border-t border-slate-100 pt-6 space-y-4">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-500">Email</span>
                            <span class="font-medium text-slate-700">{{ $user->email }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-500">Joined</span>
                            <span class="font-medium text-slate-700">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                        @if($user->profile && $user->profile->no_telp)
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-500">Phone</span>
                                <span class="font-medium text-slate-700">{{ $user->profile->no_telp }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Account Summary -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h3 class="text-sm font-bold text-slate-800 mb-4">Account Summary</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 text-sm">Total Orders</span>
                            <span class="font-bold text-slate-800">{{ $totalOrders }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 text-sm">Total Spent</span>
                            <span class="font-bold text-slate-800">Rp {{ number_format($totalSpent, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 text-sm">Avg. Order Value</span>
                            <span class="font-bold text-slate-800">
                                Rp {{ $totalOrders > 0 ? number_format($totalSpent / $totalOrders, 0, ',', '.') : '0' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order History -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-200">
                        <h3 class="font-bold text-slate-800">Recent Order History</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-100">
                                <tr>
                                    <th class="px-6 py-3">Order ID</th>
                                    <th class="px-6 py-3">Mitra/Layanan</th>
                                    <th class="px-6 py-3">Amount</th>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($orderHistory as $order)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-3 font-medium text-slate-900">#{{ $order->id }}</td>
                                        <td class="px-6 py-3">
                                            <p class="font-medium text-slate-800">{{ $order->layanan->nama_layanan ?? 'N/A' }}</p>
                                            <p class="text-xs text-slate-500">{{ $order->mitra->profile->nama_mitra ?? $order->mitra->name ?? 'N/A' }}</p>
                                        </td>
                                        <td class="px-6 py-3 font-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                        <td class="px-6 py-3 text-slate-500">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-3">
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium 
                                                {{ $order->status == 'selesai' ? 'bg-emerald-50 text-emerald-700' : 'bg-orange-50 text-orange-700' }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-slate-400 italic">
                                            No orders found for this user.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Activity Log (Placeholder like Mitra) -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h3 class="font-bold text-slate-800 mb-4">Recent Account Activity</h3>
                    <ul class="space-y-4">
                        <li class="flex gap-3">
                            <div class="mt-1 w-2 h-2 rounded-full bg-slate-300"></div>
                            <div>
                                <p class="text-sm text-slate-700">Account status updated to {{ $user->status }}</p>
                                <p class="text-xs text-slate-400">by Admin System</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection