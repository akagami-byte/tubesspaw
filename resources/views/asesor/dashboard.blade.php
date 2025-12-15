@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-green-500 text-white py-6 px-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-semibold">Dashboard Asesor</h1>
                <p class="text-green-50 text-sm mt-1">Selamat datang, {{ Auth::user()->name }}</p>
            </div>
        </div>
    </div>

    <div class="p-8">
        <!-- Dashboard Title -->
        <div class="mb-8">
            <h2 class="text-2xl font-semibold text-gray-800">Dashboard</h2>
            <div class="w-full h-px bg-gray-300 mt-4"></div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-3 gap-6 mb-8">
            <!-- Total Audit Card -->
            <div class="bg-green-100 border-2 border-green-500 rounded-lg p-6 shadow-md">
                <p class="text-green-900 text-base font-normal">Total Audit</p>
                <p class="text-green-900 text-3xl font-semibold mt-2">
                    {{ \App\Models\JadwalAudit::where('created_by', Auth::id())->count() }}
                </p>
            </div>

            <!-- Conformity Card -->
            <div class="bg-green-100 border-2 border-green-500 rounded-lg p-6 shadow-md">
                <p class="text-green-900 text-base font-normal">Conformity (C)</p>
                <p class="text-green-900 text-3xl font-semibold mt-2">
                    {{ \App\Models\VerifikasiAudit::whereHas('jawabanAssessment.selfAssessment.jadwalAudit', function($q) {
                        $q->where('created_by', Auth::id());
                    })->where('status', 'Lulus')->count() }}
                </p>
            </div>

            <!-- Non Conformity Card -->
            <div class="bg-green-100 border-2 border-green-500 rounded-lg p-6 shadow-md">
                <p class="text-green-900 text-base font-normal">Non Conformity (NC)</p>
                <p class="text-green-900 text-3xl font-semibold mt-2">
                    {{ \App\Models\VerifikasiAudit::whereHas('jawabanAssessment.selfAssessment.jadwalAudit', function($q) {
                        $q->where('created_by', Auth::id());
                    })->where('status', 'Tidak Lulus')->count() }}
                </p>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-3 gap-6">
            <!-- Left: Distribution Chart Section -->
            <div class="col-span-1 bg-white rounded-lg border-2 border-green-200 p-6 shadow-md">
                <h3 class="text-sm font-semibold text-gray-800 mb-4">Distribusi Hasil Audit</h3>
                <div class="flex justify-center items-center">
                    <div class="relative w-32 h-32">
                        <!-- Pie Chart Placeholder -->
                        <svg class="w-full h-full" viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="45" fill="none" stroke="#22c55e" stroke-width="15" stroke-dasharray="78.5 314" stroke-dashoffset="0"/>
                            <circle cx="50" cy="50" r="45" fill="none" stroke="#4f46e5" stroke-width="15" stroke-dasharray="47.1 314" stroke-dashoffset="-78.5"/>
                            <circle cx="50" cy="50" r="45" fill="none" stroke="#14b8a6" stroke-width="15" stroke-dasharray="94.2 314" stroke-dashoffset="-125.6"/>
                            <circle cx="50" cy="50" r="45" fill="none" stroke="#f59e0b" stroke-width="15" stroke-dasharray="94.2 314" stroke-dashoffset="-219.8"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-lg font-bold text-gray-700">50%</span>
                        </div>
                    </div>
                </div>
                <div class="mt-6 space-y-2 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <span class="text-gray-700">Conformity</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-indigo-600 rounded-full"></div>
                        <span class="text-gray-700">Non Conformity</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-teal-500 rounded-full"></div>
                        <span class="text-gray-700">Opportunity for improvement</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-amber-500 rounded-full"></div>
                        <span class="text-gray-700">Pending</span>
                    </div>
                </div>
            </div>

            <!-- Middle: Audit Terkini Section -->
            <div class="col-span-1 bg-white rounded-lg border-2 border-green-200 p-6 shadow-md">
                <h3 class="text-sm font-semibold text-gray-800 mb-4">Audit Terkini</h3>
                <div class="space-y-3">
                    @forelse(\App\Models\JadwalAudit::where('created_by', Auth::id())->latest()->take(4)->get() as $jadwal)
                        <div class="border-b border-indigo-400 pb-2">
                            <p class="text-xs text-gray-700 font-medium">{{ $jadwal->programAudit->nama }}</p>
                            <p class="text-xs text-gray-600">{{ $jadwal->waktu_pelaksanaan->format('d M Y') }}</p>
                            <span class="inline-block text-xs px-2 py-1 mt-1 rounded 
                                @if($jadwal->status === 'draft') bg-yellow-100 text-yellow-800
                                @elseif($jadwal->status === 'aktif') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($jadwal->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Tidak ada jadwal audit</p>
                    @endforelse
                </div>
                <a href="{{ route('jadwal-audit.index') }}" class="text-xs text-gray-400 mt-4 block hover:text-gray-600">
                    show more
                </a>
            </div>

            <!-- Right: Notifikasi Section -->
            <div class="col-span-1 bg-yellow-100 border border-lime-800/50 rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-800 mb-4">Notifikasi</h3>
                <div class="space-y-3">
                    <div class="bg-white rounded p-3">
                        <p class="text-xs text-gray-700">Audit KC Medan sukses</p>
                    </div>
                    <div class="bg-white rounded p-3">
                        <p class="text-xs text-gray-700">Audit KC Bandung tertunda</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section: Trend Chart -->
        <div class="mt-8 bg-white rounded-lg border-2 border-green-200 p-6 shadow-md">
            <h3 class="text-sm font-medium text-gray-800 mb-6">Tren audit dari waktu ke waktu</h3>
            
            <!-- Chart Container -->
            <div class="overflow-x-auto">
                <svg class="w-full h-64" viewBox="0 0 800 200">
                    <!-- Y Axis -->
                    <line x1="50" y1="20" x2="50" y2="180" stroke="#999" stroke-width="1"/>
                    <!-- X Axis -->
                    <line x1="50" y1="180" x2="750" y2="180" stroke="#999" stroke-width="1"/>
                    
                    <!-- Y Axis Labels -->
                    <text x="35" y="185" font-size="10" fill="#999">0</text>
                    <text x="35" y="125" font-size="10" fill="#999">5</text>
                    <text x="35" y="65" font-size="10" fill="#999">10</text>
                    <text x="35" y="25" font-size="10" fill="#999">15</text>
                    
                    <!-- Grid Lines -->
                    <line x1="50" y1="180" x2="750" y2="180" stroke="#ddd" stroke-width="1"/>
                    <line x1="50" y1="120" x2="750" y2="120" stroke="#ddd" stroke-width="1"/>
                    <line x1="50" y1="60" x2="750" y2="60" stroke="#ddd" stroke-width="1"/>
                    
                    <!-- Sample Data Line (Bar Chart) -->
                    <rect x="70" y="100" width="30" height="80" fill="#6366f1" opacity="0.6"/>
                    <rect x="120" y="80" width="30" height="100" fill="#6366f1" opacity="0.6"/>
                    <rect x="170" y="120" width="30" height="60" fill="#6366f1" opacity="0.6"/>
                    <rect x="220" y="90" width="30" height="90" fill="#6366f1" opacity="0.6"/>
                    <rect x="270" y="110" width="30" height="70" fill="#6366f1" opacity="0.6"/>
                    <rect x="320" y="70" width="30" height="110" fill="#6366f1" opacity="0.6"/>
                    <rect x="370" y="140" width="30" height="40" fill="#6366f1" opacity="0.6"/>
                    
                    <!-- X Axis Labels -->
                    <text x="75" y="200" font-size="10" fill="#999" text-anchor="middle">ags</text>
                    <text x="125" y="200" font-size="10" fill="#999" text-anchor="middle">sep</text>
                    <text x="175" y="200" font-size="10" fill="#999" text-anchor="middle">okt</text>
                    <text x="225" y="200" font-size="10" fill="#999" text-anchor="middle">nov</text>
                    <text x="275" y="200" font-size="10" fill="#999" text-anchor="middle">des</text>
                    <text x="325" y="200" font-size="10" fill="#999" text-anchor="middle">jan</text>
                </svg>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 grid grid-cols-4 gap-4">
            <a href="{{ route('program-audit.index') }}" class="bg-green-500 hover:bg-green-600 text-white font-medium py-3 px-4 rounded-lg text-center transition">
                + Buat Program
            </a>
            <a href="{{ route('jadwal-audit.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-3 px-4 rounded-lg text-center transition">
                + Buat Jadwal
            </a>
            <a href="{{ route('verifikasi.index') }}" class="bg-purple-500 hover:bg-purple-600 text-white font-medium py-3 px-4 rounded-lg text-center transition">
                Verifikasi
            </a>
            <a href="{{ route('program-audit.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-4 rounded-lg text-center transition">
                Lihat Semua
            </a>
        </div>
    </div>
</div>
@endsection
