# EduLearn (Struktur MVC — Frontend)

Proyek ini adalah restrukturisasi dari frontend `edulearn` ke pola **MVC (Model–View–Controller)** PHP Native tanpa mengubah desain, konten, maupun logika frontend.

## Cara Menjalankan di Laragon
1. Ekstrak folder `edulearn-mvc` ke `C:\laragon\www\`.
2. Jalankan Apache di Laragon.
3. Buka `http://localhost/edulearn-mvc/` (otomatis diarahkan ke `public/index.php`).

## Struktur Utama
- `public/index.php` : Pintu masuk utama (*Front Controller / Router*).
- `public/assets/`   : File CSS, JS, dan gambar.
- `app/core/`        : Base `Controller` dan `Router`.
- `app/controllers/` : Pengatur alur tiap modul (`Home`, `Auth`, `Pengajar`, `Siswa`).
- `app/models/`      : Kerangka *class* Model OOP (siap diisi query MySQL pada tahap backend).
- `app/views/`       : Seluruh tampilan HTML/PHP frontend.
- `config/Database.php` : Kerangka koneksi MySQL (siap diaktifkan pada tahap backend).
