<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Batas Hari Status Tertahan (Stale Application)
    |--------------------------------------------------------------------------
    | Jumlah hari pengajuan tertahan di satu status aktif sebelum memicu
    | peringatan di dashboard manajer.
    */
    'status_stale_days' => env('MONITORING_STATUS_STALE_DAYS', 7),

    /*
    |--------------------------------------------------------------------------
    | Batas Hari Tindak Lanjut Pasca Bantuan (Follow-up Delay)
    |--------------------------------------------------------------------------
    | Jumlah hari setelah pengajuan selesai sebelum otomatis masuk ke daftar
    | "Perlu Tindak Lanjut" tim program.
    */
    'follow_up_days' => env('MONITORING_FOLLOW_UP_DAYS', 30),

    /*
    |--------------------------------------------------------------------------
    | Ambang Batas Kemiripan Alamat (Persentase)
    |--------------------------------------------------------------------------
    | Persentase kemiripan teks alamat untuk mendeteksi indikasi kesamaan
    | domisili atau duplikasi pengajuan lintas program.
    */
    'address_similarity_threshold' => env('MONITORING_ADDRESS_SIMILARITY', 75),
];
