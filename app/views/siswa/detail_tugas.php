<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Detail Tugas — Portal Siswa EduLearn</title>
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
        <a href="index.php?page=siswa/materi"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="23 7 16 12 23 17 23 7" />
            <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
          </svg><span>Materi</span></a>
        <a href="index.php?page=siswa/tugas" class="active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
            <h1>Detail Tugas</h1>
            <p>Pelajari instruksi tugas, unduh lampiran soal, dan kumpulkan jawaban Anda sebelum tenggat.</p>
          </div>
          <a href="index.php?page=siswa/tugas" class="btn btn-outline">&larr; Kembali ke Daftar Tugas</a>
        </div>

        <div class="panel" style="max-width: 820px;" data-enter>
          <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 14px;">
            <span class="badge badge-sky">Basis Data Relasional MySQL</span>
            <span class="badge badge-warning">Tenggat: 26 Nov 2026, 23:59 WIB</span>
          </div>

          <h2 style="font-size: 24px; color: var(--navy); margin-bottom: 14px;">Latihan Query JOIN MySQL</h2>
          <p style="color: var(--muted); font-size: 15px; margin-bottom: 22px;">Unduh file soal di bawah ini, lalu kerjakan 5 studi kasus query <code>INNER JOIN</code> dan <code>LEFT JOIN</code> menggunakan database yang telah dipelajari di kelas. Unggah hasil pekerjaan dalam format PDF atau SQL sebelum tenggat waktu.</p>

          <div class="activity-item" style="margin-bottom: 24px; background: var(--bg);">
            <div class="activity-user">
              <span class="kpi-icon blue" style="width: 42px; height: 42px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                  <polyline points="14 2 14 8 20 8" />
                </svg></span>
              <div>
                <strong>soal_join_mysql.pdf</strong>
                <span>Lampiran soal dari Pak Budi Santoso &bull; 420 KB</span>
              </div>
            </div>
            <a href="#" class="btn btn-outline btn-sm" data-demo-action="Mengunduh lampiran soal_join_mysql.pdf (Mode Frontend)."><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="7 10 12 15 17 10" />
                <line x1="12" y1="15" x2="12" y2="3" />
              </svg> Unduh Soal</a>
          </div>

          <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding-top: 18px; border-top: 1px solid var(--border);">
            <span style="font-size: 14px; color: var(--muted);">Status: <strong style="color: var(--amber);">Belum Dikumpulkan</strong></span>
            <a href="index.php?page=siswa/kumpulkan_tugas" class="btn btn-primary">Kumpulkan Jawaban &rarr;</a>
          </div>
        </div>

      </main>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>

</html>
