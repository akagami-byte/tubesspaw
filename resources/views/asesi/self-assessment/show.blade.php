@extends('layouts.asesi')

@section('title', $title)

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('self-assessment.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h2 class="mt-3">{{ $title }}</h2>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Error!</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        Program: {{ $selfAssessment->jadwalAudit->programAudit->standar }}
                        - {{ $selfAssessment->jadwalAudit->programAudit->unit_kerja }}
                    </h5>
                </div>
                <div class="card-body">
                    <p>
                        <strong>Jadwal Audit:</strong>
                        {{ $selfAssessment->jadwalAudit->waktu_pelaksanaan->format('d M Y H:i') }}
                    </p>
                    <p>
                        <strong>Status:</strong>
                        <span class="badge 
                            @if($selfAssessment->status === 'draft') badge-warning
                            @elseif($selfAssessment->status === 'submitted') badge-info
                            @elseif($selfAssessment->status === 'verified') badge-success
                            @endif
                        ">
                            {{ ucfirst($selfAssessment->status) }}
                        </span>
                    </p>

                    @if ($isSubmitted)
                        <div class="alert alert-info">
                            <i class="fas fa-lock"></i>
                            Self Assessment ini sudah disubmit. Menunggu verifikasi dari asesor.
                        </div>
                    @endif
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Pertanyaan dan Jawaban</h5>
                </div>
                <div class="card-body">
                    <form id="form-jawaban" method="POST" action="{{ route('self-assessment.store', $selfAssessment) }}">
                        @csrf
                        
                        @forelse ($pertanyaan as $item)
                            <div class="form-group mb-4">
                                <label class="font-weight-bold">
                                    {{ $loop->iteration }}. {{ $item->pertanyaan }}
                                </label>
                                
                                @if ($item->catatan)
                                    <p class="text-muted small">{{ $item->catatan }}</p>
                                @endif

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="small">Target (dari Asesor): <strong>{{ $item->target }}</strong></label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="realisasi_{{ $item->id }}" class="small">Realisasi (Jawaban Anda)</label>
                                            <input 
                                                type="number" 
                                                id="realisasi_{{ $item->id }}"
                                                name="jawaban[{{ $loop->index }}][realisasi]"
                                                class="form-control @error('jawaban.'.$loop->index.'.realisasi') is-invalid @enderror"
                                                min="0"
                                                max="100"
                                                value="{{ $jawaban[$item->id]->realisasi ?? 0 }}"
                                                {{ $isSubmitted ? 'disabled' : '' }}
                                                required
                                            >
                                            <small class="form-text text-muted">0-100</small>
                                            @error('jawaban.'.$loop->index.'.realisasi')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-2">
                                    <label for="catatan_{{ $item->id }}" class="small">Catatan/Keterangan</label>
                                    <textarea 
                                        id="catatan_{{ $item->id }}"
                                        name="jawaban[{{ $loop->index }}][catatan]"
                                        class="form-control @error('jawaban.'.$loop->index.'.catatan') is-invalid @enderror"
                                        rows="2"
                                        {{ $isSubmitted ? 'disabled' : '' }}
                                    >{{ $jawaban[$item->id]->catatan ?? '' }}</textarea>
                                    @error('jawaban.'.$loop->index.'.catatan')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Hidden field untuk pertanyaan ID -->
                                <input type="hidden" name="jawaban[{{ $loop->index }}][pertanyaan_id]" value="{{ $item->id }}">

                                <hr>
                            </div>
                        @empty
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                Belum ada pertanyaan untuk program audit ini.
                            </div>
                        @endforelse

                        @if (!$isSubmitted && $pertanyaan->isNotEmpty())
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-success" id="btn-save">
                                        <i class="fas fa-save"></i> Simpan Jawaban
                                    </button>
                                    <button type="button" class="btn btn-primary" id="btn-submit">
                                        <i class="fas fa-check"></i> Submit Assessment
                                    </button>
                                    <a href="{{ route('self-assessment.index') }}" class="btn btn-secondary">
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
                        {{ $pertanyaan->count() }}
                    </p>
                    <p>
                        <strong>Sudah Dijawab:</strong>
                        {{ $jawaban->count() }}
                    </p>
                    <p>
                        <strong>Belum Dijawab:</strong>
                        {{ $pertanyaan->count() - $jawaban->count() }}
                    </p>

                    @if ($selfAssessment->submitted_at)
                        <hr>
                        <p class="small text-muted">
                            <strong>Disubmit Pada:</strong>
                            {{ $selfAssessment->submitted_at->format('d M Y H:i') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('btn-save')?.addEventListener('click', function() {
    const form = document.getElementById('form-jawaban');
    const formData = new FormData(form);

    fetch('{{ route('self-assessment.store', $selfAssessment) }}', {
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
            alert('✓ Jawaban berhasil disimpan');
        } else {
            alert('✗ Gagal menyimpan: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan: ' + error.message);
    });
});

document.getElementById('btn-submit')?.addEventListener('click', function() {
    if (!confirm('Apakah Anda yakin ingin submit? Anda tidak bisa mengubah jawaban setelah submit.')) {
        return;
    }

    fetch('{{ route('self-assessment.update', $selfAssessment) }}', {
        method: 'PUT',
        headers: {
            'X-CSRF-Token': document.querySelector('input[name="_token"]').value,
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✓ ' + data.message);
            location.reload();
        } else {
            alert('✗ Gagal submit: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan: ' + error.message);
    });
});
</script>

<style>
    .card {
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border: none;
    }

    label.small {
        color: #666;
        margin-bottom: 5px;
    }

    label.font-weight-bold {
        color: #333;
    }
</style>
@endsection
