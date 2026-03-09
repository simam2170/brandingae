<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | User</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen flex bg-white">

    <!-- LEFT PANEL -->
    <div class="hidden md:flex md:w-6/12 items-center justify-center relative">
        <img src="{{ asset('img/login.png') }}" alt="Login User" class="absolute inset-0 w-full h-full object-cover" />
    </div>

    <!-- RIGHT PANEL -->
    <div class="w-full md:w-6/12 flex items-center justify-center px-6">

        <div class="w-full max-w-md">

            <h1 class="text-2xl font-bold mb-8">
                Masuk sebagai | <span class="font-bold">User</span>
            </h1>

            <form action="{{ route('user.authenticate') }}" method="POST" class="space-y-4">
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

                <!-- Email -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukan Email Anda"
                        required
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" placeholder="Masukan Password" required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                                   focus:outline-none focus:ring-2 focus:ring-list">
                        <button type="button" onclick="togglePassword('password')"
                            class="absolute inset-y-0 right-4 text-gray-400 hover:text-gray-600">
                            <!-- Icon Mata -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lupa Password -->
                <div class="text-right">
                    <a href="{{ route('user.password.request') }}" class="text-sm text-gray-600 hover:underline">
                        Lupa Password?
                    </a>
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="px-10 py-2 rounded-lg bg-primary text-white font-semibold
                           opacity-80 hover:opacity-100 active:opacity-100
                           transition mx-auto block mt-4">
                    Login
                </button>

                <!-- Daftar -->
                <p class="text-center text-sm pt-6">
                    Belum punya akun?
                    <a href="{{ route('user.register') }}" class="font-bold hover:underline">
                        Buat di sini!
                    </a>
                </p>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        }
    </script>
</body>

</html>