@extends('layouts.app')

@section('title', 'Siswa')
@section('subtitle', 'Data siswa dan QR payload NIS')

@section('content')
<div class="rounded-lg bg-white border border-slate-200 p-5">
    <form class="grid gap-3 md:grid-cols-[1fr_220px_auto]" method="GET">
        <input name="search" value="{{ request('search') }}" placeholder="Cari NIS atau nama" class="rounded-lg border border-slate-300 px-3 py-2">
        <select name="kelas_id" class="rounded-lg border border-slate-300 px-3 py-2">
            <option value="">Semua kelas</option>
            @foreach ($kelasOptions as $kelas)
                <option value="{{ $kelas->id }}" @selected(request('kelas_id') == $kelas->id)>{{ $kelas->nama_kelas }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white">Filter</button>
    </form>
</div>

<div class="mt-5 grid gap-6 lg:grid-cols-[1fr_360px]">
    <div class="rounded-lg bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="p-3">Foto</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>TTL</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($siswaList as $siswa)
                <tr class="border-t">
                    <td class="p-3">
                        @if ($siswa->foto)
                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto {{ $siswa->nama_lengkap }}" class="h-10 w-10 rounded-full object-cover">
                        @else
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-xs text-slate-400">N/A</div>
                        @endif
                    </td>
                    <td class="font-bold">{{ $siswa->nis }}</td>
                    <td>{{ $siswa->nama_lengkap }}<div class="text-xs text-slate-400">{{ $siswa->jenis_kelamin }}</div></td>
                    <td>{{ $siswa->kelas?->nama_kelas }}</td>
                    <td>{{ $siswa->tanggal_lahir?->format('Y-m-d') }}</td>
                    <td>
                        <details>
                            <summary class="cursor-pointer font-semibold text-blue-600">Edit</summary>
                            <form class="mt-2 grid gap-2 min-w-72" method="POST" action="{{ route('siswa.update', $siswa) }}" enctype="multipart/form-data">
                                @csrf @method('PUT')
                                <input type="hidden" name="nis" value="{{ $siswa->nis }}">
                                <input name="nama_lengkap" value="{{ $siswa->nama_lengkap }}" class="rounded border px-2 py-1">
                                <select name="jenis_kelamin" class="rounded border px-2 py-1"><option @selected($siswa->jenis_kelamin === 'Laki-laki')>Laki-laki</option><option @selected($siswa->jenis_kelamin === 'Perempuan')>Perempuan</option></select>
                                <select name="kelas_id" class="rounded border px-2 py-1">@foreach ($kelasOptions as $kelas)<option value="{{ $kelas->id }}" @selected($siswa->kelas_id == $kelas->id)>{{ $kelas->nama_kelas }}</option>@endforeach</select>
                                <input name="no_hp" value="{{ $siswa->no_hp }}" class="rounded border px-2 py-1">
                                <input name="tanggal_lahir" type="date" value="{{ $siswa->tanggal_lahir?->format('Y-m-d') }}" class="rounded border px-2 py-1">
                                <textarea name="alamat" class="rounded border px-2 py-1">{{ $siswa->alamat }}</textarea>
                                <label class="text-xs text-slate-500">Ganti foto (opsional)</label>
                                <input type="file" name="foto" accept="image/jpeg,image/png" class="rounded border px-2 py-1 text-sm">
                                <button class="rounded bg-slate-900 px-3 py-2 text-white">Simpan</button>
                            </form>
                            <form class="mt-2" method="POST" action="{{ route('siswa.destroy', $siswa) }}" onsubmit="return confirm('Hapus siswa ini?')">
                                @csrf @method('DELETE')
                                <button class="text-rose-600 font-semibold">Hapus</button>
                            </form>
                        </details>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-slate-400">Tidak ada data siswa.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $siswaList->links() }}</div>
    </div>

    <div class="rounded-lg bg-white border border-slate-200 p-5 h-fit">
        <h3 class="font-bold">Tambah Siswa</h3>
        <form class="mt-4 space-y-3" method="POST" action="{{ route('siswa.store') }}" enctype="multipart/form-data">
            @csrf
            <input name="nis" placeholder="NIS" class="w-full rounded-lg border px-3 py-2" required>
            <input name="nama_lengkap" placeholder="Nama lengkap" class="w-full rounded-lg border px-3 py-2" required>
            <select name="jenis_kelamin" class="w-full rounded-lg border px-3 py-2" required><option value="">Jenis kelamin</option><option>Laki-laki</option><option>Perempuan</option></select>
            <select name="kelas_id" class="w-full rounded-lg border px-3 py-2" required><option value="">Kelas</option>@foreach ($kelasOptions as $kelas)<option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>@endforeach</select>
            <input name="no_hp" placeholder="No HP" class="w-full rounded-lg border px-3 py-2">
            <input name="tanggal_lahir" type="date" class="w-full rounded-lg border px-3 py-2" required>
            <textarea name="alamat" placeholder="Alamat" class="w-full rounded-lg border px-3 py-2"></textarea>
            <label class="block text-sm text-slate-500">Foto (opsional, maks 2MB)</label>
            <input type="file" name="foto" accept="image/jpeg,image/png" class="w-full rounded-lg border px-3 py-2 text-sm">
            <button class="w-full rounded-lg bg-blue-600 px-4 py-2 font-bold text-white">Tambah</button>
        </form>
    </div>
</div>
@endsection
