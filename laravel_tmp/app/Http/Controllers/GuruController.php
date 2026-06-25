<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index()
    {
        return view('guru.index', [
            'guruList' => User::where('role', 'guru')
                ->withCount('mataPelajaran')
                ->orderBy('nama_lengkap')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $data['role'] = 'guru';

        User::create($data);

        return back()->with('status', 'Guru berhasil ditambahkan.');
    }

    public function update(Request $request, User $guru)
    {
        $this->ensureGuru($guru);

        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($guru->id)],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        // Kosongkan password berarti tidak diubah.
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $guru->update($data);

        return back()->with('status', 'Data guru berhasil diperbarui.');
    }

    public function destroy(User $guru)
    {
        $this->ensureGuru($guru);

        if ($guru->mataPelajaran()->exists()) {
            return back()->withErrors(['guru' => 'Guru masih mengampu mata pelajaran. Pindahkan atau hapus mata pelajarannya dulu.']);
        }

        $guru->delete();

        return back()->with('status', 'Guru berhasil dihapus.');
    }

    // Halaman ini hanya untuk mengelola akun bertipe guru, bukan admin.
    private function ensureGuru(User $guru): void
    {
        abort_unless($guru->role === 'guru', 404);
    }
}
