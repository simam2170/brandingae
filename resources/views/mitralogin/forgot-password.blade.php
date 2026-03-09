<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Lupa Password | Mitra</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen flex bg-white">

    <!-- LEFT PANEL -->
    <div class="hidden md:flex md:w-6/12 items-center justify-center relative">
        <img src="{{ asset('img/login.png') }}" alt="Reset Password Mitra"
            class="absolute inset-0 w-full h-full object-cover" />
    </div>

    <!-- RIGHT PANEL -->
    <div class="w-full md:w-6/12 flex items-center justify-center px-6">

        <div class="w-full max-w-md">

            <!-- TITLE -->
            <h1 class="text-2xl font-bold mb-8">
                Lupa Password | <span class="font-bold">Mitra</span>
            </h1>

            <form method="POST" action="#" class="space-y-4">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Email</label>
                    <input type="email" placeholder="Masukan Email" class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list">
                </div>

                <!-- Password Baru -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Password Baru</label>
                    <input id="mitra_new_password" type="password" placeholder="Masukan Password Baru" class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list">
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Konfirmasi Password</label>
                    <input id="mitra_confirm_password" type="password" placeholder="Ulangi Password Baru" class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list">
                </div>

                <!-- Button -->
                <button type="submit" class="px-10 py-2 rounded-lg bg-primary text-white font-semibold
                           opacity-40 hover:opacity-60 active:opacity-100
                           transition mx-auto block mt-6">
                    Ubah Password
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

    <!-- TOGGLE PASSWORD (TIDAK DIUBAH) -->
    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>

</html>