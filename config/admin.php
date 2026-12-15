<?php

return [
    'user' => env('ADMIN_USER', 'admin'),
    'pass' => env('ADMIN_PASS'),

    // Info pembayaran yang tampil di halaman pesanan
    'bank_info' => env('BANK_INFO', 'BANK XXX 1234567890 a.n. Nama Anda'),
];
