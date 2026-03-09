@extends('layouts.baru')

@section('content')

  <style>
    @keyframes revealUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animate-reveal-up {
      animation: revealUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
    }

    .delay-100 {
      animation-delay: 0.1s;
    }

    .delay-200 {
      animation-delay: 0.2s;
    }
  </style>

  <!-- =======================
                         HERO / PENJELASAN PELANGGAN
                        ======================= -->
  <section class="bg-white pt-14 pb-24">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">

      <!-- TEXT & STATS (LEFT COLUMN) -->
      <div>
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">
          Pelanggan <span class="italic text-gray-500">BrandingAja</span>
        </h1>

        <p class="text-gray-600 text-lg leading-relaxed mb-6">
          Pelanggan BrandingAja adalah individu maupun bisnis yang membutuhkan
          layanan branding digital, media, dan publikasi secara profesional
          dalam satu platform terpercaya.
        </p>

        <p class="text-gray-600 leading-relaxed mb-10">
          Kami menghubungkan pelanggan dengan mitra terbaik
          untuk memastikan setiap kebutuhan branding
          ditangani secara optimal dan transparan.
        </p>

        <!-- STATS (ICON BESIDE TITLE REFINEMENT) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">

          <!-- Mitra Card -->
          <div
            class="opacity-0 animate-reveal-up bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group flex flex-col items-start overflow-hidden">
            <div class="flex items-center gap-2.5 mb-4 w-full">
              <div
                class="shrink-0 p-2 rounded-lg bg-emerald-50 text-emerald-600 transition-all duration-300 group-hover:scale-110 group-hover:bg-emerald-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                  </path>
                </svg>
              </div>
              <p class="text-[10px] font-bold tracking-[0.2em] text-gray-400 uppercase">Total Mitra</p>
            </div>
            <div class="flex items-baseline gap-1">
              <p id="stat-mitra" class="text-3xl font-bold text-gray-900 leading-none">
                {{ number_format($mitraCount) }}
              </p>
              <span class="text-emerald-500 font-bold text-lg">+</span>
            </div>
            <p class="text-[9px] text-gray-400 mt-2 font-medium">Mitra Terverifikasi</p>
          </div>

          <!-- Pelanggan Card -->
          <div
            class="opacity-0 animate-reveal-up delay-100 bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group flex flex-col items-start overflow-hidden">
            <div class="flex items-center gap-2.5 mb-4 w-full">
              <div
                class="shrink-0 p-2 rounded-lg bg-blue-50 text-blue-600 transition-all duration-300 group-hover:scale-110 group-hover:bg-blue-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                  </path>
                </svg>
              </div>
              <p class="text-[10px] font-bold tracking-[0.2em] text-gray-400 uppercase">Total Pelanggan</p>
            </div>
            <div class="flex items-baseline gap-1">
              <p id="stat-user" class="text-3xl font-bold text-gray-900 leading-none">
                {{ number_format($userCount) }}
              </p>
            </div>
            <p class="text-[9px] text-gray-400 mt-2 font-medium">Pengguna Aktif</p>
          </div>

          <!-- Trusted Card -->
          <div
            class="opacity-0 animate-reveal-up delay-200 bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group flex flex-col items-start overflow-hidden">
            <div class="flex items-center gap-2.5 mb-4 w-full">
              <div
                class="shrink-0 p-2 rounded-lg bg-orange-50 text-orange-600 transition-all duration-300 group-hover:scale-110 group-hover:bg-orange-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                  </path>
                </svg>
              </div>
              <p class="text-[10px] font-bold tracking-[0.2em] text-gray-400 uppercase">Status Bisnis</p>
            </div>
            <div class="min-w-0 w-full">
              <p class="text-xl font-bold text-gray-900 leading-none mt-1 truncate">Enterprise</p>
            </div>
            <p class="text-[9px] text-gray-400 mt-2 font-medium">Grade Keamanan A+</p>
          </div>

        </div>
      </div>

      <!-- IMAGE (RIGHT COLUMN) -->
      <div class="relative">
        <div
          class="absolute inset-0 bg-gradient-to-tr from-gray-100 to-white rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
        </div>
        <img src="{{ asset('img/pelanggan.png') }}" alt="Pelanggan BrandingAja" class="relative rounded-3xl shadow-lg">
      </div>

    </div>
  </section>

  <!-- =======================
                       BENEFIT PELANGGAN
                      ======================= -->
  <section class="bg-white py-28 border-t border-gray-50">
    <div class="max-w-7xl mx-auto px-6">

      <!-- TITLE -->
      <div class="max-w-3xl mx-auto text-center mb-24">
        <span class="text-xs font-bold tracking-[0.3em] text-primary-500 uppercase mb-4 block">
          Value for Clients
        </span>

        <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight">
          Keuntungan Menjadi
          <span class="italic text-gray-500">Pelanggan</span>
        </h2>

        <div class="w-16 h-1.5 bg-gray-100 mx-auto mt-8 mb-10 rounded-full"></div>

        <p class="text-gray-500 text-lg leading-relaxed">
          Semua kebutuhan branding Anda dikelola secara profesional
          dalam satu ekosistem digital yang terstruktur.
        </p>
      </div>

      <!-- GRID (PREMIUM BENEFIT CARDS) -->
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

        @php
          $benefits = [
            [
              'title' => 'Mitra Terverifikasi', 
              'desc' => 'Seluruh mitra melalui proses seleksi ketat untuk memastikan kualitas dan profesionalisme layanan terbaik untuk Anda.',
              'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
              'color' => 'emerald'
            ],
            [
              'title' => 'Proses Efisien', 
              'desc' => 'Pemesanan dan pengelolaan layanan dilakukan secara praktis melalui satu platform ekosistem digital terintegrasi.',
              'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
              'color' => 'blue'
            ],
            [
              'title' => 'Transparansi Biaya', 
              'desc' => 'Seluruh harga dan detail layanan ditampilkan secara jujur dan transparan tanpa ada biaya tambahan tersembunyi.',
              'icon' => 'M9 8h6m-5 0a3 3 0 110 6H9l3 3m-3-6h6m6 1a9 9 0 11-18 0 9 9 0 0118 0z',
              'color' => 'amber'
            ],
            [
              'title' => 'Monitoring Proyek', 
              'desc' => 'Pantau perkembangan setiap proyek Anda secara langsung (real-time) dengan sistem pelaporan yang terstruktur.',
              'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
              'color' => 'indigo'
            ],
            [
              'title' => 'Keamanan Data', 
              'desc' => 'Keamanan informasi dan transaksi Anda adalah prioritas utama kami dengan dukungan infrastruktur enkripsi modern.',
              'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
              'color' => 'rose'
            ],
            [
              'title' => 'Dukungan Profesional', 
              'desc' => 'Tim support ahli kami selalu siap mendampingi dan memberikan solusi terbaik di setiap langkah perjalanan bisnis Anda.',
              'icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z',
              'color' => 'primary'
            ]
          ];
        @endphp

        @foreach($benefits as $index => $benefit)
          <div
            class="opacity-0 animate-reveal-up bg-white p-8 rounded-[32px] border border-gray-100 shadow-[0_4px_20px_rgb(0,0,0,0.03)] hover:shadow-[0_25px_50px_rgb(0,0,0,0.08)] hover:-translate-y-3 transition-all duration-500 group relative"
            style="animation-delay: {{ 0.1 * ($index + 1) }}s">
            
            {{-- Icon Container --}}
            <div class="w-14 h-14 bg-{{ $benefit['color'] }}-50 rounded-2xl flex items-center justify-center text-{{ $benefit['color'] }}-600 mb-8 transition-transform duration-500 group-hover:scale-110 group-hover:rotate-6">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $benefit['icon'] }}"></path>
              </svg>
            </div>

            <h4 class="text-xl font-bold text-gray-900 mb-4 tracking-tight group-hover:text-{{ $benefit['color'] }}-600 transition-colors">
              {{ $benefit['title'] }}
            </h4>
            
            <p class="text-gray-500 text-sm leading-relaxed">
              {{ $benefit['desc'] }}
            </p>

            {{-- Decorative Dot --}}
            <div class="absolute bottom-6 right-8 w-1 h-1 bg-{{ $benefit['color'] }}-300 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>
        @endforeach

      </div>

    </div>
  </section>

  <!-- =======================
                       VIDEO TUTORIAL
                      ======================= -->
  <section class="bg-white pt-14 pb-24 border-t border-gray-50">
    <div class="max-w-7xl mx-auto px-6">

      <!-- TITLE -->
      <div class="max-w-3xl mx-auto text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3">
          Tutorial Menjadi Pelanggan BrandingAja
        </h2>
        <p class="text-gray-500 text-lg">
          Panduan singkat untuk memulai kerja sama secara profesional.
        </p>
      </div>

      <!-- VIDEO -->
      <div class="relative mx-auto w-full max-w-4xl">
        <div
          class="relative rounded-[40px] overflow-hidden aspect-video bg-white shadow-2xl shadow-gray-200 border border-gray-100 p-4">
          <div class="w-full h-full rounded-[28px] overflow-hidden">
            <iframe class="w-full h-full" src="https://www.youtube.com/embed/-7eXD5Clrns"
              title="Tutorial Pelanggan BrandingAja" frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen>
            </iframe>
          </div>
        </div>
      </div>

    </div>
  </section>
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script>
    let currentMitra = {{ $mitraCount }};
    let currentUser = {{ $userCount }};

    function animateValue(id, start, end, duration) {
      if (start === end) return;
      const obj = document.getElementById(id);
      const range = end - start;
      const minTimer = 50;
      let stepTime = Math.abs(Math.floor(duration / range));
      stepTime = Math.max(stepTime, minTimer);
      const startTime = new Date().getTime();
      const endTime = startTime + duration;
      let timer;

      function run() {
        const now = new Date().getTime();
        const remaining = Math.max((endTime - now) / duration, 0);
        const value = Math.round(end - (remaining * range));
        obj.innerText = value.toLocaleString();
        if (value == end) {
          clearInterval(timer);
        }
      }

      timer = setInterval(run, stepTime);
      run();
    }

    function updateStats() {
      fetch('{{ route("api.stats") }}')
        .then(response => response.json())
        .then(data => {
          if (data.mitraCount !== currentMitra) {
            animateValue('stat-mitra', currentMitra, data.mitraCount, 1000);
            currentMitra = data.mitraCount;
          }
          if (data.userCount !== currentUser) {
            animateValue('stat-user', currentUser, data.userCount, 1000);
            currentUser = data.userCount;
          }
        })
        .catch(error => console.error('Error fetching stats:', error));
    }

    // Polling lebih cepat (5 detik) untuk kesan real-time
    setInterval(updateStats, 5000);
  </script>
@endsection