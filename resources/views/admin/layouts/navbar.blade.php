<!-- resources/views/admin/layouts/navbar.blade.php -->
<header
    class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 h-16 flex items-center justify-between px-4 lg:px-8 shadow-sm transition-all duration-300">
    <!-- Sidebar Toggle (Mobile) -->
    <button @click="sidebarOpen = true"
        class="lg:hidden text-slate-500 hover:text-slate-700 p-2 rounded-md hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-primary-500">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>

    <!-- Page Title / Breadcrumb (Optional, shown if Sidebar is hidden or on Mobile) -->
    <div class="lg:hidden font-semibold text-slate-700 ml-2">
        Dashboard
    </div>

    <!-- Search -->
    <div class="flex-1 max-w-lg hidden lg:block ml-4">
        <div class="relative group">
            <input type="text" placeholder="Search data..."
                class="w-full pl-10 pr-4 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 focus:bg-white dark:focus:bg-slate-950 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm transition-all text-slate-800 dark:text-slate-100">
            <div class="absolute left-3 top-2.5 text-slate-400 group-focus-within:text-primary-500 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Right Actions -->
    <div class="flex items-center gap-2 sm:gap-4 ml-auto">

        <!-- Dark Mode Toggle -->
        <button x-data="{ 
                dark: localStorage.getItem('theme') === 'dark' || 
                      (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)
            }" x-init="
                if (dark) document.documentElement.classList.add('dark');
                else document.documentElement.classList.remove('dark');
                $watch('dark', val => { 
                    localStorage.setItem('theme', val ? 'dark' : 'light'); 
                    if(val) document.documentElement.classList.add('dark'); 
                    else document.documentElement.classList.remove('dark'); 
                })
            " @click="dark = !dark"
            class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 dark:hover:bg-slate-700/50 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500">
            <svg x-show="!dark" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
            </svg>
            <svg x-show="dark" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                style="display: none;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z">
                </path>
            </svg>
        </button>

        <!-- Notifications -->
        <div x-data="{ 
                showNotifications: false,
                showAllModal: false,
                readNotifications: JSON.parse(localStorage.getItem('admin_read_notifs') || '[]'),
                markAsRead(id) {
                    if (!this.readNotifications.includes(id)) {
                        this.readNotifications.push(id);
                        localStorage.setItem('admin_read_notifs', JSON.stringify(this.readNotifications));
                    }
                },
                markAllRead() {
                    let allIds = [];
                    @foreach($msg_newOrders as $o) allIds.push('order-{{$o->id}}'); @endforeach
                    @foreach($msg_pendingWithdrawals as $w) allIds.push('wd-{{$w->id}}'); @endforeach
                    @foreach($msg_pendingMitras as $m) allIds.push('mitra-{{$m->id}}'); @endforeach
                    this.readNotifications = allIds;
                    localStorage.setItem('admin_read_notifs', JSON.stringify(this.readNotifications));
                },
                get unreadCount() {
                    let total = {{ $adminNotificationCount }};
                    // Instead of full sync logic, we'll just show the badge if total > 0.
                    // Advanced: subtract read items that are still in the lists from total.
                    let inListsCount = 0;
                    @foreach($msg_newOrders as $o) if(this.readNotifications.includes('order-{{$o->id}}')) inListsCount++; @endforeach
                    @foreach($msg_pendingWithdrawals as $w) if(this.readNotifications.includes('wd-{{$w->id}}')) inListsCount++; @endforeach
                    @foreach($msg_pendingMitras as $m) if(this.readNotifications.includes('mitra-{{$m->id}}')) inListsCount++; @endforeach
                    return Math.max(0, total - inListsCount);
                }
            }" class="relative">
            <button @click="showNotifications = !showNotifications" @click.away="showNotifications = false"
                class="relative p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500">
                <template x-if="unreadCount > 0">
                    <span x-text="unreadCount"
                        class="absolute top-2 right-2 w-4 h-4 rounded-full bg-red-500 ring-2 ring-white text-[10px] text-white flex items-center justify-center font-bold">
                    </span>
                </template>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                    </path>
                </svg>
            </button>

            <!-- Notifications Dropdown -->
            <div x-show="showNotifications" x-transition.origin.top.right
                class="absolute right-0 mt-2 w-80 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-100 dark:border-slate-700 py-2 z-50 overflow-hidden"
                style="display: none;">
                <div class="px-4 py-2 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
                    <span class="font-semibold text-slate-700 dark:text-slate-200 text-sm">Notifications</span>
                    <button @click="markAllRead()" type="button" class="text-xs text-primary-600 dark:text-primary-400 cursor-pointer hover:underline focus:outline-none">Mark all
                        read</button>
                </div>
                <div class="max-h-80 overflow-y-auto">
                    {{-- New Orders --}}
                    @foreach($msg_newOrders as $order)
                        <a href="{{ route('admin.orders.index', ['search' => $order->order_number]) }}" @click="markAsRead('order-{{ $order->id }}')"
                            :class="readNotifications.includes('order-{{ $order->id }}') ? 'bg-transparent text-slate-600' : 'bg-primary-50/50 dark:bg-primary-900/10 text-slate-800'"
                            class="block px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors border-b border-slate-50 dark:border-slate-700 last:border-0 relative">
                            <div class="flex gap-3">
                                <div
                                    class="bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 rounded-full w-8 h-8 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p :class="readNotifications.includes('order-{{ $order->id }}') ? 'font-medium' : 'font-bold'" class="text-sm dark:text-slate-200">Pesanan Baru
                                        #{{ $order->order_number }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Dari:
                                        {{ $order->user->name ?? 'User' }} - {{ $order->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach

                    {{-- Pending Withdrawals --}}
                    @foreach($msg_pendingWithdrawals as $withdrawal)
                        <a href="{{ route('admin.transactions.index', ['tab' => 'withdrawals']) }}" @click="markAsRead('wd-{{ $withdrawal->id }}')"
                            :class="readNotifications.includes('wd-{{ $withdrawal->id }}') ? 'bg-transparent text-slate-600' : 'bg-primary-50/50 dark:bg-primary-900/10 text-slate-800'"
                            class="block px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors border-b border-slate-50 dark:border-slate-700 last:border-0 relative">
                            <div class="flex gap-3">
                                <div
                                    class="bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400 rounded-full w-8 h-8 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p :class="readNotifications.includes('wd-{{ $withdrawal->id }}') ? 'font-medium' : 'font-bold'" class="text-sm dark:text-slate-200">Request WD: Rp
                                        {{ number_format($withdrawal->amount, 0, ',', '.') }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Mitra:
                                        {{ $withdrawal->mitra->name ?? 'Mitra' }} -
                                        {{ $withdrawal->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach

                    {{-- Pending Mitras --}}
                    @foreach($msg_pendingMitras as $mitra)
                        <a href="{{ route('admin.mitras.index') }}" @click="markAsRead('mitra-{{ $mitra->id }}')"
                            :class="readNotifications.includes('mitra-{{ $mitra->id }}') ? 'bg-transparent text-slate-600' : 'bg-primary-50/50 dark:bg-primary-900/10 text-slate-800'"
                            class="block px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors border-b border-slate-50 dark:border-slate-700 last:border-0 relative">
                            <div class="flex gap-3">
                                <div
                                    class="bg-yellow-50 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400 rounded-full w-8 h-8 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p :class="readNotifications.includes('mitra-{{ $mitra->id }}') ? 'font-medium' : 'font-bold'" class="text-sm dark:text-slate-200">Request Mitra Baru</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $mitra->name }}
                                        mendaftar - {{ $mitra->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach

                    @if($adminNotificationCount == 0)
                        <div class="px-4 py-8 text-center">
                            <p class="text-sm text-slate-500 dark:text-slate-400">Tidak ada notifikasi baru</p>
                        </div>
                    @endif
                </div>
                <button type="button" @click="showAllModal = true; showNotifications = false"
                    class="block w-full py-2 text-center text-xs font-medium text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-900 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors focus:outline-none">View
                    all notifications</button>
            </div>

            <!-- Floating View All Notifications Modal -->
            <div x-show="showAllModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto overflow-x-hidden bg-slate-900/50 backdrop-blur-sm p-4 sm:p-0">
                <div x-show="showAllModal" @click.away="showAllModal = false"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative w-full max-w-2xl bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-700 overflow-hidden flex flex-col max-h-[85vh]">
                    
                    <!-- Modal Header -->
                    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/50 shrink-0">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Semua Notifikasi</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Daftar semua aktivitas yang membutuhkan perhatian Anda</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <button @click="markAllRead()" type="button" class="text-sm font-medium text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 transition-colors">
                                Tandai Semua Dibaca
                            </button>
                            <button @click="showAllModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Body (Scrollable) -->
                    <div class="overflow-y-auto flex-1 p-2 sm:p-4 space-y-2">
                        @if($adminNotificationCount == 0)
                            <div class="flex flex-col items-center justify-center py-12 text-center">
                                <div class="w-16 h-16 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mb-4 text-slate-400 dark:text-slate-500">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                </div>
                                <h4 class="text-base font-medium text-slate-800 dark:text-slate-200">Belum ada notifikasi baru</h4>
                                <p class="text-sm text-slate-500 dark:text-slate-400 max-w-sm mt-1">Anda sudah melihat semua aktivitas terbaru. Silakan cek kembali nanti.</p>
                            </div>
                        @else

                            {{-- Orders --}}
                            @foreach($msg_newOrders as $order)
                                <a href="{{ route('admin.orders.index', ['search' => $order->order_number]) }}" @click="markAsRead('order-{{ $order->id }}')"
                                    :class="readNotifications.includes('order-{{ $order->id }}') ? 'bg-white dark:bg-slate-800 border-slate-100 dark:border-slate-700' : 'bg-primary-50/40 dark:bg-primary-900/10 border-primary-100 dark:border-primary-800/30'"
                                    class="flex items-start gap-4 p-4 rounded-xl border transition-all hover:shadow-md group relative">
                                    <div class="bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 rounded-full w-10 h-10 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p :class="readNotifications.includes('order-{{ $order->id }}') ? 'font-medium' : 'font-bold'" class="text-slate-800 dark:text-slate-100 truncate">
                                            Pesanan Baru: #{{ $order->order_number }}
                                        </p>
                                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 line-clamp-2">
                                            Pelanggan <strong>{{ $order->user->name ?? 'User' }}</strong> telah membuat pesanan baru dan menunggu konfirmasi.
                                        </p>
                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-2 flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            {{ $order->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    <div x-show="!readNotifications.includes('order-{{ $order->id }}')" class="w-2.5 h-2.5 rounded-full bg-primary-500 absolute top-4 right-4 animate-pulse"></div>
                                </a>
                            @endforeach

                            {{-- Withdrawals --}}
                            @foreach($msg_pendingWithdrawals as $withdrawal)
                                <a href="{{ route('admin.transactions.index', ['tab' => 'withdrawals']) }}" @click="markAsRead('wd-{{ $withdrawal->id }}')"
                                    :class="readNotifications.includes('wd-{{ $withdrawal->id }}') ? 'bg-white dark:bg-slate-800 border-slate-100 dark:border-slate-700' : 'bg-orange-50/40 dark:bg-orange-900/10 border-orange-100 dark:border-orange-800/30'"
                                    class="flex items-start gap-4 p-4 rounded-xl border transition-all hover:shadow-md group relative">
                                    <div class="bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 rounded-full w-10 h-10 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p :class="readNotifications.includes('wd-{{ $withdrawal->id }}') ? 'font-medium' : 'font-bold text-orange-800 dark:text-orange-200'" class="text-slate-800 dark:text-slate-100 truncate">
                                            Request Penarikan (WD)
                                        </p>
                                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 line-clamp-2">
                                            Mitra <strong>{{ $withdrawal->mitra->name ?? 'Mitra' }}</strong> mengajukan penarikan dana sebesar <strong>Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</strong>.
                                        </p>
                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-2 flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            {{ $withdrawal->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    <div x-show="!readNotifications.includes('wd-{{ $withdrawal->id }}')" class="w-2.5 h-2.5 rounded-full bg-orange-500 absolute top-4 right-4 animate-pulse"></div>
                                </a>
                            @endforeach

                            {{-- Mitras --}}
                            @foreach($msg_pendingMitras as $mitra)
                                <a href="{{ route('admin.mitras.index') }}" @click="markAsRead('mitra-{{ $mitra->id }}')"
                                    :class="readNotifications.includes('mitra-{{ $mitra->id }}') ? 'bg-white dark:bg-slate-800 border-slate-100 dark:border-slate-700' : 'bg-yellow-50/40 dark:bg-yellow-900/10 border-yellow-100 dark:border-yellow-800/30'"
                                    class="flex items-start gap-4 p-4 rounded-xl border transition-all hover:shadow-md group relative">
                                    <div class="bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400 rounded-full w-10 h-10 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p :class="readNotifications.includes('mitra-{{ $mitra->id }}') ? 'font-medium' : 'font-bold text-yellow-800 dark:text-yellow-200'" class="text-slate-800 dark:text-slate-100 truncate">
                                            Pendaftaran Mitra Baru
                                        </p>
                                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 line-clamp-2">
                                            <strong>{{ $mitra->name }}</strong> mendaftar sebagai mitra baru dan membutuhkan verifikasi Anda.
                                        </p>
                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-2 flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            {{ $mitra->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    <div x-show="!readNotifications.includes('mitra-{{ $mitra->id }}')" class="w-2.5 h-2.5 rounded-full bg-yellow-500 absolute top-4 right-4 animate-pulse"></div>
                                </a>
                            @endforeach

                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Dropdown -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" @click.away="open = false"
                class="flex items-center gap-2 focus:outline-none p-1 pr-3 rounded-full hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors border border-transparent hover:border-slate-200 dark:hover:border-slate-600">
                <img src="https://ui-avatars.com/api/?name=Admin+User&background=02AFAE&color=fff&size=40" alt="Admin"
                    class="w-8 h-8 rounded-full border border-slate-200 dark:border-slate-700 object-cover shadow-sm">
                <div class="hidden md:flex flex-col items-start pr-1">
                    <span class="text-sm font-semibold text-slate-700 dark:text-slate-200 leading-none">Admin
                        User</span>
                    <span
                        class="text-[10px] text-slate-400 dark:text-slate-500 font-medium tracking-wide">ADMINISTRATOR</span>
                </div>
                <svg class="w-4 h-4 text-slate-400 hidden md:block transition-transform duration-200"
                    :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" x-transition.origin.top.right
                class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-lg shadow-lg border border-slate-100 dark:border-slate-700 py-1 z-50 text-slate-700 dark:text-slate-300"
                style="display: none;">
                <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700 md:hidden">
                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">Admin User</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">ADMINISTRATOR</p>
                </div>
                <a href="#"
                    class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Profile
                </a>
                <a href="#"
                    class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Settings
                </a>
                <div class="border-t border-slate-100 dark:border-slate-700 my-1"></div>
                <a href="#"
                    class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/40 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    Logout
                </a>
            </div>
        </div>
    </div>
</header>