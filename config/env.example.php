<?php
// Salin file ini menjadi config/env.php lalu isi kredensial aslinya.
return [
    'APP_URL'             => 'http://localhost/Edulearn/public',

    // Ubah ke true jika SMTP_USER & SMTP_PASS sudah diisi dengan benar
    'NOTIF_EMAIL_ENABLED' => false,

    // Konfigurasi SMTP Email (contoh: Gmail + App Password)
    'SMTP_HOST'           => 'smtp.gmail.com',
    'SMTP_PORT'           => 587, // 587 (STARTTLS) atau 465 (SMTPS)
    'SMTP_USER'           => '',
    'SMTP_PASS'           => '',  // 16 karakter App Password (tanpa spasi)
    'SMTP_FROM_NAME'      => 'EduLearn',
];