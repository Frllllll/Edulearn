<?php

return [
    'APP_URL' => 'http://localhost/Edulearn/public',

    // Ubah ke false dulu sementara jika SMTP_USER & SMTP_PASS masih kosong
    'NOTIF_EMAIL_ENABLED' => false,

    // Konfigurasi SMTP Email (Gmail + App Password)
    'SMTP_HOST' => 'smtp.gmail.com',
    'SMTP_PORT' => 587, // wajib 587 (STARTTLS) di hosting gratis InfinityFree
    'SMTP_USER' => '',
    'SMTP_PASS' => '', // tanpa spasi
    'SMTP_FROM_NAME' => 'EduLearn',
];