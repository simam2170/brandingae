<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Ubah Password | Mitra</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-lg bg-white p-8 rounded-xl shadow-lg border border-gray-100">

        <h1 class="text-2xl font-bold text-center mb-6">Ubah Password Mitra</h1>

        <form action="{{ route('mitra.password.update') }}" method="POST" class="space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            @if(session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('status') }}</span>
                </div>
            @endif

            <!-- Email -->
            <div>
                <label class="block mb-1 text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ $email ?? old('email') }}" placeholder="Masukan Email Mitra"
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                                  focus:outline-none focus:ring-2 focus:ring-list @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block mb-1 text-sm font-medium">Password Baru</label>
                <input type="password" name="password" placeholder="Password Baru" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                                  focus:outline-none focus:ring-2 focus:ring-list">
                @error('password')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label class="block mb-1 text-sm font-medium">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi Password Baru" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                                  focus:outline-none focus:ring-2 focus:ring-list">
            </div>

            <!-- Tombol Ubah Password -->
            <button type="submit" class="w-full py-3 rounded-lg bg-primary text-white font-semibold opacity-90
                               hover:opacity-100 transition shadow-lg">
                Ubah Password
            </button>
        </form>
    </div>

</body>

</html>