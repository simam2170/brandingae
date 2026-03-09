<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Reset Password | Mitra</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-lg bg-white p-8 rounded-xl shadow-lg border border-gray-100">

        <h1 class="text-2xl font-bold text-center mb-6">Reset Password Mitra</h1>

        <form action="{{ route('mitra.password.email') }}" method="POST" class="space-y-5">
            @csrf

            @if(session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('status') }}</span>
                </div>
            @endif

            <!-- Email -->
            <div>
                <label class="block mb-1 text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukan Email Mitra" required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                                  focus:outline-none focus:ring-2 focus:ring-list @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Kirim Link -->
            <button type="submit" class="w-full py-3 rounded-lg bg-primary text-white font-semibold opacity-90
                               hover:opacity-100 transition shadow-lg">
                Kirim Link Reset Password
            </button>

            <!-- Kembali ke Login -->
            <p class="text-center text-sm text-gray-600 pt-2">
                Kembali ke
                <a href="{{ route('mitra.login') }}" class="font-bold text-gray-800 hover:underline">
                    Login
                </a>
            </p>
        </form>
    </div>

</body>

</html>