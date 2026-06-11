<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with('kelas')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn ($q) => $q
                ->where('nis', 'like', "%{$search}%")
                ->orWhere('nama_lengkap', 'like', "%{$search}%"));
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        return view('siswa.index', [
            'siswaList' => $query->paginate(20)->withQueryString(),
            'kelasOptions' => Kelas::orderBy('nama_kelas')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Siswa::create($this->validated($request));

        return back()->with('status', 'Siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $siswa->update($this->validated($request, $siswa->nis));

        return back()->with('status', 'Siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return back()->with('status', 'Siswa dan data relasinya berhasil dihapus.');
    }

    public function qrcode(Siswa $siswa)
    {
        return response()->json([
            'nis' => $siswa->nis,
            'nama_lengkap' => $siswa->nama_lengkap,
            'payload' => $siswa->nis,
        ]);
    }

    private function validated(Request $request, ?string $ignoreNis = null): array
    {
        return $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:siswa,nis' . ($ignoreNis ? ',' . $ignoreNis . ',nis' : '')],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'tanggal_lahir' => ['required', 'date'],
        ]);
    }
}
