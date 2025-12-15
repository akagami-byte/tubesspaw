{{-- resources/views/asesor/jadwal/popup-ketua.blade.php --}}
<div id="popup-ketua" class="hidden fixed inset-0 z-50 flex items-center justify-center">
  <!-- overlay -->
  <div data-popup-overlay-ketua class="absolute inset-0 bg-black/40 transition-opacity"></div>

  <div role="dialog" aria-modal="true" aria-labelledby="popup-ketua-title"
       class="relative bg-white rounded-2xl w-[730px] max-w-full mx-4 shadow-2xl transform transition-all">
    <div class="px-6 py-4 border-b">
      <div class="flex items-center justify-between">
        <h2 id="popup-ketua-title" class="text-xl font-semibold text-gray-800">Pilih Ketua Tim Asesor</h2>
        <button id="btnCloseKetua" class="text-gray-500 hover:text-gray-700" title="Close">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    <div class="px-6 py-6">
      <p class="text-sm text-gray-600 mb-4">Pilih satu asesor sebagai ketua tim. Pastikan tanggal pelaksanaan sudah diisi terlebih dahulu.</p>

      <!-- Search Input -->
      <div class="mb-4">
        <input 
          type="text" 
          id="search-ketua" 
          placeholder="Cari asesor..." 
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
        />
      </div>

      <!-- Loading State -->
      <div id="loading-ketua" class="text-center py-8 hidden">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
        <p class="mt-2 text-gray-600">Memuat data...</p>
      </div>

      <!-- Error State -->
      <div id="error-ketua" class="hidden bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
        <p class="text-red-800 text-sm" id="error-message-ketua"></p>
      </div>

      <!-- Empty State -->
      <div id="empty-ketua" class="hidden text-center py-8">
        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <p class="text-gray-600 font-medium">Tidak ada asesor tersedia</p>
        <p class="text-gray-500 text-sm mt-1">Pastikan tanggal pelaksanaan sudah diisi</p>
      </div>

      <!-- Asesor List -->
      <div id="ketua-list" class="space-y-2 max-h-64 overflow-y-auto">
        <p class="text-gray-500 text-sm p-4 text-center">Pilih tanggal pelaksanaan terlebih dahulu</p>
      </div>

      <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
        <button id="btnCancelKetua" class="px-4 py-2 rounded-md border bg-white hover:bg-gray-50">Batal</button>
        <button id="btnSimpanKetua" class="px-4 py-2 rounded-md bg-green-600 text-white hover:bg-green-700 disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Simpan</button>
      </div>
    </div>
  </div>
</div>


