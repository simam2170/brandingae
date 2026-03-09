@extends('admin.layouts.app')

@section('content')
    <div class="space-y-6">
        <!-- Breadcrumb & Actions -->
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.mitras.index') }}"
                class="flex items-center text-sm text-slate-500 hover:text-slate-700 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Mitra
            </a>
            <div class="flex gap-2">
                @if($mitra->status == 'pending')
                    <form action="{{ route('admin.mitra.approve', $mitra->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-emerald-600 rounded-lg text-sm font-medium text-white hover:bg-emerald-700 transition-colors shadow-sm shadow-emerald-200">
                            Approve Mitra
                        </button>
                    </form>
                    <form action="{{ route('admin.mitra.reject', $mitra->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition-colors shadow-sm">
                            Reject Mitra
                        </button>
                    </form>
                @elseif($mitra->status == 'approved')
                    <form action="{{ route('admin.mitra.reject', $mitra->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition-colors shadow-sm">
                            Block Account
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.mitra.approve', $mitra->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-emerald-600 rounded-lg text-sm font-medium text-white hover:bg-emerald-700 transition-colors shadow-sm shadow-emerald-200">
                            Unblock & Approve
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
                        @if($mitra->profile && $mitra->profile->foto_profil)
                            <img src="{{ asset('uploads/profile_photos/' . $mitra->profile->foto_profil) }}"
                                class="w-32 h-32 rounded-full ring-4 ring-slate-50 object-cover" alt="">
                        @else
                            <div
                                class="w-32 h-32 rounded-full ring-4 ring-slate-50 bg-slate-100 flex items-center justify-center text-slate-400 font-bold text-3xl">
                                {{ strtoupper(substr($mitra->name, 0, 2)) }}
                            </div>
                        @endif
                        <h2 class="mt-4 text-xl font-bold text-slate-800">{{ $mitra->profile->nama_mitra ?? $mitra->name }}
                        </h2>
                        <p class="text-slate-500 text-sm">Mitra Branding</p>
                        <div class="mt-4">
                            @if($mitra->status == 'pending')
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-700">
                                    Pending Approval
                                </span>
                            @elseif($mitra->status == 'approved')
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                                    Active Account
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                    {{ ucfirst($mitra->status) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6 border-t border-slate-100 pt-6 space-y-4">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-500">Email</span>
                            <span class="font-medium text-slate-700">{{ $mitra->email }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-500">Joined</span>
                            <span class="font-medium text-slate-700">{{ $mitra->created_at->format('M d, Y') }}</span>
                        </div>
                        @if($mitra->profile && $mitra->profile->kota)
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-500">Location</span>
                                <span class="font-medium text-slate-700">{{ $mitra->profile->kota }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Bidang Usaha -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h3 class="text-sm font-bold text-slate-800 mb-4">Bidang Usaha (Kategori)</h3>
                    <div class="flex flex-wrap gap-2">
                        @forelse($mitra->bidangUsaha as $bidang)
                            <span
                                class="px-3 py-1 bg-primary-50 text-primary-700 text-xs font-semibold rounded-lg border border-primary-100">
                                {{ $bidang->nama }}
                            </span>
                        @empty
                            <p class="text-xs text-slate-400 italic">No bidang usaha selected.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Bank Details -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h3 class="text-sm font-bold text-slate-800 mb-4">Bank Information</h3>
                    @if($mitra->bank)
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-500">Bank Name</span>
                                <span class="font-medium text-slate-700">{{ $mitra->bank->nama_bank }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-500">Account Name</span>
                                <span class="font-medium text-slate-700">{{ $mitra->bank->nama_pemilik }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-500">Account Number</span>
                                <span class="font-medium text-slate-700">{{ $mitra->bank->nomor_rekening }}</span>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic">No bank details provided.</p>
                    @endif
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Deskripsi -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h3 class="text-sm font-bold text-slate-800 mb-2">Deskripsi Profil</h3>
                    <div class="text-slate-600 text-sm leading-relaxed">
                        {{ $mitra->profile->deskripsi ?? 'No description provided.' }}
                    </div>
                </div>

                <!-- Services / Layanan -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-200">
                        <h3 class="text-sm font-bold text-slate-800">Layanan (Services)</h3>
                    </div>
                    <div class="p-0">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-100">
                                <tr>
                                    <th class="px-6 py-3">Layanan Name</th>
                                    <th class="px-6 py-3">Price</th>
                                    <th class="px-6 py-3">Category</th>
                                    <th class="px-6 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($mitra->layanan as $service)
                                    <tr>
                                        <td class="px-6 py-3 font-medium">{{ $service->nama_layanan }}</td>
                                        <td class="px-6 py-3">Rp {{ number_format($service->harga, 0, ',', '.') }}</td>
                                        <td class="px-6 py-3 text-slate-500">{{ $service->kategori }}</td>
                                        <td class="px-6 py-3">
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $service->status == 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-50 text-slate-700' }}">
                                                {{ ucfirst($service->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-slate-400 italic">
                                            No services found for this mitra.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Private Notes (Placeholder for now but visual is good) -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h3 class="text-sm font-bold text-slate-800 mb-4">Admin Private Notes</h3>
                    <form action="#" method="POST">
                        <textarea
                            class="w-full text-sm border-slate-200 rounded-lg focus:ring-primary-500 focus:border-primary-500"
                            rows="4" placeholder="Add private notes about this mitra..."></textarea>
                        <button type="button"
                            class="mt-2 w-full px-4 py-2 bg-slate-50 text-slate-600 rounded-lg text-xs font-medium hover:bg-slate-100 transition-colors">
                            Save Note (Manual)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection