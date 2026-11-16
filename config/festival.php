<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Festival Venue & Capacity Configuration (First-Come, First-Served)
    |--------------------------------------------------------------------------
    |
    | Pengaturan kapasitas tempat duduk untuk alokasi otomatis saat pemindaian
    | QR di gerbang (First-Come, First-Served).
    |
    | Pengunjung yang check-in pertama di gerbang (1 s.d. kapasitas Studio Utama)
    | akan mendapatkan alokasi kursi di Studio Utama. Setelah Studio Utama
    | terisi penuh, pengunjung berikutnya akan otomatis dialihkan ke Ruang
    | Alternatif (Layar 2 / Terbuka).
    |
    */

    'venues' => [
        'main' => [
            'id' => 'studio_utama',
            'name' => 'Studio Utama (Bioskop Mini FSRD)',
            'short_name' => 'Studio Utama',
            'code_prefix' => 'SU',
            'capacity' => 80,
            'description' => 'Auditorium utama ber-AC dengan layar proyektor teater & tata suara surround.',
            'badge_color' => 'amber',
        ],
        'overflow' => [
            'id' => 'ruang_alternatif',
            'name' => 'Ruang Alternatif (Panggung Terbuka & Layar 2)',
            'short_name' => 'Ruang Alternatif',
            'code_prefix' => 'RA',
            'capacity' => 150,
            'description' => 'Area pemutaran terbuka komunal dengan instalasi layar proyeksi sekunder.',
            'badge_color' => 'teal',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Metadata Acara & Teks Edukasi Pass
    |--------------------------------------------------------------------------
    */

    'festival' => [
        'title' => 'KREMA ISI YOGYAKARTA 2026',
        'subtitle' => 'Pameran & Pemutaran Sinema Eksperimental ISI Yogyakarta',
        'location' => 'FSRD Institut Seni Indonesia Yogyakarta',
        'dates' => '28 - 30 November 2026',
        'disclaimer' => 'Paspor digital ini merupakan tanda pendaftaran resmi. Sesuai kebijakan festival gratis, nomor kursi di Studio Utama dialokasikan secara langsung di gerbang berdasarkan waktu kehadiran fisik (First-Come, First-Served). Hadirlah 15–30 menit sebelum acara untuk mengamankan kursi di Studio Utama.',
    ],

];

