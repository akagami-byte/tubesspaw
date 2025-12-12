@extends('layouts.asesor')

@section('title', $title)

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <a href="{{ route('pertanyaan-audit.index', $program) }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h2 class="mt-3">{{ $title }}</h2>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Program: {{ $program->unit_kerja }}</h5>
                </div>
                <div class="card-body">
                    <form id="form-pertanyaan" method="POST" action="{{ route('pertanyaan-audit.update', [$program, $pertanyaan]) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="pertanyaan" class="font-weight-bold">Pertanyaan <span class="text-danger">*</span></label>
                            <textarea 
                                id="pertanyaan" 
                                name="pertanyaan" 
                                class="form-control @error('pertanyaan') is-invalid @enderror"
                                rows="4"
                                placeholder="Masukkan pertanyaan audit..."
                                required
                            >{{ old('pertanyaan', $pertanyaan->pertanyaan) }}</textarea>
                            @error('pertanyaan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="target" class="font-weight-bold">Target <span class="text-danger">*</span></label>
                            <input 
                                type="number" 
                                id="target" 
                                name="target" 
                                class="form-control @error('target') is-invalid @enderror"
                                min="1" 
                                max="100"
                                placeholder="Masukkan target (1-100)"
                                value="{{ old('target', $pertanyaan->target) }}"
                                required
                            >
                            <small class="form-text text-muted">Target yang diharapkan dari Asesi (skala 0-100)</small>
                            @error('target')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="catatan" class="font-weight-bold">Catatan</label>
                            <textarea 
                                id="catatan" 
                                name="catatan" 
                                class="form-control @error('catatan') is-invalid @enderror"
                                rows="2"
                                placeholder="Catatan tambahan untuk pertanyaan (opsional)"
                            >{{ old('catatan', $pertanyaan->catatan) }}</textarea>
                            @error('catatan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status" class="font-weight-bold">Status</label>
                            <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="aktif" {{ old('status', $pertanyaan->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status', $pertanyaan->status) === 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-success" id="btn-save">
                                    <i class="fas fa-save"></i> Perbarui
                                </button>
                                <a href="{{ route('pertanyaan-audit.index', $program) }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('btn-save')?.addEventListener('click', function() {
    const form = document.getElementById('form-pertanyaan');
    const formData = new FormData(form);

    fetch('{{ route('pertanyaan-audit.update', [$program, $pertanyaan]) }}', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✓ Pertanyaan berhasil diperbarui');
            window.location.href = '{{ route('pertanyaan-audit.index', $program) }}';
        } else if (data.errors) {
            let errorMsg = 'Validasi gagal:\n';
            for (let field in data.errors) {
                errorMsg += '- ' + data.errors[field][0] + '\n';
            }
            alert(errorMsg);
        } else {
            alert('✗ Gagal: ' + data.message);
        }
    })
    .catch(error => alert('Error: ' + error.message));
});
</script>
@endsection
