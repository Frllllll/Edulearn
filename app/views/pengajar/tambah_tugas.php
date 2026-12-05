<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Buat Tugas Baru — Portal Pengajar EduLearn</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <a class="skip-link" href="#main">Lewati ke konten utama</a>
  <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

  <div class="teacher-shell">
    <aside id="teacherSidebar" class="teacher-sidebar" aria-label="Navigasi Pengajar">
      <a href="index.php?page=pengajar/dashboard" class="sidebar-brand">
        <span class="brand-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
            <path d="M6 12v5c3 3 9 3 12 0v-5" />
          </svg></span>
        <div>
          <strong>EduLearn</strong>
          <span>Portal Pengajar</span>
        </div>
      </a>

      <nav class="sidebar-nav">
        <a href="index.php?page=pengajar/dashboard"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="3" width="7" height="7" />
            <rect x="14" y="3" width="7" height="7" />
            <rect x="14" y="14" width="7" height="7" />
            <rect x="3" y="14" width="7" height="7" />
          </svg><span>Dashboard</span></a>
        <a href="index.php?page=pengajar/mapel"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
          </svg><span>Mata Pelajaran</span></a>
        <a href="index.php?page=pengajar/materi"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
          </svg><span>Materi</span></a>
        <a href="index.php?page=pengajar/tugas" class="active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
            <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
          </svg><span>Kelola Tugas</span></a>
        <a href="index.php?page=pengajar/pengumpulan"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
            <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
          </svg><span>Pengumpulan Siswa</span></a>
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
            <input type="search" placeholder="Cari mata pelajaran, materi, atau siswa..." aria-label="Pencarian">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="11" cy="11" r="8" />
              <path d="m21 21-4.3-4.3" />
            </svg>
          </div>
        </div>

        <div class="topbar-right">
          <button type="button" class="icon-btn" aria-label="Notifikasi" data-demo-action="3 tugas baru dikumpulkan siswa hari ini.">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
              <path d="M13.73 21a2 2 0 0 1-3.46 0" />
            </svg>
            <span class="notif-dot"></span>
          </button>
          <div class="profile-chip">
            <img src="assets/img/avatar-guru.png" alt="Foto profil Pak Budi Santoso" class="avatar-sm">
            <div>
              <strong>Budi Santoso</strong>
              <span>Pengajar</span>
            </div>
          </div>
        </div>
      </header>

      <main id="main">

        <div class="welcome-row" data-enter>
          <div>
            <h1>Buat Tugas Baru</h1>
            <p>Tentukan judul, instruksi pengerjaan, file lampiran soal, dan batas waktu.</p>
          </div>
          <a href="index.php?page=pengajar/tugas" class="btn btn-outline">&larr; Kembali ke Tugas</a>
        </div>

        <div class="panel" style="max-width: 780px;">
          <form action="#" method="POST" enctype="multipart/form-data" data-demo-submit="Tugas baru berhasil dibuat dan dikirim ke siswa (Mode Frontend).">
            <div class="form-grid">
              <div class="form-group">
                <label for="id_mapel">Mata Pelajaran</label>
                <select id="id_mapel" name="id_mapel" class="form-control" required>
                  <option value="1">Pemrograman Web Native</option>
                  <option value="2">Basis Data Relasional MySQL</option>
                  <option value="3">Desain Antarmuka UI/UX</option>
                  <option value="4">Jaringan Komputer Dasar</option>
                </select>
              </div>
              <div class="form-group">
                <label for="deadline">Tenggat Waktu (Deadline)</label>
                <input type="datetime-local" id="deadline" name="deadline" class="form-control" required>
              </div>
              <div class="form-group full">
                <label for="judul_tugas">Judul Tugas</label>
                <input type="text" id="judul_tugas" name="judul_tugas" class="form-control" placeholder="Contoh: Membuat Halaman Login PHP Native" required>
              </div>
              <div class="form-group full">
                <label for="instruksi">Instruksi Tugas</label>
                <textarea id="instruksi" name="instruksi" class="form-control" placeholder="Tuliskan langkah pengerjaan dan format pengumpulan jawaban..." required></textarea>
              </div>
              <div class="form-group full">
                <label for="file_soal">Lampiran File Soal (PDF / DOCX / ZIP)</label>
                <div class="upload-zone">
                  <input type="file" id="file_soal" name="file_soal" accept=".pdf,.doc,.docx,.zip">
                  <p style="font-weight: 600; color: var(--navy);">Klik untuk mengunggah file soal</p>
                  <p class="upload-filename" style="font-size: 13px; color: var(--muted); margin-top: 4px;">Akan disimpan ke folder uploads/tugas/</p>
                </div>
              </div>
            </div>
            <div style="display: flex; gap: 12px; justify-content: flex-end;">
              <a href="index.php?page=pengajar/tugas" class="btn btn-outline">Batal</a>
              <button type="submit" class="btn btn-primary">Terbitkan Tugas</button>
            </div>
          </form>
        </div>

      </main>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>

</html>