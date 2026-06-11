<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FormatsSiabsen;
use App\Models\Absensi;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AbsensiController extends Controller
{
    use FormatsSiabsen;

    public function index(Request $request)
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());

        $query = Absensi::with(['siswa', 'kelas', 'mataPelajaran'])
            ->whereBetween('tanggal', [$dateFrom, $dateTo]);

        $this->scopeForGuru($query);

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        return view('absensi.index', [
            'absensiList' => $query->latest('tanggal')->latest('jam')->paginate(30)->withQueryString(),
            'kelasOptions' => Kelas::orderBy('nama_kelas')->get(),
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'kelasFilter' => $request->kelas_id,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());

        $query = Absensi::with(['siswa', 'kelas', 'mataPelajaran'])->whereBetween('tanggal', [$dateFrom, $dateTo]);
        $this->scopeForGuru($query);
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $filename = "laporan_absensi_{$dateFrom}_sd_{$dateTo}.csv";

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['No', 'Tanggal', 'Jam', 'NIS', 'Nama Lengkap', 'Kelas', 'Mata Pelajaran', 'Status']);

            $no = 1;
            foreach ($query->latest('tanggal')->latest('jam')->cursor() as $row) {
                fputcsv($out, [
                    $no++,
                    $row->tanggal->toDateString(),
                    substr($row->jam, 0, 5),
                    $row->nis,
                    $row->siswa?->nama_lengkap,
                    $row->kelas?->nama_kelas,
                    $row->mataPelajaran?->nama_mapel,
                    strtoupper($row->status),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function live()
    {
        $query = Absensi::with(['siswa', 'kelas', 'mataPelajaran'])
            ->whereDate('tanggal', now()->toDateString());
        $this->scopeForGuru($query);

        return response()->json([
            'success' => true,
            'rows' => $query->latest('jam')
                ->latest('id')
                ->limit(10)
                ->get()
                ->map(fn ($row) => [
                    'jam' => substr($row->jam, 0, 5),
                    'status' => $row->status,
                    'nis' => $row->nis,
                    'nama_lengkap' => $row->siswa?->nama_lengkap,
                    'nama_kelas' => $row->kelas?->nama_kelas,
                    'mapel' => $row->mataPelajaran?->nama_mapel,
                ]),
        ]);
    }

    /**
     * Guru hanya melihat absensi untuk mata pelajaran miliknya; admin melihat semua.
     */
    private function scopeForGuru($query): void
    {
        $user = auth()->user();
        if ($user && ! $user->isAdmin()) {
            $query->whereHas('mataPelajaran', fn ($q) => $q->where('user_id', $user->id));
        }
    }
}
