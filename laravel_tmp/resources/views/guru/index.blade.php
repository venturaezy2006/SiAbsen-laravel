@extends('layouts.app')

@section('title', 'Guru')
@section('subtitle', 'Kelola akun guru pengajar')

@section('content')
<div class="grid gap-6 lg:grid-cols-[1fr_360px]">
    <div class="rounded-lg bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr><th class="p-3">Nama</th><th>Email</th><th>Mapel</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($guruList as $guru)
                <tr class="border-t">
                    <td class="p-3 font-semibold">{{ $guru->nama_lengkap }}</td>
                    <td>{{ $guru->email }}</td>
                    <td><span class="rounded-full bg-blue-50 px-2 py-0.5 text-xs font-bold text-blue-700">{{ $guru->mata_pelajaran_count }}</span></td>
                    <td>
                        <details>
                            <summary class="cursor-pointer font-semibold text-blue-600">Edit</summary>
                            <form class="mt-2 grid gap-2 min-w-64" method="POST" action="{{ route('guru.update', $guru) }}">
                                @csrf @method('PUT')
                                <input name="nama_lengkap" value="{{ $guru->nama_lengkap }}" class="rounded border px-2 py-1" required>
                                <input name="email" type="email" value="{{ $guru->email }}" class="rounded border px-2 py-1" required>
                                <input name="password" type="password" placeholder="Password baru (kosongkan jika tetap)" class="rounded border px-2 py-1">
                                <button class="rounded bg-slate-900 px-3 py-2 text-white">Simpan</button>
                            </form>
                            <form class="mt-2" method="POST" action="{{ route('guru.destroy', $guru) }}" onsubmit="return confirm('Hapus guru ini?')">
                                @csrf @method('DELETE')
                                <button class="text-rose-600 font-semibold">Hapus</button>
                            </form>
                        </details>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-6 text-center text-slate-400">Belum ada guru.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="rounded-lg bg-white border border-slate-200 p-5 h-fit">
        <h3 class="font-bold">Tambah Guru</h3>
        <p class="mt-1 text-xs text-slate-500">Guru yang ditambahkan dapat login di portal Guru/Admin dan dipilih sebagai pengajar mata pelajaran.</p>
        <form class="mt-4 space-y-3" method="POST" action="{{ route('guru.store') }}">
            @csrf
            <input name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Nama lengkap" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
            <input name="email" type="email" value="{{ old('email') }}" placeholder="Email login" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
            <input name="password" type="password" placeholder="Password (min. 6 karakter)" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
            <button class="w-full rounded-lg bg-blue-600 px-4 py-2 font-bold text-white">Tambah</button>
        </form>
    </div>
</div>
@endsection
