<?php

return [
    'nama_sekolah' => env('SIABSEN_NAMA_SEKOLAH', 'SMA Negeri 1 SiAbsen'),
    'jam_masuk' => env('SIABSEN_JAM_MASUK', '07:30:00'),
    'toleransi_terlambat' => (int) env('SIABSEN_TOLERANSI_TERLAMBAT', 15),
    'scan_dibuka_menit' => (int) env('SIABSEN_SCAN_DIBUKA', 30),
    'hari' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
    'tahun_ajaran' => env('SIABSEN_TAHUN_AJARAN', '2024/2025'),
    'spp_default' => env('SIABSEN_SPP_DEFAULT', 250000),
    'rekening_bank' => env('SIABSEN_REKENING_BANK', 'Bank BRI'),
    'rekening_nomor' => env('SIABSEN_REKENING_NOMOR', '1234-5678-9012-3456'),
    'rekening_atas_nama' => env('SIABSEN_REKENING_ATAS_NAMA', 'SMA Negeri 1 SiAbsen'),
];
