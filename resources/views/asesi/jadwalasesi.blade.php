<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Audit - BPJS Kesehatan</title>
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
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-3 text-[#00C853] shadow-sm">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                </div>
                <h3 class="font-bold text-base">Pengguna</h3>
                <a href="#" class="text-[10px] font-medium underline opacity-80 hover:opacity-100">Lihat Profil</a>
            </div>

            <nav class="flex-1 space-y-1 px-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-lg transition">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>

                <a href="{{ route('jadwal-audit.asesi') }}" class="flex items-center gap-3 px-4 py-3 bg-white/20 rounded-lg shadow-inner font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-sm">Jadwal Audit</span>
                </a>

                <a href="{{ route('self-assessment.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-lg transition">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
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

            <div class="flex-1 overflow-y-auto p-8">
                
                <div class="w-full max-w-6xl mx-auto">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Jadwal Audit</h2>
                    
                    <div class="border border-gray-200 rounded-xl shadow-sm bg-white overflow-hidden">
                        
                        <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row gap-4 justify-between items-center">
                            <div class="relative w-full md:w-64">
                                <select class="w-full appearance-none border border-gray-300 rounded-lg px-4 py-2 text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#4338CA] focus:border-transparent bg-white">
                                    <option>Tahun / Periode</option>
                                    <option>2024</option>
                                    <option>2025</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>

                            <div class="relative w-full md:w-80">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </span>
                                <input type="text" placeholder="Search" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#4338CA] focus:border-transparent">
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#DCFCE7] text-gray-800 text-sm font-semibold">
                                        <th class="px-6 py-4 w-20 text-center">No.</th>
                                        <th class="px-6 py-4">Unit Kerja</th>
                                        <th class="px-6 py-4 text-center">Tanggal Pelaksanaan</th>
                                        <th class="px-6 py-4">Ketua Tim Asesor</th>
                                        <th class="px-6 py-4">Tim Asesor</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm text-gray-700">
                                    @forelse ($jadwal as $item)
                                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                                        <td class="px-6 py-4 text-center font-medium">{{ $loop->iteration }}.</td>
                                        <td class="px-6 py-4">{{ $item->programAudit->unit_kerja }}</td>
                                        <td class="px-6 py-4 text-center">{{ \Carbon\Carbon::parse($item->waktu_pelaksanaan)->format('d-m-Y') }}</td>
                                        <td class="px-6 py-4">
                                            {{ $item->asesors->where('pivot.posisi', 'ketua')->first()->nama ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $item->asesors->where('pivot.posisi', 'anggota')->pluck('nama')->join(', ') }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                            Belum ada jadwal audit untuk unit kerja Anda.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>