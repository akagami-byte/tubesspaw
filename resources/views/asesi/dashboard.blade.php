@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-blue-500 text-white py-6 px-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-semibold">Dashboard Asesi</h1>
                <p class="text-blue-50 text-sm mt-1">Selamat datang, {{ Auth::user()->name }}</p>
            </div>
        </div>
    </div>

    <div class="p-8">
        <!-- Dashboard Title -->
        <div class="mb-8">
            <h2 class="text-2xl font-semibold text-gray-800">Audit Saya</h2>
            <div class="w-full h-px bg-gray-300 mt-4"></div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-2 gap-6 mb-8">
            <!-- Audit Menunggu Card -->
            <div class="bg-yellow-100 border-2 border-yellow-500 rounded-lg p-6 shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-900 text-base font-normal">Audit Menunggu Diisi</p>
                        <p class="text-yellow-900 text-3xl font-semibold mt-2">
                            {{ \App\Models\SelfAssessment::where('asesi_id', Auth::id())->where('status', 'draft')->count() }}
                        </p>
                    </div>
                    <svg class="w-12 h-12 text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00-.293.707l-.707.707a1 1 0 101.414 1.414L9 9.414V6z"/>
                    </svg>
                </div>
            </div>

            <!-- Audit Selesai Card -->
            <div class="bg-green-100 border-2 border-green-500 rounded-lg p-6 shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-900 text-base font-normal">Audit Selesai</p>
                        <p class="text-green-900 text-3xl font-semibold mt-2">
                            {{ \App\Models\SelfAssessment::where('asesi_id', Auth::id())->where('status', 'verified')->count() }}
                        </p>
                    </div>
                    <svg class="w-12 h-12 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Audit List -->
        <div class="bg-white rounded-lg border-2 border-gray-200 p-6 shadow-md">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Daftar Audit</h3>
            
            <div class="space-y-4">
                @forelse(\App\Models\SelfAssessment::where('asesi_id', Auth::id())
                    ->with(['jadwalAudit.programAudit', 'jawabanAssessments'])
                    ->orderByDesc('id')
                    ->get() as $assessment)
                    
                    @php
                        $total = $assessment->jadwalAudit->programAudit->pertanyaanAudits->count();
                        $answered = $assessment->jawabanAssessments->count();
                        $percent = $total > 0 ? round(($answered / $total) * 100) : 0;
                    @endphp
                    
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <h4 class="font-semibold text-gray-800">
                                    {{ $assessment->jadwalAudit->programAudit->nama }}
                                </h4>
                                <p class="text-sm text-gray-600 mt-1">
                                    Unit: <span class="font-medium">{{ $assessment->jadwalAudit->programAudit->unit_kerja }}</span>
                                </p>
                                <p class="text-sm text-gray-600">
                                    Jadwal: <span class="font-medium">{{ $assessment->jadwalAudit->mulai->format('d M Y') }} - {{ $assessment->jadwalAudit->selesai->format('d M Y') }}</span>
                                </p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                @if($assessment->status === 'draft') bg-yellow-100 text-yellow-800
                                @elseif($assessment->status === 'submitted') bg-blue-100 text-blue-800
                                @else bg-green-100 text-green-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $assessment->status)) }}
                            </span>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-4">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span>Progress Pengisian</span>
                                <span class="font-medium">{{ $answered }}/{{ $total }} jawaban ({{ $percent }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full transition-all" 
                                     style="width: {{ $percent }}%"></div>
                            </div>
                        </div>

                        <!-- Description -->
                        @if($assessment->jadwalAudit->programAudit->deskripsi)
                            <p class="text-sm text-gray-600 mb-4">
                                {{ Str::limit($assessment->jadwalAudit->programAudit->deskripsi, 100) }}
                            </p>
                        @endif

                        <!-- Action Button -->
                        <div class="flex gap-2">
                            @if($assessment->status !== 'verified')
                                <a href="{{ route('self-assessment.show', $assessment) }}" 
                                   class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded text-sm transition">
                                    {{ $assessment->status === 'draft' ? 'Mulai Isi' : 'Lanjutkan' }}
                                </a>
                            @else
                                <span class="text-green-600 font-medium py-2 px-4">✓ Selesai dan Terverifikasi</span>
                            @endif
                            
                            @if($assessment->status === 'draft' || $assessment->status === 'submitted')
                                <form action="{{ route('self-assessment.destroy', $assessment) }}" method="POST" class="inline" 
                                      onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded text-sm transition">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    
                @empty
                    <div class="text-center py-12 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-lg">Tidak ada audit yang ditugaskan</p>
                        <p class="text-sm mt-1">Tunggu asesor untuk menugaskan audit kepada Anda</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Information Section -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h4 class="font-semibold text-blue-900 mb-3">Panduan Penggunaan</h4>
            <ul class="space-y-2 text-sm text-blue-900">
                <li class="flex items-start gap-2">
                    <span class="font-bold">1.</span>
                    <span>Tunggu asesor menugaskan audit kepada Anda melalui jadwal audit</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="font-bold">2.</span>
                    <span>Klik "Mulai Isi" untuk membuka form self assessment</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="font-bold">3.</span>
                    <span>Isi semua pertanyaan dengan data realisasi (data aktual) Anda</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="font-bold">4.</span>
                    <span>Klik "Submit" setelah semua pertanyaan terisi</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="font-bold">5.</span>
                    <span>Tunggu asesor melakukan verifikasi terhadap jawaban Anda</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
