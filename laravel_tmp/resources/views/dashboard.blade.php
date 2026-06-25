@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan kehadiran dan tagihan')

@section('content')
<div class="mb-6 rounded-xl border border-blue-200 bg-blue-50 px-5 py-4 text-sm text-blue-900">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="font-semibold">Scan absensi dibuka di halaman khusus.</div>
            <div class="text-blue-700">Klik tombol di bawah untuk membuka kamera scan QR.</div>
        </div>
        <a href="{{ route('scan.index') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-500">
            Buka Scan Kiosk
        </a>
    </div>
</div>
<div class="grid gap-4 md:grid-cols-4">
    @foreach ([['Total Siswa', $totalSiswa], ['Hadir Hari Ini', $hadirHariIni], ['Terlambat', $terlambatHariIni], ['SPP Belum Lunas', $sppBelumLunas]] as [$label, $value])
        <div class="rounded-lg bg-white p-5 border border-slate-200">
            <div class="text-3xl font-extrabold">{{ number_format($value) }}</div>
            <div class="mt-1 text-sm text-slate-500">{{ $label }}</div>
        </div>
    @endforeach
</div>

<div class="mt-6 rounded-lg bg-white border border-slate-200">
    <div class="border-b border-slate-200 px-5 py-3 font-bold">Absensi Terbaru Hari Ini</div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="p-3">Siswa</th><th>Kelas</th><th>Mata Pelajaran</th><th>Status</th><th>Jam</th></tr></thead>
            <tbody>
            @forelse ($liveAbsensi as $row)
                <tr class="border-t"><td class="p-3 font-semibold">{{ $row->siswa?->nama_lengkap }}<div class="text-xs text-slate-400">{{ $row->nis }}</div></td><td>{{ $row->kelas?->nama_kelas }}</td><td>{{ $row->mataPelajaran?->nama_mapel }}</td><td>{{ ucfirst($row->status) }}</td><td>{{ substr($row->jam, 0, 5) }}</td></tr>
            @empty
                <tr><td colspan="5" class="p-6 text-center text-slate-400">Belum ada absensi hari ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
