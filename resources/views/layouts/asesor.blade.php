<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Asesor | {{ $title ?? '' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside class="fixed top-0 left-0 w-64 h-full bg-green-500 text-white flex flex-col z-50 shadow-xl">
        
        {{-- Header Profil --}}
        <div class="p-6 flex flex-col items-center border-b border-green-400/30">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-3 text-green-600 shadow-md">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
            </div>
            <span class="font-semibold text-lg">Asesor</span>
        </div>

        {{-- Navigasi --}}
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-green-600/50 shadow-sm border border-green-400/20' : 'hover:bg-green-600' }} rounded-lg text-sm font-medium transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>

            <a href="{{ route('program-audit.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('program-audit.*') ? 'bg-green-600/50 shadow-sm border border-green-400/20' : 'hover:bg-green-600' }} rounded-lg text-sm font-medium transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Program Audit
            </a>

            <a href="{{ route('jadwal-audit.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('jadwal-audit.*') ? 'bg-green-600/50 shadow-sm border border-green-400/20' : 'hover:bg-green-600' }} rounded-lg text-sm font-medium transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Jadwal Audit
            </a>

            <a href="{{ route('verifikasi.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('verifikasi.*') ? 'bg-green-600/50 shadow-sm border border-green-400/20' : 'hover:bg-green-600' }} rounded-lg text-sm font-medium transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Verifikasi Self Assessment
            </a>

        </nav>

        <div class="p-4 border-t border-green-400/30">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 hover:bg-green-600 rounded-lg text-sm font-medium transition text-left">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="ml-64 h-full flex flex-col relative w-full">
         <main class="flex-1 overflow-y-auto p-8 bg-gray-100">
            @yield('content')
        </main>
    </div>

</body>
</html>
