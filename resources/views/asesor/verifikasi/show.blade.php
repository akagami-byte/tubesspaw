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

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Detail Verifikasi</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p>
                                <strong>Asesi:</strong>
                                {{ $verifikasi->jawabanAssessment->selfAssessment->asesi->nama }}
                            </p>
                            <p>
                                <strong>Program:</strong>
                                {{ $verifikasi->programAudit->standar }} - {{ $verifikasi->programAudit->unit_kerja }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p>
                                <strong>Pertanyaan:</strong>
                                {{ Str::limit($verifikasi->jawabanAssessment->pertanyaanAudit->pertanyaan, 50) }}
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <p class="text-center">
                                <strong class="d-block">Target</strong>
                                <span class="badge badge-info" style="font-size: 1.2em; padding: 10px;">
                                    {{ $verifikasi->target }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p class="text-center">
                                <strong class="d-block">Realisasi</strong>
                                <span class="badge badge-warning" style="font-size: 1.2em; padding: 10px;">
                                    {{ $verifikasi->realisasi }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p class="text-center">
                                <strong class="d-block">Persentase</strong>
                                <span class="badge badge-secondary" style="font-size: 1.2em; padding: 10px;">
                                    {{ $verifikasi->persentase }}%
                                </span>
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <p>
                                <strong>Status Verifikasi:</strong>
                                <span class="badge 
                                    @if($verifikasi->status === 'belum_verifikasi') badge-secondary
                                    @elseif($verifikasi->status === 'lulus') badge-success
                                    @else badge-danger
                                    @endif
                                ">
                                    {{ $verifikasi->statusLabelAttribute }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            @if ($verifikasi->verified_by)
                                <p>
                                    <strong>Diverifikasi oleh:</strong>
                                    {{ $verifikasi->verifiedBy->nama }}
                                </p>
                                <p>
                                    <strong>Tanggal Verifikasi:</strong>
                                    {{ $verifikasi->verified_at->format('d M Y H:i') }}
                                </p>
                            @else
                                <p class="text-muted">Belum diverifikasi</p>
                            @endif
                        </div>
                    </div>

                    @if ($verifikasi->catatan)
                        <hr>
                        <p>
                            <strong>Catatan Verifikasi:</strong>
                        </p>
                        <p class="alert alert-light">{{ $verifikasi->catatan }}</p>
                    @endif

                    @if ($verifikasi->status === 'belum_verifikasi')
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-warning" onclick="editVerifikasi()">
                                    <i class="fas fa-edit"></i> Edit Verifikasi
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Jawaban Asesi</h5>
                </div>
                <div class="card-body">
                    <p>
                        <strong>Pertanyaan:</strong>
                    </p>
                    <p class="alert alert-light">
                        {{ $verifikasi->jawabanAssessment->pertanyaanAudit->pertanyaan }}
                    </p>

                    @if ($verifikasi->jawabanAssessment->catatan)
                        <p>
                            <strong>Catatan Asesi:</strong>
                        </p>
                        <p class="alert alert-light">
                            {{ $verifikasi->jawabanAssessment->catatan }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function editVerifikasi() {
    alert('Edit mode - coming soon');
}
</script>
@endsection
