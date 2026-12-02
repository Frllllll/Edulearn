<!DOCTYPE html>
<html lang="id" data-type="software">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Detail Materi — Portal Siswa EduLearn</title>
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
        <span class="brand-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></span>
        Edu<span>Learn</span>
      </a>

      <nav id="mainNav" class="main-nav" aria-label="Navigasi Siswa">
        <a href="index.php?page=siswa/dashboard">Dashboard</a>
        <a href="index.php?page=siswa/mapel">Mata Pelajaran</a>
        <a href="index.php?page=siswa/materi" class="active">Materi</a>
        <a href="index.php?page=siswa/tugas">Daftar Tugas</a>
        <a href="index.php?page=siswa/riwayat_tugas">Riwayat Tugas</a>
      </nav>

      <div class="topbar-right">
        <button type="button" class="icon-btn" aria-label="Notifikasi" data-demo-action="2 tugas mendekati batas waktu pengumpulan.">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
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
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main id="main" class="student-main">
    <div class="wrap">
      
<div style="margin-bottom: 18px;">
  <a href="index.php?page=siswa/materi" class="panel-link">&larr; Kembali ke Katalog Materi</a>
</div>

<div class="video-stage" data-enter>
  <div>
    <!-- Tampilan ini mewakili pratinjau video; materi lain dapat berupa lampiran file. -->
    <div class="player-box">
      <img src="assets/img/course-web.png" alt="Pratinjau materi Layout Modern CSS Grid &amp; Flexbox">
      <button type="button" class="play-overlay-btn" aria-label="Putar video materi" data-demo-action="Pemutar video akan terhubung ke file MP4 pada tahap backend.">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
      </button>
    </div>

    <div class="panel">
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 12px;">
        <span class="badge badge-primary">Pemrograman Web Native</span>
        <span style="font-size: 13px; color: var(--muted);">Video &bull; Diunggah 20 Nov 2026</span>
      </div>
      <h1 style="font-size: 24px; margin-bottom: 12px;">02. Layout Modern CSS Grid &amp; Flexbox</h1>
      <p style="color: var(--muted); font-size: 15px; margin-bottom: 20px;">Pada sesi ini kita mempelajari perbedaan utama antara CSS Flexbox (1 dimensi) dan CSS Grid (2 dimensi), serta cara membangun tampilan halaman yang responsif dari layar desktop hingga ponsel.</p>

      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; padding-top: 16px; border-top: 1px solid var(--border);">
        <div class="instructor-chip">
          <img src="assets/img/avatar-guru.png" alt="Pak Budi Santoso" class="avatar-sm">
          <div>
            <strong style="display: block;">Budi Santoso</strong>
            <span style="font-size: 12px; color: var(--muted);">Pengajar Pemrograman Web</span>
          </div>
        </div>
        <a href="index.php?page=siswa/detail_tugas" class="btn btn-primary">Kerjakan Tugas Terkait</a>
      </div>
    </div>
  </div>

  <aside class="panel" style="align-self: start;">
    <div class="panel-head">
      <h3>Daftar Materi Mapel Ini</h3>
    </div>
    <div class="activity-list">
      <a href="index.php?page=siswa/detail_materi" class="activity-item card-lift">
        <div>
          <strong>01. Struktur HTML5 &amp; Semantik</strong>
          <span style="display: block; font-size: 12px; color: var(--muted);">18:40 &bull; Selesai</span>
        </div>
        <span class="badge badge-success">✓</span>
      </a>
      <a href="index.php?page=siswa/detail_materi" class="activity-item" style="border-color: var(--primary); background: var(--primary-soft);">
        <div>
          <strong style="color: var(--primary);">02. CSS Grid &amp; Flexbox</strong>
          <span style="display: block; font-size: 12px; color: var(--muted);">24:15 &bull; Sedang Diputar</span>
        </div>
      </a>
      <a href="index.php?page=siswa/detail_materi" class="activity-item card-lift">
        <div>
          <strong>03. Form Validasi JavaScript</strong>
          <span style="display: block; font-size: 12px; color: var(--muted);">19:30</span>
        </div>
      </a>
      <a href="index.php?page=siswa/detail_materi" class="activity-item card-lift">
        <div>
          <strong>04. Dasar PHP Native &amp; Session</strong>
          <span style="display: block; font-size: 12px; color: var(--muted);">26:05</span>
        </div>
      </a>
    </div>
  </aside>
</div>

    </div>
  </main>

  <footer class="site-footer">
    <div class="wrap">
      <div class="footer-grid">
        <div>
          <a href="index.php?page=siswa/dashboard" class="brand-logo" style="color: #fff; margin-bottom: 12px;">
            <span class="brand-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></span>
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
