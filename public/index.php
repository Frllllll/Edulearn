<?php
session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/models/User.php';

$router = new Router();

// Route Umum & Autentikasi
$router->add('home', 'HomeController', 'index');
$router->add('login', 'AuthController', 'login');
$router->add('auth/proses_login', 'AuthController', 'prosesLogin');
$router->add('register', 'AuthController', 'register'); // BARU
$router->add('auth/proses_register', 'AuthController', 'prosesRegister'); // BARU
$router->add('logout', 'AuthController', 'logout');

// Route Portal Pengajar
$router->add('pengajar/dashboard', 'PengajarController', 'dashboard');
$router->add('pengajar/mapel', 'PengajarController', 'mapel');
$router->add('pengajar/tambah_mapel', 'PengajarController', 'tambahMapel');
$router->add('pengajar/materi', 'PengajarController', 'materi');
$router->add('pengajar/tambah_materi', 'PengajarController', 'tambahMateri');
$router->add('pengajar/edit_materi', 'PengajarController', 'editMateri');
$router->add('pengajar/tugas', 'PengajarController', 'tugas');
$router->add('pengajar/tambah_tugas', 'PengajarController', 'tambahTugas');
$router->add('pengajar/edit_tugas', 'PengajarController', 'editTugas');
$router->add('pengajar/pengumpulan', 'PengajarController', 'pengumpulan');

// Route Portal Siswa
$router->add('siswa/dashboard', 'SiswaController', 'dashboard');
$router->add('siswa/mapel', 'SiswaController', 'mapel');
$router->add('siswa/materi', 'SiswaController', 'materi');
$router->add('siswa/detail_materi', 'SiswaController', 'detailMateri');
$router->add('siswa/tugas', 'SiswaController', 'tugas');
$router->add('siswa/detail_tugas', 'SiswaController', 'detailTugas');
$router->add('siswa/kumpulkan_tugas', 'SiswaController', 'kumpulkanTugas');
$router->add('siswa/riwayat_tugas', 'SiswaController', 'riwayatTugas');

$page = $_GET['page'] ?? 'home';
$router->dispatch($page);