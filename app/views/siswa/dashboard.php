<!DOCTYPE html>
<html lang="id" data-type="software">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Dashboard — Portal Siswa EduLearn</title>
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
        <a href="index.php?page=siswa/dashboard" class="active">Dashboard</a>
        <a href="index.php?page=siswa/mapel">Mata Pelajaran</a>
        <a href="index.php?page=siswa/materi">Materi</a>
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
      
<section class="student-hero-row" data-enter>
  <div class="student-welcome-banner">
    <div>
      <h1>Selamat Datang kembali, Farel!</h1>
      <p>Ada 3 materi baru dan 2 tugas aktif yang menunggu diselesaikan minggu ini.</p>
      <a href="index.php?page=siswa/detail_materi" class="btn btn-white">Lanjut Belajar</a>
    </div>
    <div class="points-box">
      <strong>850</strong>
      <span>Poin Belajar</span>
    </div>
  </div>

  <div class="assistant-card">
    <div>
      <div class="assistant-head" style="margin-bottom: 10px;">
        <span class="assistant-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg></span>
        <h2 style="font-size: 17px; color: var(--navy);">Target Belajar Hari Ini</h2>
      </div>
      <p>Pelajari materi <strong>CSS Grid &amp; Flexbox</strong> dan unggah jawaban tugas Basis Data sebelum 26 Nov.</p>
    </div>
    <a href="index.php?page=siswa/tugas" class="btn btn-emerald btn-full">Lihat Tugas Aktif</a>
  </div>
</section>

<section style="margin-bottom: 32px;">
  <div class="panel-head">
    <h2 style="font-size: 22px;">Materi Terbaru</h2>
    <a href="index.php?page=siswa/materi" class="panel-link">Lihat Semua Materi &rarr;</a>
  </div>

  <div class="cards-grid-3">
    <article class="class-card card-lift">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <span class="badge badge-primary">Baru • Video</span>
      </div>
      <div>
        <h3>Pemrograman Web</h3>
        <p>Bab 2: Layout Modern CSS Grid &amp; Flexbox</p>
      </div>
      <div class="class-card-foot">
        <div class="instructor-chip">
          <img src="assets/img/avatar-guru.png" alt="Pak Budi" class="avatar-xs">
          <span>Pak Budi</span>
        </div>
        <a href="index.php?page=siswa/detail_materi" class="btn btn-primary btn-sm">Buka Materi</a>
      </div>
    </article>

    <article class="class-card card-lift">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <span class="badge badge-sky">Basis Data • PDF</span>
      </div>
      <div>
        <h3>Basis Data MySQL</h3>
        <p>Bab 3: Relasi Tabel &amp; Query INNER JOIN</p>
      </div>
      <div class="class-card-foot">
        <div class="instructor-chip">
          <img src="assets/img/avatar-guru.png" alt="Pak Budi" class="avatar-xs">
          <span>Pak Budi</span>
        </div>
        <a href="index.php?page=siswa/detail_materi" class="btn btn-primary btn-sm">Buka Materi</a>
      </div>
    </article>

    <article class="class-card card-lift">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <span class="badge badge-success">UI/UX • Presentasi</span>
      </div>
      <div>
        <h3>Desain Antarmuka</h3>
        <p>Bab 1: Prinsip Grid, Tipografi &amp; Kontras</p>
      </div>
      <div class="class-card-foot">
        <div class="instructor-chip">
          <img src="assets/img/avatar-s1.png" alt="Bu Andini" class="avatar-xs">
          <span>Bu Andini</span>
        </div>
        <a href="index.php?page=siswa/detail_materi" class="btn btn-primary btn-sm">Buka Materi</a>
      </div>
    </article>
  </div>
</section>

<section class="dash-two-col">
  <div class="panel">
    <div class="panel-head">
      <h2>Progres Belajar Anda</h2>
      <a href="index.php?page=siswa/mapel" class="panel-link">Detail Mapel</a>
    </div>
    <div class="progress-list">
      <div>
        <div class="progress-row-head">
          <span>Pemrograman Web Native</span>
          <span style="color: var(--primary);">75%</span>
        </div>
        <div class="progress-track"><div class="progress-fill" style="width: 75%;"></div></div>
      </div>
      <div>
        <div class="progress-row-head">
          <span>Basis Data Relasional MySQL</span>
          <span style="color: var(--primary);">90%</span>
        </div>
        <div class="progress-track"><div class="progress-fill" style="width: 90%;"></div></div>
      </div>
      <div>
        <div class="progress-row-head">
          <span>Desain Antarmuka UI/UX</span>
          <span style="color: var(--primary);">50%</span>
        </div>
        <div class="progress-track"><div class="progress-fill" style="width: 50%;"></div></div>
      </div>
    </div>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2>Tugas Mendekati Deadline</h2>
      <a href="index.php?page=siswa/tugas" class="panel-link">Semua Tugas</a>
    </div>
    <div class="activity-list">
      <div class="activity-item">
        <div class="activity-user">
          <span class="kpi-icon blue" style="width: 40px; height: 40px; border-radius: 10px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
          <div>
            <strong>Latihan Query JOIN MySQL</strong>
            <span>Tenggat: Besok, 23:59 WIB</span>
          </div>
        </div>
        <a href="index.php?page=siswa/detail_tugas" class="btn btn-outline btn-sm" style="color: var(--primary); border-color: #bfdbfe;">Kerjakan</a>
      </div>

      <div class="activity-item">
        <div class="activity-user">
          <span class="kpi-icon sky" style="width: 40px; height: 40px; border-radius: 10px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
          <div>
            <strong>Layout Responsif Flexbox &amp; Grid</strong>
            <span>Tenggat: 29 Nov 2026</span>
          </div>
        </div>
        <a href="index.php?page=siswa/detail_tugas" class="btn btn-outline btn-sm" style="color: var(--primary); border-color: #bfdbfe;">Kerjakan</a>
      </div>
    </div>
  </div>
</section>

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
