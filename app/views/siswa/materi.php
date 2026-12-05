<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Materi — Portal Siswa EduLearn</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <a class="skip-link" href="#main">Lewati ke konten utama</a>
  <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

  <div class="teacher-shell">
    <aside id="teacherSidebar" class="teacher-sidebar" aria-label="Navigasi Siswa">
      <a href="index.php?page=siswa/dashboard" class="sidebar-brand">
        <span class="brand-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
            <path d="M6 12v5c3 3 9 3 12 0v-5" />
          </svg></span>
        <div>
          <strong>EduLearn</strong>
          <span>Portal Siswa</span>
        </div>
      </a>

      <nav class="sidebar-nav">
        <a href="index.php?page=siswa/dashboard"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="3" width="7" height="7" />
            <rect x="14" y="3" width="7" height="7" />
            <rect x="14" y="14" width="7" height="7" />
            <rect x="3" y="14" width="7" height="7" />
          </svg><span>Dashboard</span></a>
        <a href="index.php?page=siswa/mapel"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
          </svg><span>Mata Pelajaran</span></a>
        <a href="index.php?page=siswa/materi" class="active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="23 7 16 12 23 17 23 7" />
            <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
          </svg><span>Materi</span></a>
        <a href="index.php?page=siswa/tugas"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
            <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
          </svg><span>Daftar Tugas</span></a>
        <a href="index.php?page=siswa/riwayat_tugas"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
            <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
          </svg><span>Riwayat Tugas</span></a>
      </nav>

      <div class="sidebar-logout">
        <a href="index.php?page=logout"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            <polyline points="16 17 21 12 16 7" />
            <line x1="21" y1="12" x2="9" y2="12" />
          </svg><span>Keluar</span></a>
      </div>
    </aside>

    <div class="teacher-main">
      <header class="teacher-topbar">
        <div class="topbar-left">
          <button id="sidebarToggle" class="mobile-menu-btn" aria-label="Buka menu sidebar" aria-expanded="false">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="4" y1="6" x2="20" y2="6" />
              <line x1="4" y1="12" x2="20" y2="12" />
              <line x1="4" y1="18" x2="20" y2="18" />
            </svg>
          </button>
          <div class="search-box">
            <input type="search" placeholder="Cari judul materi, mapel, atau pengajar..." aria-label="Pencarian" data-search-target=".search-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="11" cy="11" r="8" />
              <path d="m21 21-4.3-4.3" />
            </svg>
          </div>
        </div>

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
        </div>
      </header>

      <main id="main">

        <div class="welcome-row" data-enter>
          <div>
            <h1>Katalog Materi</h1>
            <p>Pelajari materi dalam berbagai format yang telah dibagikan oleh pengajar dari kelas yang Anda ikuti.</p>
          </div>
          <a href="index.php?page=siswa/mapel" class="btn btn-outline">Kelas Diikuti</a>
        </div>

        <div class="filter-bar" data-filter-group=".materi-item">
          <button type="button" class="filter-pill active" data-filter="all">Semua Mapel</button>
          <button type="button" class="filter-pill" data-filter="web">Pemrograman Web</button>
          <button type="button" class="filter-pill" data-filter="db">Basis Data</button>
          <button type="button" class="filter-pill" data-filter="uiux">Desain UI/UX</button>
        </div>

        <div class="courses-grid" style="grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));">
          <article class="course-card card-lift materi-item search-item" data-category="web">
            <div class="course-thumb">
              <img src="assets/img/course-web.png" alt="Materi HTML5 Semantik">
              <span class="course-duration">Video</span>
            </div>
            <div class="course-body">
              <span class="badge badge-primary" style="align-self: flex-start; margin-bottom: 8px;">Pemrograman Web</span>
              <h3>01. Pengenalan Struktur HTML5 &amp; Semantik</h3>
              <div class="course-footer" style="margin-top: 14px;">
                <div class="instructor-chip">
                  <img src="assets/img/avatar-guru.png" alt="Pak Budi" class="avatar-xs">
                  <span>Pak Budi</span>
                </div>
                <a href="index.php?page=siswa/detail_materi" class="btn btn-primary btn-sm">Buka Materi</a>
              </div>
            </div>
          </article>

          <article class="course-card card-lift materi-item search-item" data-category="web">
            <div class="course-thumb">
              <img src="assets/img/course-web.png" alt="Materi CSS Grid dan Flexbox">
              <span class="course-duration">PDF</span>
            </div>
            <div class="course-body">
              <span class="badge badge-primary" style="align-self: flex-start; margin-bottom: 8px;">Pemrograman Web</span>
              <h3>02. Layout Modern CSS Grid &amp; Flexbox</h3>
              <div class="course-footer" style="margin-top: 14px;">
                <div class="instructor-chip">
                  <img src="assets/img/avatar-guru.png" alt="Pak Budi" class="avatar-xs">
                  <span>Pak Budi</span>
                </div>
                <a href="index.php?page=siswa/detail_materi" class="btn btn-primary btn-sm">Buka Materi</a>
              </div>
            </div>
          </article>

          <article class="course-card card-lift materi-item search-item" data-category="db">
            <div class="course-thumb">
              <img src="assets/img/course-db.png" alt="Materi Relasi Tabel MySQL">
              <span class="course-duration">Dokumen</span>
            </div>
            <div class="course-body">
              <span class="badge badge-sky" style="align-self: flex-start; margin-bottom: 8px;">Basis Data</span>
              <h3>01. Perancangan ERD &amp; Relasi Antar Tabel</h3>
              <div class="course-footer" style="margin-top: 14px;">
                <div class="instructor-chip">
                  <img src="assets/img/avatar-guru.png" alt="Pak Budi" class="avatar-xs">
                  <span>Pak Budi</span>
                </div>
                <a href="index.php?page=siswa/detail_materi" class="btn btn-primary btn-sm">Buka Materi</a>
              </div>
            </div>
          </article>

          <article class="course-card card-lift materi-item search-item" data-category="uiux">
            <div class="course-thumb">
              <img src="assets/img/course-uiux.png" alt="Materi Prinsip Grid UI/UX">
              <span class="course-duration">Presentasi</span>
            </div>
            <div class="course-body">
              <span class="badge badge-success" style="align-self: flex-start; margin-bottom: 8px;">Desain UI/UX</span>
              <h3>01. Prinsip Grid, Tipografi, dan Kontras</h3>
              <div class="course-footer" style="margin-top: 14px;">
                <div class="instructor-chip">
                  <img src="assets/img/avatar-s1.png" alt="Bu Andini" class="avatar-xs">
                  <span>Bu Andini</span>
                </div>
                <a href="index.php?page=siswa/detail_materi" class="btn btn-primary btn-sm">Buka Materi</a>
              </div>
            </div>
          </article>
        </div>

      </main>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>

</html>
