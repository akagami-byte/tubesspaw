@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-indigo-500 text-white py-6 px-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-semibold">Dashboard Admin</h1>
                <p class="text-indigo-50 text-sm mt-1">Selamat datang, {{ Auth::user()->name }}</p>
            </div>
        </div>
    </div>

    <div class="p-8">
        <!-- Dashboard Title -->
        <div class="mb-8">
            <h2 class="text-2xl font-semibold text-gray-800">System Overview</h2>
            <div class="w-full h-px bg-gray-300 mt-4"></div>
        </div>

        <!-- Statistics Grid -->
        <div class="grid grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="bg-white border-l-4 border-blue-500 rounded-lg p-6 shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Users</p>
                        <p class="text-blue-600 text-3xl font-bold mt-2">
                            {{ \App\Models\User::count() }}
                        </p>
                    </div>
                    <svg class="w-12 h-12 text-blue-200" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.5 1.5H3.75A2.25 2.25 0 001.5 3.75v12.5A2.25 2.25 0 003.75 18.5h12.5a2.25 2.25 0 002.25-2.25V9.5M10 8a3 3 0 11-6 0 3 3 0 016 0zM18.5 1.5a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Total Programs -->
            <div class="bg-white border-l-4 border-green-500 rounded-lg p-6 shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Programs</p>
                        <p class="text-green-600 text-3xl font-bold mt-2">
                            {{ \App\Models\ProgramAudit::count() }}
                        </p>
                    </div>
                    <svg class="w-12 h-12 text-green-200" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
            </div>

            <!-- Total Jadwal -->
            <div class="bg-white border-l-4 border-purple-500 rounded-lg p-6 shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Jadwal</p>
                        <p class="text-purple-600 text-3xl font-bold mt-2">
                            {{ \App\Models\JadwalAudit::count() }}
                        </p>
                    </div>
                    <svg class="w-12 h-12 text-purple-200" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>

            <!-- Total Verifikasi -->
            <div class="bg-white border-l-4 border-orange-500 rounded-lg p-6 shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Verifikasi</p>
                        <p class="text-orange-600 text-3xl font-bold mt-2">
                            {{ \App\Models\VerifikasiAudit::count() }}
                        </p>
                    </div>
                    <svg class="w-12 h-12 text-orange-200" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- User Breakdown -->
        <div class="grid grid-cols-2 gap-6 mb-8">
            <!-- Users by Role -->
            <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-md">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">User berdasarkan Role</h3>
                <div class="space-y-3">
                    @php
                        $asesor = \App\Models\User::where('role', 'Asesor')->count();
                        $asesi = \App\Models\User::where('role', 'Asesi')->count();
                        $admin = \App\Models\User::where('role', 'Admin')->count();
                    @endphp
                    
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Asesor</span>
                        <div class="flex items-center gap-3">
                            <div class="w-32 bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $asesor > 0 ? '100%' : '0%' }}"></div>
                            </div>
                            <span class="font-bold text-gray-800 min-w-[30px]">{{ $asesor }}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Asesi</span>
                        <div class="flex items-center gap-3">
                            <div class="w-32 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $asesi > 0 ? '100%' : '0%' }}"></div>
                            </div>
                            <span class="font-bold text-gray-800 min-w-[30px]">{{ $asesi }}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Admin</span>
                        <div class="flex items-center gap-3">
                            <div class="w-32 bg-gray-200 rounded-full h-2">
                                <div class="bg-purple-500 h-2 rounded-full" style="width: {{ $admin > 0 ? '100%' : '0%' }}"></div>
                            </div>
                            <span class="font-bold text-gray-800 min-w-[30px]">{{ $admin }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Program Status -->
            <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-md">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Program berdasarkan Status</h3>
                <div class="space-y-3">
                    @php
                        $draft = \App\Models\ProgramAudit::where('status', 'draft')->count();
                        $aktif = \App\Models\ProgramAudit::where('status', 'aktif')->count();
                        $selesai = \App\Models\ProgramAudit::where('status', 'selesai')->count();
                    @endphp
                    
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Draft</span>
                        <div class="flex items-center gap-3">
                            <div class="w-32 bg-gray-200 rounded-full h-2">
                                <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ ($draft / (\App\Models\ProgramAudit::count() ?: 1)) * 100 }}%"></div>
                            </div>
                            <span class="font-bold text-gray-800 min-w-[30px]">{{ $draft }}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Aktif</span>
                        <div class="flex items-center gap-3">
                            <div class="w-32 bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ ($aktif / (\App\Models\ProgramAudit::count() ?: 1)) * 100 }}%"></div>
                            </div>
                            <span class="font-bold text-gray-800 min-w-[30px]">{{ $aktif }}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Selesai</span>
                        <div class="flex items-center gap-3">
                            <div class="w-32 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full" style="width: {{ ($selesai / (\App\Models\ProgramAudit::count() ?: 1)) * 100 }}%"></div>
                            </div>
                            <span class="font-bold text-gray-800 min-w-[30px]">{{ $selesai }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Programs -->
        <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-md">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Program Terbaru</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-4 py-2 text-left text-gray-600 font-medium">Nama Program</th>
                            <th class="px-4 py-2 text-left text-gray-600 font-medium">Unit Kerja</th>
                            <th class="px-4 py-2 text-left text-gray-600 font-medium">Tahun</th>
                            <th class="px-4 py-2 text-left text-gray-600 font-medium">Status</th>
                            <th class="px-4 py-2 text-left text-gray-600 font-medium">Asesor</th>
                            <th class="px-4 py-2 text-left text-gray-600 font-medium">Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\ProgramAudit::with('createdBy')->latest()->take(10)->get() as $program)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-800 font-medium">{{ $program->nama }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $program->unit_kerja }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $program->tahun }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        @if($program->status === 'draft') bg-yellow-100 text-yellow-800
                                        @elseif($program->status === 'aktif') bg-green-100 text-green-800
                                        @else bg-blue-100 text-blue-800 @endif">
                                        {{ ucfirst($program->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $program->createdBy?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $program->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                    Tidak ada program audit
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
