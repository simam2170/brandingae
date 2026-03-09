@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')

    <div class="space-y-8">
        {{-- HEADER SECTION --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Profil Saya</h1>
                <p class="text-gray-500 mt-1">Kelola informasi profil dan pengaturan akun Anda.</p>
            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="w-full">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl font-bold flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl font-bold">
                    <ul class="list-disc ml-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $isReadOnly = request()->routeIs('admin.user.profile') || request()->routeIs('mitra.user.profile');
            @endphp

            <form action="{{ route('user.profile.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT') 
                <!-- Foto Profil Section -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden p-6 md:p-8">
                     <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Foto Profil
                    </h3>
                    
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        @if(($user->profile->foto_profil_user ?? $user->foto_profil ?? null))
                            <div class="relative group">
                                <img src="{{ asset('uploads/profile_photos/' . ($user->profile->foto_profil_user ?? $user->foto_profil)) }}"
                                    class="h-32 w-32 rounded-full object-cover border-4 border-white shadow-lg ring-1 ring-gray-100"
                                    alt="Current Profile Photo">
                            </div>
                        @else
                            <div class="h-32 w-32 rounded-full bg-gray-50 flex items-center justify-center text-gray-300 border-4 border-white shadow-lg ring-1 ring-gray-100">
                                <svg class="h-16 w-16" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                        @endif

                        <div class="flex-1 w-full relative">
                            @if(!$isReadOnly)
                            <label class="block text-sm font-bold text-gray-700 mb-2">Upload Foto Baru</label>
                            <div class="relative">
                                <input type="file" name="foto_profil" id="foto_profil" accept="image/*"
                                    class="block w-full text-sm text-gray-500 
                                    file:mr-4 file:py-3 file:px-6 
                                    file:rounded-xl file:border-0 
                                    file:text-sm file:font-bold 
                                    file:bg-primary file:text-white 
                                    hover:file:bg-primary/90 
                                    cursor-pointer 
                                    border border-gray-200 rounded-xl bg-gray-50 
                                    focus:outline-none focus:ring-2 focus:ring-primary/20 
                                    transition-all
                                    py-3 px-4">
                            </div>
                            <p class="mt-3 text-xs text-gray-400 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Format: JPG, PNG, GIF. Maksimal 2MB.
                            </p>
                            @else
                                <div class="bg-blue-50 text-blue-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                    Mode hanya lihat. Login untuk mengedit foto profil.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- SECTION 1: INFORMASI USER -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50 flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Informasi Pribadi</h2>
                            <p class="text-gray-500 text-xs mt-1">Detail data diri kamu yang terlihat oleh publik.</p>
                        </div>
                        <!-- Read-only Email Badge -->
                         <div class="hidden md:flex items-center gap-2 px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg text-xs font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                            {{ $user->email }}
                        </div>
                    </div>

                    <div class="p-6 md:p-8 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Username -->
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->profile->nama_user ?? $user->name) }}" required {{ $isReadOnly ? 'readonly' : '' }}
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 font-medium focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all placeholder-gray-400 {{ $isReadOnly ? 'bg-gray-50' : '' }}">
                            </div>

                            <!-- No WhatsApp -->
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">No. WhatsApp</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-gray-400 font-bold">+62</span>
                                    </div>
                                    <input type="tel" name="phone" value="{{ old('phone', $user->profile->handphone ?? $user->whatsapp) }}" {{ $isReadOnly ? 'readonly' : '' }}
                                        class="w-full pl-14 pr-4 py-3 rounded-xl border border-gray-200 text-gray-900 font-medium focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all placeholder-gray-400 {{ $isReadOnly ? 'bg-gray-50' : '' }}" placeholder="812-3456-7890">
                                </div>
                            </div>

                            <!-- Bio -->
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-sm font-bold text-gray-700">Bio / Deskripsi Profil</label>
                                <textarea name="bio" rows="4" {{ $isReadOnly ? 'readonly' : '' }}
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 font-medium focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all placeholder-gray-400 {{ $isReadOnly ? 'bg-gray-50' : '' }}"
                                    placeholder="Ceritakan sedikit tentang Anda, pengalaman, atau layanan yang Anda butuhkan...">{{ old('bio', $user->profile->deskripsi_user ?? $user->bio) }}</textarea>
                                <div class="flex justify-between items-center mt-1">
                                    <p class="text-xs text-gray-400">Ceritakan diri Anda agar Mitra lebih mengenal Anda.</p>
                                    <p class="text-xs text-gray-400">Max. 1000 karakter</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- SECTION 2: KATEGORI BIDANG (MULTI-SELECT) -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                     <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
                        <h2 class="text-lg font-bold text-gray-900">Minat & Bidang</h2>
                        <p class="text-gray-500 text-xs mt-1">Pilih kategori yang paling menggambarkan kebutuhan atau profesi Anda.</p>
                    </div>

                    <div class="p-6 md:p-8">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @php
                                $categories = ['UMKM', 'Influencer', 'Konten Kreator', 'Instansi', 'Portal Berita', 'Agency', 'Freelancer', 'Lainnya'];
                                $selectedCategories = $user->profile->bidang ?? $user->bidang ?? [];
                                if (is_string($selectedCategories)) {
                                    $selectedCategories = json_decode($selectedCategories, true) ?? [];
                                }
                            @endphp

                            @foreach($categories as $cat)
                            <label class="relative {{ $isReadOnly ? 'cursor-default' : 'cursor-pointer' }} group">
                                <input type="checkbox" name="categories[]" value="{{ $cat }}" class="peer sr-only"
                                    {{ in_array($cat, $selectedCategories) ? 'checked' : '' }} {{ $isReadOnly ? 'disabled' : '' }}>
                                
                                <div class="h-full px-4 py-3 rounded-xl border-2 border-dashed border-gray-200 bg-white text-gray-500 text-sm font-bold text-center transition-all duration-200
                                            hover:border-primary hover:text-primary hover:bg-primary/5
                                            peer-checked:border-solid peer-checked:border-primary peer-checked:bg-primary peer-checked:text-white
                                            {{ !$isReadOnly ? 'group-hover:translate-y-[-2px]' : '' }} shadow-sm">
                                    {{ $cat }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                @if(!$isReadOnly)
                <!-- SECTION 3: TOMBOL SIMPAN -->
                <div class="flex justify-end pt-2">
                    <button type="submit" class="flex items-center gap-2 px-8 py-3.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/30 hover:bg-teal-600 hover:shadow-xl transition-all transform hover:-translate-y-0.5 active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
                @endif
            </form>
        </div>

        </div>
    </div>

@endsection