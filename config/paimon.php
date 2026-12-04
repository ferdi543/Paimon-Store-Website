<?php

/*
 | Konfigurasi toko. Dibaca di view lewat config('paimon.xxx').
 | Backend (OrderController@store) HARUS menghitung biaya dari daftar ini,
 | jangan mempercayai angka yang dikirim dari browser.
 */
return [
    'whatsapp'         => '6281997852630',
    'payment_ttl_hours' => 3,

    // Game (berdasarkan kolom theme) yang paketnya TIDAK menampilkan logo game saat memilih layanan.
    // Foto yang diupload khusus per layanan lewat admin tetap tampil.
    'tanpa_logo_paket' => ['hsr', 'zzz'],

    'kategori' => [
        'Archon Quest',
        'Story',
        'Quest',
        'Event',
        'Explore (Main World)',
        'Explore (Side World)',
        'Explore',
        'Daily Piloting',
        'End Game',
        'Other Services',
    ],

    'login_via' => ['HoYoverse (Email / Username)', 'Google', 'Facebook', 'Apple'],
    'servers'   => ['Asia', 'America', 'Europe', 'TW/HK/MO'],

    // type: qr = e-money/QRIS, va = virtual account, store = gerai
    'payment_methods' => [
        'E-Money' => [
            ['name' => 'ShopeePay', 'fee' => 15,  'type' => 'qr'],
            ['name' => 'OVO',       'fee' => 15,  'type' => 'qr'],
            ['name' => 'DANA',      'fee' => 10,  'type' => 'qr'],
            ['name' => 'QRIS',      'fee' => 504, 'type' => 'qr'],
        ],
        'Virtual Account' => [
            ['name' => 'BCA VA',     'fee' => 4000, 'type' => 'va', 'prefix' => '39358'],
            ['name' => 'BNI VA',     'fee' => 4000, 'type' => 'va', 'prefix' => '8808'],
            ['name' => 'Mandiri VA', 'fee' => 4000, 'type' => 'va', 'prefix' => '88908'],
            ['name' => 'BRI VA',     'fee' => 4000, 'type' => 'va', 'prefix' => '26215'],
        ],
        'Convenience Store' => [
            ['name' => 'Alfamart',  'fee' => 5000, 'type' => 'store'],
            ['name' => 'Indomaret', 'fee' => 5000, 'type' => 'store'],
        ],
    ],
];
