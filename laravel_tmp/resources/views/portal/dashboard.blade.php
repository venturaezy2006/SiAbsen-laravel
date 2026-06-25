<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Siswa - SiAbsen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-200">
<header class="flex items-center justify-between border-b border-slate-800 px-6 py-4">
    <div>
        <div class="font-extrabold text-white">Portal Siswa</div>
        <div class="text-xs text-slate-500">{{ config('siabsen.nama_sekolah') }}</div>
    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="rounded-lg bg-rose-600 px-3 py-2 text-sm font-semibold text-white">Keluar</button>
    </form>
</header>
<main class="mx-auto max-w-6xl p-6">
    @if (session('status'))
        <div class="mb-4 rounded-lg bg-emerald-500/15 px-4 py-3 text-sm text-emerald-300">{{ session('status') }}</div>
    @endif
    <section class="rounded-xl border border-slate-800 bg-slate-900 p-6">
        <div class="flex items-center gap-4">
            @if ($siswa->foto)
                <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto {{ $siswa->nama_lengkap }}" class="h-16 w-16 rounded-full object-cover ring-2 ring-slate-700">
            @else
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-800 text-sm text-slate-500 ring-2 ring-slate-700">N/A</div>
            @endif
            <div>
                <h1 class="text-2xl font-extrabold text-white">{{ $siswa->nama_lengkap }}</h1>
                <p class="mt-1 text-sm text-slate-400">NIS {{ $siswa->nis }} - {{ $siswa->kelas?->nama_kelas }} - Wali {{ $siswa->kelas?->wali_kelas }}</p>
            </div>
        </div>
        <div class="mt-4 rounded-lg bg-white p-4 text-slate-950 inline-block">
            <div id="qr"></div>
            <div class="mt-2 text-center text-xs font-bold">{{ $siswa->nis }}</div>
        </div>
    </section>

    <section class="mt-6 grid gap-4 md:grid-cols-4">
        @foreach ($counts as $label => $value)
            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5 text-center">
                <div class="text-3xl font-extrabold text-white">{{ $value }}</div>
                <div class="mt-1 text-xs uppercase tracking-wide text-slate-500">{{ $label }}</div>
            </div>
        @endforeach
    </section>

    <section class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-800 bg-slate-900 overflow-hidden">
            <div class="border-b border-slate-800 px-5 py-3 font-bold text-white">Riwayat Absensi</div>
            <table class="w-full text-sm">
                <thead class="bg-slate-950 text-left text-slate-500"><tr><th class="p-3">Tanggal</th><th>Jam</th><th>Mata Pelajaran</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($siswa->absensi as $row)
                    <tr class="border-t border-slate-800"><td class="p-3">{{ $row->tanggal->format('Y-m-d') }}</td><td>{{ substr($row->jam, 0, 5) }}</td><td>{{ $row->mataPelajaran?->nama_mapel }}</td><td>{{ ucfirst($row->status) }}</td></tr>
                @empty
                    <tr><td colspan="4" class="p-6 text-center text-slate-500">Belum ada catatan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="rounded-xl border border-slate-800 bg-slate-900 overflow-hidden">
            <div class="border-b border-slate-800 px-5 py-3 font-bold text-white">Tagihan SPP</div>
            <table class="w-full text-sm">
                <thead class="bg-slate-950 text-left text-slate-500"><tr><th class="p-3">Periode</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($siswa->spp as $spp)
                    <tr class="border-t border-slate-800">
                        <td class="p-3">{{ $bulan[$spp->periode_bulan] }} {{ $spp->periode_tahun }}</td>
                        <td>{{ $rupiah($spp->jumlah) }}</td>
                        <td>{{ str_replace('_', ' ', $spp->status) }}</td>
                        <td>
                            @if ($spp->status !== 'lunas')
                                <form method="POST" action="{{ route('portal.spp.pay', $spp) }}">@csrf<button class="rounded bg-emerald-600 px-3 py-1.5 text-white">Bayar</button></form>
                            @else
                                <span class="text-slate-500">{{ $spp->tanggal_bayar?->format('Y-m-d') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-6 text-center text-slate-500">Tidak ada tagihan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById('qr'), { text: '{{ $siswa->nis }}', width: 160, height: 160 });
</script>
</body>
</html>
