{{-- resources/views/asesor/jadwal/index.blade.php --}}
@extends('layouts.asesor')

@section('content')
<div class="min-h-screen bg-gray-50 p-6">
  <div class="max-w-7xl mx-auto">
    <header class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-semibold text-gray-800">Jadwal Audit</h1>
        <p class="text-sm text-gray-500">Kelola jadwal dan tim asesor</p>
      </div>
      <div class="flex items-center gap-3">
        <input id="search" type="text" placeholder="Cari..." class="px-3 py-2 border rounded-md w-64 bg-white" />
        <button id="btnOpenJadwal" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          Tambah Jadwal
        </button>
      </div>
    </header>

    <!-- Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
      @if($jadwals->count() > 0)
        <table class="w-full table-auto">
          <thead class="bg-gray-100 border-b">
            <tr class="text-left text-sm text-gray-600 font-semibold">
              <th class="px-4 py-3">No.</th>
              <th class="px-4 py-3">Program Audit</th>
              <th class="px-4 py-3">Unit Kerja</th>
              <th class="px-4 py-3">Tahun</th>
              <th class="px-4 py-3">Waktu Pelaksanaan</th>
              <th class="px-4 py-3">Ketua Tim</th>
              <th class="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody id="jadwal-table-body">
            @foreach($jadwals as $index => $jadwal)
              <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-3 text-sm">{{ ($jadwals->currentPage() - 1) * $jadwals->perPage() + $index + 1 }}</td>
                <td class="px-4 py-3 text-sm font-medium">{{ $jadwal->programAudit->nama ?? '-' }}</td>
                <td class="px-4 py-3 text-sm">{{ $jadwal->programAudit->unit_kerja ?? '-' }}</td>
                <td class="px-4 py-3 text-sm">{{ $jadwal->programAudit->tahun ?? '-' }}</td>
                <td class="px-4 py-3 text-sm">{{ $jadwal->waktu_pelaksanaan ? $jadwal->waktu_pelaksanaan->format('d/m/Y H:i') : '-' }}</td>
                <td class="px-4 py-3 text-sm">
                  @php
                    $ketua = $jadwal->getKetuaTim();
                  @endphp
                  {{ $ketua?->nama ?? '-' }}
                </td>
                <td class="px-4 py-3 text-sm">
                  @php
                    $anggota = $jadwal->getAnggotaTim();
                  @endphp
                  @if($anggota->count() > 0)
                    <span title="{{ $anggota->pluck('nama')->join(', ') }}">
                      {{ $anggota->pluck('nama')->join(', ') }}
                    </span>
                  @else
                    <span class="text-gray-500">-</span>
                  @endif
                </td>
                <td class="px-4 py-3 text-sm">
                  <a href="{{ route('jadwal-audit.show', $jadwal->id) }}" class="inline-flex items-center gap-2 bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                    Lihat
                  </a>
                  <button onclick="deleteJadwal({{ $jadwal->id }})" class="inline-flex items-center gap-2 bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">
                    Hapus
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <!-- Pagination -->
        <div class="px-4 py-3 border-t bg-gray-50 flex justify-center">
          {{ $jadwals->links() }}
        </div>
      @else
        <div class="px-4 py-12 text-center">
          <p class="text-gray-500">Tidak ada jadwal audit. <button id="btnOpenJadwal2" class="text-indigo-600 hover:text-indigo-800 font-semibold">Buat yang pertama</button></p>
        </div>
      @endif
    </div>
  </div>
</div>

{{-- include popups --}}
@include('asesor.jadwal.popup-jadwal')
@include('asesor.jadwal.anggota')

<script>
  const popup = document.getElementById('popup-jadwal');
  const btnOpen = document.getElementById('btnOpenJadwal');
  const btnClose = document.getElementById('btnCloseJadwal');
  const btnCancel = document.getElementById('btnCancelJadwal');
  const btnSubmit = document.getElementById('btnSimpanJadwal');
  const overlay = document.querySelector('[data-popup-overlay]');

  // Open modal
  btnOpen?.addEventListener('click', () => {
    popup.classList.remove('hidden');
  });

  // Close modal
  const closeModal = () => {
    popup.classList.add('hidden');
    document.getElementById('formJadwal').reset();
  };

  btnClose?.addEventListener('click', closeModal);
  btnCancel?.addEventListener('click', closeModal);
  overlay?.addEventListener('click', closeModal);

  // Submit form
  btnSubmit?.addEventListener('click', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(document.getElementById('formJadwal'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    try {
      const response = await fetch('{{ route('jadwal-audit.store') }}', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json',
        },
        body: formData
      });

      const data = await response.json();
      
      if (data.success) {
        alert('Jadwal audit berhasil dibuat');
        closeModal();
        location.reload();
      } else {
        alert('Gagal: ' + (data.message || 'Error tidak diketahui'));
      }
    } catch (error) {
      alert('Error: ' + error.message);
    }
  });

  // Delete jadwal handler
  function deleteJadwal(id) {
    if (!confirm('Yakin ingin menghapus jadwal ini?')) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`/jadwal-audit/${id}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      }
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        alert('Jadwal berhasil dihapus');
        location.reload();
      } else {
        alert('Gagal menghapus: ' + data.message);
      }
    })
    .catch(e => alert('Error: ' + e.message));
  }

  // Secondary button for empty state
  document.getElementById('btnOpenJadwal2')?.addEventListener('click', () => {
    document.getElementById('btnOpenJadwal').click();
  });
</script>
@endsection
