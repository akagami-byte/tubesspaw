@extends('layouts.asesor')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto space-y-8">
        <header class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm text-gray-500">Self Assessment</p>
                <h1 class="text-2xl font-semibold text-gray-900">Verifikasi Self Assessment</h1>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" class="flex flex-col md:flex-row gap-3">
                    <select name="unit_kerja" class="px-3 py-2 border rounded-md bg-white text-sm text-gray-700">
                        <option value="">Semua Unit Kerja</option>
                        @foreach($unitOptions as $option)
                            <option value="{{ $option }}" @selected(($filters['unit_kerja'] ?? '') === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                    <select name="area" class="px-3 py-2 border rounded-md bg-white text-sm text-gray-700">
                        <option value="">Semua Area</option>
                        @foreach($areaOptions as $option)
                            <option value="{{ $option }}" @selected(($filters['area'] ?? '') === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm">Terapkan</button>
                        <a href="{{ route('verifikasi.index') }}" class="px-4 py-2 border rounded-md text-sm text-gray-700 bg-white hover:bg-gray-100">Reset</a>
                    </div>
                </form>
            </div>
        </header>

        @if(session('success'))
            <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
                <span class="font-semibold">Berhasil!</span>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Tambah Verifikasi</h2>
                    <p class="text-sm text-gray-500">Input target, realisasi, dan status untuk self assessment baru.</p>
                </div>
            </div>
            <form method="POST" action="{{ route('verifikasi.store') }}" class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                @csrf
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul / Pertanyaan</label>
                    <input type="text" name="judul" class="w-full px-3 py-2 border rounded-md bg-white" placeholder="Contoh: Jumlah realisasi perawatan perangkat TI" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit Kerja</label>
                    <input type="text" name="unit_kerja" class="w-full px-3 py-2 border rounded-md bg-white" placeholder="KC Bandung" required>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Target</label>
                        <input type="number" name="target" min="0" class="w-full px-3 py-2 border rounded-md bg-white" placeholder="0" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Realisasi</label>
                        <input type="number" name="realisasi" min="0" class="w-full px-3 py-2 border rounded-md bg-white" placeholder="0" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Verifikasi</label>
                    <select name="status" class="w-full px-3 py-2 border rounded-md bg-white text-sm text-gray-700">
                        <option value="belum">Belum Dinilai</option>
                        <option value="lulus">Lulus</option>
                        <option value="tidak">Tidak Lulus</option>
                    </select>
                </div>
                <div class="lg:col-span-3 flex justify-end">
                    <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Verifikasi</h2>
                    <p class="text-sm text-gray-500">Cek target, realisasi, dan status setiap self assessment.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-100 border-b">
                        <tr class="text-left text-sm text-gray-600 font-semibold">
                            <th class="px-6 py-3 w-8">#</th>
                            <th class="px-6 py-3">Judul</th>
                            <th class="px-6 py-3">Unit Kerja</th>
                            <th class="px-6 py-3">Area</th>
                            <th class="px-6 py-3">Target</th>
                            <th class="px-6 py-3">Realisasi</th>
                            <th class="px-6 py-3">Persentase</th>
                            <th class="px-6 py-3">Verifikasi</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($records as $index => $row)
                            <tr class="hover:bg-gray-50 align-top">
                                <td class="px-6 py-4 text-sm text-gray-700">{{ ($records->currentPage() - 1) * $records->perPage() + $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="space-y-3">
                                        <input form="verifikasi-{{ $row->id }}" type="text" name="judul" value="{{ $row->judul }}" class="w-full px-3 py-2 border rounded-md bg-white text-sm">
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs text-gray-500 mb-1">Unit Kerja</label>
                                                <input form="verifikasi-{{ $row->id }}" type="text" name="unit_kerja" value="{{ $row->unit_kerja }}" class="w-full px-3 py-2 border rounded-md bg-white text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs text-gray-500 mb-1">Area</label>
                                                <input form="verifikasi-{{ $row->id }}" type="text" name="area" value="{{ $row->area }}" class="w-full px-3 py-2 border rounded-md bg-white text-sm">
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-800">{{ $row->unit_kerja }}</div>
                                    <div class="text-xs text-gray-500">Perbarui lewat form</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-800">{{ $row->area ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <input form="verifikasi-{{ $row->id }}" type="number" name="target" value="{{ $row->target }}" min="0" class="w-28 px-3 py-2 border rounded-md bg-white text-sm">
                                </td>
                                <td class="px-6 py-4">
                                    <input form="verifikasi-{{ $row->id }}" type="number" name="realisasi" value="{{ $row->realisasi }}" min="0" class="w-28 px-3 py-2 border rounded-md bg-white text-sm">
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-2 w-24 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-indigo-600" style="width: {{ min($row->persentase, 100) }}%"></div>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-800">{{ $row->persentase }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <select form="verifikasi-{{ $row->id }}" name="status" class="px-3 py-2 border rounded-md bg-white text-sm text-gray-700">
                                        <option value="belum" @selected($row->status === 'belum')>Belum Dinilai</option>
                                        <option value="lulus" @selected($row->status === 'lulus')>Lulus</option>
                                        <option value="tidak" @selected($row->status === 'tidak')>Tidak Lulus</option>
                                    </select>
                                </td>
                                <td class="px-6 py-4 text-right space-y-2">
                                    <form id="verifikasi-{{ $row->id }}" method="POST" action="{{ route('verifikasi.update', $row) }}" class="hidden">
                                        @csrf
                                        @method('PUT')
                                    </form>
                                    <form id="hapus-{{ $row->id }}" method="POST" action="{{ route('verifikasi.destroy', $row) }}" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button form="verifikasi-{{ $row->id }}" type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm w-full justify-center">
                                        Simpan
                                    </button>
                                    <button form="hapus-{{ $row->id }}" type="submit" onclick="return confirm('Hapus item ini?');" class="inline-flex items-center px-4 py-2 bg-red-50 text-red-600 rounded-md hover:bg-red-100 text-sm w-full justify-center">
                                        Hapus
                                    </button>
                                    <button type="button" data-open-detail-verifikasi class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-600 rounded-md hover:bg-blue-100 text-sm w-full justify-center">
                                        Lihat Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-10 text-center text-gray-500">
                                    Belum ada data verifikasi. Tambahkan data baru di formulir di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t bg-gray-50">
                {{ $records->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Include detail verifikasi modal -->
@include('asesor.verifikasi.detailverifikasi')

<!-- Script to toggle detail modal -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const detailModal = document.getElementById('detail-verifikasi-modal');
        const openBtns = document.querySelectorAll('[data-open-detail-verifikasi]');
        const closeBtn = document.querySelector('[data-close-detail-verifikasi]');

        openBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                detailModal.classList.remove('hidden');
            });
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                detailModal.classList.add('hidden');
            });
        }

        // Close modal when clicking outside
        detailModal?.addEventListener('click', (e) => {
            if (e.target === detailModal) {
                detailModal.classList.add('hidden');
            }
        });
    });
</script>
@endsection