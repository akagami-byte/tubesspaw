{{-- resources/views/asesor/jadwal/popup-jadwal.blade.php --}}
<div id="popup-jadwal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
  <!-- overlay -->
  <div data-popup-overlay class="absolute inset-0 bg-black/40 transition-opacity"></div>

  <div role="dialog" aria-modal="true" aria-labelledby="popup-jadwal-title"
       class="relative bg-white rounded-2xl w-[730px] max-w-full mx-4 shadow-2xl transform transition-all">
    <div class="px-6 py-4 border-b">
      <div class="flex items-center justify-between">
        <h2 id="popup-jadwal-title" class="text-xl font-semibold text-gray-800">Jadwal Audit</h2>
        <button id="btnCloseJadwal" class="text-gray-500 hover:text-gray-700" title="Close">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
    </div>

    <form id="formJadwal" class="px-6 py-6 space-y-4">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        
        <!-- Program Audit / Unit Kerja -->
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700">Program Audit</label>
          <select name="program_audit_id" class="mt-1 w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-indigo-600" required>
            <option value="">Pilih Program Audit</option>
            @if(isset($programAudits))
              @foreach($programAudits as $program)
                <option value="{{ $program->id }}">{{ $program->nama }} - {{ $program->unit_kerja }} ({{ $program->tahun }})</option>
              @endforeach
            @endif
          </select>
        </div>

        <!-- Waktu Pelaksanaan -->
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700">Tanggal & Waktu Pelaksanaan</label>
          <input name="waktu_pelaksanaan" type="datetime-local" class="mt-1 w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-indigo-600" required />
        </div>

        <!-- Ketua Tim Asesor -->
        <div>
          <label class="block text-sm font-medium text-gray-700">Ketua Tim Asesor <span class="text-red-500">*</span></label>
          <div class="mt-1 flex gap-2">
            <input name="ketua_id" type="hidden" id="ketua_id" value="" />
            <input type="text" id="ketua_display" class="flex-1 px-3 py-2 border rounded-md bg-gray-50" placeholder="(kosong)" readonly />
            <button id="btnPilihKetua" type="button" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-3 py-2 rounded-md hover:bg-indigo-700">
              Pilih
            </button>
          </div>
          <p class="text-xs text-gray-500 mt-1">Pilih tanggal pelaksanaan terlebih dahulu</p>
        </div>

        <!-- Tim Asesor -->
        <div>
          <label class="block text-sm font-medium text-gray-700">Tim Asesor (Anggota)</label>
          <div class="mt-1 flex gap-2">
            <input name="anggota_ids" type="hidden" id="anggota_ids" value="" />
            <input type="text" id="anggota_display" class="flex-1 px-3 py-2 border rounded-md bg-gray-50" placeholder="(kosong)" readonly />
            <button id="btnTambah" type="button" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-3 py-2 rounded-md hover:bg-indigo-700">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Tambah
            </button>
          </div>
          <p class="text-xs text-gray-500 mt-1">Klik "Tambah" untuk pilih anggota tim. Pilih ketua tim terlebih dahulu.</p>
        </div>

      </div>

      <div class="flex justify-end gap-3 pt-4 border-t">
        <button type="button" id="btnCancelJadwal" class="px-4 py-2 rounded-md border bg-white hover:bg-gray-50">Batal</button>
        <button type="button" id="btnSimpanJadwal" class="px-4 py-2 rounded-md bg-green-600 text-white hover:bg-green-700">Simpan Jadwal</button>
      </div>
    </form>
  </div>
</div>
