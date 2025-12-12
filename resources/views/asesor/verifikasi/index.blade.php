@extends('layouts.asesor')

@section('content')
<div class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ $title }}</h1>
            <p class="text-gray-600 mt-2">Verifikasi self assessment yang telah disubmit oleh asesi</p>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <!-- Filter Section -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <form method="GET" action="{{ route('verifikasi.index') }}" class="flex gap-4 flex-wrap">
                <div class="flex-1 min-w-200">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Program Audit</label>
                    <select name="program_audit_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">-- Semua Program --</option>
                        @foreach ($programs as $prog)
                            <option value="{{ $prog->id }}" {{ request('program_audit_id') == $prog->id ? 'selected' : '' }}>
                                {{ $prog->nama }} - {{ $prog->unit_kerja }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1 min-w-200">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">-- Semua Status --</option>
                        <option value="belum_verifikasi" {{ request('status') == 'belum_verifikasi' ? 'selected' : '' }}>Belum Verifikasi</option>
                        <option value="lulus" {{ request('status') == 'lulus' ? 'selected' : '' }}>Lulus</option>
                        <option value="tidak_lulus" {{ request('status') == 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium transition">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Verifikasi List -->
        @if ($verifikasi->isEmpty())
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                <p class="text-yellow-800 font-medium">Tidak ada self assessment yang perlu diverifikasi.</p>
            </div>
        @else
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-green-400 to-green-500 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Asesi</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Program</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Pertanyaan</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold">Target (%)</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold">Realisasi (%)</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold">Persentase</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($verifikasi as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-gray-900">{{ $item->jawabanAssessment->selfAssessment->asesi->nama }}</p>
                                    <p class="text-sm text-gray-500">{{ $item->jawabanAssessment->selfAssessment->asesi->email }}</p>
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    <p class="font-medium">{{ $item->programAudit->nama }}</p>
                                    <p class="text-sm text-gray-500">{{ $item->programAudit->unit_kerja }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-gray-700 line-clamp-2">{{ Str::limit($item->jawabanAssessment->pertanyaanAudit->pertanyaan, 50) }}</p>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                        {{ $item->target }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800">
                                        {{ $item->realisasi }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <p class="font-semibold text-gray-900">{{ $item->persentase }}%</p>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusClass = match($item->status) {
                                            'belum_verifikasi' => 'bg-gray-100 text-gray-800',
                                            'lulus' => 'bg-green-100 text-green-800',
                                            'tidak_lulus' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800'
                                        };
                                        $statusLabel = match($item->status) {
                                            'belum_verifikasi' => 'Belum Verifikasi',
                                            'lulus' => 'Lulus',
                                            'tidak_lulus' => 'Tidak Lulus',
                                            default => 'Unknown'
                                        };
                                    @endphp
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('verifikasi.show', $item) }}" class="inline-flex items-center gap-1 px-3 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm font-medium transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Lihat
                                        </a>
                                        @if ($item->status === 'belum_verifikasi')
                                            <a href="{{ route('verifikasi.show', $item) }}" class="inline-flex items-center gap-1 px-3 py-2 bg-teal-500 text-white rounded hover:bg-teal-600 text-sm font-medium transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                Verifikasi
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t bg-gray-50 flex justify-center">
                    {{ $verifikasi->render() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
