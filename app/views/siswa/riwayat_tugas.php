<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Riwayat Tugas — Portal Siswa EduLearn</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <a class="skip-link" href="#main">Lewati ke konten utama</a>

  <header class="student-header">
    <div class="wrap student-header-inner">
      <a href="index.php?page=siswa/dashboard" class="brand-logo">
        <span class="brand-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
            <path d="M6 12v5c3 3 9 3 12 0v-5" />
          </svg></span>
        Edu<span>Learn</span>
      </a>

      <nav id="mainNav" class="main-nav" aria-label="Navigasi Siswa">
        <a href="index.php?page=siswa/dashboard">Dashboard</a>
        <a href="index.php?page=siswa/mapel">Mata Pelajaran</a>
        <a href="index.php?page=siswa/materi">Materi</a>
        <a href="index.php?page=siswa/tugas">Daftar Tugas</a>
        <a href="index.php?page=siswa/riwayat_tugas" class="active">Riwayat Tugas</a>
      </nav>

      <div class="topbar-right">
        <button type="button" class="icon-btn" aria-label="Notifikasi" data-demo-action="2 tugas mendekati batas waktu pengumpulan.">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
          </svg>
          <span class="notif-dot"></span>
        </button>
        <div class="profile-chip">
          <img src="assets/img/avatar-siswa.png" alt="Foto profil Moch Farel" class="avatar-sm">
          <div>
            <strong>Moch Farel</strong>
            <span>Siswa</span>
          </div>
        </div>
        <a href="index.php?page=logout" class="btn btn-outline btn-sm">Keluar</a>
        <button id="navToggle" class="mobile-menu-btn" aria-label="Buka menu navigasi" aria-expanded="false">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="4" y1="6" x2="20" y2="6" />
            <line x1="4" y1="12" x2="20" y2="12" />
            <line x1="4" y1="18" x2="20" y2="18" />
          </svg>
        </button>
      </div>
    </div>
  </header>

  <main id="main" class="student-main">
    <div class="wrap">

      <div class="welcome-row" data-enter>
        <div>
          <h1>Riwayat Pengumpulan Tugas</h1>
          <p>Rekap seluruh tugas yang telah Anda kumpulkan beserta status penilaian dari pengajar.</p>
        </div>
        <a href="index.php?page=siswa/tugas" class="btn btn-primary">Lihat Tugas Aktif</a>
      </div>

      <div class="panel">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Judul Tugas</th>
                <th>Mata Pelajaran</th>
                <th>Waktu Kumpul</th>
                <th>File Terkirim</th>
                <th>Status</th>
                <th>Nilai</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>Wireframe Aplikasi E-Learning</strong></td>
                <td><span class="badge badge-success">Desain UI/UX</span></td>
                <td>19 Nov 2026, 15:10</td>
                <td>farel_wireframe.pdf</td>
                <td><span class="badge badge-success">Sudah Dinilai</span></td>
                <td><strong style="font-size: 16px; color: var(--emerald);">92</strong></td>
              </tr>
              <tr>
                <td><strong>Struktur Semantik HTML5</strong></td>
                <td><span class="badge badge-primary">Pemrograman Web</span></td>
                <td>14 Nov 2026, 20:42</td>
                <td>farel_html5_semantik.zip</td>
                <td><span class="badge badge-success">Sudah Dinilai</span></td>
                <td><strong style="font-size: 16px; color: var(--emerald);">88</strong></td>
              </tr>
              <tr>
                <td><strong>Normalisasi Tabel 1NF – 3NF</strong></td>
                <td><span class="badge badge-sky">Basis Data</span></td>
                <td>10 Nov 2026, 18:05</td>
                <td>farel_normalisasi.pdf</td>
                <td><span class="badge badge-success">Sudah Dinilai</span></td>
                <td><strong style="font-size: 16px; color: var(--emerald);">95</strong></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </main>

  <footer class="site-footer">
    <div class="wrap">
      <div class="footer-grid">
        <div>
          <a href="index.php?page=siswa/dashboard" class="brand-logo" style="color: #fff; margin-bottom: 12px;">
            <span class="brand-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                <path d="M6 12v5c3 3 9 3 12 0v-5" />
              </svg></span>
            Edu<span>Learn</span>
          </a>
          <p style="font-size: 14px; color: #94a3b8; max-width: 280px;">Mendukung proses belajar mandiri siswa melalui materi terstruktur dalam berbagai format dan pengumpulan tugas daring.</p>
        </div>
        <div>
          <h4>Menu Siswa</h4>
          <ul class="footer-links">
            <li><a href="index.php?page=siswa/mapel">Mata Pelajaran</a></li>
            <li><a href="index.php?page=siswa/materi">Materi</a></li>
            <li><a href="index.php?page=siswa/tugas">Daftar Tugas</a></li>
            <li><a href="index.php?page=siswa/riwayat_tugas">Riwayat Tugas</a></li>
          </ul>
        </div>
        <div>
          <h4>Bantuan</h4>
          <ul class="footer-links">
            <li><a href="index.php?page=home">Halaman Utama</a></li>
            <li><a href="index.php?page=logout">Keluar Akun</a></li>
          </ul>
        </div>
        <div>
          <h4>Kontak</h4>
          <ul class="footer-links">
            <li>Jl. HS. Ronggo Waluyo, Telukjambe Timur</li>
            <li>halo@edulearn.example</li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; 2026 EduLearn. Hak cipta dilindungi.</span>
        <span>Portal Pembelajaran Siswa</span>
      </div>
    </div>
  </footer>

  <script src="assets/js/script.js"></script>
</body>

</html>