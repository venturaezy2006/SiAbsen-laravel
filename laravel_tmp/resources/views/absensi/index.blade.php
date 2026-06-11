@extends('layouts.app')

@section('title', 'Absensi')
@section('subtitle', 'Laporan dan export ke CSV')

@section('content')
<div class="rounded-lg bg-white border border-slate-200 p-5">
    <form class="grid gap-3 md:grid-cols-[180px_180px_220px_auto_auto]" method="GET">
        <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-lg border px-3 py-2">
        <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-lg border px-3 py-2">
        <select name="kelas_id" class="rounded-lg border px-3 py-2">
            <option value="">Semua kelas</option>
            @foreach ($kelasOptions as $kelas)
                <option value="{{ $kelas->id }}" @selected($kelasFilter == $kelas->id)>{{ $kelas->nama_kelas }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white">Filter</button>
        <a class="rounded-lg bg-emerald-600 px-4 py-2 text-center font-semibold text-white" href="{{ route('absensi.export', request()->query()) }}">Export CSV</a>
    </form>
</div>
<div class="mt-5 rounded-lg bg-white border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="p-3">Tanggal</th><th>Jam</th><th>NIS</th><th>Siswa</th><th>Kelas</th><th>Mata Pelajaran</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($absensiList as $row)
            <tr class="border-t"><td class="p-3 font-semibold">{{ $row->tanggal->format('Y-m-d') }}</td><td>{{ substr($row->jam, 0, 5) }}</td><td>{{ $row->nis }}</td><td>{{ $row->siswa?->nama_lengkap }}</td><td>{{ $row->kelas?->nama_kelas }}</td><td>{{ $row->mataPelajaran?->nama_mapel }}</td><td>{{ ucfirst($row->status) }}</td></tr>
        @empty
            <tr><td colspan="7" class="p-6 text-center text-slate-400">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $absensiList->links() }}</div>
</div>
@endsection
