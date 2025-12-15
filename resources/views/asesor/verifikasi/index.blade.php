<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Verifikasi - BPJS Kesehatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-800">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-green-500 text-white flex flex-col shadow-xl z-20 hidden md:flex">
             <div class="p-6 flex flex-col items-center border-b border-green-400">
                <h3 class="font-semibold text-lg">Asesor</h3>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-white hover:bg-green-600 rounded-lg transition">Dashboard</a>
                <a href="{{ route('verifikasi.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium bg-white text-green-700 rounded-lg shadow-sm">Verifikasi Assessment</a>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
            <header class="h-16 bg-indigo-700 flex items-center justify-between px-6 shadow-md z-10 shrink-0">
                <h1 class="text-white text-lg font-semibold tracking-wide">Daftar Self Assessment (Perlu Verifikasi)</h1>
            </header>

            <main class="flex-1 overflow-y-auto bg-gray-100 p-4 md:p-8 relative">
                <div class="max-w-7xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h2 class="text-lg font-semibold text-gray-800">Antrean Verifikasi</h2>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/50 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                                    <th class="px-6 py-4 font-medium">Tanggal Submit</th>
                                    <th class="px-6 py-4 font-medium">Asesi</th>
                                    <th class="px-6 py-4 font-medium">Unit Kerja</th>
                                    <th class="px-6 py-4 font-medium">Status</th>
                                    <th class="px-6 py-4 font-medium text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($assessments as $item)
                                <tr class="hover:bg-gray-50 transition-colors group">
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $item->submitted_at ? \Carbon\Carbon::parse($item->submitted_at)->format('d M Y H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->asesi->nama }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->asesi->npp }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $item->jadwalAudit->programAudit->unit_kerja }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            {{ $item->status == 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('verifikasi.create', $item->id) }}" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                            {{ $item->status == 'verified' ? 'Edit Verifikasi' : 'Verifikasi' }}
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">
                                        Belum ada self assessment yang perlu diverifikasi.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                     <div class="px-6 py-4 border-t border-gray-100">
                        {{ $assessments->links() }}
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>