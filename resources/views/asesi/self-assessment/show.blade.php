<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self Assessment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex min-h-screen">
        
        <aside class="w-64 bg-green-500 text-white flex flex-col shrink-0 transition-all duration-300">
            <div class="p-6 flex flex-col items-center border-b border-green-400">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-green-600 mb-3 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                </div>
                <h3 class="font-semibold text-lg">Pengguna</h3>
            </div>

            <nav class="flex-1 overflow-y-auto py-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 hover:bg-green-600 transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>
                
                <a href="#" class="flex items-center px-6 py-3 hover:bg-green-600 transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Jadwal Program
                </a>

                <div class="bg-green-600/50">
                    <a href="#" class="flex items-center px-6 py-3 bg-green-700/50 border-l-4 border-white font-medium">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Pengisian Self Assessment
                    </a>
                </div>
            </nav>

            <div class="mt-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center p-6 hover:bg-green-600 transition-colors w-full text-left">
                        <svg class="w-5 h-5 mr-3 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-screen overflow-hidden">
            
            <header class="h-16 bg-indigo-700 text-white flex items-center px-6 shadow-md shrink-0">
                <div class="flex items-center gap-2">
                    <div class="p-1 bg-lime-100 border border-indigo-800 rounded">
                        <div class="w-4 h-4 bg-transparent"></div> 
                    </div>
                    <h1 class="text-lg font-semibold tracking-wide">Audit/Self Assesment - BPJS Kesehatan</h1>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 relative">
                <div class="absolute inset-0 z-0 opacity-5 pointer-events-none flex items-center justify-center overflow-hidden">
                    <img src="https://placehold.co/600x600?text=Logo+Background" class="w-1/2" alt="bg">
                </div>

                <div class="relative z-10 bg-white rounded-2xl shadow-lg border border-gray-100 max-w-5xl mx-auto min-h-[600px] flex flex-col">
                    
                    <div class="p-8 pb-4">
                        <div class="flex items-center gap-4 mb-6">
                            <a href="{{ route('dashboard') }}" class="hover:bg-gray-100 p-2 rounded-full transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            </a>
                            <h2 class="text-2xl font-bold text-gray-800">Pengisian Self Assesment</h2>
                        </div>

                        <div class="grid grid-cols-[150px_1fr] gap-y-2 text-sm mb-8">
                            <span class="font-medium text-gray-900">Nama Program</span>
                            <span class="text-gray-600">: {{ $selfAssessment->jadwalAudit->programAudit->pertanyaanAudits->first()->programAudit->standar ?? 'Standar Audit' }}</span>
                            <span class="font-medium text-gray-900">Unit Kerja</span>
                            <span class="text-gray-600">: {{ $selfAssessment->jadwalAudit->programAudit->unit_kerja ?? 'Unit Kerja' }}</span>
                            <span class="font-medium text-gray-900">Status</span>
                            <span class="text-gray-600">
                                @if($isSubmitted)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        Submitted
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Draft
                                    </span>
                                @endif
                            </span>
                        </div>
                    </div>

                    <form id="form-jawaban" class="flex-1 flex flex-col">
                        @csrf
                        <div class="flex-1 border-t border-gray-200">
                            <div class="grid grid-cols-[60px_1fr] bg-green-50/50 py-3 px-8 border-b border-gray-200">
                                <div class="font-semibold text-gray-700">No</div>
                                <div class="font-semibold text-gray-700">Pertanyaan Audit</div>
                            </div>

                            <div class="divide-y divide-gray-200">
                                
                                @forelse ($pertanyaan as $index => $item)
                                <div class="grid grid-cols-[60px_1fr] p-8 hover:bg-gray-50 transition-colors group">
                                    <div class="font-medium text-gray-600 mt-1">{{ $loop->iteration }}.</div>
                                    <div>
                                        <div class="flex justify-between items-start mb-6 gap-4">
                                            <p class="text-gray-800 leading-relaxed text-sm">
                                                {{ $item->pertanyaan }}
                                            </p>
                                        </div>

                                        <div class="grid grid-cols-2 gap-4 max-w-2xl">
                                            <div class="space-y-1">
                                                <label class="text-xs text-gray-500 font-light">Realisasi (Target: {{ $item->target }})</label>
                                                <input 
                                                    type="number" 
                                                    name="jawaban[{{ $index }}][realisasi]"
                                                    value="{{ $jawaban[$item->id]->realisasi ?? '' }}"
                                                    placeholder="0-100" 
                                                    min="0"
                                                    max="100"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded text-xs focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                                                    {{ $isSubmitted ? 'disabled' : '' }}
                                                >
                                                <input type="hidden" name="jawaban[{{ $index }}][pertanyaan_id]" value="{{ $item->id }}">
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-xs text-gray-500 font-light">Upload Dokumen</label>
                                                <input 
                                                    type="file" 
                                                    name="jawaban[{{ $index }}][file]"
                                                    class="w-full px-3 py-1.5 border border-gray-300 rounded text-xs focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition file:mr-4 file:py-1 file:px-2 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100"
                                                    {{ $isSubmitted ? 'disabled' : '' }}
                                                >
                                                @if(isset($jawaban[$item->id]) && $jawaban[$item->id]->file_path)
                                                    <div class="text-[10px] text-gray-500 mt-1 flex items-center gap-2">
                                                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        <span>File tersimpan.</span>
                                                        <a href="{{ asset('storage/' . $jawaban[$item->id]->file_path) }}" target="_blank" class="text-blue-600 hover:underline">Lihat File</a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="p-8 text-center text-gray-500">
                                    Belum ada pertanyaan untuk program audit ini.
                                </div>
                                @endforelse

                            </div>
                        </div>

                        <div class="p-8 pt-4 flex justify-end gap-4 border-t border-gray-100 bg-gray-50/50 rounded-b-2xl">
                            @if(!$isSubmitted)
                                <button type="button" id="btn-draft" class="flex items-center gap-2 px-5 py-2.5 bg-gray-500 hover:bg-gray-600 text-white text-sm font-medium rounded shadow transition">
                                    <span class="w-2 h-2 rounded-full bg-white/50"></span>
                                    Simpan Draft
                                </button>
                                <button type="button" id="btn-submit" class="flex items-center gap-2 px-8 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded shadow-md shadow-indigo-200 transition transform active:scale-95">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Submit
                                </button>
                            @else
                                <span class="text-gray-500 italic text-sm py-2">Assessment telah disubmit</span>
                            @endif
                        </div>
                    </form>
                </div>

                <div id="draft-notification" class="fixed bottom-8 right-8 bg-white border border-green-500 rounded-lg shadow-lg p-3 flex items-center gap-3 transition-opacity duration-300 opacity-0 pointer-events-none">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <span class="text-green-600 font-medium text-sm">Draft tersimpan</span>
                </div>

            </div>
        </main>
    </div>

    <script>
        document.getElementById('btn-draft')?.addEventListener('click', function() {
            const btn = this;
            const originalText = btn.innerHTML;
            btn.innerHTML = 'Menyimpan...';
            btn.disabled = true;

            const form = document.getElementById('form-jawaban');
            const formData = new FormData(form);

            fetch('{{ route('self-assessment.store', $selfAssessment) }}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                
                if (data.success) {
                    showNotification();
                } else {
                    alert('Gagal menyimpan: ' + (data.message || 'Error validasi'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                btn.innerHTML = originalText;
                btn.disabled = false;
                alert('Terjadi kesalahan sistem');
            });
        });

        document.getElementById('btn-submit')?.addEventListener('click', function() {
            if (!confirm('Apakah Anda yakin ingin submit? Jawaban tidak dapat diubah setelah submit.')) {
                return;
            }
            
            const btn = this;
            const originalText = btn.innerHTML;
            btn.innerHTML = 'Submitting...';
            btn.disabled = true;

            const form = document.getElementById('form-jawaban');
            const formData = new FormData(form);

            // 1. Simpan jawaban terlebih dahulu (Auto-Save)
            fetch('{{ route('self-assessment.store', $selfAssessment) }}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Gagal menyimpan jawaban saat validasi.');
                }
                
                // 2. Lanjutkan proses Submit jika simpan berhasil
                return fetch('{{ route('self-assessment.update', $selfAssessment) }}', {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({})
                });
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Berhasil submit!');
                    window.location.reload();
                } else {
                    alert('Gagal submit: ' + data.message);
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        });

        function showNotification() {
            const notif = document.getElementById('draft-notification');
            notif.classList.remove('opacity-0', 'pointer-events-none');
            setTimeout(() => {
                notif.classList.add('opacity-0', 'pointer-events-none');
            }, 3000);
        }
    </script>

</body>
</html>
