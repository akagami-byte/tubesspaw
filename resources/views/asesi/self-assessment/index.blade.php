@extends('layouts.asesi')

@section('title', $title)

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>{{ $title }}</h2>
            <p class="text-muted">Daftar audit yang harus Anda isi self assessment</p>
        </div>
    </div>

    @if ($selfAssessments->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            Belum ada jadwal audit yang ditugaskan untuk Anda.
        </div>
    @else
        <div class="row">
            @foreach ($selfAssessments as $assessment)
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                {{ $assessment->jadwalAudit->programAudit->unit_kerja }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-2">
                                <strong>Program:</strong>
                                {{ $assessment->jadwalAudit->programAudit->standar }}
                            </p>
                            <p class="mb-2">
                                <strong>Jadwal Audit:</strong>
                                {{ $assessment->jadwalAudit->waktu_pelaksanaan->format('d M Y H:i') }}
                            </p>
                            <p class="mb-3">
                                <strong>Status:</strong>
                                <span class="badge 
                                    @if($assessment->status === 'draft') badge-warning
                                    @elseif($assessment->status === 'submitted') badge-info
                                    @elseif($assessment->status === 'verified') badge-success
                                    @endif
                                ">
                                    {{ ucfirst($assessment->status) }}
                                </span>
                            </p>

                            <p class="mb-3">
                                <strong>Pertanyaan Dijawab:</strong>
                                {{ $assessment->jawabanAssessments->count() }} / 
                                {{ $assessment->jadwalAudit->programAudit->pertanyaanAudits->where('status', 'aktif')->count() }}
                            </p>

                            @if ($assessment->status === 'draft' || $assessment->status === 'submitted')
                                <a href="{{ route('self-assessment.show', $assessment) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit"></i> Isi Jawaban
                                </a>
                            @else
                                <a href="{{ route('self-assessment.show', $assessment) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Lihat Hasil
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
    .card {
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border: none;
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
</style>
@endsection
