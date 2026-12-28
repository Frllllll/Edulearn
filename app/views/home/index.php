<?php
$isLoggedIn   = !empty($currentUser);
$dashboardUrl = ($isLoggedIn && ($currentUser['role'] ?? '') === 'pengajar')
    ? 'index.php?page=pengajar/dashboard'
    : 'index.php?page=siswa/dashboard';
$ctaLabel = $isLoggedIn ? 'Buka Dashboard' : 'Masuk Sekarang';
$ctaHref  = $isLoggedIn ? $dashboardUrl : 'index.php?page=login';

// Ambil statistik pengguna dari controller (tanpa mengubah backend)
$totalSiswaStat = !empty($overview['total_users']) && $overview['total_users'] >= 100
    ? number_format((int) $overview['total_users'], 0, ',', '.') . '+'
    : '1.250+';
?><!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="EduLearn adalah platform pembelajaran digital terpadu untuk pengajar membagikan materi serta tugas, dan siswa belajar secara terstruktur.">
  <title>EduLearn — Platform E-Learning Pengajar &amp; Siswa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/landing.css?v=20261223c">
  <link rel="icon" type="image/png" href="assets/img/logo-edulearn.png?v=1">
  <link rel="apple-touch-icon" href="assets/img/logo-edulearn.png?v=1">
</head>

<body class="landing-body">
  <a class="skip-link" href="#main">Lewati ke konten utama</a>

  <!-- 1. Top Utility Bar -->
  <div class="top-bar">
    <div class="lp-wrap top-bar-inner">
      <div class="top-bar-info">
        <a href="mailto:halo@edulearn.example" class="top-bar-link">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
          </svg>
          <span>halo@edulearn.example</span>
        </a>
        <a href="tel:+622671234567" class="top-bar-link">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
          </svg>
          <span>+123456789</span>
        </a>
      </div>

      <div class="top-bar-social">
        <span class="top-bar-social-label">Ikuti Kami:</span>
        <a href="#kontak" aria-label="Facebook EduLearn">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
          </svg>
        </a>
        <a href="#kontak" aria-label="Twitter EduLearn">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z" />
          </svg>
        </a>
        <a href="#kontak" aria-label="LinkedIn EduLearn">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
            <rect x="2" y="9" width="4" height="12" />
            <circle cx="4" cy="4" r="2" />
          </svg>
        </a>
      </div>
    </div>
  </div>

  <!-- 2. Main Sticky Navbar -->
  <header class="site-header">
    <div class="lp-wrap header-inner">
      <a href="index.php?page=home" class="brand-logo" aria-label="Beranda EduLearn">
        <img src="assets/img/logo-edulearn.png" alt="Logo EduLearn" class="brand-logo-img">
      </a>

      <nav id="mainNav" class="main-nav" aria-label="Navigasi utama">
        <a href="#beranda" class="active">Beranda</a>
        <a href="#fitur">Fitur Kami</a>
        <a href="#keunggulan">Keunggulan</a>
        <div class="nav-dropdown" id="portalDropdown">
          <button type="button" class="nav-dropdown-trigger" id="portalTrigger" aria-expanded="false" aria-haspopup="true">
            <span>Portal</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </button>
          <div class="nav-dropdown-menu" role="menu">
            <a href="index.php?page=pengajar/dashboard" role="menuitem">Portal Pengajar</a>
            <a href="index.php?page=siswa/dashboard" role="menuitem">Portal Siswa</a>
          </div>
        </div>
        <a href="#faq">FAQ</a>
        <a href="#kontak">Kontak</a>
      </nav>

      <div class="header-actions">
        <button type="button" id="searchToggle" class="icon-btn" aria-label="Cari fitur atau pertanyaan" aria-expanded="false" aria-controls="searchDrawer">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
          </svg>
        </button>
        <a href="<?= htmlspecialchars($ctaHref) ?>" class="lp-btn lp-btn-orange lp-btn-sm"><?= htmlspecialchars($ctaLabel) ?></a>
        <button type="button" id="navToggle" class="mobile-menu-btn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mainNav">
          <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="4" y1="6" x2="20" y2="6" />
            <line x1="4" y1="12" x2="20" y2="12" />
            <line x1="4" y1="18" x2="20" y2="18" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Search Drawer -->
    <div id="searchDrawer" class="search-drawer">
      <div class="lp-wrap">
        <form id="landingSearchForm" class="search-drawer-form" role="search">
          <label for="landingSearchInput" class="sr-only">Cari fitur atau pertanyaan</label>
          <input type="search" id="landingSearchInput" placeholder="Cari fitur atau FAQ (mis. Kode Kelas, Tugas, Nilai, Ponsel)...">
          <button type="submit" class="lp-btn lp-btn-royal lp-btn-sm">Cari</button>
        </form>
      </div>
    </div>
  </header>

  <main id="main">
    <!-- 3. Hero Section -->
    <section id="beranda" class="hero-section">
      <div class="lp-wrap hero-grid">
        <div class="hero-copy">
          <span class="hero-eyebrow">Platform E-Learning Terpadu</span>
          <h1>Wujudkan Masa Depan Bersama <span class="text-royal">EduLearn</span></h1>
          <p class="hero-lead">Satu ruang belajar digital bagi pengajar untuk membagikan materi multi-format serta tugas, dan bagi siswa untuk belajar mandiri dengan progres nilai yang transparan.</p>

          <div class="hero-cta-row">
            <a href="#fitur" class="lp-btn lp-btn-royal">Lihat Fitur Kami</a>
            <a href="#keunggulan" class="lp-btn lp-btn-outline">
              <span>Pelajari Lebih</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm-2 14.5v-9l6 4.5z" />
              </svg>
            </a>
          </div>
        </div>

        <div class="hero-visual">
          <div class="hero-blob" aria-hidden="true"></div>
          <span class="hero-dots" aria-hidden="true"></span>
          <svg class="hero-sparkle" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l2.1 7.9L22 12l-7.9 2.1L12 22l-2.1-7.9L2 12l7.9-2.1z" />
          </svg>

          <div class="hero-photo-frame img-zoom">
            <img src="assets/img/hero.jpg" alt="Siswi EduLearn tersenyum siap memulai pembelajaran online di kelas">
          </div>

          <div class="hero-float hero-float-students">
            <span class="hero-float-icon blue" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
              </svg>
            </span>
            <div>
              <strong><?= htmlspecialchars($totalSiswaStat) ?></strong>
              <span>Siswa Aktif</span>
            </div>
            <div class="avatar-stack" aria-hidden="true">
              <img src="assets/img/avatar-s1.png" alt="">
              <img src="assets/img/avatar-s2.png" alt="">
              <img src="assets/img/avatar-s3.png" alt="">
              <img src="assets/img/avatar-siswa.png" alt="">
            </div>
          </div>

          <div class="hero-float hero-float-rate">
            <span class="hero-float-icon amber" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="6" />
                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11" />
              </svg>
            </span>
            <div>
              <strong>95%</strong>
              <span>Tingkat Kelulusan</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Fitur Kami & Mengapa Memilih Kami -->
    <section id="fitur" class="lp-section">
      <div class="lp-wrap split-feat-why">
        <!-- Left: Fitur Kami -->
        <div>
          <div class="section-head-row">
            <h2 class="section-heading">Fitur Kami</h2>
            <a href="<?= htmlspecialchars($ctaHref) ?>" class="view-all-link">Coba Sekarang</a>
          </div>

          <div class="features-grid">
            <article class="feat-card hover-lift" data-search-item>
              <span class="feat-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                  <polyline points="10 17 15 12 10 7" />
                  <line x1="15" y1="12" x2="3" y2="12" />
                </svg>
              </span>
              <div class="feat-card-text">
                <h3>Kode Kelas</h3>
                <p>Gabung kelas unik</p>
              </div>
            </article>

            <article class="feat-card hover-lift" data-search-item>
              <span class="feat-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <polygon points="23 7 16 12 23 17 23 7" />
                  <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
                </svg>
              </span>
              <div class="feat-card-text">
                <h3>Materi Lengkap</h3>
                <p>PDF, video &amp; tautan</p>
              </div>
            </article>

            <article class="feat-card hover-lift" data-search-item>
              <span class="feat-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                  <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                </svg>
              </span>
              <div class="feat-card-text">
                <h3>Kelola Tugas</h3>
                <p>Tenggat &amp; unggah</p>
              </div>
            </article>

            <article class="feat-card hover-lift" data-search-item>
              <span class="feat-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                  <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
              </span>
              <div class="feat-card-text">
                <h3>Riwayat Nilai</h3>
                <p>Rekap transparan</p>
              </div>
            </article>

            <article class="feat-card hover-lift" data-search-item>
              <span class="feat-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="3" width="7" height="7" />
                  <rect x="14" y="3" width="7" height="7" />
                  <rect x="14" y="14" width="7" height="7" />
                  <rect x="3" y="14" width="7" height="7" />
                </svg>
              </span>
              <div class="feat-card-text">
                <h3>Dua Portal</h3>
                <p>Guru &amp; siswa</p>
              </div>
            </article>

            <article class="feat-card hover-lift" data-search-item>
              <span class="feat-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                </svg>
              </span>
              <div class="feat-card-text">
                <h3>Filter Cepat</h3>
                <p>Pencarian instan</p>
              </div>
            </article>
          </div>
        </div>

        <!-- Right: Why Choose Us -->
        <div id="keunggulan">
          <div class="section-head-row">
            <h2 class="section-heading">Mengapa Memilih Kami</h2>
          </div>

          <div class="why-layout">
            <div class="why-grid">
              <article class="why-item hover-lift">
                <span class="why-icon" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                  </svg>
                </span>
                <div>
                  <h3>Pengajar Terpercaya</h3>
                  <p>Materi disusun terarah oleh guru dan praktisi berpengalaman.</p>
                </div>
              </article>

              <article class="why-item hover-lift">
                <span class="why-icon" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                  </svg>
                </span>
                <div>
                  <h3>Belajar Fleksibel</h3>
                  <p>Akses materi kapan saja dan di mana saja sesuai ritme belajar.</p>
                </div>
              </article>

              <article class="why-item hover-lift">
                <span class="why-icon" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="23 7 16 12 23 17 23 7" />
                    <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
                  </svg>
                </span>
                <div>
                  <h3>Materi Multi-Format</h3>
                  <p>Mendukung video, PDF, dokumen, gambar, hingga tautan referensi.</p>
                </div>
              </article>

              <article class="why-item hover-lift">
                <span class="why-icon" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                  </svg>
                </span>
                <div>
                  <h3>Evaluasi Transparan</h3>
                  <p>Pengumpulan tugas online dan rekap nilai tercatat otomatis.</p>
                </div>
              </article>
            </div>

            <div class="why-visual">
              <div class="why-visual-blob" aria-hidden="true"></div>
              <div class="why-visual-frame img-zoom">
                <img src="assets/img/rusty.jpg.png" alt="Ilustrasi visual unggulan platform EduLearn">
              </div>
              <div class="why-badge">
                <strong>24/7</strong>
                <span>Akses<br>Belajar</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="lp-wrap">
        <div id="searchEmptyNote" class="search-empty-note" role="status">
          Tidak ada fitur atau pertanyaan yang cocok dengan pencarian Anda.
          <button type="button" class="view-all-link" data-reset-search style="margin-left: 8px; background: none; border: 0; cursor: pointer;">Reset Pencarian</button>
        </div>
      </div>
    </section>

    <!-- 5. FAQ Accordion Section -->
    <section id="faq" class="faq-section">
      <div class="lp-wrap faq-layout">
        <div class="faq-intro">
          <span class="faq-eyebrow">Bantuan &amp; Informasi</span>
          <h2 class="section-heading">Pertanyaan Umum</h2>
          <p class="section-sub">Temukan jawaban cepat seputar cara bergabung ke kelas, mengakses materi, dan memantau nilai di EduLearn.</p>
          <a href="<?= htmlspecialchars($ctaHref) ?>" class="lp-btn lp-btn-royal lp-btn-sm">Masuk ke Portal</a>
        </div>

        <div class="faq-list">
          <div class="faq-item open" data-faq-item data-search-item>
            <button type="button" class="faq-trigger" aria-expanded="true" aria-controls="faq-panel-1" id="faq-btn-1">
              <span>Bagaimana cara bergabung ke kelas?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </span>
            </button>
            <div class="faq-panel" id="faq-panel-1" role="region" aria-labelledby="faq-btn-1">
              Masuk ke akun siswa Anda, buka menu Mata Pelajaran, lalu masukkan kode kelas unik yang dibagikan oleh pengajar.
            </div>
          </div>

          <div class="faq-item" data-faq-item data-search-item>
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-2" id="faq-btn-2">
              <span>Apakah materi bisa diakses dari ponsel?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </span>
            </button>
            <div class="faq-panel" id="faq-panel-2" role="region" aria-labelledby="faq-btn-2">
              Ya, tampilan EduLearn responsif sehingga materi PDF, video, dan tugas dapat dibuka dengan nyaman dari ponsel maupun tablet.
            </div>
          </div>

          <div class="faq-item" data-faq-item data-search-item>
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-3" id="faq-btn-3">
              <span>Apakah nilai tugas tercatat otomatis?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </span>
            </button>
            <div class="faq-panel" id="faq-panel-3" role="region" aria-labelledby="faq-btn-3">
              Setelah pengajar memeriksa file jawaban dan memasukkan nilai, status serta catatan evaluasi langsung muncul di Riwayat Tugas siswa.
            </div>
          </div>

          <div class="faq-item" data-faq-item data-search-item>
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-4" id="faq-btn-4">
              <span>Bagaimana jika butuh bantuan teknis?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </span>
            </button>
            <div class="faq-panel" id="faq-panel-4" role="region" aria-labelledby="faq-btn-4">
              Silakan hubungi tim pengelola melalui email halo@edulearn.example atau telepon pada jam layanan Senin – Sabtu.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. Newsletter Banner -->
    <section class="newsletter-section" aria-label="Berlangganan informasi terbaru">
      <div class="lp-wrap">
        <div class="newsletter-card">
          <div class="newsletter-copy">
            <h2>Tetap Terhubung Dengan EduLearn</h2>
            <p>Dapatkan informasi pembaruan fitur dan pengumuman penting langsung di email Anda.</p>
          </div>

          <div>
            <form id="newsletterForm" class="newsletter-form" novalidate>
              <label for="newsletterEmail" class="sr-only">Alamat email Anda</label>
              <input type="email" id="newsletterEmail" placeholder="Masukkan alamat email Anda" required>
              <button type="submit" class="lp-btn lp-btn-orange lp-btn-sm">Langganan</button>
            </form>
            <p id="newsletterFeedback" class="newsletter-feedback" role="status" aria-live="polite"></p>
          </div>

          <div class="newsletter-graphic" aria-hidden="true">
            <svg width="68" height="58" viewBox="0 0 68 58" fill="none">
              <rect x="6" y="16" width="52" height="36" rx="6" fill="#f59e0b" />
              <path d="M10 18l22 18 22-18" fill="#fbbf24" />
              <rect x="16" y="6" width="32" height="24" rx="4" fill="#ffffff" />
              <line x1="22" y1="13" x2="42" y2="13" stroke="#0c3299" stroke-width="2.5" stroke-linecap="round" />
              <line x1="22" y1="19" x2="36" y2="19" stroke="#93c5fd" stroke-width="2.5" stroke-linecap="round" />
              <path d="M6 46V20l26 20 26-20v26a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" fill="#ea8a00" fill-opacity="0.32" />
            </svg>
          </div>
        </div>
      </div>
    </section>

    <!-- 7. Contact Strip -->
    <section id="kontak" class="contact-strip" aria-label="Informasi kontak EduLearn">
      <div class="lp-wrap contact-grid">
        <div class="contact-item hover-lift">
          <span class="contact-icon" aria-hidden="true">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
          </span>
          <div>
            <h3>Hubungi Kami</h3>
            <a href="tel:+622671234567">+123456789</a>
          </div>
        </div>

        <div class="contact-item hover-lift">
          <span class="contact-icon" aria-hidden="true">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="4" width="20" height="16" rx="2" />
              <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
            </svg>
          </span>
          <div>
            <h3>Email Kami</h3>
            <a href="mailto:halo@edulearn.example">halo@edulearn.example</a>
          </div>
        </div>

        <div class="contact-item hover-lift">
          <span class="contact-icon" aria-hidden="true">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
              <circle cx="12" cy="10" r="3" />
            </svg>
          </span>
          <div>
            <h3>Kunjungi Kami</h3>
            <p>Jalanin Aja Dulu</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- 8. Dark Navy Footer -->
  <footer class="site-footer">
    <div class="lp-wrap">
      <div class="footer-grid">
        <div class="footer-brand-col">
          <a href="index.php?page=home" class="footer-brand-pill" aria-label="Beranda EduLearn">
            <img src="assets/img/logo-edulearn.png" alt="Logo EduLearn">
          </a>
          <p class="footer-desc">Platform e-learning terpadu untuk pengelolaan materi pembelajaran, penugasan, dan evaluasi siswa secara terstruktur.</p>
          <div class="footer-socials">
            <a href="#kontak" aria-label="Facebook EduLearn">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
              </svg>
            </a>
            <a href="#kontak" aria-label="Twitter EduLearn">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z" />
              </svg>
            </a>
            <a href="#kontak" aria-label="LinkedIn EduLearn">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                <rect x="2" y="9" width="4" height="12" />
                <circle cx="4" cy="4" r="2" />
              </svg>
            </a>
            <a href="#kontak" aria-label="Instagram EduLearn">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
              </svg>
            </a>
          </div>
        </div>

        <div class="footer-col">
          <h3>Tautan Cepat</h3>
          <ul class="footer-links">
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#fitur">Fitur Kami</a></li>
            <li><a href="#keunggulan">Keunggulan</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="#kontak">Kontak</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h3>Fitur Utama</h3>
          <ul class="footer-links">
            <li><a href="#fitur">Gabung Kode Kelas</a></li>
            <li><a href="#fitur">Materi Multi-Format</a></li>
            <li><a href="#fitur">Kelola Tugas</a></li>
            <li><a href="#fitur">Riwayat Nilai</a></li>
            <li><a href="#fitur">Dua Portal Terpisah</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h3>Bantuan</h3>
          <ul class="footer-links">
            <li><a href="index.php?page=pengajar/dashboard">Portal Pengajar</a></li>
            <li><a href="index.php?page=siswa/dashboard">Portal Siswa</a></li>
            <li><a href="#faq">Pertanyaan Umum</a></li>
            <li><a href="index.php?page=login">Masuk Akun</a></li>
          </ul>
        </div>

        <div class="footer-col footer-gallery-col">
          <h3>Galeri</h3>
          <div class="footer-gallery">
            <div class="gallery-item img-zoom">
              <img src="assets/img/course-web.png" alt="Galeri pembelajaran Pemrograman Web">
            </div>
            <div class="gallery-item img-zoom">
              <img src="assets/img/course-db.png" alt="Galeri pembelajaran Basis Data">
            </div>
            <div class="gallery-item img-zoom">
              <img src="assets/img/course-uiux.png" alt="Galeri pembelajaran Desain UI/UX">
            </div>
            <div class="gallery-item img-zoom">
              <img src="assets/img/course-net.png" alt="Galeri pembelajaran Jaringan Komputer">
            </div>
            <div class="gallery-item img-zoom">
              <img src="assets/img/about-1.png" alt="Galeri ilustrasi buku digital EduLearn">
            </div>
            <div class="gallery-item img-zoom">
              <img src="assets/img/about-2.png" alt="Galeri siswa EduLearn">
            </div>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 EduLearn. Hak cipta dilindungi.</span>
        <span>Dibuat untuk Kemajuan Pendidikan</span>
      </div>
    </div>
  </footer>

  <script src="assets/js/landing.js?v=20261223c"></script>
</body>

</html>