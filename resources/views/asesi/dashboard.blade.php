@extends('layouts.asesi')

@section('content')
    <div class="h-full flex flex-col relative">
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
                    @if($lastActivity)
                        <div class="font-medium text-green-900 text-lg mb-4">{{ $lastActivity->jadwalAudit->programAudit->nama_program }}</div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center"><span class="text-green-900 text-sm">Periode</span><span class="font-bold text-green-900 text-lg">{{ $lastActivity->jadwalAudit->programAudit->tahun }}</span></div>
                            <div class="flex justify-between items-center"><span class="text-green-900 text-sm">Update Terakhir</span><span class="font-bold text-green-900 text-lg">{{ $lastActivity->updated_at->format('d M Y') }}</span></div>
                        </div>
                    @else
                        <div class="flex items-center justify-center h-full text-gray-400 text-sm italic">
                            Belum ada aktivitas
                        </div>
                    @endif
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
                        $pertanyaanCount = $program->pertanyaanAudits->count();
                        $jawabanCount = $assessment->jawabanAssessments->count();
                        $progress = $pertanyaanCount > 0 ? round(($jawabanCount / $pertanyaanCount) * 100) : 0;
                        
                        $statusColor = match($assessment->status) {
                            'submitted' => 'green',
                            'verified' => 'blue',
                            default => 'amber'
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
    </div>
@endsection