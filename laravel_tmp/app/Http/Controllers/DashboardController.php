<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Spp;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $user = auth()->user();

        $base = fn () => Absensi::whereDate('tanggal', $today)
            ->when($user && ! $user->isAdmin(), fn ($q) => $q->whereHas('mataPelajaran', fn ($m) => $m->where('user_id', $user->id)));

        return view('dashboard', [
            'totalSiswa' => Siswa::count(),
            'hadirHariIni' => $base()->where('status', 'hadir')->count(),
            'terlambatHariIni' => $base()->where('status', 'terlambat')->count(),
            'sppBelumLunas' => Spp::where('status', 'belum_lunas')->count(),
            'liveAbsensi' => $base()->with(['siswa', 'kelas', 'mataPelajaran'])
                ->latest('jam')
                ->latest('id')
                ->limit(10)
                ->get(),
        ]);
    }
}
