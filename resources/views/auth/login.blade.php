<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-[#1b1b18] flex items-center justify-center relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <div class="w-[580px] h-24 bg-indigo-700/70 rounded-[50px] rotate-[-47deg] absolute -left-12 top-20"></div>
        <div class="w-[580px] h-24 bg-green-500/70 rounded-[50px] rotate-[-47deg] absolute -left-6 top-56"></div>
        <div class="w-[580px] h-24 bg-indigo-700/40 rounded-[50px] rotate-[132deg] absolute right-6 bottom-12"></div>
        <div class="w-[580px] h-24 bg-green-500/40 rounded-[50px] rotate-[132deg] absolute right-12 bottom-40"></div>
    </div>

    <div class="w-full max-w-md relative z-10">
        <div class="bg-white shadow-[0_4px_24px_rgba(0,0,0,0.15)] rounded-[20px] px-10 py-8">
            <div class="flex flex-col items-center mb-6">
                <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 text-xl font-semibold">
                    Logo
                </div>
                <h1 class="mt-4 text-2xl font-semibold text-indigo-950">Masuk</h1>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <ul class="list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="npp" class="block text-sm font-medium mb-1 text-indigo-950">Nomor NPP</label>
                    <input type="text" id="npp" name="npp" value="{{ old('npp') }}" required autofocus
                        class="w-full h-12 px-4 border border-zinc-400 rounded-[5px] focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1 text-indigo-950">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full h-12 px-4 border border-zinc-400 rounded-[5px] focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-indigo-950/80">
                        <input type="checkbox" id="remember" name="remember"
                            class="rounded border-zinc-400 text-indigo-700 focus:ring-indigo-600">
                        Ingat saya
                    </label>
                    <a href="#" class="text-indigo-900/60 font-medium hover:text-indigo-800">Lupa Kata Sandi?</a>
                </div>

                <button type="submit"
                    class="w-full h-11 bg-indigo-900/80 text-white rounded-[6px] font-semibold hover:bg-indigo-900 transition-colors">
                    Selanjutnya
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-indigo-700 font-semibold hover:underline">
                        Daftar di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
