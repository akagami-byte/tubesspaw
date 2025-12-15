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
</div>

{{-- include popups --}}
@include('asesor.jadwal.popup-jadwal')
@include('asesor.jadwal.popup-ketua')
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
    
    const form = document.getElementById('formJadwal');
    const formData = new FormData(form);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Convert form data to JSON
    let anggotaIds = [];
    const anggotaIdsStr = formData.get('anggota_ids');
    if (anggotaIdsStr) {
      try {
        const parsed = JSON.parse(anggotaIdsStr);
        anggotaIds = Array.isArray(parsed) ? parsed.map(id => parseInt(id)) : [];
      } catch (e) {
        anggotaIds = [];
      }
    }

    const data = {
      program_audit_id: parseInt(formData.get('program_audit_id')),
      waktu_pelaksanaan: formData.get('waktu_pelaksanaan'),
      ketua_id: parseInt(formData.get('ketua_id')),
      anggota_ids: anggotaIds
    };

    // Validation
    if (!data.program_audit_id) {
      alert('Program Audit harus dipilih');
      return;
    }
    if (!data.waktu_pelaksanaan) {
      alert('Tanggal pelaksanaan harus diisi');
      return;
    }
    if (!data.ketua_id) {
      alert('Ketua Tim Asesor harus dipilih');
      return;
    }

    try {
      const response = await fetch('{{ route('jadwal-audit.store') }}', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
      });

      const result = await response.json();
      
      if (result.success) {
        alert('Jadwal audit berhasil dibuat');
        closeModal();
        location.reload();
      } else {
        const errorMsg = result.message || (result.errors ? Object.values(result.errors).flat().join(', ') : 'Error tidak diketahui');
        alert('Gagal: ' + errorMsg);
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

  // ========== POPUP KETUA TIM ==========
  const popupKetua = document.getElementById('popup-ketua');
  const btnOpenKetua = document.getElementById('btnPilihKetua');
  const btnCloseKetua = document.getElementById('btnCloseKetua');
  const btnCancelKetua = document.getElementById('btnCancelKetua');
  const btnSimpanKetua = document.getElementById('btnSimpanKetua');
  const overlayKetua = document.querySelector('[data-popup-overlay-ketua]');
  const ketuaList = document.getElementById('ketua-list');
  const searchKetua = document.getElementById('search-ketua');
  let selectedKetuaId = null;
  let availableAsesorsKetua = [];

  // Open popup ketua
  btnOpenKetua?.addEventListener('click', () => {
    const waktuPelaksanaan = document.querySelector('[name="waktu_pelaksanaan"]').value;
    if (!waktuPelaksanaan) {
      alert('Pilih tanggal pelaksanaan terlebih dahulu');
      return;
    }
    loadAsesorsKetua(waktuPelaksanaan);
    popupKetua.classList.remove('hidden');
  });

  // Close popup ketua
  const closePopupKetua = () => {
    popupKetua.classList.add('hidden');
    selectedKetuaId = null;
    btnSimpanKetua.disabled = true;
    searchKetua.value = '';
  };

  btnCloseKetua?.addEventListener('click', closePopupKetua);
  btnCancelKetua?.addEventListener('click', closePopupKetua);
  overlayKetua?.addEventListener('click', closePopupKetua);

  // Load asesors for ketua
  async function loadAsesorsKetua(tanggal) {
    const loading = document.getElementById('loading-ketua');
    const error = document.getElementById('error-ketua');
    const empty = document.getElementById('empty-ketua');
    const errorMsg = document.getElementById('error-message-ketua');

    loading.classList.remove('hidden');
    error.classList.add('hidden');
    empty.classList.add('hidden');
    ketuaList.innerHTML = '';

    try {
      const tanggalOnly = tanggal.split('T')[0];
      const response = await fetch(`/api/asesor/available?tanggal=${tanggalOnly}&type=ketua`, {
        headers: {
          'Accept': 'application/json',
        }
      });

      const result = await response.json();
      loading.classList.add('hidden');

      if (result.success && result.data.length > 0) {
        availableAsesorsKetua = result.data;
        renderAsesorsKetua(result.data);
      } else {
        empty.classList.remove('hidden');
        ketuaList.innerHTML = '<p class="text-gray-500 text-sm p-4 text-center">Tidak ada asesor tersedia</p>';
      }
    } catch (err) {
      loading.classList.add('hidden');
      error.classList.remove('hidden');
      errorMsg.textContent = 'Gagal memuat data: ' + err.message;
    }
  }

  // Render asesors list for ketua (radio buttons)
  function renderAsesorsKetua(asesors) {
    ketuaList.innerHTML = asesors.map(asesor => `
      <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer transition">
        <input 
          type="radio" 
          name="ketua_radio" 
          value="${asesor.id}" 
          class="mr-3 text-indigo-600 focus:ring-indigo-500"
          onchange="selectKetua(${asesor.id}, '${asesor.nama}')"
        />
        <div class="flex-1">
          <p class="font-medium text-gray-900">${asesor.nama}</p>
          <p class="text-sm text-gray-500">${asesor.npp || ''} ${asesor.unit_kerja ? '• ' + asesor.unit_kerja : ''}</p>
        </div>
      </label>
    `).join('');
  }

  // Select ketua
  window.selectKetua = function(id, nama) {
    selectedKetuaId = id;
    btnSimpanKetua.disabled = false;
  };

  // Save ketua
  btnSimpanKetua?.addEventListener('click', () => {
    if (!selectedKetuaId) {
      alert('Pilih ketua tim terlebih dahulu');
      return;
    }

    const selectedAsesor = availableAsesorsKetua.find(a => a.id == selectedKetuaId);
    if (selectedAsesor) {
      document.getElementById('ketua_id').value = selectedKetuaId;
      document.getElementById('ketua_display').value = selectedAsesor.nama;
      closePopupKetua();
      
      // Reset anggota jika ketua berubah
      document.getElementById('anggota_ids').value = '';
      document.getElementById('anggota_display').value = '';
    }
  });

  // Search ketua
  searchKetua?.addEventListener('input', (e) => {
    const query = e.target.value.toLowerCase();
    const filtered = availableAsesorsKetua.filter(a => 
      a.nama.toLowerCase().includes(query) ||
      (a.npp && a.npp.toLowerCase().includes(query)) ||
      (a.unit_kerja && a.unit_kerja.toLowerCase().includes(query))
    );
    renderAsesorsKetua(filtered);
  });

  // ========== POPUP ANGGOTA TIM ==========
  const popupAnggota = document.getElementById('popup-anggota');
  const btnOpenAnggota = document.getElementById('btnTambah');
  const btnCloseAnggota = document.getElementById('btnCloseAnggota');
  const btnCancelAnggota = document.getElementById('btnCancelAnggota');
  const btnSimpanAnggota = document.getElementById('btnSimpanAnggota');
  const overlayAnggota = document.querySelector('[data-popup-overlay-anggota]');
  const anggotaList = document.getElementById('anggota-list');
  const searchAnggota = document.getElementById('search-anggota');
  let selectedAnggotaIds = [];
  let availableAsesorsAnggota = [];

  // Open popup anggota
  btnOpenAnggota?.addEventListener('click', () => {
    const waktuPelaksanaan = document.querySelector('[name="waktu_pelaksanaan"]').value;
    const ketuaId = document.getElementById('ketua_id').value;
    
    if (!waktuPelaksanaan) {
      alert('Pilih tanggal pelaksanaan terlebih dahulu');
      return;
    }
    if (!ketuaId) {
      alert('Pilih ketua tim terlebih dahulu');
      return;
    }
    
    loadAsesorsAnggota(waktuPelaksanaan, ketuaId);
    popupAnggota.classList.remove('hidden');
  });

  // Close popup anggota
  const closePopupAnggota = () => {
    popupAnggota.classList.add('hidden');
    searchAnggota.value = '';
  };

  btnCloseAnggota?.addEventListener('click', closePopupAnggota);
  btnCancelAnggota?.addEventListener('click', closePopupAnggota);
  overlayAnggota?.addEventListener('click', closePopupAnggota);

  // Load asesors for anggota
  async function loadAsesorsAnggota(tanggal, ketuaId) {
    const loading = document.getElementById('loading-anggota');
    const error = document.getElementById('error-anggota');
    const empty = document.getElementById('empty-anggota');
    const errorMsg = document.getElementById('error-message-anggota');

    loading.classList.remove('hidden');
    error.classList.add('hidden');
    empty.classList.add('hidden');
    anggotaList.innerHTML = '';

    try {
      const tanggalOnly = tanggal.split('T')[0];
      const response = await fetch(`/api/asesor/available?tanggal=${tanggalOnly}&type=anggota&except_user_id=${ketuaId}`, {
        headers: {
          'Accept': 'application/json',
        }
      });

      const result = await response.json();
      loading.classList.add('hidden');

      if (result.success && result.data.length > 0) {
        availableAsesorsAnggota = result.data;
        // Restore selected anggota
        const currentAnggotaIds = document.getElementById('anggota_ids').value 
          ? JSON.parse(document.getElementById('anggota_ids').value) 
          : [];
        selectedAnggotaIds = currentAnggotaIds;
        renderAsesorsAnggota(result.data);
      } else {
        empty.classList.remove('hidden');
        anggotaList.innerHTML = '<p class="text-gray-500 text-sm p-4 text-center">Tidak ada asesor tersedia</p>';
      }
    } catch (err) {
      loading.classList.add('hidden');
      error.classList.remove('hidden');
      errorMsg.textContent = 'Gagal memuat data: ' + err.message;
    }
  }

  // Render asesors list for anggota (checkboxes)
  function renderAsesorsAnggota(asesors) {
    anggotaList.innerHTML = asesors.map(asesor => {
      const isChecked = selectedAnggotaIds.includes(asesor.id.toString());
      return `
        <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer transition ${isChecked ? 'bg-indigo-50 border-indigo-300' : ''}">
          <input 
            type="checkbox" 
            value="${asesor.id}" 
            class="mr-3 text-indigo-600 focus:ring-indigo-500"
            ${isChecked ? 'checked' : ''}
            onchange="toggleAnggota(${asesor.id})"
          />
          <div class="flex-1">
            <p class="font-medium text-gray-900">${asesor.nama}</p>
            <p class="text-sm text-gray-500">${asesor.npp || ''} ${asesor.unit_kerja ? '• ' + asesor.unit_kerja : ''}</p>
          </div>
        </label>
      `;
    }).join('');
  }

  // Toggle anggota
  window.toggleAnggota = function(id) {
    const idStr = id.toString();
    const index = selectedAnggotaIds.indexOf(idStr);
    if (index > -1) {
      selectedAnggotaIds.splice(index, 1);
    } else {
      selectedAnggotaIds.push(idStr);
    }
    btnSimpanAnggota.disabled = selectedAnggotaIds.length === 0;
  };

  // Save anggota
  btnSimpanAnggota?.addEventListener('click', () => {
    if (selectedAnggotaIds.length === 0) {
      alert('Pilih minimal satu anggota tim');
      return;
    }

    document.getElementById('anggota_ids').value = JSON.stringify(selectedAnggotaIds);
    
    // Update display
    const selectedNames = availableAsesorsAnggota
      .filter(a => selectedAnggotaIds.includes(a.id.toString()))
      .map(a => a.nama)
      .join(', ');
    document.getElementById('anggota_display').value = selectedNames || '(kosong)';
    
    closePopupAnggota();
  });

  // Search anggota
  searchAnggota?.addEventListener('input', (e) => {
    const query = e.target.value.toLowerCase();
    const filtered = availableAsesorsAnggota.filter(a => 
      a.nama.toLowerCase().includes(query) ||
      (a.npp && a.npp.toLowerCase().includes(query)) ||
      (a.unit_kerja && a.unit_kerja.toLowerCase().includes(query))
    );
    renderAsesorsAnggota(filtered);
  });

  // Auto-load asesors when waktu_pelaksanaan changes
  document.querySelector('[name="waktu_pelaksanaan"]')?.addEventListener('change', (e) => {
    // Reset ketua and anggota when date changes
    document.getElementById('ketua_id').value = '';
    document.getElementById('ketua_display').value = '';
    document.getElementById('anggota_ids').value = '';
    document.getElementById('anggota_display').value = '';
  });
</script>
@endsection
