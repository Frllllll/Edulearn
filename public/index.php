<?php
session_start();

if (is_file(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Mapel.php';
require_once __DIR__ . '/../app/models/Materi.php';
require_once __DIR__ . '/../app/models/Tugas.php';
require_once __DIR__ . '/../app/models/PengumpulanTugas.php';
require_once __DIR__ . '/../app/services/NotificationService.php';
require_once __DIR__ . '/../app/controllers/ProfilController.php';

$router = new Router();

// Route Umum & Autentikasi
$router->add('home', 'HomeController', 'index');
$router->add('login', 'AuthController', 'login');
$router->add('auth/proses_login', 'AuthController', 'prosesLogin');
$router->add('register', 'AuthController', 'register');
$router->add('auth/proses_register', 'AuthController', 'prosesRegister');
$router->add('verifikasi_email', 'AuthController', 'verifikasiEmail');
$router->add('logout', 'AuthController', 'logout');

// Route Portal Pengajar
$router->add('pengajar/dashboard', 'PengajarController', 'dashboard');
$router->add('pengajar/mapel', 'PengajarController', 'mapel');
$router->add('pengajar/tambah_mapel', 'PengajarController', 'tambahMapel');
$router->add('pengajar/proses_tambah_mapel', 'PengajarController', 'prosesTambahMapel');
$router->add('pengajar/materi', 'PengajarController', 'materi');
$router->add('pengajar/tambah_materi', 'PengajarController', 'tambahMateri');
$router->add('pengajar/proses_tambah_materi', 'PengajarController', 'prosesTambahMateri');
$router->add('pengajar/edit_materi', 'PengajarController', 'editMateri');
$router->add('pengajar/proses_edit_materi', 'PengajarController', 'prosesEditMateri');
$router->add('pengajar/hapus_materi', 'PengajarController', 'hapusMateri');
$router->add('pengajar/tugas', 'PengajarController', 'tugas');
$router->add('pengajar/tambah_tugas', 'PengajarController', 'tambahTugas');
$router->add('pengajar/proses_tambah_tugas', 'PengajarController', 'prosesTambahTugas');
$router->add('pengajar/edit_tugas', 'PengajarController', 'editTugas');
$router->add('pengajar/proses_edit_tugas', 'PengajarController', 'prosesEditTugas');
$router->add('pengajar/hapus_tugas', 'PengajarController', 'hapusTugas');
$router->add('pengajar/pengumpulan', 'PengajarController', 'pengumpulan');
$router->add('pengajar/proses_nilai', 'PengajarController', 'prosesNilai');

// Route Portal Siswa
$router->add('siswa/dashboard', 'SiswaController', 'dashboard');
$router->add('siswa/mapel', 'SiswaController', 'mapel');
$router->add('siswa/gabung_kelas', 'SiswaController', 'gabungKelas');
$router->add('siswa/materi', 'SiswaController', 'materi');
$router->add('siswa/detail_materi', 'SiswaController', 'detailMateri');
$router->add('siswa/tugas', 'SiswaController', 'tugas');
$router->add('siswa/detail_tugas', 'SiswaController', 'detailTugas');
$router->add('siswa/kumpulkan_tugas', 'SiswaController', 'kumpulkanTugas');
$router->add('siswa/proses_kumpulkan_tugas', 'SiswaController', 'prosesKumpulkanTugas');
$router->add('siswa/riwayat_tugas', 'SiswaController', 'riwayatTugas');

// Route Profil (Pengajar & Siswa)
$router->add('profil', 'ProfilController', 'index');
$router->add('profil/update_nama', 'ProfilController', 'updateNama');
$router->add('profil/update_password', 'ProfilController', 'updatePassword');
$router->add('profil/update_avatar', 'ProfilController', 'updateAvatar');

$page = $_GET['page'] ?? 'home';
$router->dispatch($page);