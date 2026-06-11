@extends('layouts.app')

@section('title', 'Mata Pelajaran')
@section('subtitle', 'Jadwal mata pelajaran dan pengajar')

@section('content')
<div class="grid gap-6 lg:grid-cols-[1fr_360px]">
    <div class="rounded-lg bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="p-3">Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    @if ($isAdmin)<th>Pengajar</th>@endif
                    <th class="text-right p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($mapelList as $mapel)
                <tr class="border-t align-top">
                    <td class="p-3 font-semibold">{{ $mapel->nama_mapel }}</td>
                    <td>{{ $mapel->kelas?->nama_kelas }}</td>
                    <td>{{ $mapel->hari }}</td>
                    <td>{{ substr($mapel->jam_mulai, 0, 5) }}–{{ substr($mapel->jam_selesai, 0, 5) }}</td>
                    @if ($isAdmin)<td>{{ $mapel->guru?->nama_lengkap }}</td>@endif
                    <td class="p-3">
                        <details>
                            <summary class="cursor-pointer text-right text-blue-600">Ubah</summary>
                            <form class="mt-3 grid gap-2" method="POST" action="{{ route('mata-pelajaran.update', $mapel) }}">
                                @csrf @method('PUT')
                                <input name="nama_mapel" value="{{ $mapel->nama_mapel }}" class="rounded-lg border border-slate-300 px-3 py-2" required>
                                <select name="kelas_id" class="rounded-lg border border-slate-300 px-3 py-2" required>
                                    @foreach ($kelasOptions as $kelas)
                                        <option value="{{ $kelas->id }}" @selected($kelas->id == $mapel->kelas_id)>{{ $kelas->nama_kelas }}</option>
                                    @endforeach
                                </select>
                                <select name="hari" class="rounded-lg border border-slate-300 px-3 py-2" required>
                                    @foreach ($hariOptions as $hari)
                                        <option value="{{ $hari }}" @selected($hari === $mapel->hari)>{{ $hari }}</option>
                                    @endforeach
                                </select>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="time" name="jam_mulai" value="{{ substr($mapel->jam_mulai, 0, 5) }}" class="rounded-lg border border-slate-300 px-3 py-2" required>
                                    <input type="time" name="jam_selesai" value="{{ substr($mapel->jam_selesai, 0, 5) }}" class="rounded-lg border border-slate-300 px-3 py-2" required>
                                </div>
                                @if ($isAdmin)
                                    <select name="user_id" class="rounded-lg border border-slate-300 px-3 py-2" required>
                                        @foreach ($guruOptions as $guru)
                                            <option value="{{ $guru->id }}" @selected($guru->id == $mapel->user_id)>{{ $guru->nama_lengkap }}</option>
                                        @endforeach
                                    </select>
                                @endif
                                <button class="rounded-lg bg-slate-900 px-3 py-2 font-semibold text-white">Simpan</button>
                            </form>
                            <form class="mt-2" method="POST" action="{{ route('mata-pelajaran.destroy', $mapel) }}" onsubmit="return confirm('Hapus mata pelajaran ini?')">
                                @csrf @method('DELETE')
                                <button class="w-full rounded-lg border border-rose-300 px-3 py-2 font-semibold text-rose-600">Hapus</button>
                            </form>
                        </details>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ $isAdmin ? 6 : 5 }}" class="p-8 text-center text-slate-400">Belum ada mata pelajaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="rounded-lg bg-white border border-slate-200 p-5 h-fit">
        <h3 class="font-bold">Tambah Mata Pelajaran</h3>
        <form class="mt-4 space-y-3" method="POST" action="{{ route('mata-pelajaran.store') }}">
            @csrf
            <input name="nama_mapel" placeholder="Nama mata pelajaran" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
            <select name="kelas_id" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                <option value="">Pilih kelas</option>
                @foreach ($kelasOptions as $kelas)
                    <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                @endforeach
            </select>
            <select name="hari" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                <option value="">Pilih hari</option>
                @foreach ($hariOptions as $hari)
                    <option value="{{ $hari }}">{{ $hari }}</option>
                @endforeach
            </select>
            <div class="grid grid-cols-2 gap-2">
                <label class="text-xs text-slate-500">Jam mulai<input type="time" name="jam_mulai" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" required></label>
                <label class="text-xs text-slate-500">Jam selesai<input type="time" name="jam_selesai" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" required></label>
            </div>
            @if ($isAdmin)
                <select name="user_id" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    <option value="">Pilih guru pengajar</option>
                    @foreach ($guruOptions as $guru)
                        <option value="{{ $guru->id }}">{{ $guru->nama_lengkap }}</option>
                    @endforeach
                </select>
            @else
                <p class="text-xs text-slate-400">Pengajar otomatis: {{ auth()->user()->nama_lengkap }}</p>
            @endif
            <button class="w-full rounded-lg bg-blue-600 px-4 py-2 font-bold text-white">Tambah</button>
        </form>
    </div>
</div>
@endsection
