{{-- resources/views/asesor/jadwal/popup-anggota.blade.php --}}
<div id="popup-anggota" class="hidden fixed inset-0 z-50 flex items-center justify-center">
  <div data-popup-overlay class="absolute inset-0 bg-black/40 transition-opacity"></div>

  <div role="dialog" aria-modal="true" aria-labelledby="popup-anggota-title"
       class="relative bg-white rounded-2xl w-[730px] max-w-full mx-4 shadow-2xl transform transition-all">
    <div class="px-6 py-4 border-b">
      <div class="flex items-center justify-between">
        <h2 id="popup-anggota-title" class="text-xl font-semibold text-gray-800">Pilih Anggota Tim</h2>
        <button id="btnCloseAnggota" class="text-gray-500 hover:text-gray-700" title="Close">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
    </div>

    <div class="px-6 py-6">
      <p class="text-sm text-gray-600 mb-4">Pilih anggota yang akan menjadi tim asesor (centang lalu Simpan).</p>

      <div id="anggota-list" class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-64 overflow-auto">
        {{-- Akan diisi oleh JavaScript dari AJAX --}}
        <p class="col-span-full text-gray-500 text-sm p-4">Memuat data...</p>
      </div>

      <div class="flex justify-end gap-3 mt-6">
        <button id="btnCancelAnggota" class="px-4 py-2 rounded-md border bg-white hover:bg-gray-50">Batal</button>
        <button id="btnSimpanAnggota" class="px-4 py-2 rounded-md bg-green-600 text-white hover:bg-green-700">Simpan</button>
      </div>
    </div>
  </div>
</div>
