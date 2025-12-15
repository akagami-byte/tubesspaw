<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-gray-50 h-screen overflow-hidden">

    <aside class="fixed top-0 left-0 w-64 h-full bg-green-500 text-white flex flex-col z-50 shadow-xl">
        
        <div class="p-6 flex flex-col items-center border-b border-green-400/30">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-3 text-green-600 shadow-md">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
            </div>
            <span class="font-semibold text-lg">Pengguna</span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 bg-green-600/50 rounded-lg text-sm font-medium transition shadow-sm border border-green-400/20">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('jadwal-audit.asesi') }}" class="flex items-center px-4 py-3 hover:bg-green-600 rounded-lg text-sm font-medium transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Jadwal Audit
            </a>
            <a href="{{ route('self-assessment.index') }}" class="flex items-center px-4 py-3 hover:bg-green-600 rounded-lg text-sm font-medium transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Self Assessment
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

    <div class="ml-64 h-full flex flex-col relative">
        
        <header class="h-16 bg-blue-700 flex items-center px-6 shadow-md z-10 shrink-0 sticky top-0">
             <div class="w-8 h-8 bg-green-100 rounded border border-blue-800 flex items-center justify-center mr-3">
                <div class="w-4 h-4 bg-green-500 rounded-sm"></div>
             </div>
             <h1 class="text-white text-lg font-semibold tracking-wide">Audit/Assessment SMKI - BPJS Kesehatan</h1>
        </header>

        <main class="flex-1 overflow-y-auto p-8 bg-white">
            <h2 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Self Assessment</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] p-6 border border-green-100">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-green-900">Progress Overview</h3>
                            <p class="text-xs text-gray-400 mt-1">Ringkasan pengisian anda</p>
                        </div>
                        <div class="w-8 h-8 bg-green-50 rounded-full flex items-center justify-center text-green-600 border border-green-100">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center"><span class="text-green-900 text-sm">Total Selesai</span><span class="font-bold text-green-900 text-lg">{{ $totalSelesai }}</span></div>
                        <div class="flex justify-between items-center"><span class="text-green-900 text-sm">Belum diisi</span><span class="font-bold text-green-900 text-lg">{{ $belumDiisi }}</span></div>
                        <div class="flex justify-between items-center"><span class="text-green-900 text-sm">Belum Dinilai</span><span class="font-bold text-green-900 text-lg">{{ $belumDinilai }}</span></div>
                        <div class="flex justify-between items-center pt-3 border-t border-dashed border-green-200 mt-2">
                            <span class="text-green-900 font-medium">Rata-rata Skor</span>
                            <span class="text-xl font-bold text-green-900">80 %</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] p-6 border border-green-100">
                     <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-semibold text-green-900">Aktivitas Terakhir</h3>
                        <div class="w-8 h-8 bg-green-50 rounded-full flex items-center justify-center text-green-600 border border-green-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex flex-col h-full justify-between pb-8">
                        <div class="font-medium text-green-900 text-lg mb-4">Pengelolaan Aset Informasi</div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center"><span class="text-green-900 text-sm">Periode</span><span class="font-bold text-green-900 text-lg">2025</span></div>
                            <div class="flex justify-between items-center"><span class="text-green-900 text-sm">Tanggal Pengisian</span><span class="font-bold text-green-900 text-lg">25 - 08 - 12</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-[0_4px_20px_-2px_rgba(0,0,0,0.05)] p-8 border border-green-100">
                <div class="flex items-center gap-4 mb-8">
                    <h3 class="text-xl font-semibold text-black">Timeline Self Assessment</h3>
                    <span class="px-4 py-1 bg-green-50 text-green-700 text-sm font-medium rounded-full border border-green-200">2025</span>
                </div>

                <div class="space-y-8 relative pl-2">
                    <div class="absolute left-[29px] top-4 bottom-8 w-1 bg-gray-200 rounded-full z-0"></div>

                    @forelse($selfAssessments as $assessment)
                        @php
                            $program = $assessment->jadwalAudit->programAudit;
                            $pertanyaanCount = $program->pertanyaanAudits->count(); // Note: might need eager loading for performance
                            $jawabanCount = $assessment->jawabanAssessments->count();
                            $progress = $pertanyaanCount > 0 ? round(($jawabanCount / $pertanyaanCount) * 100) : 0;
                            
                            $statusColor = match($assessment->status) {
                                'submitted' => 'green',
                                'verified' => 'blue',
                                default => 'amber'
                            };
                            
                            $statusLabel = match($assessment->status) {
                                'submitted' => 'Menunggu Verifikasi',
                                'verified' => 'Selesai',
                                default => 'Belum Submit'
                            };
                        @endphp
                        
                        <div class="flex items-start gap-6 relative z-10">
                            <div class="w-8 h-8 rounded-full flex-shrink-0 border-4 border-white shadow-md mt-6 bg-{{ $statusColor }}-{{ $assessment->status == 'verified' ? '400' : '500' }}"></div>
                            
                            <div class="flex-1 bg-{{ $assessment->status == 'verified' ? 'green' : 'gray' }}-50 rounded-xl p-6 border border-{{ $assessment->status == 'verified' ? 'green' : 'gray' }}-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 shadow-sm">
                                <div class="flex-1 w-full">
                                    <div class="flex flex-wrap items-center gap-3 mb-3">
                                        <h4 class="font-bold text-gray-700 text-lg">{{ $program->standar ?? 'Audit Program' }} - {{ $program->unit_kerja }}</h4>
                                        <span class="bg-{{ $statusColor }}-500 text-white text-[10px] font-bold px-2 py-1 rounded shadow-sm uppercase tracking-wider">
                                            {{ ucfirst($assessment->status) }}
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 text-xs text-gray-500 mb-4">
                                        <div class="flex items-center gap-2"><span>Jadwal: {{ $assessment->jadwalAudit->waktu_pelaksanaan->format('d M Y') }}</span></div>
                                    </div>
                                    <div class="w-full">
                                         <div class="h-2 w-full bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-{{ $statusColor }}-500" style="width: {{ $progress }}%"></div>
                                         </div>
                                         <div class="flex justify-between text-[10px] text-gray-400 mt-1.5 font-medium">
                                             <span>progress pengisian</span>
                                             <span>{{ $jawabanCount }}/{{ $pertanyaanCount }} Pertanyaan</span>
                                         </div>
                                    </div>
                                </div>
                                <a href="{{ route('self-assessment.show', $assessment->id) }}" class="w-full md:w-auto bg-{{ $statusColor }}-600 hover:bg-{{ $statusColor }}-700 text-white px-6 py-2.5 rounded-lg text-sm font-semibold shadow-md whitespace-nowrap text-center">
                                    {{ $assessment->status == 'submitted' || $assessment->status == 'verified' ? 'Lihat Detail' : 'Isi Sekarang' }}
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="flex items-start gap-6 relative z-10">
                            <div class="w-8 h-8 bg-gray-300 rounded-full flex-shrink-0 border-4 border-white shadow-md mt-6"></div>
                            <div class="flex-1 bg-gray-50 rounded-xl p-6 border border-gray-200 shadow-sm text-center text-gray-500">
                                Belum ada jadwal audit aktif saat ini.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
            
            <div class="h-12"></div>
        </main>
    </div>
</body>
</html>