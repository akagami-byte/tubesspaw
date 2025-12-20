@extends('layouts.asesor')

@section('content')
<div class="min-h-screen bg-gray-50 p-6 -ml-2">
  <div class="w-full max-w-7xl">
    <header class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-semibold text-gray-800">Jadwal Audit</h1>
        <p class="text-sm text-gray-500">Kelola jadwal dan tim asesor</p>
      </div>
      <div class="flex items-center gap-3">
        <form action="{{ route('jadwal-audit.index') }}" method="GET">
            <input name="search" type="text" placeholder="Cari..." value="{{ request('search') }}" class="px-3 py-2 border rounded-md w-64 bg-white" />
        </form>
        <button id="btnOpenJadwal" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          Tambah Jadwal
        </button>
      </div>
    </header>

    <!-- Table -->
    <div class="bg-white shadow rounded-lg overflow-x-auto">
      @if($jadwals->count() > 0)
        <table class="w-full min-w-full table-auto">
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
              <tr class="border-t hover:bg-gray-50 whitespace-nowrap">
                <td class="px-4 py-3 text-sm">{{ ($jadwals->currentPage() - 1) * $jadwals->perPage() + $index + 1 }}</td>
                <td class="px-4 py-3 text-sm font-medium">{{ $jadwal->programAudit->nama_program ?? '-' }}</td>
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

{{-- include popups --}}
@include('asesor.jadwal.popup-jadwal')
@include('asesor.jadwal.anggota')

<script>
  // DOM Elements
  const popup = document.getElementById('popup-jadwal');
  const popupAnggota = document.getElementById('popup-anggota');
  const btnOpen = document.getElementById('btnOpenJadwal');
  const btnClose = document.getElementById('btnCloseJadwal');
  const btnCancel = document.getElementById('btnCancelJadwal');
  const btnSubmit = document.getElementById('btnSimpanJadwal');
  const overlay = document.querySelector('[data-popup-overlay]');

  // Anggota Popup Elements
  const btnCloseAnggota = document.getElementById('btnCloseAnggota');
  const btnCancelAnggota = document.getElementById('btnCancelAnggota');
  const btnSimpanAnggota = document.getElementById('btnSimpanAnggota');
  const anggotaListContainer = document.getElementById('anggota-list');
  
  // Inputs
  const inputKetuaId = document.querySelector('input[name="ketua_id"]');
  const inputKetuaDisplay = inputKetuaId?.nextElementSibling; // The text input next to hidden input
  const inputAnggotaIds = document.querySelector('input[name="anggota_ids"]');
  const inputAnggotaDisplay = document.getElementById('tim-aset-search');

  // State
  let selectionMode = 'ketua'; // 'ketua' or 'anggota'
  let cachedAsesors = null;

  // --- Main Popup Logic ---

  // Open modal
  btnOpen?.addEventListener('click', () => {
    popup.classList.remove('hidden');
  });

  // Close modal
  const closeModal = () => {
    popup.classList.add('hidden');
    document.getElementById('formJadwal').reset();
    // Reset displays
    if(inputKetuaDisplay) inputKetuaDisplay.value = '';
    if(inputAnggotaDisplay) inputAnggotaDisplay.value = ''; 
    if(inputKetuaId) inputKetuaId.value = '';
    if(inputAnggotaIds) inputAnggotaIds.value = '';
  };

  btnClose?.addEventListener('click', closeModal);
  btnCancel?.addEventListener('click', closeModal);
  
  // Close on overlay click (only if top popup)
  popup.querySelector('[data-popup-overlay]')?.addEventListener('click', closeModal);


  // --- Anggota Popup Logic ---
  
  const openAnggotaPopup = async (mode) => {
    selectionMode = mode;
    popupAnggota.classList.remove('hidden');
    
    // Update title or UI based on mode if needed
    document.getElementById('popup-anggota-title').innerText = 
      mode === 'ketua' ? 'Pilih Ketua Tim' : 'Pilih Anggota Tim';

    if (!cachedAsesors) {
      await fetchAsesors();
    }
    renderAsesorList();
  };

  const closeAnggotaPopup = () => {
    popupAnggota.classList.add('hidden');
  };

  btnCloseAnggota?.addEventListener('click', closeAnggotaPopup);
  btnCancelAnggota?.addEventListener('click', closeAnggotaPopup);
  popupAnggota.querySelector('[data-popup-overlay]')?.addEventListener('click', closeAnggotaPopup);

  // Fetch Asesors
  async function fetchAsesors() {
    anggotaListContainer.innerHTML = '<p class="col-span-full text-gray-500 text-sm p-4">Memuat data...</p>';
    try {
      const response = await fetch('{{ route('jadwal-audit.get-asesors') }}');
      const data = await response.json();
      if (data.success) {
        cachedAsesors = data.data;
      } else {
        anggotaListContainer.innerHTML = '<p class="col-span-full text-red-500 text-sm">Gagal memuat data.</p>';
      }
    } catch (e) {
      console.error(e);
      anggotaListContainer.innerHTML = '<p class="col-span-full text-red-500 text-sm">Terjadi kesalahan.</p>';
    }
  }

  // Render List
  function renderAsesorList() {
    if (!cachedAsesors) return;

    anggotaListContainer.innerHTML = '';
    
    // Get current selected values
    const currentKetua = inputKetuaId.value;
    const currentAnggota = inputAnggotaIds.value ? inputAnggotaIds.value.split(',') : [];

    cachedAsesors.forEach(asesor => {
      const isSelected = selectionMode === 'ketua' 
        ? (currentKetua == asesor.id)
        : (currentAnggota.includes(String(asesor.id)));

      // Validation Logic:
      // If choosing Ketua, disable/hide if user is already an Anggota
      // If choosing Anggota, disable/hide if user is already Ketua
      let isDisabled = false;
      let statusText = '';

      if (selectionMode === 'ketua') {
          if (currentAnggota.includes(String(asesor.id))) {
              isDisabled = true;
              statusText = '(Sudah menjadi Anggota)';
          }
      } else {
          // selectionMode == 'anggota'
          if (currentKetua == asesor.id) {
              isDisabled = true;
              statusText = '(Sudah menjadi Ketua)';
          }
      }

      const type = selectionMode === 'ketua' ? 'radio' : 'checkbox';
      const name = selectionMode === 'ketua' ? 'asesor_select' : 'asesor_select[]';
      
      // Styling for disabled state
      const opacityClass = isDisabled ? 'opacity-50 cursor-not-allowed bg-gray-100' : 'hover:bg-gray-50 cursor-pointer';

      const div = document.createElement('div');
      div.className = `flex items-center gap-3 p-3 border rounded-md ${opacityClass}`;
      
      if (!isDisabled) {
        div.onclick = (e) => {
            if (e.target.tagName !== 'INPUT') {
            const inp = div.querySelector('input');
            inp.checked = !inp.checked;
            }
        };
      }

      div.innerHTML = `
        <input type="${type}" name="${name}" value="${asesor.id}" 
          class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded disabled:bg-gray-200"
          ${isSelected ? 'checked' : ''}
          ${isDisabled ? 'disabled' : ''}
          data-nama="${asesor.nama}">
        <div>
          <p class="text-sm font-medium text-gray-700">
            ${asesor.nama} 
            <span class="text-xs text-red-500 font-normal">${statusText}</span>
          </p>
          <p class="text-xs text-gray-500">${asesor.unit_kerja || '-'}</p>
        </div>
      `;
      anggotaListContainer.appendChild(div);
    });
  }

  // Save Selection from Anggota Popup
  btnSimpanAnggota?.addEventListener('click', () => {
    const inputs = anggotaListContainer.querySelectorAll('input:checked');
    
    if (selectionMode === 'ketua') {
      if (inputs.length > 0) {
        const selected = inputs[0];
        inputKetuaId.value = selected.value;
        inputKetuaDisplay.value = selected.dataset.nama;
      }
    } else {
      // Anggota
      const ids = [];
      const names = [];
      inputs.forEach(inp => {
        ids.push(inp.value);
        names.push(inp.dataset.nama);
      });
      inputAnggotaIds.value = ids.join(',');
      inputAnggotaDisplay.value = names.join(', ');
    }
    
    closeAnggotaPopup();
  });

  // Triggers
  document.getElementById('btnPilihKetua')?.addEventListener('click', () => openAnggotaPopup('ketua'));
  document.getElementById('btnTambah')?.addEventListener('click', () => openAnggotaPopup('anggota'));


  // --- Form Submit ---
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
