<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | Admin</title>

    @vite('resources/css/app.css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="min-h-screen flex bg-white">

    <!-- LEFT PANEL -->
    <div
        class="hidden md:flex md:w-6/12 items-center justify-center bg-gradient-to-br from-[#EAF3FF] to-[#DCEBFF] relative">
        <img src="{{ asset('img/login.png') }}" alt="Login Admin" class="absolute inset-0 w-full h-full object-cover" />
    </div>

    <!-- RIGHT PANEL -->
    <div class="w-full md:w-6/12 flex items-center justify-center px-6">

        <div class="w-full max-w-md">

            <h1 class="text-2xl font-bold mb-8">
                Masuk sebagai | <span class="font-bold">Admin</span>
            </h1>

            <form action="{{ route('admin.authenticate') }}" method="POST" class="space-y-5">
                @csrf

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Email -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukan Email Admin"
                        required autofocus
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block mb-1 text-sm font-medium">Password</label>
                    <input id="password" type="password" name="password" placeholder="Masukan Password" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-list">
                    @error('password')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="text-right">
                    <a href="#" class="text-sm text-gray-600 hover:underline">
                        Lupa Password
                    </a>
                </div>

                <button type="submit" class="px-10 py-2 rounded-lg bg-primary text-white font-semibold
                           opacity-80 hover:opacity-100 transition mx-auto block">
                    Login Admin
                </button>

            </form>
        </div>
    </div>
</body>

</html>