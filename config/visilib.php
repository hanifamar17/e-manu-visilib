<?php

return [
    'perpustakaan' => 'Perpustakaan K.H. Asyhari Marzuqi',

    // Scan ganda dari orang yang sama dalam N menit tidak dicatat ulang (0 = nonaktif).
    'cooldown_menit' => (int) env('VISILIB_COOLDOWN_MENIT', 1),

    'tipe' => [
        'siswa'   => 'Peserta didik',
        'guru'    => 'Guru',
        'tendik'  => 'Tenaga kependidikan',
        'anggota' => 'Anggota',
        'tamu'    => 'Tamu',
    ],

    'sumber' => [
        'scan'   => 'Scan',
        'manual' => 'Manual',
        'tamu'   => 'Tamu',
    ],

    'master' => [
        'url'         => env('MASTER_API_URL'),   // https://data.manu.sch.id/api/v1
        'token'       => env('MASTER_API_TOKEN'), // token klien API Master Data (tanpa akses data pribadi)
        'timeout'     => 5,
        'cache_detik' => 600,                     // hasil "ditemukan" di-cache; "tidak ditemukan" 30 detik
    ],
];
