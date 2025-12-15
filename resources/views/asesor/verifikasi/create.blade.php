<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - BPJS Kesehatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar (Simplified from existing) -->
        <aside class="w-64 bg-green-500 text-white flex flex-col shadow-xl z-20 hidden md:flex">
             <div class="p-6 flex flex-col items-center border-b border-green-400">
                <h3 class="font-semibold text-lg">Asesor</h3>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-white hover:bg-green-600 rounded-lg transition">Dashboard</a>
                <a href="{{ route('verifikasi.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium bg-white text-green-700 rounded-lg shadow-sm">Verifikasi Assessment</a>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
            <header class="h-16 bg-indigo-700 flex items-center justify-between px-6 shadow-md z-10 shrink-0">
                <h1 class="text-white text-lg font-semibold tracking-wide">{{ $title }}</h1>
            </header>

            <main class="flex-1 overflow-y-auto bg-gray-100 p-4 md:p-8 relative">
                <div class="relative z-10 max-w-6xl mx-auto bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                    
                    <div class="px-8 py-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Verifikasi Assessment: {{ $selfAssessment->asesi->nama }}</h2>
                            <p class="text-sm text-gray-500 mt-1">Unit Kerja: {{ $program->unit_kerja }}</p>
                        </div>
                    </div>

                    <form action="{{ route('verifikasi.store', $selfAssessment->id) }}" method="POST" class="block">
                        @csrf
                        <div class="px-8 py-6 space-y-8">
                            
                            @foreach($selfAssessment->jawabanAssessments as $index => $jawaban)
                            <div class="bg-gray-50 rounded-xl p-5 border border-gray-100 hover:border-indigo-100 transition duration-200">
                                <div class="mb-4">
                                    <h3 class="text-sm md:text-base font-medium text-gray-800">
                                        {{ $index + 1 }}. {{ $jawaban->pertanyaanAudit->pertanyaan }}
                                    </h3>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                                    <input type="hidden" name="verifikasi[{{ $index }}][jawaban_assessment_id]" value="{{ $jawaban->id }}">
                                    
                                    <div class="lg:col-span-2">
                                        <label class="block text-xs text-gray-500 mb-1">Target</label>
                                        <input type="text" value="{{ $jawaban->pertanyaanAudit->target }}" readonly class="w-full px-3 py-2 text-xs text-gray-600 bg-gray-100 border border-gray-300 rounded shadow-sm">
                                    </div>

                                    <div class="lg:col-span-2">
                                        <label class="block text-xs text-gray-500 mb-1">Realisasi</label>
                                        <input type="text" value="{{ $jawaban->realisasi }}" readonly class="w-full px-3 py-2 text-xs text-gray-600 bg-gray-100 border border-gray-300 rounded shadow-sm">
                                    </div>

                                    <div class="lg:col-span-2">
                                        <label class="block text-xs text-gray-500 mb-1">Persentase</label>
                                        <div class="relative">
                                            <input type="text" value="{{ $jawaban->persentase }}" readonly class="w-full px-3 py-2 text-xs text-gray-600 bg-gray-100 border border-gray-300 rounded shadow-sm">
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <span class="text-gray-400 text-xs">%</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="lg:col-span-3">
                                        <label class="block text-xs text-gray-500 mb-1">Verifikasi</label>
                                        <select name="verifikasi[{{ $index }}][status]" class="w-full px-3 py-2 text-xs text-gray-600 bg-white border border-gray-300 rounded shadow-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                            <option value="lulus" {{ ($jawaban->verifikasiAudit->status ?? '') == 'lulus' ? 'selected' : '' }}>Lulus</option>
                                            <option value="tidak_lulus" {{ ($jawaban->verifikasiAudit->status ?? '') == 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                                        </select>
                                    </div>
                                    
                                     <div class="lg:col-span-3">
                                        @if($jawaban->file_path)
                                            <label class="block text-xs text-gray-500 mb-1">Dokumen</label>
                                            <a href="{{ asset('storage/' . $jawaban->file_path) }}" target="_blank" class="flex items-center gap-2 text-xs text-indigo-600 hover:underline">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                                Lihat Bukti
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400 block mt-6">Tidak ada dokumen</span>
                                        @endif
                                    </div>

                                </div>
                                <div class="mt-2">
                                     <label class="block text-xs text-gray-500 mb-1">Catatan (Opsional)</label>
                                     <textarea name="verifikasi[{{ $index }}][catatan]" class="w-full px-3 py-2 text-xs border border-gray-300 rounded" rows="2">{{ $jawaban->verifikasiAudit->catatan ?? '' }}</textarea>
                                </div>
                            </div>
                            @endforeach

                        </div>

                        <div class="px-8 py-6 bg-gray-50 border-t border-gray-200 flex items-center justify-end rounded-b-2xl">
                            <button type="submit" class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-lg shadow-lg hover:shadow-green-500/30 transition">
                                <span class="text-sm font-semibold">Simpan Verifikasi</span>
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
