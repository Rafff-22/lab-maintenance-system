<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Batas waktu lock tiket
    |--------------------------------------------------------------------------
    |
    | Lock tiket dilepas otomatis jika tidak ada aktivitas melebihi batas
    | waktu ini (dalam menit). Nilai diatur melalui .env.
    |
    */
    'lock_timeout_minutes' => (int) env('TICKET_LOCK_TIMEOUT_MINUTES', 30),
];
