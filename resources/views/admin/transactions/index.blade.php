@extends('admin.layouts.app')

@section('content')
    <div class="space-y-6" x-data="{ 
        showApproveModal: false, 
        showRejectModal: false,
        selectedWd: null,
        selectedWdAmount: '',
        selectedWdMitra: '',
        selectedWdBank: '',
        selectedWdAccNumber: '',
        selectedWdAccName: '',
        
        openApprove(id, amount, mitra, bank, accNumber, accName) {
            this.selectedWd = id;
            this.selectedWdAmount = amount;
            this.selectedWdMitra = mitra;
            this.selectedWdBank = bank;
            this.selectedWdAccNumber = accNumber;
            this.selectedWdAccName = accName;
            this.showApproveModal = true;
        },
        openReject(id, amount, mitra) {
            this.selectedWd = id;
            this.selectedWdAmount = amount;
            this.selectedWdMitra = mitra;
            this.showRejectModal = true;
        }
    }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Transactions</h1>
                <p class="text-sm text-slate-500 mt-1">Monitor financial activity and withdrawal requests.</p>
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="document.getElementById('exportForm').submit()"
                    class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Download Report
                </button>
            </div>
            
            <!-- Hidden Export Form -->
            <form id="exportForm" action="{{ route('admin.transactions.export') }}" method="GET" class="hidden">
                <input type="hidden" name="tab" value="{{ request('tab', 'all') }}">
                <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                <input type="hidden" name="month" value="{{ request('month') }}">
                <input type="hidden" name="year" value="{{ request('year') }}">
            </form>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium uppercase">Total Volume (Revenue)</p>
                <p class="text-xl font-bold text-slate-800 dark:text-slate-100 mt-1">Rp {{ number_format($stats['total_volume'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-xs text-slate-500 font-medium uppercase">Pending Withdrawals</p>
                <p class="text-xl font-bold text-orange-600 mt-1">{{ $stats['pending_withdrawals'] }} Requests</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-xs text-slate-500 font-medium uppercase">Estimated Net Commission</p>
                <p class="text-xl font-bold text-emerald-600 mt-1">Rp {{ number_format($stats['net_revenue'], 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Filters/Tabs -->
        <div class="flex flex-col gap-4">
            <!-- Filter Form -->
            <div class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                <form action="{{ route('admin.transactions.index') }}" method="GET" class="flex flex-col lg:flex-row items-end gap-4">
                    <input type="hidden" name="tab" value="{{ request('tab', 'all') }}">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 w-full">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Start Date</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full text-sm rounded-lg border-slate-200 focus:border-primary focus:ring-primary/20">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">End Date</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full text-sm rounded-lg border-slate-200 focus:border-primary focus:ring-primary/20">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Month</label>
                            <select name="month" class="w-full text-sm rounded-lg border-slate-200 focus:border-primary focus:ring-primary/20">
                                <option value="">Semua Bulan</option>
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" {{ request('month') == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Year</label>
                            <select name="year" class="w-full text-sm rounded-lg border-slate-200 focus:border-primary focus:ring-primary/20">
                                <option value="">Semua Tahun</option>
                                @foreach(range(date('Y'), date('Y') - 5) as $y)
                                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex gap-2 mt-4 lg:mt-0 whitespace-nowrap">
                        <button type="submit" class="px-5 py-2 bg-slate-900 text-white rounded-lg text-sm font-medium hover:bg-slate-800 transition-colors">
                            Filter Data
                        </button>
                        @if(request()->hasAny(['start_date', 'end_date', 'month', 'year']))
                            <a href="{{ route('admin.transactions.index', ['tab' => request('tab', 'all')]) }}" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-lg text-sm font-medium hover:bg-slate-200 transition-colors">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Tabs -->
            <div class="bg-white dark:bg-slate-800 p-2 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col sm:flex-row gap-2">
                <div class="flex gap-2 w-full sm:w-auto overflow-x-auto">
                    <a href="{{ route('admin.transactions.index', ['tab' => 'all', 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'month' => request('month'), 'year' => request('year')]) }}"
                        class="px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition-colors {{ $tab == 'all' ? 'bg-primary-50 text-primary-700' : 'text-slate-600 hover:bg-slate-50' }}">All
                        Transactions</a>
                    <a href="{{ route('admin.transactions.index', ['tab' => 'withdrawals', 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'month' => request('month'), 'year' => request('year')]) }}"
                        class="px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition-colors {{ $tab == 'withdrawals' ? 'bg-primary-50 text-primary-700' : 'text-slate-600 hover:bg-slate-50' }}">Withdrawals</a>
                    <a href="{{ route('admin.transactions.index', ['tab' => 'deposits', 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'month' => request('month'), 'year' => request('year')]) }}"
                        class="px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition-colors {{ $tab == 'deposits' ? 'bg-primary-50 text-primary-700' : 'text-slate-600 hover:bg-slate-50' }}">Orders & Payments</a>
                </div>
            </div>
        </div>

        <!-- Transactions List -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                    <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 font-medium border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Mitra / User</th>
                            <th class="px-6 py-4">Type</th>
                            <th class="px-6 py-4">Amount</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($transactions as $trx)
                            @if($trx instanceof \App\Models\Withdrawal)
                                <!-- Withdrawal Request -->
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors {{ $trx->status == 'pending' ? 'bg-orange-50/20 dark:bg-orange-950/20' : '' }}">
                                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-slate-100">#WD-{{ $trx->id }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="text-slate-700">{{ $trx->mitra->profile->nama_mitra ?? $trx->mitra->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                            </svg>
                                            Withdrawal
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-slate-800">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-slate-500">{{ $trx->created_at->diffForHumans() }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $statusClasses = [
                                                'pending' => 'bg-orange-100 text-orange-700',
                                                'approved' => 'bg-emerald-100 text-emerald-700',
                                                'rejected' => 'bg-red-100 text-red-700',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$trx->status] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ ucfirst($trx->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        @if($trx->status == 'pending')
                                            <div class="flex justify-end gap-2 text-[10px]">
                                                <button @click="openApprove({{ $trx->id }}, '{{ number_format($trx->amount, 0, ',', '.') }}', '{{ $trx->mitra->profile->nama_mitra ?? $trx->mitra->name }}', '{{ $trx->bank_name }}', '{{ $trx->account_number }}', '{{ $trx->account_name }}')" 
                                                        class="px-2 py-1 font-medium bg-emerald-50 text-emerald-600 rounded hover:bg-emerald-100 transition-colors">Approve</button>
                                                <button @click="openReject({{ $trx->id }}, '{{ number_format($trx->amount, 0, ',', '.') }}', '{{ $trx->mitra->profile->nama_mitra ?? $trx->mitra->name }}')"
                                                        class="px-2 py-1 font-medium bg-red-50 text-red-600 rounded hover:bg-red-100 transition-colors">Reject</button>
                                            </div>
                                        @else
                                            @if($trx->bukti_transfer)
                                                <a href="{{ asset('uploads/transfer_proofs/' . $trx->bukti_transfer) }}" target="_blank" class="text-[10px] text-primary hover:underline">View Receipt</a>
                                            @else
                                                <span class="text-xs text-slate-400 italic">{{ ucfirst($trx->status) }}</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @else
                                <!-- Payment / Deposit (Order) -->
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-slate-100">#TRX-{{ $trx->id }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="text-slate-700">{{ $trx->user->name ?? 'Guest' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                            </svg>
                                            Deposit (Order)
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-medium">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-slate-500">{{ $trx->created_at->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                                            Success
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right text-xs text-slate-400">
                                        -
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-slate-400 italic">
                                    No transaction data available for this criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $transactions->links() }}
            </div>
        </div>

        <!-- APPROVE MODAL -->
        <div x-show="showApproveModal" class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
             style="display: none;">
            <div class="bg-white dark:bg-slate-800 w-full max-w-md rounded-2xl p-6 shadow-2xl">
                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-2">Approve Withdrawal</h3>
                <p class="text-sm text-slate-500 mb-4">Confirm and upload proof of transfer for <span class="font-bold text-slate-700" x-text="selectedWdMitra"></span>.</p>
                
                <div class="p-4 bg-slate-50 rounded-xl mb-6 space-y-2 border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Destination Bank Info:</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white rounded-lg border border-slate-200 flex items-center justify-center font-black text-primary-600 text-[10px]" x-text="selectedWdBank.substring(0,3)">
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800" x-text="selectedWdAccNumber"></p>
                            <p class="text-xs text-slate-500" x-text="selectedWdAccName"></p>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-slate-200">
                        <p class="text-sm font-bold text-slate-700">Amount: Rp <span x-text="selectedWdAmount"></span></p>
                    </div>
                </div>

                <form :action="'{{ url('admin/withdrawals') }}/' + selectedWd + '/approve'" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1 drop-shadow-sm">Transfer Proof (Receipt Image)</label>
                        <input type="file" name="bukti_transfer" required accept="image/*"
                               class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 transition-all cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1 drop-shadow-sm">Note for Mitra (Optional)</label>
                        <textarea name="admin_note" rows="2" placeholder="e.g. Dana telah ditransfer via BCA."
                                  class="w-full p-3 rounded-xl bg-slate-50 border-none focus:ring-2 focus:ring-primary text-sm"></textarea>
                    </div>
                    <div class="flex gap-3 mt-6">
                        <button type="button" @click="showApproveModal = false" class="flex-1 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-xl transition-colors">Cancel</button>
                        <button type="submit" class="flex-1 py-2 bg-emerald-600 text-white text-sm font-bold rounded-xl hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-200">Approve & Send</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- REJECT MODAL -->
        <div x-show="showRejectModal" class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
             style="display: none;">
            <div class="bg-white dark:bg-slate-800 w-full max-w-md rounded-2xl p-6 shadow-2xl text-center">
                <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 dark:text-slate-100 mb-2">Reject Request?</h3>
                <p class="text-sm text-slate-500 mb-6">The balance will be returned to <span class="font-bold text-slate-700" x-text="selectedWdMitra"></span>. Please provide a reason.</p>
                
                <form :action="'{{ url('admin/withdrawals') }}/' + selectedWd + '/reject'" method="POST" class="space-y-4">
                    @csrf
                    <textarea name="admin_note" rows="3" placeholder="Explain why this request is rejected..." required
                              class="w-full p-3 rounded-xl bg-slate-50 border-none focus:ring-2 focus:ring-primary text-sm"></textarea>
                    <div class="flex gap-3">
                        <button type="button" @click="showRejectModal = false" class="flex-1 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-xl transition-colors">Cancel</button>
                        <button type="submit" class="flex-1 py-2 bg-red-600 text-white text-sm font-bold rounded-xl hover:bg-red-700 transition-colors shadow-lg shadow-red-200">Reject Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection