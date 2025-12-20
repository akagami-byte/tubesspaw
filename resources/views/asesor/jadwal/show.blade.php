{{-- resources/views/asesor/jadwal/show.blade.php --}}
@extends('layouts.asesor')

@section('content')
<div class="min-h-screen bg-gray-50 p-6">
  <div class="max-w-4xl mx-auto">
    <header class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-semibold text-gray-800">Detail Jadwal Audit</h1>
        <p class="text-sm text-gray-500">Informasi lengkap jadwal dan tim asesor</p>
      </div>
      <a href="{{ route('jadwal-audit.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
        Kembali
      </a>
    </header>

    <div class="bg-white shadow rounded-lg p-6">
      <!-- Jadwal Information -->
      <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Jadwal</h2>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <p class="text-sm text-gray-500">Program Audit</p>
            <p class="text-base font-medium text-gray-800">{{ $jadwal->programAudit->nama ?? '-' }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Unit Kerja</p>
            <p class="text-base font-medium text-gray-800">{{ $jadwal->programAudit->unit_kerja ?? '-' }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Tahun Audit</p>
            <p class="text-base font-medium text-gray-800">{{ $jadwal->programAudit->tahun ?? '-' }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Status</p>
            <p class="text-base font-medium">
              <span class="px-3 py-1 rounded text-sm
                @if($jadwal->status === 'scheduled') bg-blue-100 text-blue-800
                @elseif($jadwal->status === 'completed') bg-green-100 text-green-800
                @elseif($jadwal->status === 'draft') bg-yellow-100 text-yellow-800
                @elseif($jadwal->status === 'cancelled') bg-red-100 text-red-800
                @else bg-gray-100 text-gray-800 @endif">
                {{ ucfirst($jadwal->status) }}
              </span>
            </p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Waktu Pelaksanaan</p>
            <p class="text-base font-medium text-gray-800">
              {{ $jadwal->waktu_pelaksanaan ? $jadwal->waktu_pelaksanaan->format('d M Y H:i') : '-' }}
            </p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Deskripsi</p>
            <p class="text-base font-medium text-gray-800">{{ $jadwal->deskripsi ?? '-' }}</p>
          </div>
        </div>
      </div>

      <!-- Tim Asesor -->
      <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Tim Asesor</h2>
        @php
          $ketua = $jadwal->getKetuaTim();
          $anggota = $jadwal->getAnggotaTim();
        @endphp
        
        @if($ketua)
          <div class="mb-4 p-4 bg-blue-50 rounded border border-blue-200">
            <p class="text-sm text-gray-600 mb-1"><strong>Ketua Tim:</strong></p>
            <p class="text-base text-gray-800">{{ $ketua->nama }}</p>
            <p class="text-sm text-gray-500">{{ $ketua->email }}</p>
          </div>
        @else
          <div class="mb-4 p-4 bg-yellow-50 rounded border border-yellow-200">
            <p class="text-sm text-yellow-800">Ketua tim belum ditentukan</p>
          </div>
        @endif

        @if($anggota->count() > 0)
          <div class="p-4 bg-green-50 rounded border border-green-200">
            <p class="text-sm text-gray-600 mb-3"><strong>Anggota Tim:</strong></p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
              @foreach($anggota as $member)
                <div class="p-2 bg-white rounded border border-gray-200">
                  <p class="text-base text-gray-800">{{ $member->nama }}</p>
                  <p class="text-sm text-gray-500">{{ $member->email }}</p>
                </div>
              @endforeach
            </div>
          </div>
        @else
          <div class="p-4 bg-yellow-50 rounded border border-yellow-200">
            <p class="text-sm text-yellow-800">Anggota tim belum ditambahkan</p>
          </div>
        @endif
      </div>

      <!-- Audit Questions -->
      <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Pertanyaan Audit</h2>
        @php
          $pertanyaan = $jadwal->programAudit->pertanyaanAudits ?? collect();
        @endphp
        
        @if($pertanyaan->count() > 0)
          <div class="overflow-x-auto">
            <table class="w-full text-sm">
              <thead class="bg-gray-100">
                <tr>
                  <th class="px-4 py-2 text-left text-gray-700">No</th>
                  <th class="px-4 py-2 text-left text-gray-700">Pertanyaan</th>
                  <th class="px-4 py-2 text-left text-gray-700">Target</th>
                  <th class="px-4 py-2 text-left text-gray-700">Status</th>
                </tr>
              </thead>
              <tbody>
                @foreach($pertanyaan as $index => $item)
                  <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $index + 1 }}</td>
                    <td class="px-4 py-2">{{ Str::limit($item->pertanyaan, 60) }}</td>
                    <td class="px-4 py-2">
                      <span class="px-2 py-1 rounded text-xs bg-blue-100 text-blue-800">
                        {{ $item->target }}
                      </span>
                    </td>
                    <td class="px-4 py-2">
                      <span class="px-2 py-1 rounded text-xs
                        @if($item->status === 'aktif') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($item->status) }}
                      </span>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <div class="p-4 bg-yellow-50 rounded border border-yellow-200">
            <p class="text-sm text-yellow-800">Belum ada pertanyaan audit untuk program ini</p>
          </div>
        @endif
      </div>

      <!-- Self Assessments -->
      <div>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Self Assessment</h2>
        @php
          $selfAssessments = $jadwal->selfAssessments ?? collect();
        @endphp
        
        @if($selfAssessments->count() > 0)
          <div class="space-y-3">
            @foreach($selfAssessments as $assessment)
              <div class="p-4 border rounded hover:bg-gray-50">
                <div class="flex items-center justify-between">
                  <div>
                    <p class="font-medium text-gray-800">{{ $assessment->asesi->name ?? 'Unknown' }}</p>
                    <p class="text-sm text-gray-500">
                      Status:
                      <span class="px-2 py-0.5 rounded text-xs
                        @if($assessment->status === 'draft') bg-gray-100 text-gray-800
                        @elseif($assessment->status === 'submitted') bg-yellow-100 text-yellow-800
                        @elseif($assessment->status === 'verified') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($assessment->status) }}
                      </span>
                    </p>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @else
          <div class="p-4 bg-yellow-50 rounded border border-yellow-200">
            <p class="text-sm text-yellow-800">Belum ada self assessment untuk jadwal ini</p>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
