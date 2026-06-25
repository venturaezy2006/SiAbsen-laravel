<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ScanController extends Controller
{
    public function index()
    {
        return view('scan.index');
    }

    public function process(Request $request)
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'exists:siswa,nis'],
        ]);

        $siswa = Siswa::with('kelas')->findOrFail($data['nis']);
        $user = auth()->user();

        $now = now();
        $hari = config('siabsen.hari')[$now->dayOfWeekIso - 1];
        $grace = (int) config('siabsen.scan_dibuka_menit', 30);

        $query = MataPelajaran::where('hari', $hari)
            ->where('kelas_id', $siswa->kelas_id);

        // Guru hanya bisa mengabsen mata pelajarannya sendiri; admin boleh semua.
        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $mapel = $query->orderBy('jam_mulai')->get()
            ->first(function (MataPelajaran $m) use ($now, $grace) {
                $mulai = Carbon::parse($m->jam_mulai);
                $selesai = Carbon::parse($m->jam_selesai);

                return $now->between($mulai->copy()->subMinutes($grace), $selesai);
            });

        if (! $mapel) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada jadwal pelajaran yang sedang berlangsung untuk kelas siswa ini saat ini.',
            ], 422);
        }

        if (Absensi::whereDate('tanggal', $now->toDateString())
            ->where('nis', $siswa->nis)
            ->where('mata_pelajaran_id', $mapel->id)
            ->exists()) {
            return response()->json([
                'success' => false,
                'message' => "{$siswa->nama_lengkap} sudah absen untuk {$mapel->nama_mapel} hari ini.",
            ], 422);
        }

        $toleransi = (int) config('siabsen.toleransi_terlambat', 15);
        $batasTerlambat = Carbon::parse($mapel->jam_mulai)->addMinutes($toleransi);
        $status = $now->greaterThan($batasTerlambat) ? 'terlambat' : 'hadir';

        Absensi::create([
            'tanggal' => $now->toDateString(),
            'jam' => $now->format('H:i:s'),
            'nis' => $siswa->nis,
            'kelas_id' => $siswa->kelas_id,
            'mata_pelajaran_id' => $mapel->id,
            'status' => $status,
        ]);

        return response()->json([
            'success' => true,
            'nama' => $siswa->nama_lengkap,
            'nis' => $siswa->nis,
            'kelas' => $siswa->kelas?->nama_kelas,
            'foto' => $siswa->foto ? asset('storage/' . $siswa->foto) : null,
            'mapel' => $mapel->nama_mapel,
            'status' => $status,
            'jam' => $now->format('H:i'),
        ]);
    }
}
