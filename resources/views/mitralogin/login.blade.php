<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | Mitra</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen flex bg-white">

    <!-- LEFT PANEL -->
    <div class="hidden md:flex md:w-6/12 items-center justify-center relative">
        <img src="{{ asset('img/login.png') }}" alt="Login Mitra" class="absolute inset-0 w-full h-full object-cover" />
    </div>

    <!-- RIGHT PANEL -->
    <div class="w-full md:w-6/12 flex items-center justify-center px-6">

        <div class="w-full max-w-md">

            <h1 class="text-2xl font-bold mb-8">
                Masuk sebagai | <span class="font-bold">Mitra</span>
            </h1>

            <form action="{{ route('mitra.authenticate') }}" method="POST" class="space-y-4">
                @csrf

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @if(session('status'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
                        role="alert">
                        <span class="block sm:inline">{{ session('status') }}</span>
                    </div>
                @endif

                <!-- Email / No HP (Mapped to 'email' in backend) -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukan Email" required
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Password</label>
                    <input id="mitra_password" name="password" type="password" placeholder="Masukan Password" required
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list">
                    @error('password')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Forgot -->
                <div class="text-right">
                    <a href="{{ route('mitra.password.request') }}" class="text-sm text-gray-600 hover:underline">
                        Lupa Password?
                    </a>
                </div>

                <!-- Button -->
                <button type="submit" class="px-10 py-2 rounded-lg bg-primary text-white font-semibold
                           opacity-80 hover:opacity-100 active:opacity-100
                           transition mx-auto block mt-4">
                    Login
                </button>

                <!-- Register -->
                <p class="text-center text-sm pt-6">
                    Belum punya akun?
                    <a href="{{ route('mitra.register') }}" class="font-bold hover:underline">
                        Buat di sini!
                    </a>
                </p>

            </form>
        </div>
    </div>

    <!-- LOGIC (TIDAK DIUBAH) -->
    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>

</html>