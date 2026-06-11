<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        return view('kelas.index', [
            'kelasList' => Kelas::withCount('siswa')->orderBy('nama_kelas')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Kelas::create($request->validate([
            'nama_kelas' => ['required', 'string', 'max:50', 'unique:kelas,nama_kelas'],
            'wali_kelas' => ['required', 'string', 'max:100'],
        ]));

        return back()->with('status', 'Kelas berhasil ditambahkan.');
    }

    public function update(Request $request, Kelas $kela)
    {
        $kela->update($request->validate([
            'nama_kelas' => ['required', 'string', 'max:50', 'unique:kelas,nama_kelas,' . $kela->id],
            'wali_kelas' => ['required', 'string', 'max:100'],
        ]));

        return back()->with('status', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        if ($kela->siswa()->exists()) {
            return back()->withErrors(['kelas' => 'Kelas masih memiliki siswa, pindahkan siswa terlebih dahulu.']);
        }

        $kela->delete();

        return back()->with('status', 'Kelas berhasil dihapus.');
    }
}
