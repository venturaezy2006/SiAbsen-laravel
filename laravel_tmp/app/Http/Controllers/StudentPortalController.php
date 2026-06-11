<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FormatsSiabsen;
use App\Models\Siswa;
use App\Models\Spp;
use Illuminate\Http\Request;

class StudentPortalController extends Controller
{
    use FormatsSiabsen;

    public function dashboard()
    {
        $siswa = $this->currentSiswa();
        if (! $siswa) {
            return redirect()->route('login')->withErrors(['login' => 'Silakan login sebagai siswa.']);
        }

        return view('portal.dashboard', [
            'siswa' => $siswa->load(['kelas', 'absensi' => fn ($q) => $q->with('mataPelajaran')->latest('tanggal')->latest('jam')->limit(10), 'spp' => fn ($q) => $q->latest('periode_tahun')->latest('periode_bulan')]),
            'counts' => [
                'hadir' => $siswa->absensi()->where('status', 'hadir')->count(),
                'terlambat' => $siswa->absensi()->where('status', 'terlambat')->count(),
                'izin' => $siswa->absensi()->where('status', 'izin')->count(),
                'alfa' => $siswa->absensi()->where('status', 'alfa')->count(),
            ],
            'bulan' => $this->bulan,
            'rupiah' => fn ($value) => $this->rupiah($value),
        ]);
    }

    public function pay(Request $request, Spp $spp)
    {
        $siswa = $this->currentSiswa();
        if (! $siswa || $spp->nis !== $siswa->nis) {
            abort(403);
        }

        if ($spp->status !== 'lunas') {
            $spp->update(['status' => 'lunas', 'tanggal_bayar' => now()->toDateString()]);
        }

        return back()->with('status', 'Pembayaran simulasi berhasil diproses.');
    }

    private function currentSiswa(): ?Siswa
    {
        $nis = session('siswa_nis');
        return $nis ? Siswa::find($nis) : null;
    }
}
