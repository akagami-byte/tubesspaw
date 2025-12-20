<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Audit - BPJS Kesehatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 overflow-hidden">

    <div class="flex h-screen w-full">

        <aside class="w-64 bg-[#00C853] flex flex-col shrink-0 relative z-20 shadow-lg text-white">
            
            <div class="flex flex-col items-center mt-10 mb-8">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-3 text-[#00C853] shadow-sm overflow-hidden">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/avatars/' . Auth::user()->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                    @endif
                </div>
                <h3 class="font-bold text-base text-center px-2">{{ Auth::user()->nama }}</h3>
                <a href="{{ route('profile.index') }}" class="text-[10px] font-medium underline opacity-80 hover:opacity-100">Lihat Profil</a>
            </div>

            <nav class="flex-1 space-y-1 px-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-white/20 shadow-inner' : 'hover:bg-white/10' }} rounded-lg transition">
                    <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? '' : 'opacity-80' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>

                <a href="{{ route('jadwal-audit.asesi') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('jadwal-audit.asesi') ? 'bg-white/20 shadow-inner' : 'hover:bg-white/10' }} rounded-lg transition">
                    <svg class="w-5 h-5 {{ request()->routeIs('jadwal-audit.asesi') ? '' : 'opacity-80' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-sm font-medium">Jadwal Audit</span>
                </a>

                <a href="{{ route('self-assessment.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('self-assessment.*') ? 'bg-white/20 shadow-inner' : 'hover:bg-white/10' }} rounded-lg transition">
                    <svg class="w-5 h-5 {{ request()->routeIs('self-assessment.*') ? '' : 'opacity-80' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="text-sm font-medium">Pengisian Self Assesment</span>
                </a>
            </nav>

            <div class="p-4 mt-auto border-t border-white/20">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 hover:bg-white/10 rounded-lg transition text-left">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="text-sm font-medium">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-white">
            
            <header class="h-16 bg-[#4338CA] flex items-center px-6 shadow-md shrink-0">
                <div class="flex items-center gap-3">
                    <div class="p-1 border border-white/30 rounded">
                        <div class="w-4 h-4 bg-white rounded-[1px]"></div>
                    </div>
                    <h1 class="text-white text-lg font-semibold tracking-wide">Self Assesment - BPJS Kesehatan</h1>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 bg-white">
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>
