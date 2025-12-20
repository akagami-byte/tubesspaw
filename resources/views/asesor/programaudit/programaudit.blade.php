@extends('layouts.asesor')

@section('content')
<div class="min-h-screen bg-gray-50 p-6 -ml-2">
  <div class="w-full max-w-7xl">
    <!-- Header -->
    <div class="mb-8">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-3xl font-bold text-gray-900">Program Audit</h1>
          <p class="text-gray-600 mt-2">Kelola program audit BPJS Kesehatan</p>
        </div>
        <button id="btnTambahProgram" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white font-semibold rounded-lg hover:from-purple-700 hover:to-purple-800 shadow-lg transition">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Tambah Program Baru
        </button>
      </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
      <div class="flex gap-4">
        <input 
          type="text" 
          id="searchInput" 
          placeholder="Cari program..." 
          class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
        />
        <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
          <option value="">Semua Status</option>
          <option value="draft">Draft</option>
          <option value="aktif">Aktif</option>
          <option value="selesai">Selesai</option>
        </select>
      </div>
    </div>

    <!-- Programs Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
      @if($programs->count() > 0)
        <table class="w-full">
          <thead class="bg-gradient-to-r from-green-400 to-green-500 text-white">
            <tr>
              <th class="px-6 py-4 text-left text-sm font-semibold">Nama Program</th>
              <th class="px-6 py-4 text-left text-sm font-semibold">Unit Kerja</th>
              <th class="px-6 py-4 text-left text-sm font-semibold">Tahun</th>
              <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
              <th class="px-6 py-4 text-left text-sm font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            @foreach($programs as $program)
              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                  <p class="font-semibold text-gray-900">{{ $program->nama_program }}</p>
                  <p class="text-sm text-gray-600 mt-1">{{ Str::limit($program->deskripsi, 50) }}</p>
                </td>
                <td class="px-6 py-4 text-gray-700">{{ $program->unit_kerja }}</td>
                <td class="px-6 py-4 text-gray-700">{{ $program->tahun }}</td>
                <td class="px-6 py-4">
                  @php
                    $statusClass = match($program->status) {
                      'draft' => 'bg-yellow-100 text-yellow-800',
                      'aktif' => 'bg-green-100 text-green-800',
                      'selesai' => 'bg-gray-100 text-gray-800',
                      default => 'bg-gray-100 text-gray-800'
                    };
                  @endphp
                  <span class="px-3 py-1 rounded-full text-sm font-medium {{ $statusClass }}">
                    {{ ucfirst($program->status) }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <div class="flex gap-2">
                    @if($program->status === 'draft')
                    <button onclick="activateProgram({{ $program->id }})" class="inline-flex items-center gap-1 px-3 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm font-medium transition" title="Aktifkan Program">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Aktifkan
                    </button>
                    @endif
                    @if($program->status === 'aktif' || $program->status === 'selesai')
                      <a href="{{ route('program-audit.edit', $program->id) }}" class="inline-flex items-center gap-1 px-3 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm font-medium transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        Lihat
                      </a>
                    @else
                      <a href="{{ route('program-audit.edit', $program->id) }}" class="inline-flex items-center gap-1 px-3 py-2 bg-teal-500 text-white rounded hover:bg-teal-600 text-sm font-medium transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                      </a>
                    @endif
                    <button onclick="deleteProgram({{ $program->id }})" class="inline-flex items-center gap-1 px-3 py-2 bg-red-500 text-white rounded hover:bg-red-600 text-sm font-medium transition">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                      Hapus
                    </button>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @else
        <div class="text-center py-12">
          <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          <p class="text-gray-600 text-lg font-medium">Tidak ada program audit</p>
          <p class="text-gray-500 text-sm mt-2">Mulai dengan membuat program audit pertama Anda</p>
          <button onclick="document.getElementById('btnTambahProgram').click()" class="mt-4 px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-semibold transition">
            Buat Program Sekarang
          </button>
        </div>
      @endif
    </div>
  </div>
</div>

<!-- Modal Tambah/Edit Program -->
<div id="modalProgram" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
    <!-- Header -->
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-blue-700 text-white sticky top-0">
      <h2 id="modalTitle" class="text-xl font-bold">Tambah Program Audit</h2>
      <button onclick="closeModal()" class="text-white hover:bg-white/20 p-2 rounded-lg transition">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- Form -->
    <form id="formProgram" class="p-6 space-y-4">
      @csrf
      <input type="hidden" id="programId" />

      <!-- Nama Program -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Program <span class="text-red-500">*</span></label>
        <input 
          type="text" 
          name="nama_program" 
          id="nama_program" 
          placeholder="Contoh: Audit Keamanan Data 2024"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          required
        />
        <p class="text-xs text-red-500 mt-1 hidden" id="errorNamaProgram"></p>
      </div>

      <!-- Unit Kerja -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Unit Kerja <span class="text-red-500">*</span></label>
        <input 
          type="text" 
          name="unit_kerja" 
          id="unit_kerja" 
          placeholder="Contoh: Kantor Pusat"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          required
        />
        <p class="text-xs text-red-500 mt-1 hidden" id="errorUnitKerja"></p>
      </div>

      <!-- Tahun -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun <span class="text-red-500">*</span></label>
          <input 
            type="number" 
            name="tahun" 
            id="tahun" 
            min="2020" 
            max="2099"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            required
          />
          <p class="text-xs text-red-500 mt-1 hidden" id="errorTahun"></p>
        </div>

        <!-- Status -->
        <!-- Status -->
        <div id="statusContainer" class="hidden">
          <label class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
          <select name="status" id="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option value="">Pilih Status</option>
            <option value="draft">Draft</option>
            <option value="aktif">Aktif</option>
            <option value="selesai">Selesai</option>
          </select>
          <p class="text-xs text-red-500 mt-1 hidden" id="errorStatus"></p>
        </div>
      </div>

      <!-- Deskripsi -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
        <textarea 
          name="deskripsi" 
          id="deskripsi" 
          rows="3"
          placeholder="Masukkan deskripsi program audit..."
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
        ></textarea>
        <p class="text-xs text-red-500 mt-1 hidden" id="errorDeskripsi"></p>
      </div>

      <!-- Buttons -->
      <div class="flex gap-3 justify-end pt-4 border-t border-gray-200">
        <button type="button" onclick="closeModal()" class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-semibold transition">
          Batal
        </button>
        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 font-semibold transition">
          Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  const modal = document.getElementById('modalProgram');
  const form = document.getElementById('formProgram');
  const programIdInput = document.getElementById('programId');

  // Buka modal untuk tambah program
  document.getElementById('btnTambahProgram').addEventListener('click', () => {
    programIdInput.value = '';
    form.reset();
    document.getElementById('modalTitle').textContent = 'Tambah Program Audit';
    
    // Sembunyikan field status saat create new
    document.getElementById('statusContainer').classList.add('hidden');
    document.getElementById('status').removeAttribute('required');
    document.getElementById('status').value = 'draft'; 

    clearErrors();
    modal.classList.remove('hidden');
  });

  // Edit program
  function editProgram(id) {
    fetch(`/program-audit/${id}`)
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          const program = data.data;
          programIdInput.value = program.id;
          document.getElementById('nama_program').value = program.nama_program || '';
          document.getElementById('unit_kerja').value = program.unit_kerja || '';
          document.getElementById('tahun').value = program.tahun || '';
          document.getElementById('deskripsi').value = program.deskripsi || '';
          
          // Show status field on edit
          document.getElementById('statusContainer').classList.remove('hidden');
          document.getElementById('status').setAttribute('required', 'required');
          document.getElementById('status').value = program.status || '';

          document.getElementById('modalTitle').textContent = 'Edit Program Audit';
          clearErrors();
          modal.classList.remove('hidden');
        }
      });
  }

  // Hapus program
  function deleteProgram(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus program ini?')) return;

    fetch(`/program-audit/${id}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Accept': 'application/json'
      }
    })
    .then(r => r.json())
    .then(data => {
      alert(data.message);
      if (data.success) location.reload();
    });
  }

  // Aktifkan program
  function activateProgram(id) {
    if (!confirm('Apakah Anda yakin ingin mengaktifkan program ini? Pastikan sudah ada minimal 1 pertanyaan audit aktif.')) return;

    fetch(`/program-audit/${id}/activate`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Accept': 'application/json'
      }
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        alert(data.message);
        location.reload();
      } else {
        alert(data.message);
      }
    })
    .catch(e => alert('Error: ' + e.message));
  }

  // Tutup modal
  function closeModal() {
    modal.classList.add('hidden');
    form.reset();
    clearErrors();
  }

  // Clear error messages
  function clearErrors() {
    document.querySelectorAll('[id^="error"]').forEach(el => el.classList.add('hidden'));
  }

  // Submit form
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    clearErrors();

    const formData = new FormData(form);
    const method = programIdInput.value ? 'PUT' : 'POST';
    const url = programIdInput.value ? `/program-audit/${programIdInput.value}` : '/program-audit';

    fetch(url, {
      method,
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(Object.fromEntries(formData))
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        alert(data.message);
        location.reload();
      } else if (data.errors) {
        Object.entries(data.errors).forEach(([field, messages]) => {
          // Convert snake_case to CamelCase (e.g. nama_program -> namaProgram)
          const camelField = field.replace(/_([a-z])/g, (g) => g[1].toUpperCase());
          const errorId = `error${camelField.charAt(0).toUpperCase() + camelField.slice(1)}`;
          const errorEl = document.getElementById(errorId);
          if (errorEl) {
            errorEl.textContent = messages[0];
            errorEl.classList.remove('hidden');
          }
        });
      } else {
        alert(data.message || 'Terjadi kesalahan');
      }
    })
    .catch(err => alert('Error: ' + err.message));
  });

  // Search filter
  document.getElementById('searchInput').addEventListener('keyup', (e) => {
    const query = e.target.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(query) ? '' : 'none';
    });
  });

  // Status filter
  document.getElementById('statusFilter').addEventListener('change', (e) => {
    const status = e.target.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
      const statusCell = row.querySelector('[class*="bg-"]');
      if (!status || statusCell.textContent.toLowerCase().includes(status)) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  });

  // Close modal when clicking outside
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

</script>
@endsection
