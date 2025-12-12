<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Asesor | {{ $title ?? '' }}</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 flex">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-green-600 text-white min-h-screen p-4">
        <h2 class="text-xl font-semibold mb-6">Asesor Panel</h2>

        <nav class="flex flex-col gap-3">
            <a href="{{ route('dashboard') }}" class="hover:bg-green-700 px-3 py-2 rounded">Dashboard</a>
            <a href="{{ route('program-audit.index') }}" class="hover:bg-green-700 px-3 py-2 rounded">Program Audit</a>
            <a href="{{ route('jadwal-audit.index') }}" class="hover:bg-green-700 px-3 py-2 rounded">Jadwal Audit</a>
            <a href="{{ route('verifikasi.index') }}" class="hover:bg-green-700 px-3 py-2 rounded">Verifikasi Self Assessment</a>
            <a href="{{ route('logout') }}" class="mt-auto hover:bg-green-700 px-3 py-2 rounded">Logout</a>
        </nav>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

</body>
</html>
