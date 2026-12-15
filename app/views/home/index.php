<?php
$isLoggedIn   = !empty($currentUser);
$dashboardUrl = ($isLoggedIn && ($currentUser['role'] ?? '') === 'pengajar')
    ? 'index.php?page=pengajar/dashboard'
    : 'index.php?page=siswa/dashboard';
?><!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <meta name="description" content="EduLearn adalah platform pembelajaran digital untuk pengajar membagikan materi dalam berbagai format serta tugas, dan siswa belajar secara terstruktur.">
  <title>EduLearn — Platform E-Learning Pengajar &amp; Siswa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=20261214">
  <link rel="stylesheet" href="assets/css/fitur.css?v=20261215">
</head>

<body>
  <a class="skip-link" href="#main">Lewati ke konten utama</a>

  <!-- Main Sticky Navbar -->
  <header class="site-header">
    <div class="wrap header-inner">
      <a href="index.php?page=home" class="brand-logo">
        <img src="assets/img/logo-edulearn.png" alt="EduLearn" class="brand-logo-img">
      </a>

      <nav id="mainNav" class="main-nav" aria-label="Navigasi utama">
        <a href="#beranda" class="active">Beranda</a>
        <a href="#tentang">Sistem Belajar</a>
        <a href="#fitur">Fitur</a>
        <a href="index.php?page=pengajar/dashboard">Portal Pengajar</a>
        <a href="index.php?page=siswa/dashboard">Portal Siswa</a>
      </nav>

      <div class="header-actions">
        <a href="index.php?page=login" class="btn btn-primary btn-sm">Masuk <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
          </svg></a>
        <button id="navToggle" class="mobile-menu-btn" aria-label="Buka menu navigasi" aria-expanded="false">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="4" y1="6" x2="20" y2="6" />
            <line x1="4" y1="12" x2="20" y2="12" />
            <line x1="4" y1="18" x2="20" y2="18" />
          </svg>
        </button>
      </div>
    </div>
  </header>

  <main id="main">
    <!-- Hero Section (First Screen) -->
    <section id="beranda" class="landing-hero" data-enter>
      <div class="wrap hero-grid">
        <div>
          <span class="eyebrow">Platform E-Learning Terpadu</span>
          <h1>Pembelajaran Online Terasa Seperti <span>Kelas Nyata</span></h1>
          <p class="hero-lead">Satu ruang belajar bagi pengajar untuk membagikan materi dalam berbagai format dan tugas, serta bagi siswa untuk belajar mandiri dan memantau progres nilai.</p>

          <ul class="hero-checks">
            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12" />
              </svg> Materi Terstruktur dalam Berbagai Format</li>
            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12" />
              </svg> Pengumpulan Tugas Online</li>
            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12" />
              </svg> Rekap Nilai Transparan</li>
          </ul>

          <div class="hero-cta-row">
            <a href="index.php?page=login" class="btn btn-primary">Mulai Belajar <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12" />
                <polyline points="12 5 19 12 12 19" />
              </svg></a>
            <a href="#fitur" class="btn btn-dark">Lihat Fitur <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12" />
                <polyline points="12 5 19 12 12 19" />
              </svg></a>
          </div>
        </div>

        <div class="hero-visual">
          <div class="hero-photo-frame media-frame">
            <img src="assets/img/hero.jpg" alt="Mahasiswa membawa laptop dan mengacungkan jempol siap belajar di EduLearn">
          </div>

          <div class="floating-stat floating-stat-right">
            <div class="floating-stat-icon" style="background: var(--danger-soft); color: var(--danger);">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="23 7 16 12 23 17 23 7" />
                <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
              </svg>
            </div>
            <div>
              <strong>120+</strong>
              <span>Materi Belajar</span>
            </div>
          </div>

          <div class="floating-stat floating-stat-left">
            <div class="floating-stat-icon" style="background: var(--primary-soft); color: var(--primary);">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
              </svg>
            </div>
            <div>
              <strong>1.250+</strong>
              <span>Siswa &amp; Pengajar Aktif</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 5-Item Feature Strip -->
    <section class="feature-strip" aria-label="Keunggulan sistem">
      <div class="wrap feature-strip-grid">
        <div class="strip-item">
          <span class="strip-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polygon points="23 7 16 12 23 17 23 7" />
              <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
            </svg></span>
          <span>Materi Pembelajaran</span>
        </div>
        <div class="strip-item">
          <span class="strip-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="12" r="10" />
              <polyline points="12 6 12 12 16 14" />
            </svg></span>
          <span>Akses Materi 24/7</span>
        </div>
        <div class="strip-item">
          <span class="strip-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
              <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
            </svg></span>
          <span>Tugas &amp; Deadline</span>
        </div>
        <div class="strip-item">
          <span class="strip-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
              <circle cx="9" cy="7" r="4" />
              <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
              <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg></span>
          <span>Portal Guru &amp; Siswa</span>
        </div>
        <div class="strip-item">
          <span class="strip-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="8" r="7" />
              <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88" />
            </svg></span>
          <span>Riwayat Penilaian</span>
        </div>
      </div>
    </section>

    <!-- About / System Overview Section -->
    <section id="tentang" class="section-block section-alt">
      <div class="wrap about-grid">
        <div class="about-collage">
          <div class="media-frame">
            <img src="assets/img/about-1.png" alt="Tampilan progres materi dan evaluasi kelas di EduLearn">
          </div>
          <div class="media-frame about-collage-secondary">
            <img src="assets/img/about-2.png" alt="Tampilan panel penilaian dan rekap pengumpulan tugas siswa">
          </div>
        </div>

        <div>
          <span class="eyebrow">Kenali Sistem EduLearn</span>
          <h2 class="section-title">Kelola Kelas Digital, Materi, dan Tugas dalam Satu Tempat</h2>
          <p class="section-desc">Dirancang khusus untuk kebutuhan belajar-mengajar modern. Pengajar memiliki ruang kerja terpisah untuk mengatur mata pelajaran dan memeriksa jawaban siswa, sementara siswa fokus pada materi dan tenggat tugas.</p>

          <ul class="checklist">
            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12" />
              </svg> Dua hak akses terpisah: Dashboard Pengajar dan Dashboard Siswa</li>
            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12" />
              </svg> Bagikan materi berupa dokumen, presentasi, gambar, video, atau tautan</li>
            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12" />
              </svg> Pemantauan status pengumpulan dan riwayat nilai otomatis</li>
          </ul>

          <a href="index.php?page=login" class="btn btn-primary">Masuk ke Sistem <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="5" y1="12" x2="19" y2="12" />
              <polyline points="12 5 19 12 12 19" />
            </svg></a>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="section-block fitur-section">
      <div class="wrap">
        <!-- Baris atas: teks di kiri, foto di kanan (gaya dan CSS-nya ada di assets/css/fitur.css) -->
        <div class="fitur-intro">
          <div class="fitur-intro-text">
            <span class="eyebrow">Fitur Utama Website</span>
            <h2 class="section-title">Semua yang Anda Butuhkan untuk Belajar &amp; Mengajar</h2>
            <p class="section-desc">EduLearn menyediakan fitur terstruktur bagi pengajar dan siswa dalam mengelola kelas, materi, tugas, hingga penilaian.</p>

            <div class="fitur-stats">
              <div class="fitur-stat">
                <strong>6</strong>
                <span>Fitur Utama</span>
              </div>
              <div class="fitur-stat fitur-stat-sky">
                <strong>2</strong>
                <span>Portal Terpisah</span>
              </div>
              <div class="fitur-stat fitur-stat-amber">
                <strong>24/7</strong>
                <span>Akses Materi</span>
              </div>
            </div>
          </div>

          <div class="fitur-visual">
            <!-- Ganti foto: cukup ubah nama file di src (taruh file barunya di assets/img/) -->
            <div class="fitur-photo-frame media-frame">
              <img src="assets/img/rusty.jpg.png" alt="Ilustrasi siswa berseragam dengan logo EduLearn" loading="lazy">
            </div>

            <div class="floating-stat fitur-float fitur-float-top">
              <div class="floating-stat-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                  <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                </svg>
              </div>
              <div>
                <strong>Tugas &amp; Tenggat</strong>
                <span>Pengumpulan online</span>
              </div>
            </div>

            <div class="floating-stat fitur-float fitur-float-bottom">
              <div class="floating-stat-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                  <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
              </div>
              <div>
                <strong>Nilai Transparan</strong>
                <span>Riwayat tiap siswa</span>
              </div>
            </div>
          </div>
        </div>

        <div class="cards-grid-3 features-grid">
          <article class="feature-card card-lift">
            <div class="feature-card-head">
              <span class="kpi-icon blue"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                  <polyline points="10 17 15 12 10 7" />
                  <line x1="15" y1="12" x2="3" y2="12" />
                </svg></span>
              <span class="badge badge-primary">Pengajar &amp; Siswa</span>
            </div>
            <h3>Gabung Kelas via Kode Kelas</h3>
            <div class="feature-explain-card">
              <p>Pengajar otomatis mendapatkan kode unik saat membuat mata pelajaran, lalu siswa memasukkan kode tersebut untuk bergabung dan membuka akses materi serta tugas kelas.</p>
            </div>
            <div class="feature-card-foot">
              <span>Akses Kelas Terkontrol</span>
              <a href="index.php?page=login">Coba Sekarang &rarr;</a>
            </div>
          </article>

          <article class="feature-card card-lift">
            <div class="feature-card-head">
              <span class="kpi-icon sky"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <polygon points="23 7 16 12 23 17 23 7" />
                  <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
                </svg></span>
              <span class="badge badge-sky">Materi Belajar</span>
            </div>
            <h3>Materi Multi-Format Terstruktur</h3>
            <div class="feature-explain-card">
              <p>Pengajar dapat membagikan materi dalam bentuk video, PDF, dokumen, presentasi, gambar, atau tautan yang disusun rapi per mata pelajaran agar mudah dipelajari siswa.</p>
            </div>
            <div class="feature-card-foot">
              <span>Video, PDF &amp; Tautan</span>
              <a href="index.php?page=login">Coba Sekarang &rarr;</a>
            </div>
          </article>

          <article class="feature-card card-lift">
            <div class="feature-card-head">
              <span class="kpi-icon amber"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                  <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                </svg></span>
              <span class="badge badge-warning">Penugasan</span>
            </div>
            <h3>Kelola Tugas &amp; Tenggat Waktu</h3>
            <div class="feature-explain-card">
              <p>Pengajar dapat membuat tugas lengkap dengan lampiran soal dan batas waktu, sementara siswa memantau tugas aktif serta mengunggah file jawaban secara online.</p>
            </div>
            <div class="feature-card-foot">
              <span>Pengumpulan Online</span>
              <a href="index.php?page=login">Coba Sekarang &rarr;</a>
            </div>
          </article>

          <article class="feature-card card-lift">
            <div class="feature-card-head">
              <span class="kpi-icon emerald"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                  <polyline points="22 4 12 14.01 9 11.01" />
                </svg></span>
              <span class="badge badge-success">Evaluasi</span>
            </div>
            <h3>Pemeriksaan &amp; Riwayat Nilai</h3>
            <div class="feature-explain-card">
              <p>Pengajar dapat memeriksa file jawaban yang masuk dan memberikan nilai, sedangkan siswa langsung melihat status pengumpulan serta rekap nilai di halaman riwayat tugas.</p>
            </div>
            <div class="feature-card-foot">
              <span>Rekap Nilai Transparan</span>
              <a href="index.php?page=login">Coba Sekarang &rarr;</a>
            </div>
          </article>

          <article class="feature-card card-lift">
            <div class="feature-card-head">
              <span class="kpi-icon blue"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="3" y="3" width="7" height="7" />
                  <rect x="14" y="3" width="7" height="7" />
                  <rect x="14" y="14" width="7" height="7" />
                  <rect x="3" y="14" width="7" height="7" />
                </svg></span>
              <span class="badge badge-primary">Akses Terpisah</span>
            </div>
            <h3>Dashboard Pengajar &amp; Siswa</h3>
            <div class="feature-explain-card">
              <p>Setiap peran memiliki dashboard khusus dengan ringkasan statistik, aktivitas terbaru, progres belajar per mata pelajaran, dan daftar tugas mendekati tenggat.</p>
            </div>
            <div class="feature-card-foot">
              <span>Ruang Kerja Terpisah</span>
              <a href="index.php?page=login">Coba Sekarang &rarr;</a>
            </div>
          </article>

          <article class="feature-card card-lift">
            <div class="feature-card-head">
              <span class="kpi-icon sky"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                </svg></span>
              <span class="badge badge-sky">Navigasi Cepat</span>
            </div>
            <h3>Filter Kategori &amp; Pencarian Portal</h3>
            <div class="feature-explain-card">
              <p>Di dalam portal pengajar maupun siswa, tersedia filter mata pelajaran, filter status tugas, serta pencarian cepat untuk menemukan materi atau pengumpulan siswa.</p>
            </div>
            <div class="feature-card-foot">
              <span>Pencarian Real-Time</span>
              <a href="index.php?page=login">Coba Sekarang &rarr;</a>
            </div>
          </article>
        </div>

        <div style="text-align: center; margin-top: 36px;">
          <a href="index.php?page=login" class="btn btn-primary">Masuk &amp; Jelajahi Portal <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="5" y1="12" x2="19" y2="12" />
              <polyline points="12 5 19 12 12 19" />
            </svg></a>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="wrap">
      <div class="footer-grid">
        <div>
          <a href="index.php?page=home" class="brand-logo brand-logo-pill" style="margin-bottom: 14px;">
            <img src="assets/img/logo-edulearn.png" alt="EduLearn" class="brand-logo-img">
          </a>
          <p style="font-size: 14px; color: #94a3b8; max-width: 300px;">Platform e-learning untuk pengelolaan materi pembelajaran, penugasan, dan evaluasi siswa secara terpusat.</p>
        </div>
        <div>
          <h4>Akses Cepat</h4>
          <ul class="footer-links">
            <li><a href="index.php?page=home">Beranda</a></li>
            <li><a href="#tentang">Sistem Belajar</a></li>
            <li><a href="#fitur">Fitur</a></li>
            <li><a href="index.php?page=login">Masuk Akun</a></li>
          </ul>
        </div>
        <div>
          <h4>Portal Sistem</h4>
          <ul class="footer-links">
            <li><a href="index.php?page=pengajar/dashboard">Dashboard Pengajar</a></li>
            <li><a href="index.php?page=siswa/dashboard">Dashboard Siswa</a></li>
            <li><a href="index.php?page=siswa/materi">Materi</a></li>
          </ul>
        </div>
        <div>
          <h4>Kontak</h4>
          <ul class="footer-links">
            <li>Jl. HS. Ronggo Waluyo, Telukjambe Timur</li>
            <li>halo@edulearn.example</li>
            <li>Senin – Sabtu, 08.00 – 17.00 WIB</li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; 2026 EduLearn. Hak cipta dilindungi.</span>
        <span>Foto hero disediakan oleh pemilik proyek.</span>
      </div>
    </div>
  </footer>

  <script src="assets/js/script.js"></script>
</body>

</html>