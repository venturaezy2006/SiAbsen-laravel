<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = MataPelajaran::with(['kelas', 'guru']);
        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        return view('mata-pelajaran.index', [
            'mapelList' => $query->orderBy('hari')->orderBy('jam_mulai')->get(),
            'kelasOptions' => Kelas::orderBy('nama_kelas')->get(),
            'hariOptions' => config('siabsen.hari'),
            'guruOptions' => $user->isAdmin() ? User::where('role', 'guru')->orderBy('nama_lengkap')->get() : collect(),
            'isAdmin' => $user->isAdmin(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['user_id'] = $this->resolveGuruId($request);

        MataPelajaran::create($data);

        return back()->with('status', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, MataPelajaran $mata_pelajaran)
    {
        $this->authorizeOwner($mata_pelajaran);

        $data = $this->validateData($request);
        $data['user_id'] = $this->resolveGuruId($request, $mata_pelajaran);

        $mata_pelajaran->update($data);

        return back()->with('status', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mata_pelajaran)
    {
        $this->authorizeOwner($mata_pelajaran);

        if ($mata_pelajaran->absensi()->exists()) {
            return back()->withErrors(['mapel' => 'Mata pelajaran sudah memiliki data absensi, tidak bisa dihapus.']);
        }

        $mata_pelajaran->delete();

        return back()->with('status', 'Mata pelajaran berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama_mapel' => ['required', 'string', 'max:100'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'hari' => ['required', Rule::in(config('siabsen.hari'))],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);
    }

    private function resolveGuruId(Request $request, ?MataPelajaran $existing = null): int
    {
        $user = auth()->user();

        if (! $user->isAdmin()) {
            return $user->id;
        }

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        return (int) $validated['user_id'];
    }

    private function authorizeOwner(MataPelajaran $mapel): void
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $mapel->user_id === $user->id, 403);
    }
}
