<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Kelola Tugas — Portal Pengajar EduLearn</title>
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
            <h1>Kelola Tugas</h1>
            <p>Buat, ubah, dan pantau pengumpulan tugas dari seluruh mata pelajaran.</p>
          </div>
          <a href="index.php?page=pengajar/tambah_tugas" class="btn btn-primary">+ Buat Tugas Baru</a>
        </div>

        <div class="panel">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Judul Tugas</th>
                  <th>Mata Pelajaran</th>
                  <th>Deadline</th>
                  <th>Pengumpulan</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr class="search-item">
                  <td><strong>Latihan Query JOIN MySQL</strong></td>
                  <td><span class="badge badge-sky">Basis Data</span></td>
                  <td>26 Nov 2026, 23:59</td>
                  <td><span class="badge badge-primary">24 / 32 Siswa</span></td>
                  <td>
                    <div style="display: flex; gap: 8px;">
                      <a href="index.php?page=pengajar/pengumpulan" class="btn btn-primary btn-sm">Jawaban</a>
                      <a href="index.php?page=pengajar/edit_tugas" class="btn btn-outline btn-sm">Edit</a>
                      <button type="button" class="btn btn-danger-outline btn-sm" data-demo-action="Tugas dihapus (Mode Frontend).">Hapus</button>
                    </div>
                  </td>
                </tr>
                <tr class="search-item">
                  <td><strong>Layout Responsif Flexbox &amp; Grid</strong></td>
                  <td><span class="badge badge-primary">Pemrograman Web</span></td>
                  <td>29 Nov 2026, 23:59</td>
                  <td><span class="badge badge-warning">19 / 32 Siswa</span></td>
                  <td>
                    <div style="display: flex; gap: 8px;">
                      <a href="index.php?page=pengajar/pengumpulan" class="btn btn-primary btn-sm">Jawaban</a>
                      <a href="index.php?page=pengajar/edit_tugas" class="btn btn-outline btn-sm">Edit</a>
                      <button type="button" class="btn btn-danger-outline btn-sm" data-demo-action="Tugas dihapus (Mode Frontend).">Hapus</button>
                    </div>
                  </td>
                </tr>
                <tr class="search-item">
                  <td><strong>Wireframe Aplikasi E-Learning</strong></td>
                  <td><span class="badge badge-success">Desain UI/UX</span></td>
                  <td>02 Des 2026, 23:59</td>
                  <td><span class="badge badge-warning">14 / 30 Siswa</span></td>
                  <td>
                    <div style="display: flex; gap: 8px;">
                      <a href="index.php?page=pengajar/pengumpulan" class="btn btn-primary btn-sm">Jawaban</a>
                      <a href="index.php?page=pengajar/edit_tugas" class="btn btn-outline btn-sm">Edit</a>
                      <button type="button" class="btn btn-danger-outline btn-sm" data-demo-action="Tugas dihapus (Mode Frontend).">Hapus</button>
                    </div>
                  </td>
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