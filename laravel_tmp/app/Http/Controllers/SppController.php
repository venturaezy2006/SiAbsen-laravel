<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FormatsSiabsen;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Spp;
use Illuminate\Http\Request;

class SppController extends Controller
{
    use FormatsSiabsen;

    public function index(Request $request)
    {
        $query = Spp::with('siswa.kelas');

        foreach (['periode_bulan' => 'bulan', 'periode_tahun' => 'tahun', 'status' => 'status'] as $column => $input) {
            if ($request->filled($input)) {
                $query->where($column, $request->$input);
            }
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', fn ($q) => $q->where('kelas_id', $request->kelas_id));
        }

        return view('spp.index', [
            'sppList' => $query->latest('periode_tahun')->latest('periode_bulan')->paginate(30)->withQueryString(),
            'kelasOptions' => Kelas::orderBy('nama_kelas')->get(),
            'siswaOptions' => Siswa::orderBy('nama_lengkap')->get(),
            'bulan' => $this->bulan,
            'rupiah' => fn ($value) => $this->rupiah($value),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'spp_type' => ['required', 'in:single,kelas'],
            'nis' => ['nullable', 'exists:siswa,nis'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'periode_bulan' => ['required', 'integer', 'between:1,12'],
            'periode_tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'jumlah' => ['required', 'numeric', 'min:1'],
            'jatuh_tempo' => ['required', 'date'],
        ]);

        $students = $data['spp_type'] === 'single'
            ? Siswa::where('nis', $data['nis'])->get()
            : Siswa::where('kelas_id', $data['kelas_id'])->get();

        if ($students->isEmpty()) {
            return back()->withErrors(['spp' => 'Target tagihan tidak memiliki siswa.']);
        }

        $created = 0;
        foreach ($students as $siswa) {
            $bill = Spp::firstOrCreate(
                [
                    'nis' => $siswa->nis,
                    'periode_bulan' => $data['periode_bulan'],
                    'periode_tahun' => $data['periode_tahun'],
                ],
                [
                    'jumlah' => $data['jumlah'],
                    'status' => 'belum_lunas',
                    'jatuh_tempo' => $data['jatuh_tempo'],
                ]
            );
            $created += $bill->wasRecentlyCreated ? 1 : 0;
        }

        return back()->with('status', "Tagihan berhasil dibuat untuk {$created} siswa.");
    }

    public function pay(Spp $spp)
    {
        if ($spp->status === 'lunas') {
            return back()->withErrors(['spp' => 'Tagihan sudah lunas.']);
        }

        $spp->update(['status' => 'lunas', 'tanggal_bayar' => now()->toDateString()]);

        return back()->with('status', 'Pembayaran SPP berhasil dicatat.');
    }
}
