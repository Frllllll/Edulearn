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
            <input type="search" placeholder="Cari mata pelajaran, materi, atau tugas..." aria-label="Pencarian">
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
            <h1>Detail Materi</h1>
            <p>Pelajari materi pembelajaran dan lanjutkan ke tugas terkait.</p>
          </div>
          <a href="index.php?page=siswa/materi" class="btn btn-outline">&larr; Kembali ke Katalog Materi</a>
        </div>

        <div class="video-stage" data-enter>
          <div>
            <!-- Tampilan ini mewakili pratinjau video; materi lain dapat berupa lampiran file. -->
            <div class="player-box">
              <img src="assets/img/course-web.png" alt="Pratinjau materi Layout Modern CSS Grid &amp; Flexbox">
              <button type="button" class="play-overlay-btn" aria-label="Putar video materi" data-demo-action="Pemutar video akan terhubung ke file MP4 pada tahap backend.">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4" /></svg>
              </button>
            </div>

            <div class="panel">
              <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 12px;">
                <span class="badge badge-primary">Pemrograman Web Native</span>
                <span style="font-size: 13px; color: var(--muted);">Video &bull; Diunggah 20 Nov 2026</span>
              </div>
              <h2 style="font-size: 22px; color: var(--navy); margin-bottom: 12px;">02. Layout Modern CSS Grid &amp; Flexbox</h2>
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

      </main>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>

</html>
