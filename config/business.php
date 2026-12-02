<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kontak Bisnis
    |--------------------------------------------------------------------------
    |
    | Nomor WhatsApp resmi yang dipakai tombol "Hubungi Kami" di halaman
    | publik. Diisi lewat env BUSINESS_WHATSAPP (format internasional tanpa
    | tanda '+', mis. 6281213092043).
    |
    */

    'whatsapp' => env('BUSINESS_WHATSAPP', '6281213092043'),

    /*
    |--------------------------------------------------------------------------
    | Batas Waktu Pembayaran (menit)
    |--------------------------------------------------------------------------
    |
    | Setelah booking dibuat, customer diberi jendela waktu ini (dalam menit)
    | untuk mengunggah bukti pembayaran. Hitung mundur realtime ditampilkan
    | pada nota. Jika lewat, booking otomatis dibatalkan (saat dibuka kembali
    | atau lewat command bookings:expire-pending).
    |
    */

    'payment_window_minutes' => (int) env('BOOKING_PAYMENT_WINDOW_MINUTES', 30),

    /*
    |--------------------------------------------------------------------------
    | Tarif Tambahan Driver (per hari)
    |--------------------------------------------------------------------------
    |
    | Bila customer memesan dengan driver, dikenakan tarif tambahan PER HARI
    | sesuai jenis perjalanan: 'dalam_kota' atau 'luar_kota'. Total biaya driver
    | = tarif × jumlah hari sewa, lalu ditambahkan ke total pembayaran (dan ikut
    | tersinkron ke pembayaran Midtrans). Booking tanpa driver tidak dikenai ini.
    |
    */

    'driver_rates' => [
        'dalam_kota' => (int) env('DRIVER_RATE_DALAM_KOTA', 250000),
        'luar_kota'  => (int) env('DRIVER_RATE_LUAR_KOTA', 350000),
    ],

];
