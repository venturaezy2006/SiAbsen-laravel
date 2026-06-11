@extends('layouts.app')

@section('title', 'SPP')
@section('subtitle', 'Tagihan dan pembayaran siswa')

@section('content')
<div class="grid gap-6 lg:grid-cols-[1fr_380px]">
    <div>
        <div class="rounded-lg bg-white border border-slate-200 p-5">
            <form class="grid gap-3 md:grid-cols-5" method="GET">
                <select name="bulan" class="rounded-lg border px-3 py-2"><option value="">Bulan</option>@foreach ($bulan as $n => $name)<option value="{{ $n }}" @selected(request('bulan') == $n)>{{ $name }}</option>@endforeach</select>
                <input name="tahun" value="{{ request('tahun') }}" placeholder="Tahun" class="rounded-lg border px-3 py-2">
                <select name="status" class="rounded-lg border px-3 py-2"><option value="">Status</option><option value="belum_lunas" @selected(request('status') === 'belum_lunas')>Belum lunas</option><option value="lunas" @selected(request('status') === 'lunas')>Lunas</option></select>
                <select name="kelas_id" class="rounded-lg border px-3 py-2"><option value="">Kelas</option>@foreach ($kelasOptions as $kelas)<option value="{{ $kelas->id }}" @selected(request('kelas_id') == $kelas->id)>{{ $kelas->nama_kelas }}</option>@endforeach</select>
                <button class="rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white">Filter</button>
            </form>
        </div>
        <div class="mt-5 rounded-lg bg-white border border-slate-200 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="p-3">Siswa</th><th>Periode</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($sppList as $spp)
                    <tr class="border-t">
                        <td class="p-3 font-semibold">{{ $spp->siswa?->nama_lengkap }}<div class="text-xs text-slate-400">{{ $spp->nis }} - {{ $spp->siswa?->kelas?->nama_kelas }}</div></td>
                        <td>{{ $bulan[$spp->periode_bulan] }} {{ $spp->periode_tahun }}</td>
                        <td>{{ $rupiah($spp->jumlah) }}</td>
                        <td>{{ str_replace('_', ' ', $spp->status) }}</td>
                        <td>
                            @if ($spp->status !== 'lunas')
                                <form method="POST" action="{{ route('spp.pay', $spp) }}" onsubmit="return confirm('Catat pembayaran tagihan ini?')">@csrf<button class="rounded bg-emerald-600 px-3 py-1.5 text-white">Bayar</button></form>
                            @else
                                <span class="text-slate-400">{{ $spp->tanggal_bayar?->format('Y-m-d') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400">Tidak ada tagihan.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="p-4">{{ $sppList->links() }}</div>
        </div>
    </div>

    <div class="rounded-lg bg-white border border-slate-200 p-5 h-fit">
        <h3 class="font-bold">Buat Tagihan</h3>
        <form class="mt-4 space-y-3" method="POST" action="{{ route('spp.store') }}">
            @csrf
            <select name="spp_type" class="w-full rounded-lg border px-3 py-2"><option value="single">Satu siswa</option><option value="kelas">Semua siswa di kelas</option></select>
            <select name="nis" class="w-full rounded-lg border px-3 py-2"><option value="">Pilih siswa</option>@foreach ($siswaOptions as $siswa)<option value="{{ $siswa->nis }}">{{ $siswa->nama_lengkap }} ({{ $siswa->nis }})</option>@endforeach</select>
            <select name="kelas_id" class="w-full rounded-lg border px-3 py-2"><option value="">Atau pilih kelas</option>@foreach ($kelasOptions as $kelas)<option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>@endforeach</select>
            <select name="periode_bulan" class="w-full rounded-lg border px-3 py-2">@foreach ($bulan as $n => $name)<option value="{{ $n }}" @selected(now()->month == $n)>{{ $name }}</option>@endforeach</select>
            <input name="periode_tahun" type="number" value="{{ now()->year }}" class="w-full rounded-lg border px-3 py-2">
            <input name="jumlah" type="number" value="{{ config('siabsen.spp_default') }}" class="w-full rounded-lg border px-3 py-2">
            <input name="jatuh_tempo" type="date" value="{{ now()->startOfMonth()->addDays(9)->format('Y-m-d') }}" class="w-full rounded-lg border px-3 py-2">
            <button class="w-full rounded-lg bg-blue-600 px-4 py-2 font-bold text-white">Buat Tagihan</button>
        </form>
    </div>
</div>
@endsection
