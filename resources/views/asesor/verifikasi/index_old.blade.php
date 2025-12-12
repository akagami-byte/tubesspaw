@extends('layouts.asesor')

@section('title', $title)

@section('content')
<div class="container-fluid mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>{{ $title }}</h2>
            <p class="text-muted">Verifikasi self assessment yang telah disubmit oleh asesi</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('verifikasi.index') }}" class="form-inline">
                <div class="form-group mr-3">
                    <label for="program_id" class="mr-2">Program Audit:</label>
                    <select name="program_audit_id" id="program_id" class="form-control">
                        <option value="">-- Semua Program --</option>
                        @foreach ($programs as $prog)
                            <option value="{{ $prog->id }}" {{ request('program_audit_id') == $prog->id ? 'selected' : '' }}>
                                {{ $prog->unit_kerja }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mr-3">
                    <label for="status" class="mr-2">Status:</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">-- Semua Status --</option>
                        <option value="belum_verifikasi" {{ request('status') == 'belum_verifikasi' ? 'selected' : '' }}>Belum Verifikasi</option>
                        <option value="lulus" {{ request('status') == 'lulus' ? 'selected' : '' }}>Lulus</option>
                        <option value="tidak_lulus" {{ request('status') == 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
            </form>
        </div>
    </div>

    <!-- Verifikasi List -->
    @if ($verifikasi->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            Tidak ada self assessment yang perlu diverifikasi.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="15%">Asesi</th>
                        <th width="20%">Program</th>
                        <th width="15%">Pertanyaan</th>
                        <th width="10%">Target</th>
                        <th width="10%">Realisasi</th>
                        <th width="10%">%</th>
                        <th width="10%">Status</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($verifikasi as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->jawabanAssessment->selfAssessment->asesi->nama }}</strong>
                            </td>
                            <td>
                                {{ $item->programAudit->unit_kerja }}
                            </td>
                            <td>
                                {{ Str::limit($item->jawabanAssessment->pertanyaanAudit->pertanyaan, 30) }}
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $item->target }}</span>
                            </td>
                            <td>
                                <span class="badge badge-warning">{{ $item->realisasi }}</span>
                            </td>
                            <td>
                                <strong>{{ $item->persentase }}%</strong>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($item->status === 'belum_verifikasi') badge-secondary
                                    @elseif($item->status === 'lulus') badge-success
                                    @else badge-danger
                                    @endif
                                ">
                                    {{ $item->statusLabelAttribute }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('verifikasi.show', $item) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if ($item->status === 'belum_verifikasi')
                                    <button class="btn btn-sm btn-warning" onclick="editVerifikasi({{ $item->id }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $verifikasi->render() }}
        </div>
    @endif
</div>

<script>
function editVerifikasi(id) {
    // Buka modal atau redirect ke edit page
    alert('Edit verifikasi ID: ' + id);
}
</script>
@endsection
