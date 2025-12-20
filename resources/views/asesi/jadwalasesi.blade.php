@extends('layouts.asesi')

@section('content')
    <div class="w-full max-w-6xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Jadwal Audit</h2>
        
        <div class="border border-gray-200 rounded-xl shadow-sm bg-white overflow-hidden">
            
            <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row gap-4 justify-between items-center">
                <div class="relative w-full md:w-64">
                    <select class="w-full appearance-none border border-gray-300 rounded-lg px-4 py-2 text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#4338CA] focus:border-transparent bg-white">
                        <option>Tahun / Periode</option>
                        <option>2024</option>
                        <option>2025</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>

                <div class="relative w-full md:w-80">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" placeholder="Search" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#4338CA] focus:border-transparent">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#DCFCE7] text-gray-800 text-sm font-semibold">
                            <th class="px-6 py-4 w-20 text-center">No.</th>
                            <th class="px-6 py-4">Unit Kerja</th>
                            <th class="px-6 py-4 text-center">Tanggal Pelaksanaan</th>
                            <th class="px-6 py-4">Ketua Tim Asesor</th>
                            <th class="px-6 py-4">Tim Asesor</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-700">
                        @forelse ($jadwal as $item)
                        <tr class="border-b border-gray-50 hover:bg-gray-50">
                            <td class="px-6 py-4 text-center font-medium">{{ $loop->iteration }}.</td>
                            <td class="px-6 py-4">{{ $item->programAudit->unit_kerja }}</td>
                            <td class="px-6 py-4 text-center">{{ \Carbon\Carbon::parse($item->waktu_pelaksanaan)->format('d-m-Y') }}</td>
                            <td class="px-6 py-4">
                                {{ $item->asesors->where('pivot.posisi', 'ketua')->first()->nama ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->asesors->where('pivot.posisi', 'anggota')->pluck('nama')->join(', ') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Belum ada jadwal audit untuk unit kerja Anda.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
@endsection