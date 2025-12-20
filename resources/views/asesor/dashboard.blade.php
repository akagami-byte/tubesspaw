<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Asesor - BPJS Kesehatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'bpjs-green': '#22c55e',
                        'bpjs-dark': '#15803d',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-poppins text-gray-800 antialiased">

    <div class="flex h-screen w-full overflow-hidden">
        
        {{-- SIDEBAR --}}
        <aside class="w-64 flex-shrink-0 bg-green-500 flex flex-col transition-all duration-300 z-50 shadow-xl">
             {{-- Header Profil --}}
            <div class="p-6 flex flex-col items-center border-b border-green-400/30">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-3 text-green-600 shadow-md">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                </div>
                <span class="font-semibold text-lg text-white">Asesor</span>
            </div>
    
            {{-- Navigasi --}}
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 bg-green-600/50 shadow-sm border border-green-400/20 rounded-lg text-sm font-medium text-white transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>
    
                <a href="{{ route('program-audit.index') }}" class="flex items-center px-4 py-3 hover:bg-green-600 rounded-lg text-sm font-medium text-white transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Program Audit
                </a>
    
                <a href="{{ route('jadwal-audit.index') }}" class="flex items-center px-4 py-3 hover:bg-green-600 rounded-lg text-sm font-medium text-white transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Jadwal Audit
                </a>
    
                <a href="{{ route('verifikasi.index') }}" class="flex items-center px-4 py-3 hover:bg-green-600 rounded-lg text-sm font-medium text-white transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Verifikasi Self Assessment
                </a>
            </nav>
    
            <div class="p-4 border-t border-green-400/30">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-3 hover:bg-green-600 rounded-lg text-sm font-medium text-white transition text-left">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gray-100">
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-8 py-2 z-10">
                <h1 class="text-xl font-semibold text-gray-800">Dashboard</h1>
                

            </header>

            <div class="flex-1 overflow-y-auto p-8">
                
                {{-- STATS CARDS --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-green-500 flex flex-col justify-center h-28 relative overflow-hidden">
                        <div class="absolute right-0 top-0 h-full w-1 bg-green-500"></div>
                        <span class="text-2xl font-bold text-green-900">{{ $totalAudit }}</span>
                        <span class="text-green-900 font-normal mt-1">Total Audit</span>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-indigo-800 flex flex-col justify-center h-28 relative overflow-hidden">
                        <div class="absolute right-0 top-0 h-full w-1 bg-indigo-800"></div>
                        <span class="text-2xl font-bold text-indigo-900">{{ $lulusCount }}</span>
                        <span class="text-indigo-900 font-normal mt-1">Lulus</span>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-red-500 flex flex-col justify-center h-28 relative overflow-hidden">
                        <div class="absolute right-0 top-0 h-full w-1 bg-red-500"></div>
                        <span class="text-2xl font-bold text-pink-900">{{ $tidakLulusCount }}</span>
                        <span class="text-pink-900 font-normal mt-1">Tidak Lulus</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                    
                    {{-- DONUT CHART --}}
                    <div class="bg-white rounded-xl shadow-sm border border-green-200 p-6 flex flex-col">
                        <h3 class="text-sm font-semibold text-gray-800 mb-6">Distribusi Hasil Audit</h3>
                        <div class="flex justify-center items-center h-48">
                            <canvas id="distributionChart"></canvas>
                        </div>
                    </div>

                    {{-- VERIFICATION TABLE --}}
                    <div class="bg-white rounded-xl shadow-sm border border-green-200 p-6 xl:col-span-2">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-sm font-medium text-gray-800">Hasil Verifikasi Terkini</h3>
                            <a href="{{ route('verifikasi.index') }}" class="text-[10px] text-gray-400 hover:text-green-600">show more</a>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-indigo-400 text-white text-xs">
                                        <th class="py-2 px-3 font-medium rounded-l-md">Unit Kerja</th>
                                        <th class="py-2 px-3 font-medium">Tahun/Periode</th>
                                        <th class="py-2 px-3 font-medium rounded-r-md">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="text-xs text-gray-700">
                                    @forelse($recentVerifications as $audit)
                                        <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50">
                                            <td class="py-3 px-3">{{ $audit->programAudit->unit_kerja ?? '-' }}</td>
                                            <td class="py-3 px-3">{{ $audit->programAudit->tahun ?? '-' }}</td>
                                            <td class="py-3 px-3">
                                                <span class="{{ $audit->status === 'lulus' ? 'text-indigo-700' : ($audit->status === 'tidak_lulus' ? 'text-red-600' : 'text-gray-600') }} font-medium">
                                                    {{ $audit->status_label }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-3 px-3 text-center text-gray-500">Belum ada data verifikasi.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    {{-- LINE CHART --}}
                    <div class="bg-white rounded-xl shadow-sm border border-green-200 p-6 lg:col-span-2">
                        <h3 class="text-sm font-medium text-gray-800 mb-4">Tren audit (Pertanyaan dibuat)</h3>
                        <div class="relative h-64 w-full">
                             <canvas id="trendChart"></canvas>
                        </div>
                    </div>

                    {{-- NOTIFICATIONS --}}
                    <div class="bg-yellow-100 rounded-xl shadow-sm border border-yellow-200/50 p-6 relative">
                        <div class="flex items-center mb-4">
                            <div class="w-8 h-8 rounded-full bg-white/50 flex items-center justify-center mr-3 border border-yellow-300">
                                <svg class="w-4 h-4 text-yellow-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            </div>
                            <h3 class="text-sm font-medium text-gray-900">Notifikasi</h3>
                        </div>
                        <ul class="space-y-3">
                            <li class="flex items-start text-xs font-light text-gray-800">
                                <span class="mr-2">•</span> Audit KC Bandung perlu verifikasi.
                            </li>
                            <li class="flex items-start text-xs font-light text-gray-800">
                                <span class="mr-2">•</span> Reminder: Jadwal Audit baru dibuat.
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </main>
    </div>

    {{-- CHART JS INTEGRATION --}}
    <script>
        // Data passed from Controller
        const distributionData = @json($chartData);
        const trendData = @json($trenChart);

        // Donut Chart - Distribusi Hasil
        const ctxDist = document.getElementById('distributionChart').getContext('2d');
        new Chart(ctxDist, {
            type: 'doughnut',
            data: {
                labels: distributionData.labels,
                datasets: [{
                    data: distributionData.data,
                    backgroundColor: [
                        '#4f46e5', // Lulus (Indigo)
                        '#ef4444', // Tidak Lulus (Red)
                        '#e5e7eb'  // Belum Verifikasi (Gray)
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            usePointStyle: true,
                            font: { size: 10 }
                        }
                    }
                },
                cutout: '70%'
            }
        });

        // Line Chart - Tren Audit
        const ctxTrend = document.getElementById('trendChart').getContext('2d');
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: trendData.labels,
                datasets: [{
                    label: 'Pertanyaan Dibuat',
                    data: trendData.data,
                    borderColor: '#22c55e', // Green
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>
</body>
</html>