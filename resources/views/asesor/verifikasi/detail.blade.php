@extends('layouts.asesor')

@section('content')
<main class="flex-1 overflow-y-auto bg-gray-100 p-4 md:p-4 relative -ml-2">
    <header class="mb-6 flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-800 tracking-wide">Detail Verifikasi</h1>
        <a href="{{ route('verifikasi.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 text-sm font-medium transition">
            Kembali
        </a>
    </header>

    <div class="relative z-10 w-full max-w-6xl bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        
        <div class="px-8 py-6 border-b border-gray-100">
            <h2 class="text-xl font-bold text-gray-800">Hasil Verifikasi: {{ $selfAssessment->asesi->nama }}</h2>
            <p class="text-sm text-gray-500 mt-1">Unit Kerja: {{ $program->unit_kerja }}</p>
            <div class="mt-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $selfAssessment->status == 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    Status: {{ ucfirst($selfAssessment->status) }}
                </span>
            </div>
        </div>

        <div class="px-8 py-6 space-y-8">
            
            @foreach($selfAssessment->jawabanAssessments as $index => $jawaban)
            <div class="bg-gray-50 rounded-xl p-5 border border-gray-100 hover:border-indigo-100 transition duration-200">
                <div class="mb-4 pb-2 border-b border-gray-200">
                    <h3 class="text-sm md:text-base font-medium text-gray-800">
                        {{ $index + 1 }}. {{ $jawaban->pertanyaanAudit->pertanyaan }}
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-start">
                    
                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Target</label>
                        <div class="text-sm font-medium text-gray-900 bg-white p-2 rounded border border-gray-100 shadow-sm">{{ $jawaban->pertanyaanAudit->target }}</div>
                    </div>

                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Realisasi</label>
                        <div class="text-sm font-medium text-gray-900 bg-white p-2 rounded border border-gray-100 shadow-sm">{{ $jawaban->realisasi }}</div>
                    </div>

                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Hasil Verifikasi</label>
                        <div class="bg-white p-2 rounded border border-gray-100 shadow-sm min-h-[40px]">
                            @if($jawaban->verifikasiAudit)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $jawaban->verifikasiAudit->status == 'lulus' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $jawaban->verifikasiAudit->status == 'lulus' ? 'Lulus' : 'Tidak Lulus' }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400 font-style-italic">Belum diverifikasi</span>
                            @endif
                            
                            @if($jawaban->verifikasiAudit && $jawaban->verifikasiAudit->catatan)
                                <div class="mt-2 text-xs text-gray-600 border-t border-gray-100 pt-1">
                                    <strong class="block text-gray-500 text-[10px]">Catatan:</strong> {{ $jawaban->verifikasiAudit->catatan }}
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Dokumen</label>
                         <div class="bg-white p-2 rounded border border-gray-100 shadow-sm min-h-[40px] flex items-center">
                            @if($jawaban->file_path)
                                <a href="{{ asset('storage/' . $jawaban->file_path) }}" target="_blank" class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-medium text-sm transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                    Lihat Dokumen
                                </a>
                            @else
                                <span class="text-xs text-gray-400 italic">Tidak ada dokumen</span>
                            @endif
                         </div>
                    </div>

                </div>
            </div>
            @endforeach

        </div>
    </div>
</main>
@endsection
