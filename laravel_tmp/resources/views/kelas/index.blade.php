@extends('layouts.app')

@section('title', 'Kelas')
@section('subtitle', 'Kelola kelas dan wali kelas')

@section('content')
<div class="grid gap-6 lg:grid-cols-[1fr_360px]">
    <div class="grid gap-4 md:grid-cols-2">
        @forelse ($kelasList as $kelas)
            <div class="rounded-lg bg-white border border-slate-200 p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-bold">{{ $kelas->nama_kelas }}</h3>
                        <p class="text-sm text-slate-500">{{ $kelas->wali_kelas }}</p>
                    </div>
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">{{ $kelas->siswa_count }} siswa</span>
                </div>
                <form class="mt-4 grid gap-2" method="POST" action="{{ route('kelas.update', $kelas) }}">
                    @csrf @method('PUT')
                    <input name="nama_kelas" value="{{ $kelas->nama_kelas }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <input name="wali_kelas" value="{{ $kelas->wali_kelas }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <button class="rounded-lg bg-slate-900 px-3 py-2 text-sm font-semibold text-white">Simpan</button>
                </form>
                <form class="mt-2" method="POST" action="{{ route('kelas.destroy', $kelas) }}" onsubmit="return confirm('Hapus kelas ini?')">
                    @csrf @method('DELETE')
                    <button class="rounded-lg border border-rose-300 px-3 py-2 text-sm font-semibold text-rose-600">Hapus</button>
                </form>
            </div>
        @empty
            <div class="rounded-lg bg-white p-8 text-center text-slate-400">Belum ada kelas.</div>
        @endforelse
    </div>
    <div class="rounded-lg bg-white border border-slate-200 p-5 h-fit">
        <h3 class="font-bold">Tambah Kelas</h3>
        <form class="mt-4 space-y-3" method="POST" action="{{ route('kelas.store') }}">
            @csrf
            <input name="nama_kelas" placeholder="Nama kelas" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
            <input name="wali_kelas" placeholder="Wali kelas" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
            <button class="w-full rounded-lg bg-blue-600 px-4 py-2 font-bold text-white">Tambah</button>
        </form>
    </div>
</div>
@endsection
