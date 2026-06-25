<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiAbsen')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900">
<div class="min-h-screen flex">
    <aside class="w-64 bg-slate-950 text-slate-300 hidden md:flex flex-col fixed inset-y-0">
        <div class="p-5 border-b border-slate-800">
            <div class="text-xl font-extrabold text-white">SiAbsen</div>
            <div class="text-xs text-slate-500">{{ config('siabsen.nama_sekolah') }}</div>
        </div>
        <nav class="flex-1 p-3 space-y-1 text-sm">
            @php
                $role = auth()->user()?->role;
                $links = [
                    ['Dashboard', route('dashboard'), 'dashboard', ['admin', 'guru']],
                    ['Siswa', route('siswa.index'), 'siswa.*', ['admin']],
                    ['Kelas', route('kelas.index'), 'kelas.*', ['admin']],
                    ['Guru', route('guru.index'), 'guru.*', ['admin']],
                    ['Mata Pelajaran', route('mata-pelajaran.index'), 'mata-pelajaran.*', ['admin', 'guru']],
                    ['Absensi', route('absensi.index'), 'absensi.*', ['admin', 'guru']],
                    ['SPP', route('spp.index'), 'spp.*', ['admin']],
                    ['Scan Kiosk', route('scan.index'), 'scan.*', ['admin', 'guru']],
                ];
            @endphp
            @foreach ($links as [$label, $url, $pattern, $roles])
                @if (in_array($role, $roles))
                    <a href="{{ $url }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs($pattern) ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}">{{ $label }}</a>
                @endif
            @endforeach
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="p-4 border-t border-slate-800">
            @csrf
            <button class="w-full rounded-lg bg-rose-600 px-3 py-2 text-sm font-semibold text-white">Keluar</button>
        </form>
    </aside>
    <main class="flex-1 md:ml-64">
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold">@yield('title')</h1>
                <p class="text-xs text-slate-500">@yield('subtitle')</p>
            </div>
            <div class="text-sm text-slate-500">{{ auth()->user()?->nama_lengkap }}</div>
        </header>
        <section class="p-6">
            @if (session('status'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif
            @yield('content')
        </section>
    </main>
</div>
</body>
</html>
