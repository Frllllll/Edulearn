<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Pengumpulan Siswa — Portal Pengajar EduLearn</title>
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
        <a href="index.php?page=pengajar/tugas"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
            <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
          </svg><span>Kelola Tugas</span></a>
        <a href="index.php?page=pengajar/pengumpulan" class="active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
            <input type="search" placeholder="Cari mata pelajaran, materi, atau siswa..." aria-label="Pencarian" data-search-target=".search-item">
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
            <h1>Pengumpulan Tugas Siswa</h1>
            <p>Periksa berkas jawaban siswa dan berikan nilai secara langsung.</p>
          </div>
          <a href="index.php?page=pengajar/tugas" class="btn btn-outline">&larr; Daftar Tugas</a>
        </div>

        <div class="filter-bar" data-filter-group=".sub-row">
          <button type="button" class="filter-pill active" data-filter="all">Semua Pengumpulan</button>
          <button type="button" class="filter-pill" data-filter="pending">Perlu Dinilai</button>
          <button type="button" class="filter-pill" data-filter="graded">Sudah Dinilai</button>
        </div>

        <div class="panel">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Nama Siswa</th>
                  <th>Tugas</th>
                  <th>Waktu Kumpul</th>
                  <th>File Jawaban</th>
                  <th>Status</th>
                  <th>Nilai</th>
                </tr>
              </thead>
              <tbody>
                <tr class="sub-row search-item" data-category="pending">
                  <td>
                    <div class="instructor-chip">
                      <img src="assets/img/avatar-siswa.png" alt="Moch Farel" class="avatar-xs">
                      <span>Moch Farel</span>
                    </div>
                  </td>
                  <td>Latihan Query JOIN MySQL</td>
                  <td>24 Nov 2026, 09:15</td>
                  <td><a href="#" class="panel-link" data-demo-action="Mengunduh farel_query_join.pdf (Mode Frontend).">farel_query_join.pdf</a></td>
                  <td><span class="badge badge-warning">Perlu Dinilai</span></td>
                  <td>
                    <form style="display: flex; gap: 6px; align-items: center;" data-demo-submit="Nilai berhasil disimpan (Mode Frontend).">
                      <input type="number" min="0" max="100" class="form-control" style="width: 78px; min-height: 36px; padding: 6px 10px;" placeholder="0-100" aria-label="Nilai Moch Farel" required>
                      <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    </form>
                  </td>
                </tr>
                <tr class="sub-row search-item" data-category="pending">
                  <td>
                    <div class="instructor-chip">
                      <img src="assets/img/avatar-s2.png" alt="Nadia Dewi" class="avatar-xs">
                      <span>Nadia Dewi</span>
                    </div>
                  </td>
                  <td>Layout Responsif Flexbox &amp; Grid</td>
                  <td>24 Nov 2026, 11:40</td>
                  <td><a href="#" class="panel-link" data-demo-action="Mengunduh nadia_flexbox.zip (Mode Frontend).">nadia_flexbox.zip</a></td>
                  <td><span class="badge badge-warning">Perlu Dinilai</span></td>
                  <td>
                    <form style="display: flex; gap: 6px; align-items: center;" data-demo-submit="Nilai berhasil disimpan (Mode Frontend).">
                      <input type="number" min="0" max="100" class="form-control" style="width: 78px; min-height: 36px; padding: 6px 10px;" placeholder="0-100" aria-label="Nilai Nadia Dewi" required>
                      <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    </form>
                  </td>
                </tr>
                <tr class="sub-row search-item" data-category="graded">
                  <td>
                    <div class="instructor-chip">
                      <img src="assets/img/avatar-s1.png" alt="Arif Rahman" class="avatar-xs">
                      <span>Arif Rahman</span>
                    </div>
                  </td>
                  <td>Wireframe Aplikasi E-Learning</td>
                  <td>23 Nov 2026, 16:20</td>
                  <td><a href="#" class="panel-link" data-demo-action="Mengunduh arif_wireframe.pdf (Mode Frontend).">arif_wireframe.pdf</a></td>
                  <td><span class="badge badge-success">Sudah Dinilai</span></td>
                  <td><strong style="font-size: 16px; color: var(--emerald);">92 / 100</strong></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </main>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>

</html>