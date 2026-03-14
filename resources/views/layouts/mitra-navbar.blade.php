<nav x-data="{ mobileOpen: false, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)"
    class="fixed top-0 z-50 w-full transition-all duration-300 border-b border-transparent"
    :class="scrolled ? 'bg-white dark:bg-slate-800 shadow-sm py-3 border-gray-200 dark:border-slate-700' : 'bg-primary py-4'">

    <div class="flex items-center justify-between px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">

        <!-- Logo / Beranda -->
        <a href="{{ route('mitra.dashboard') }}" class="flex items-center gap-2 group">
            <div class="h-10 w-auto flex items-center gap-2">
                <img src="{{ asset('img/logo.png') }}" alt="BrandingAja"
                    class="h-full w-auto object-contain transition-transform group-hover:scale-105"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <span class="text-2xl font-bold tracking-tight hidden"
                    :class="scrolled ? 'text-gray-900' : 'text-white'">
                    Branding<span class="italic" :class="scrolled ? 'text-secondary' : 'text-white/90'">Aja</span>
                </span>
                <span class="text-xs px-2 py-0.5 rounded-full"
                    :class="scrolled ? 'bg-primary text-white' : 'bg-white text-primary'">MITRA</span>
            </div>
        </a>

        <!-- Desktop Menu -->
        <div class="items-center hidden gap-8 lg:flex">
            <ul class="flex items-center gap-6 font-medium" :class="scrolled ? 'text-gray-500' : 'text-white/90'">
                <li>
                    <a href="{{ route('mitra.dashboard') }}"
                        class="transition-colors hover:text-accent {{ request()->routeIs('mitra.dashboard') ? 'font-bold underline underline-offset-4' : '' }} "
                        :class="[scrolled ? ({{ request()->routeIs('mitra.dashboard') ? '\'text-primary\'' : '\'hover:text-primary\'' }}) : ({{ request()->routeIs('mitra.dashboard') ? '\'text-white\'' : '\'hover:text-white\'' }})]">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('mitra.pesanan', $mitra->id ?? 0) }}"
                        class="transition-colors hover:text-accent {{ request()->routeIs('mitra.pesanan*') ? 'font-bold underline underline-offset-4' : '' }} "
                        :class="[scrolled ? ({{ request()->routeIs('mitra.pesanan*') ? '\'text-primary\'' : '\'hover:text-primary\'' }}) : ({{ request()->routeIs('mitra.pesanan*') ? '\'text-white\'' : '\'hover:text-white\'' }})]">
                        Pesanan Masuk
                    </a>
                </li>
                <li>
                    <a href="{{ route('mitra.layanan') }}"
                        class="transition-colors hover:text-accent {{ request()->routeIs('mitra.layanan') ? 'font-bold underline underline-offset-4' : '' }} "
                        :class="[scrolled ? ({{ request()->routeIs('mitra.layanan') ? '\'text-primary\'' : '\'hover:text-primary\'' }}) : ({{ request()->routeIs('mitra.layanan') ? '\'text-white\'' : '\'hover:text-white\'' }})]">
                        Layanan Saya
                    </a>
                </li>
                <li>
                    <a href="{{ route('mitra.pendapatan') }}"
                        class="transition-colors hover:text-accent {{ request()->routeIs('mitra.pendapatan') ? 'font-bold underline underline-offset-4' : '' }} "
                        :class="[scrolled ? ({{ request()->routeIs('mitra.pendapatan') ? '\'text-primary\'' : '\'hover:text-primary\'' }}) : ({{ request()->routeIs('mitra.pendapatan') ? '\'text-white\'' : '\'hover:text-white\'' }})]">
                        Pendapatan
                    </a>
                </li>
            </ul>

            <!-- Dark Mode Toggle -->
            <button x-data="{ 
                    dark: localStorage.getItem('theme') === 'dark' || 
                        (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)
                }" x-init="
                    $watch('dark', val => { 
                        localStorage.setItem('theme', val ? 'dark' : 'light'); 
                        if(val) document.documentElement.classList.add('dark'); 
                        else document.documentElement.classList.remove('dark'); 
                    })
                " @click="dark = !dark"
                class="p-2 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-primary/20"
                :class="scrolled ? 'text-gray-400 hover:text-gray-600 hover:bg-gray-100' : 'text-white/80 hover:text-white hover:bg-white/10'">
                <svg x-show="!dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z">
                    </path>
                </svg>
                <svg x-show="dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z">
                    </path>
                </svg>
            </button>


            <!-- Separator -->
            <div class="hidden lg:block w-px h-6 transition-colors" :class="scrolled ? 'bg-gray-200' : 'bg-white/30'">
            </div>


            <!-- Mitra Dropdown (Avatar) -->



            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center gap-3 transition-opacity hover:opacity-80">
                    <div class="hidden text-right xl:block">
                        <p class="text-sm font-bold transition-colors"
                            :class="scrolled ? 'text-gray-800' : 'text-white'">Hi,
                            {{ $mitra->profile->nama_mitra ?? 'Username' }}
                        </p>
                    </div>
                    <div
                        class="w-10 h-10 overflow-hidden transition-all border rounded-full bg-white/20 border-white/30 ring-2 ring-transparent hover:ring-secondary">
                        @if(($mitra->profile->foto_profil ?? null))
                            <img src="{{ asset('uploads/profile_photos/' . $mitra->profile->foto_profil) }}" alt="Avatar"
                                class="object-cover w-full h-full">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($mitra->profile->nama_mitra ?? 'User Name') }}&background=random"
                                alt="Avatar" class="object-cover w-full h-full">
                        @endif
                    </div>
                    <svg class="w-4 h-4 transition-transform"
                        :class="[open ? 'rotate-180' : '', scrolled ? 'text-gray-400' : 'text-white/80']" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="open" x-transition.origin.top.right x-cloak @click.outside="open = false"
                    class="absolute right-0 w-48 mt-3 overflow-hidden bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 shadow-xl rounded-xl ring-1 ring-black ring-opacity-5">
                    <div class="py-1">
                        <div class="px-4 py-3 border-b border-gray-50 dark:border-slate-700">
                            <p class="text-sm font-bold leading-none text-gray-900 dark:text-slate-100">
                                {{ $mitra->profile->nama_mitra ?? 'Username' }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">{{ $mitra->email ??
                                'studio@example.com' }}</p>
                        </div>

                        <a href="{{ route('mitra.profil') }}"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-slate-300 transition-colors hover:bg-primary/10 dark:hover:bg-primary/20 hover:text-primary dark:hover:text-primary-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Profil
                        </a>

                        <a href="{{ route('mitra.layanan') }}"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-slate-300 transition-colors hover:bg-primary/10 dark:hover:bg-primary/20 hover:text-primary dark:hover:text-primary-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            Layanan Saya
                        </a>


                        <div class="h-px my-1 bg-gray-50 dark:bg-slate-700"></div>

                        <form method="POST" action="{{ route('mitra.logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-slate-300 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-600 dark:hover:text-red-400 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Logout (Mitra)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hamburger (Mobile) -->
        <button @click="mobileOpen = !mobileOpen"
            class="p-2 text-2xl rounded-md lg:hidden focus:outline-none hover:bg-white/10"
            :class="scrolled ? 'text-gray-700' : 'text-white'">
            ☰
        </button>

    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileOpen" x-transition x-cloak
        class="lg:hidden absolute top-full left-0 w-full bg-white dark:bg-slate-800 border-b border-gray-200 dark:border-slate-700 shadow-lg max-h-[90vh] overflow-y-auto">

        <div class="p-4 space-y-2">

            <a href="{{ route('mitra.profil') }}" @click="mobileOpen=false">
                <div
                    class="flex items-center gap-3 px-4 py-3 mb-4 border border-gray-100 dark:border-slate-700 bg-gray-50 dark:bg-slate-900 rounded-xl">
                    <div
                        class="w-10 h-10 overflow-hidden bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-full">
                        @if(($mitra->profile->foto_profil ?? null))
                            <img src="{{ asset('uploads/profile_photos/' . $mitra->profile->foto_profil) }}"
                                class="object-cover w-full h-full">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($mitra->profile->nama_mitra ?? 'User Name') }}&background=random"
                                class="object-cover w-full h-full">
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800 dark:text-slate-100">Hi,
                            {{ $mitra->profile->nama_mitra ?? 'Username' }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-slate-400">{{ $mitra->email ?? 'studio@example.com' }}
                        </p>
                    </div>
                </div>
            </a>

            @php
                $mobileActive = 'text-primary dark:text-primary-400 font-bold bg-primary/10 dark:bg-primary-900/20';
                $mobileHover = 'text-gray-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary-400 hover:bg-primary/5 dark:hover:bg-primary/10';
            @endphp

            <div class="h-px my-2 bg-gray-100 dark:bg-slate-700"></div>

            <a href="{{ route('mitra.dashboard') }}" @click="mobileOpen=false"
                class="block py-3 px-4 rounded-xl {{ request()->routeIs('mitra.dashboard') ? $mobileActive : $mobileHover }}">
                Dashboard
            </a>

            <a href="{{ route('mitra.pesanan', $mitra->id ?? 0) }}" @click="mobileOpen=false"
                class="block py-3 px-4 rounded-xl {{ request()->routeIs('mitra.pesanan*') ? $mobileActive : $mobileHover }}">
                Pesanan Masuk
            </a>

            <a href="{{ route('mitra.pendapatan') }}" @click="mobileOpen=false"
                class="block py-3 px-4 rounded-xl {{ request()->routeIs('mitra.pendapatan') ? $mobileActive : $mobileHover }}">
                Pendapatan
            </a>

            <a href="{{ route('mitra.layanan') }}" @click="mobileOpen=false"
                class="block py-3 px-4 rounded-xl {{ request()->routeIs('mitra.layanan') ? $mobileActive : $mobileHover }}">
                Layanan Saya
            </a>

            <a href="{{ route('mitra.profil') }}" @click="mobileOpen=false"
                class="block py-3 px-4 rounded-xl {{ request()->routeIs('mitra.profil') ? $mobileActive : $mobileHover }}">
                Profil Mitra
            </a>

            <div class="h-px my-2 bg-gray-100 dark:bg-slate-700"></div>

            <form method="POST" action="{{ route('mitra.logout') }}" class="w-full">
                @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-3 font-medium text-red-600 dark:text-red-400 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>