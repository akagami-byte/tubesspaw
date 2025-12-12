// resources/js/popup.js
document.addEventListener('DOMContentLoaded', () => {
  const popupJadwal = document.getElementById('popup-jadwal');
  const popupAnggota = document.getElementById('popup-anggota');
  const popupKetua = document.getElementById('popup-ketua') || createKetuaPopup();
  const popupDetailVerifikasi = document.getElementById('detail-verifikasi-modal') || createDetailVerifikasiPopup();

  // Buttons
  const btnOpenJadwal = document.getElementById('btnOpenJadwal');
  const btnTambahAnggota = document.getElementById('btnTambah');
  const btnPilihKetua = document.getElementById('btnPilihKetua') || createKetuaButton();
  const btnSimpanAnggota = document.getElementById('btnSimpanAnggota');
  const btnSimpanKetua = document.getElementById('btnSimpanKetua') || createSimpanKetuaBtn();
  const btnSimpanJadwal = document.getElementById('btnSimpanJadwal');
  const btnCloseDetailVerifikasi = document.querySelector('[data-close-detail-verifikasi]');

  // Close buttons
  const btnCloseJadwal = document.getElementById('btnCloseJadwal');
  const btnCancelJadwal = document.getElementById('btnCancelJadwal');
  const btnCloseAnggota = document.getElementById('btnCloseAnggota');
  const btnCancelAnggota = document.getElementById('btnCancelAnggota');
  const btnCloseKetua = document.getElementById('btnCloseKetua');
  const btnCancelKetua = document.getElementById('btnCancelKetua');

  // Get CSRF token
  const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  // Helper functions
  const openPopup = (el) => {
    if (!el) return;
    el.classList.remove('hidden');
    const dialog = el.querySelector('[role="dialog"]');
    if (dialog) {
      dialog.classList.remove('scale-95', 'opacity-0');
    }
  };

  const closePopup = (el) => {
    if (!el) return;
    el.classList.add('hidden');
  };

  // Fetch asesor available dengan AJAX
  const fetchAsesorAvailable = async (tanggal, type = 'ketua', exceptUserId = null) => {
    try {
      const params = new URLSearchParams({
        tanggal: tanggal,
        type: type,
        ...(exceptUserId && { except_user_id: exceptUserId })
      });

      const response = await fetch(`/api/asesor/available?${params}`, {
        method: 'GET',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': getCsrfToken()
        }
      });

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      const data = await response.json();
      
      if (data.success) {
        return data.data;
      } else {
        throw new Error(data.message || 'Gagal mengambil daftar asesor');
      }
    } catch (error) {
      console.error('Error fetching asesor:', error);
      showNotification('Gagal mengambil daftar asesor', 'error');
      return [];
    }
  };

  // Render daftar asesor untuk dialog
  const renderAsesorList = (asesors, containerId, type = 'checkbox') => {
    const container = document.getElementById(containerId);
    if (!container) return;

    container.innerHTML = '';

    if (asesors.length === 0) {
      container.innerHTML = '<p class="text-gray-500 text-sm p-4">Tidak ada asesor yang tersedia</p>';
      return;
    }

    asesors.forEach(asesor => {
      const inputType = type === 'radio' ? 'radio' : 'checkbox';
      const label = document.createElement('label');
      label.className = 'flex items-center gap-2 p-2 border rounded cursor-pointer hover:bg-gray-50';
      
      label.innerHTML = `
        <input type="${inputType}" name="asesor-select" value="${asesor.id}" data-name="${asesor.nama}" />
        <div class="flex-1">
          <span class="text-sm font-medium">${asesor.nama}</span>
          <span class="text-xs text-gray-500 block">${asesor.npp} - ${asesor.unit_kerja}</span>
        </div>
      `;
      
      container.appendChild(label);
    });
  };

  // Show notification toast
  const showNotification = (message, type = 'success') => {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-4 py-3 rounded-lg text-white z-50 ${
      type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => toast.remove(), 3000);
  };

  // Event: Open Jadwal Popup
  btnOpenJadwal?.addEventListener('click', () => {
    openPopup(popupJadwal);
  });

  // Event: Open Ketua Selection Dialog
  btnPilihKetua?.addEventListener('click', async () => {
    const tanggalInput = document.querySelector('input[name="waktu_pelaksanaan"]');
    if (!tanggalInput?.value) {
      showNotification('Pilih tanggal pelaksanaan terlebih dahulu', 'error');
      return;
    }

    const tanggal = tanggalInput.value.split('T')[0]; // Extract date from datetime
    const asesors = await fetchAsesorAvailable(tanggal, 'ketua');
    
    renderAsesorList(asesors, 'ketua-list', 'radio');
    closePopup(popupJadwal);
    openPopup(popupKetua);
  });

  // Event: Save Ketua
  btnSimpanKetua?.addEventListener('click', () => {
    const selected = document.querySelector('#ketua-list input[name="asesor-select"]:checked');
    if (!selected) {
      showNotification('Pilih ketua tim terlebih dahulu', 'error');
      return;
    }

    const ketuaInput = document.querySelector('input[name="ketua_id"]');
    const ketuaNamaInput = document.querySelector('input[name="ketua_nama"]') || 
                           createKetuaNamaInput();
    
    ketuaInput.value = selected.value;
    ketuaNamaInput.value = selected.dataset.name;

    closePopup(popupKetua);
    openPopup(popupJadwal);
  });

  // Event: Open Anggota Selection Dialog
  btnTambahAnggota?.addEventListener('click', async () => {
    const tanggalInput = document.querySelector('input[name="waktu_pelaksanaan"]');
    const ketuaInput = document.querySelector('input[name="ketua_id"]');
    
    if (!tanggalInput?.value) {
      showNotification('Pilih tanggal pelaksanaan terlebih dahulu', 'error');
      return;
    }

    if (!ketuaInput?.value) {
      showNotification('Pilih ketua tim terlebih dahulu', 'error');
      return;
    }

    const tanggal = tanggalInput.value.split('T')[0];
    const asesors = await fetchAsesorAvailable(tanggal, 'anggota', ketuaInput.value);
    
    renderAsesorList(asesors, 'anggota-list', 'checkbox');
    closePopup(popupJadwal);
    openPopup(popupAnggota);
  });

  // Event: Save Anggota
  btnSimpanAnggota?.addEventListener('click', () => {
    const checked = Array.from(document.querySelectorAll('#anggota-list input[name="asesor-select"]:checked'));
    const anggotaIds = checked.map(i => i.value);
    const anggotaNama = checked.map(i => i.dataset.name).join(', ');

    // Store array of IDs
    const anggotaIdInput = document.querySelector('input[name="anggota_ids"]') || 
                           createAnggotaIdsInput();
    anggotaIdInput.value = JSON.stringify(anggotaIds);

    const anggotaInput = document.getElementById('tim-aset-search') || 
                         document.querySelector('input[name="tim_asesor"]');
    if (anggotaInput) {
      anggotaInput.value = anggotaNama || '(kosong)';
    }

    closePopup(popupAnggota);
    openPopup(popupJadwal);
    showNotification(`${anggotaIds.length} anggota tim dipilih`, 'success');
  });

  // Event: Save Jadwal
  btnSimpanJadwal?.addEventListener('click', async () => {
    const form = document.getElementById('formJadwal');
    const programInput = document.querySelector('select[name="program_audit_id"]') || 
                         document.querySelector('input[name="program_audit_id"]');
    const tanggalInput = document.querySelector('input[name="waktu_pelaksanaan"]');
    const ketuaInput = document.querySelector('input[name="ketua_id"]');

    // Validation
    if (!programInput?.value) {
      showNotification('Pilih unit kerja terlebih dahulu', 'error');
      return;
    }
    if (!tanggalInput?.value) {
      showNotification('Isi tanggal pelaksanaan', 'error');
      return;
    }
    if (!ketuaInput?.value) {
      showNotification('Pilih ketua tim asesor', 'error');
      return;
    }

    try {
      const anggotaIdInput = document.querySelector('input[name="anggota_ids"]');
      const anggotaIds = anggotaIdInput?.value ? JSON.parse(anggotaIdInput.value) : [];

      const payload = {
        program_audit_id: programInput.value,
        waktu_pelaksanaan: tanggalInput.value,
        ketua_id: ketuaInput.value,
        anggota_ids: anggotaIds
      };

      const response = await fetch('/jadwal-audit', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify(payload)
      });

      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || 'Gagal menyimpan jadwal');
      }

      showNotification('Jadwal audit berhasil dibuat', 'success');
      closePopup(popupJadwal);
      
      // Reset form
      form.reset();
      document.querySelector('input[name="ketua_id"]').value = '';
      document.querySelector('input[name="anggota_ids"]').value = '';
      
      // Refresh table atau navigate
      setTimeout(() => {
        location.reload();
      }, 1000);

    } catch (error) {
      console.error('Error:', error);
      showNotification(error.message || 'Gagal menyimpan jadwal', 'error');
    }
  });

  // Close/Cancel handlers
  [btnCloseJadwal, btnCancelJadwal].forEach(btn => btn?.addEventListener('click', () => closePopup(popupJadwal)));
  [btnCloseAnggota, btnCancelAnggota].forEach(btn => btn?.addEventListener('click', () => closePopup(popupAnggota)));
  [btnCloseKetua, btnCancelKetua].forEach(btn => btn?.addEventListener('click', () => closePopup(popupKetua)));

  // Overlay click to close
  document.querySelectorAll('[data-popup-overlay]').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) {
        const parent = overlay.closest('div[id^="popup-"]');
        if (parent) closePopup(parent);
      }
    });
  });

  // ESC key to close
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      if (!popupKetua.classList.contains('hidden')) closePopup(popupKetua);
      else if (!popupAnggota.classList.contains('hidden')) closePopup(popupAnggota);
      else if (!popupJadwal.classList.contains('hidden')) closePopup(popupJadwal);
    }
  });
});

// Helper: Create missing elements
const createKetuaPopup = () => {
  const div = document.createElement('div');
  div.id = 'popup-ketua';
  div.className = 'hidden fixed inset-0 z-50 flex items-center justify-center';
  div.innerHTML = `
    <div data-popup-overlay class="absolute inset-0 bg-black/40"></div>
    <div role="dialog" class="relative bg-white rounded-2xl w-[730px] max-w-full mx-4 shadow-2xl">
      <div class="px-6 py-4 border-b flex justify-between items-center">
        <h2 id="popup-ketua-title" class="text-xl font-semibold">Pilih Ketua Tim</h2>
        <button id="btnCloseKetua" class="text-gray-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
      </div>
      <div class="px-6 py-6 max-h-96 overflow-auto">
        <div id="ketua-list"></div>
      </div>
      <div class="px-6 py-4 border-t flex justify-end gap-3">
        <button id="btnCancelKetua" class="px-4 py-2 border rounded-md">Batal</button>
        <button id="btnSimpanKetua" class="px-4 py-2 bg-green-600 text-white rounded-md">Simpan</button>
      </div>
    </div>
  `;
  document.body.appendChild(div);
  return div;
};

const createKetuaButton = () => {
  const btn = document.createElement('button');
  btn.id = 'btnPilihKetua';
  btn.type = 'button';
  btn.className = 'text-blue-600 hover:text-blue-800 underline text-sm';
  btn.textContent = '[Pilih]';
  return btn;
};

const createSimpanKetuaBtn = () => {
  const btn = document.createElement('button');
  btn.id = 'btnSimpanKetua';
  btn.type = 'button';
  btn.className = 'px-4 py-2 bg-green-600 text-white rounded-md';
  return btn;
};

const createKetuaNamaInput = () => {
  const input = document.createElement('input');
  input.type = 'hidden';
  input.name = 'ketua_nama';
  document.querySelector('form')?.appendChild(input);
  return input;
};

const createAnggotaIdsInput = () => {
  const input = document.createElement('input');
  input.type = 'hidden';
  input.name = 'anggota_ids';
  document.querySelector('form')?.appendChild(input);
  return input;
};
