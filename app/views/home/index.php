<!DOCTYPE html>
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
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <a class="skip-link" href="#main">Lewati ke konten utama</a>

  <!-- Top Utility Bar -->
  <div class="top-utility">
    <div class="wrap top-utility-inner">
      <div class="utility-group">
        <span class="utility-item">Jl. HS. Ronggo Waluyo, Telukjambe Timur</span>
        <span class="utility-item">halo@edulearn.example</span>
        <span class="utility-item">Senin – Sabtu: 08.00 – 17.00 WIB</span>
      </div>
      <a href="index.php?page=login" class="utility-login">Masuk Akun</a>
    </div>
  </div>

  <!-- Main Sticky Navbar -->
  <header class="site-header">
    <div class="wrap header-inner">
      <a href="index.php?page=home" class="brand-logo">
        <span class="brand-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
            <path d="M6 12v5c3 3 9 3 12 0v-5" />
          </svg></span>
        Edu<span>Learn</span>
      </a>

      <nav id="mainNav" class="main-nav" aria-label="Navigasi utama">
        <a href="#beranda" class="active">Beranda</a>
        <a href="#tentang">Sistem Belajar</a>
        <a href="#mapel">Mata Pelajaran</a>
        <a href="index.php?page=pengajar/dashboard">Portal Pengajar</a>
        <a href="index.php?page=siswa/dashboard">Portal Siswa</a>
      </nav>

      <div class="header-actions">
        <div class="header-search">
          <input type="search" placeholder="Cari mata pelajaran..." aria-label="Cari mata pelajaran" data-search-target=".course-card">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.3-4.3" />
          </svg>
        </div>
        <a href="index.php?page=login" class="btn btn-primary btn-sm">Masuk <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
          </svg></a>
        <button id="navToggle" class="mobile-menu-btn" aria-label="Buka menu navigasi" aria-expanded="false">
          <svg width="22" height="22" viewBox="0 0 2a4 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
            <a href="#mapel" class="btn btn-dark">Lihat Mata Pelajaran <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

    <!-- Popular Courses / Mata Pelajaran Section -->
    <section id="mapel" class="section-block">
      <div class="wrap">
        <div class="section-head-center">
          <span class="eyebrow" style="justify-content: center;">Katalog Mata Pelajaran</span>
          <h2 class="section-title">Mata Pelajaran Populer</h2>
          <p class="section-desc" style="margin-bottom: 0;">Pilih kategori untuk melihat daftar kelas yang tersedia lengkap dengan materi dan evaluasi tugas.</p>
        </div>

        <!-- Category Filter Tabs -->
        <div class="category-tabs" data-filter-group=".course-card" role="tablist" aria-label="Filter kategori mata pelajaran">
          <button type="button" class="cat-tab active" data-filter="all">
            <span class="cat-tab-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
              </svg></span>
            <div>
              <strong>Semua Mapel</strong>
              <span>4 Mata Pelajaran</span>
            </div>
          </button>
          <button type="button" class="cat-tab" data-filter="web">
            <span class="cat-tab-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="23 7 16 12 23 17 23 7" />
                <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
              </svg></span>
            <div>
              <strong>Pemrograman Web</strong>
              <span>14 Materi</span>
            </div>
          </button>
          <button type="button" class="cat-tab" data-filter="db">
            <span class="cat-tab-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
              </svg></span>
            <div>
              <strong>Basis Data</strong>
              <span>11 Materi</span>
            </div>
          </button>
          <button type="button" class="cat-tab" data-filter="uiux">
            <span class="cat-tab-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="8" r="7" />
                <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88" />
              </svg></span>
            <div>
              <strong>Desain &amp; Jaringan</strong>
              <span>16 Materi</span>
            </div>
          </button>
        </div>

        <!-- 4-Column Course Cards -->
        <div class="courses-grid">
          <article class="course-card card-lift card-link" data-category="web">
            <div class="course-thumb">
              <img src="assets/img/course-web.png" alt="Sampul kelas Pemrograman Web Modern">
              <span class="course-duration">14 Materi</span>
            </div>
            <div class="course-body">
              <h3>Pemrograman Web Native HTML, CSS &amp; PHP</h3>
              <div class="course-meta">
                <span>6 Tugas Aktif</span>
                <span>Tingkat Dasar</span>
              </div>
              <div class="course-footer">
                <div class="instructor-chip">
                  <img src="assets/img/avatar-guru.png" alt="Pak Budi Santoso" class="avatar-xs">
                  <span>Pak Budi</span>
                </div>
                <a href="index.php?page=login" class="badge badge-primary">Akses</a>
              </div>
            </div>
          </article>

          <article class="course-card card-lift card-link" data-category="db">
            <div class="course-thumb">
              <img src="assets/img/course-db.png" alt="Sampul kelas Basis Data Relasional MySQL">
              <span class="course-duration">11 Materi</span>
            </div>
            <div class="course-body">
              <h3>Perancangan Basis Data &amp; Query MySQL</h3>
              <div class="course-meta">
                <span>5 Tugas Aktif</span>
                <span>Tingkat Dasar</span>
              </div>
              <div class="course-footer">
                <div class="instructor-chip">
                  <img src="assets/img/avatar-guru.png" alt="Pak Budi Santoso" class="avatar-xs">
                  <span>Pak Budi</span>
                </div>
                <a href="index.php?page=login" class="badge badge-primary">Akses</a>
              </div>
            </div>
          </article>

          <article class="course-card card-lift card-link" data-category="uiux">
            <div class="course-thumb">
              <img src="assets/img/course-uiux.png" alt="Sampul kelas Desain Sistem dan Antarmuka">
              <span class="course-duration">9 Materi</span>
            </div>
            <div class="course-body">
              <h3>Desain Antarmuka UI/UX &amp; Layout Responsif</h3>
              <div class="course-meta">
                <span>4 Tugas Aktif</span>
                <span>Menengah</span>
              </div>
              <div class="course-footer">
                <div class="instructor-chip">
                  <img src="assets/img/avatar-s1.png" alt="Bu Andini Rahma" class="avatar-xs">
                  <span>Bu Andini</span>
                </div>
                <a href="index.php?page=login" class="badge badge-primary">Akses</a>
              </div>
            </div>
          </article>

          <article class="course-card card-lift card-link" data-category="uiux">
            <div class="course-thumb">
              <img src="assets/img/course-net.png" alt="Sampul kelas Jaringan Komputer Dasar">
              <span class="course-duration">7 Materi</span>
            </div>
            <div class="course-body">
              <h3>Fundamental Jaringan Komputer &amp; Routing</h3>
              <div class="course-meta">
                <span>4 Tugas Aktif</span>
                <span>Menengah</span>
              </div>
              <div class="course-footer">
                <div class="instructor-chip">
                  <img src="assets/img/avatar-s3.png" alt="Pak Reza Pratama" class="avatar-xs">
                  <span>Pak Reza</span>
                </div>
                <a href="index.php?page=login" class="badge badge-primary">Akses</a>
              </div>
            </div>
          </article>
        </div>

        <div style="text-align: center; margin-top: 36px;">
          <a href="index.php?page=login" class="btn btn-primary">Lihat Semua Mata Pelajaran <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
          <a href="index.php?page=home" class="brand-logo" style="color: #fff; margin-bottom: 14px;">
            <span class="brand-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                <path d="M6 12v5c3 3 9 3 12 0v-5" />
              </svg></span>
            Edu<span>Learn</span>
          </a>
          <p style="font-size: 14px; color: #94a3b8; max-width: 300px;">Platform e-learning untuk pengelolaan materi pembelajaran, penugasan, dan evaluasi siswa secara terpusat.</p>
        </div>
        <div>
          <h4>Akses Cepat</h4>
          <ul class="footer-links">
            <li><a href="index.php?page=home">Beranda</a></li>
            <li><a href="#mapel">Mata Pelajaran</a></li>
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