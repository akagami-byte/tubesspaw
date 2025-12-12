@extends('layouts.asesor')

@section('title', $title)

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <a href="{{ route('program-audit.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali ke Program
            </a>
            <h2 class="mt-3">{{ $title }}</h2>
            <p class="text-muted">Program: <strong>{{ $program->unit_kerja }}</strong></p>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('pertanyaan-audit.create', $program) }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Pertanyaan
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if ($pertanyaan->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            Belum ada pertanyaan. Buat pertanyaan terlebih dahulu sebelum membuat jadwal audit.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th width="50%">Pertanyaan</th>
                        <th width="10%">Target</th>
                        <th width="15%">Status</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pertanyaan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ Str::limit($item->pertanyaan, 50) }}</strong>
                                @if ($item->catatan)
                                    <br>
                                    <small class="text-muted">{{ $item->catatan }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $item->target }}</span>
                            </td>
                            <td>
                                <span class="badge @if($item->status === 'aktif') badge-success @else badge-danger @endif">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pertanyaan-audit.edit', [$program, $item]) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-sm btn-danger" onclick="deletePertanyaan({{ $item->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada pertanyaan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>

<script>
function deletePertanyaan(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus pertanyaan ini?')) {
        return;
    }

    fetch(`/program-audit/{{ $program->id }}/pertanyaan/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-Token': document.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✓ Pertanyaan berhasil dihapus');
            location.reload();
        } else {
            alert('✗ Gagal: ' + data.message);
        }
    })
    .catch(error => alert('Error: ' + error.message));
}
</script>
@endsection
