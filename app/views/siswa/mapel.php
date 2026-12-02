<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Mata Pelajaran — Portal Siswa EduLearn</title>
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
        <a href="index.php?page=siswa/mapel" class="active">Mata Pelajaran</a>
        <a href="index.php?page=siswa/materi">Materi</a>
        <a href="index.php?page=siswa/tugas">Daftar Tugas</a>
        <a href="index.php?page=siswa/riwayat_tugas">Riwayat Tugas</a>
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
          <h1>Mata Pelajaran Saya</h1>
          <p>Pilih mata pelajaran untuk mempelajari materi dan mengerjakan tugas terkait.</p>
        </div>
      </div>

      <div class="courses-grid" style="grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));">
        <article class="course-card card-lift">
          <div class="course-thumb">
            <img src="assets/img/course-web.png" alt="Sampul Pemrograman Web">
            <span class="course-duration">75% Selesai</span>
          </div>
          <div class="course-body">
            <h3>Pemrograman Web Native</h3>
            <div class="course-meta"><span>14 Materi</span><span>2 Tugas Aktif</span></div>
            <div class="progress-track" style="margin-bottom: 16px;">
              <div class="progress-fill" style="width: 75%;"></div>
            </div>
            <div class="course-footer">
              <a href="index.php?page=siswa/materi" class="btn btn-primary btn-sm">Buka Materi</a>
              <a href="index.php?page=siswa/tugas" class="btn btn-outline btn-sm">Tugas</a>
            </div>
          </div>
        </article>

        <article class="course-card card-lift">
          <div class="course-thumb">
            <img src="assets/img/course-db.png" alt="Sampul Basis Data MySQL">
            <span class="course-duration">90% Selesai</span>
          </div>
          <div class="course-body">
            <h3>Basis Data Relasional MySQL</h3>
            <div class="course-meta"><span>11 Materi</span><span>1 Tugas Aktif</span></div>
            <div class="progress-track" style="margin-bottom: 16px;">
              <div class="progress-fill" style="width: 90%;"></div>
            </div>
            <div class="course-footer">
              <a href="index.php?page=siswa/materi" class="btn btn-primary btn-sm">Buka Materi</a>
              <a href="index.php?page=siswa/tugas" class="btn btn-outline btn-sm">Tugas</a>
            </div>
          </div>
        </article>

        <article class="course-card card-lift">
          <div class="course-thumb">
            <img src="assets/img/course-uiux.png" alt="Sampul Desain UI/UX">
            <span class="course-duration">50% Selesai</span>
          </div>
          <div class="course-body">
            <h3>Desain Antarmuka UI/UX</h3>
            <div class="course-meta"><span>9 Materi</span><span>1 Tugas Aktif</span></div>
            <div class="progress-track" style="margin-bottom: 16px;">
              <div class="progress-fill" style="width: 50%;"></div>
            </div>
            <div class="course-footer">
              <a href="index.php?page=siswa/materi" class="btn btn-primary btn-sm">Buka Materi</a>
              <a href="index.php?page=siswa/tugas" class="btn btn-outline btn-sm">Tugas</a>
            </div>
          </div>
        </article>

        <article class="course-card card-lift">
          <div class="course-thumb">
            <img src="assets/img/course-net.png" alt="Sampul Jaringan Komputer">
            <span class="course-duration">35% Selesai</span>
          </div>
          <div class="course-body">
            <h3>Jaringan Komputer Dasar</h3>
            <div class="course-meta"><span>7 Materi</span><span>1 Tugas Aktif</span></div>
            <div class="progress-track" style="margin-bottom: 16px;">
              <div class="progress-fill" style="width: 35%;"></div>
            </div>
            <div class="course-footer">
              <a href="index.php?page=siswa/materi" class="btn btn-primary btn-sm">Buka Materi</a>
              <a href="index.php?page=siswa/tugas" class="btn btn-outline btn-sm">Tugas</a>
            </div>
          </div>
        </article>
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