<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\Spp;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@siabsen.sch.id'],
            [
                'nama_lengkap' => 'Administrator SiAbsen',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $guru = User::updateOrCreate(
            ['email' => 'guru@siabsen.sch.id'],
            [
                'nama_lengkap' => 'Budi Santoso',
                'password' => Hash::make('guru123'),
                'role' => 'guru',
            ]
        );

        $kelas = collect([
            ['nama_kelas' => 'X IPA 1', 'wali_kelas' => 'Budi Santoso, S.Pd'],
            ['nama_kelas' => 'XI IPS 2', 'wali_kelas' => 'Siti Aminah, S.Pd'],
        ])->map(fn ($row) => Kelas::updateOrCreate(['nama_kelas' => $row['nama_kelas']], $row));

        $students = [
            [
                'nis' => '2024001',
                'nama_lengkap' => 'Andi Pratama',
                'jenis_kelamin' => 'Laki-laki',
                'kelas_id' => $kelas[0]->id,
                'no_hp' => '081234567001',
                'alamat' => 'Jakarta',
                'tanggal_lahir' => '2008-04-15',
            ],
            [
                'nis' => '2024002',
                'nama_lengkap' => 'Nadia Putri',
                'jenis_kelamin' => 'Perempuan',
                'kelas_id' => $kelas[0]->id,
                'no_hp' => '081234567002',
                'alamat' => 'Jakarta',
                'tanggal_lahir' => '2008-09-21',
            ],
        ];

        foreach ($students as $student) {
            $siswa = Siswa::updateOrCreate(['nis' => $student['nis']], $student);
            Spp::updateOrCreate(
                ['nis' => $siswa->nis, 'periode_bulan' => now()->month, 'periode_tahun' => now()->year],
                [
                    'jumlah' => 250000,
                    'status' => 'belum_lunas',
                    'jatuh_tempo' => now()->startOfMonth()->addDays(9)->toDateString(),
                ]
            );
        }

        $hariIni = config('siabsen.hari')[now()->dayOfWeekIso - 1];

        $jadwal = [
            // Jadwal aktif saat seeding agar bisa langsung diuji scan.
            [
                'nama_mapel' => 'Matematika',
                'hari' => $hariIni,
                'jam_mulai' => now()->subMinutes(5)->format('H:i'),
                'jam_selesai' => now()->addMinutes(60)->format('H:i'),
            ],
            ['nama_mapel' => 'Bahasa Indonesia', 'hari' => 'Senin', 'jam_mulai' => '07:30', 'jam_selesai' => '09:00'],
            ['nama_mapel' => 'Fisika', 'hari' => 'Selasa', 'jam_mulai' => '09:15', 'jam_selesai' => '10:45'],
        ];

        foreach ($jadwal as $row) {
            MataPelajaran::updateOrCreate(
                ['nama_mapel' => $row['nama_mapel'], 'kelas_id' => $kelas[0]->id, 'hari' => $row['hari']],
                [
                    'user_id' => $guru->id,
                    'jam_mulai' => $row['jam_mulai'],
                    'jam_selesai' => $row['jam_selesai'],
                ]
            );
        }
    }
}
