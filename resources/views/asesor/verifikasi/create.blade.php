@extends('layouts.asesor')

@section('title', $title)

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('verifikasi.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h2 class="mt-3">{{ $title }}</h2>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        Verifikasi untuk: 
                        <strong>{{ $selfAssessment->asesi->nama }}</strong>
                    </h5>
                </div>
                <div class="card-body">
                    <p>
                        <strong>Program:</strong>
                        {{ $program->standar }} - {{ $program->unit_kerja }}
                    </p>
                    <p>
                        <strong>Jadwal Audit:</strong>
                        {{ $selfAssessment->jadwalAudit->waktu_pelaksanaan->format('d M Y H:i') }}
                    </p>
                    <p>
                        <strong>Status Assessment:</strong>
                        <span class="badge badge-info">{{ ucfirst($selfAssessment->status) }}</span>
                    </p>

                    <hr>

                    <h6 class="font-weight-bold mb-3">Penilaian Jawaban</h6>

                    <form id="form-verifikasi" method="POST" action="{{ route('verifikasi.store', $selfAssessment) }}">
                        @csrf

                        @forelse ($verifikasiList as $item)
                            <div class="form-group border-bottom pb-3 mb-3">
                                <label class="font-weight-bold">
                                    {{ $loop->iteration }}. {{ $item->jawabanAssessment->pertanyaanAudit->pertanyaan ?? 'N/A' }}
                                </label>

                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        <p class="small text-muted">
                                            <strong>Target:</strong>
                                            {{ $item->target }}
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="small text-muted">
                                            <strong>Realisasi:</strong>
                                            {{ $item->realisasi }}
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="small text-muted">
                                            <strong>Persentase:</strong>
                                            {{ round(($item->realisasi / $item->target) * 100) }}%
                                        </p>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="small">Status Verifikasi</label>
                                    <select 
                                        name="verifikasi[{{ $loop->index }}][status]" 
                                        class="form-control @error('verifikasi.'.$loop->index.'.status') is-invalid @enderror"
                                        required
                                    >
                                        <option value="">-- Pilih Status --</option>
                                        <option value="lulus">Lulus</option>
                                        <option value="tidak_lulus">Tidak Lulus</option>
                                    </select>
                                    @error('verifikasi.'.$loop->index.'.status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="catatan_{{ $loop->index }}" class="small">Catatan Verifikasi</label>
                                    <textarea 
                                        id="catatan_{{ $loop->index }}"
                                        name="verifikasi[{{ $loop->index }}][catatan]"
                                        class="form-control"
                                        rows="2"
                                        placeholder="Catatan untuk jawaban ini (opsional)"
                                    ></textarea>
                                </div>

                                <!-- Hidden fields -->
                                <input type="hidden" name="verifikasi[{{ $loop->index }}][jawaban_assessment_id]" value="{{ $item->jawabanAssessment->id }}">
                            </div>
                        @empty
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                Tidak ada jawaban untuk diverifikasi.
                            </div>
                        @endforelse

                        @if ($verifikasiList->isNotEmpty())
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-success" id="btn-submit">
                                        <i class="fas fa-check"></i> Simpan Verifikasi
                                    </button>
                                    <a href="{{ route('verifikasi.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Batal
                                    </a>
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Informasi</h5>
                </div>
                <div class="card-body">
                    <p>
                        <strong>Total Pertanyaan:</strong>
                        {{ count($verifikasiList) }}
                    </p>
                    <p>
                        <strong>Asesi:</strong>
                        {{ $selfAssessment->asesi->nama }}
                    </p>
                    <p>
                        <strong>Unit Kerja:</strong>
                        {{ $selfAssessment->asesi->unit_kerja }}
                    </p>

                    <hr>

                    <p class="small text-muted">
                        <strong>Disubmit pada:</strong>
                        {{ $selfAssessment->submitted_at->format('d M Y H:i') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('btn-submit')?.addEventListener('click', function() {
    const form = document.getElementById('form-verifikasi');
    const formData = new FormData(form);

    fetch('{{ route('verifikasi.store', $selfAssessment) }}', {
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
            alert('✓ Verifikasi berhasil disimpan');
            window.location.href = '{{ route('verifikasi.index') }}';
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
