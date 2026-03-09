<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Akun | Mitra</title>
    @vite('resources/css/app.css')

    <style>
        /* dropdown item active */
        #bidangDropdown div:hover {
            background-color: #e5f7f6;
        }
    </style>
</head>

<body class="min-h-screen flex bg-white overflow-hidden">

    <!-- LEFT PANEL -->
    <div class="hidden md:flex md:w-6/12 relative">
        <img src="{{ asset('img/login.png') }}" alt="Daftar Mitra"
            class="absolute inset-0 w-full h-full object-cover" />
    </div>

    <!-- RIGHT PANEL -->
    <div class="w-full md:w-6/12 h-screen overflow-y-auto px-6">
        <div class="max-w-md mx-auto flex flex-col py-12">

            <!-- TITLE -->
            <h1 class="text-2xl font-bold mb-8">
                Daftar sebagai | <span class="font-bold">Mitra</span>
            </h1>

            <form action="{{ route('mitra.store') }}" method="POST" id="registerForm" class="space-y-5">
                @csrf
                
                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                         <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- DETAIL PROFIL -->
                <div class="text-center text-sm font-semibold text-gray-700">
                    Detail Profil
                </div>

                <!-- Nama Instansi/Name -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Nama Instansi</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Masukan Nama Instansi"
                        required class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list">
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Jenis Kelamin</label>
                    <select name="gender" class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               bg-white focus:outline-none focus:ring-2 focus:ring-list">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="laki-laki">Laki-laki</option>
                        <option value="perempuan">Perempuan</option>
                    </select>
                </div>

                <!-- Bidang Usaha -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Bidang Usaha (Pilih minimal 1)</label>
                    
                    <div class="grid grid-cols-2 gap-3 mt-2 border p-3 rounded-lg bg-gray-50">
                        @foreach($bidangUsaha as $bidang)
                        <label class="flex items-center space-x-2 cursor-pointer hover:bg-white p-2 rounded transition">
                            <input type="checkbox" name="bidang_usaha[]" value="{{ $bidang->id }}" 
                                {{ (is_array(old('bidang_usaha')) && in_array($bidang->id, old('bidang_usaha'))) ? 'checked' : '' }}
                                class="rounded text-primary focus:ring-primary h-4 w-4">
                            <span class="text-sm text-gray-700 font-medium">{{ $bidang->nama }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- DETAIL LOGIN -->
                <div class="text-center text-sm font-semibold text-gray-700 pt-4">
                    Detail Login
                </div>

                <!-- Email -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Masukan Email" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list">
                </div>

                <!-- No HP -->
                <div>
                    <label class="block mb-1 text-sm font-medium">No HP</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="Masukan Nomor HP" class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list">
                </div>

                <!-- Password -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Password</label>
                    <input id="password" name="password" type="password" placeholder="Masukan Password" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list">
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        placeholder="Konfirmasi Password" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list">
                </div>

                <!-- Button -->
                <button type="submit" class="px-10 py-2 rounded-lg bg-primary text-white font-semibold
                           opacity-80 hover:opacity-100 active:opacity-100
                           transition mx-auto block mt-6">
                    Buat
                </button>

                <p class="text-center text-sm pt-6">
                    Sudah punya akun?
                    <a href="{{ route('mitra.login') }}" class="font-bold hover:underline">
                        Masuk di sini!
                    </a>
                </p>

            </form>
        </div>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>

</html>