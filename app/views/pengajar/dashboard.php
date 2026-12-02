<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Dashboard — Portal Pengajar EduLearn</title>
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
        <a href="index.php?page=pengajar/dashboard" class="active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

        <section class="welcome-row" data-enter>
          <div>
            <h1>Selamat Datang, Pak Budi</h1>
            <p>Ringkasan kelas, materi pembelajaran, dan pengumpulan tugas siswa hari ini.</p>
          </div>
          <div class="quick-actions">
            <a href="index.php?page=pengajar/tambah_tugas" class="quick-action-card">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
              </svg>
              <span>Buat Tugas</span>
            </a>
            <a href="index.php?page=pengajar/tambah_mapel" class="quick-action-card">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
              </svg>
              <span>Tambah Mapel</span>
            </a>
            <a href="index.php?page=pengajar/tambah_materi" class="quick-action-card">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="17 8 12 3 7 8" />
                <line x1="12" y1="3" x2="12" y2="15" />
              </svg>
              <span>Upload Materi</span>
            </a>
          </div>
        </section>

        <section class="kpi-grid" aria-label="Statistik pengajar">
          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon blue"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                  <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                </svg></div>
              <div>
                <div class="kpi-label">Total Mata Pelajaran</div>
                <div class="kpi-value">4</div>
              </div>
            </div>
            <div class="kpi-trend">+1 Mapel semester ini</div>
          </article>

          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon sky"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                  <circle cx="9" cy="7" r="4" />
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                  <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg></div>
              <div>
                <div class="kpi-label">Total Siswa Aktif</div>
                <div class="kpi-value">128</div>
              </div>
            </div>
            <div class="kpi-trend">+12 Siswa minggu ini</div>
          </article>

          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon amber"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                  <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                </svg></div>
              <div>
                <div class="kpi-label">Tugas Aktif</div>
                <div class="kpi-value">8</div>
              </div>
            </div>
            <div class="kpi-trend">3 Menunggu penilaian</div>
          </article>

          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon emerald"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <polygon points="23 7 16 12 23 17 23 7" />
                  <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
                </svg></div>
              <div>
                <div class="kpi-label">Total Materi</div>
                <div class="kpi-value">24</div>
              </div>
            </div>
            <div class="kpi-trend">+4 Materi bulan ini</div>
          </article>
        </section>

        <section class="dash-two-col">
          <div class="panel">
            <div class="panel-head">
              <h2>Aktivitas Pengumpulan Terbaru</h2>
              <a href="index.php?page=pengajar/pengumpulan" class="panel-link">Lihat Semua</a>
            </div>
            <div class="activity-list">
              <div class="activity-item">
                <div class="activity-user">
                  <img src="assets/img/avatar-siswa.png" alt="Moch Farel" class="avatar-sm">
                  <div>
                    <strong>Moch Farel mengumpulkan tugas</strong>
                    <span>Latihan Query JOIN MySQL &bull; Basis Data</span>
                  </div>
                </div>
                <div class="activity-meta">
                  <span class="badge badge-success">Dikumpulkan</span>
                  <time>09:15 WIB</time>
                </div>
              </div>

              <div class="activity-item">
                <div class="activity-user">
                  <img src="assets/img/avatar-s2.png" alt="Nadia Dewi" class="avatar-sm">
                  <div>
                    <strong>Nadia Dewi mengumpulkan tugas</strong>
                    <span>Layout Responsif Flexbox &bull; Pemrograman Web</span>
                  </div>
                </div>
                <div class="activity-meta">
                  <span class="badge badge-warning">Perlu Dinilai</span>
                  <time>11:40 WIB</time>
                </div>
              </div>

              <div class="activity-item">
                <div class="activity-user">
                  <img src="assets/img/avatar-s1.png" alt="Arif Rahman" class="avatar-sm">
                  <div>
                    <strong>Arif Rahman mengumpulkan tugas</strong>
                    <span>Wireframe Aplikasi E-Learning &bull; Desain UI/UX</span>
                  </div>
                </div>
                <div class="activity-meta">
                  <span class="badge badge-success">Dinilai: 92</span>
                  <time>Kemarin</time>
                </div>
              </div>

              <div class="activity-item">
                <div class="activity-user">
                  <img src="assets/img/avatar-s3.png" alt="Raka Pratama" class="avatar-sm">
                  <div>
                    <strong>Raka Pratama mengumpulkan tugas</strong>
                    <span>Subnetting IPv4 Kelas C &bull; Jaringan Komputer</span>
                  </div>
                </div>
                <div class="activity-meta">
                  <span class="badge badge-warning">Perlu Dinilai</span>
                  <time>Kemarin</time>
                </div>
              </div>
            </div>
          </div>

          <div class="panel">
            <div class="panel-head">
              <h2>Deadline Tugas Terdekat</h2>
              <a href="index.php?page=pengajar/tugas" class="panel-link">Kelola Tugas</a>
            </div>
            <div class="schedule-list">
              <div class="schedule-item">
                <div class="schedule-time">26 Nov<br>23:59</div>
                <div class="schedule-info">
                  <strong>Latihan Query JOIN MySQL</strong>
                  <span>Basis Data &bull; 24/32 Siswa mengumpulkan</span>
                </div>
                <a href="index.php?page=pengajar/pengumpulan" class="btn btn-outline btn-sm">Periksa</a>
              </div>

              <div class="schedule-item">
                <div class="schedule-time">29 Nov<br>23:59</div>
                <div class="schedule-info">
                  <strong>Layout Responsif Flexbox &amp; Grid</strong>
                  <span>Pemrograman Web &bull; 19/32 Siswa mengumpulkan</span>
                </div>
                <a href="index.php?page=pengajar/pengumpulan" class="btn btn-outline btn-sm">Periksa</a>
              </div>

              <div class="schedule-item">
                <div class="schedule-time">02 Des<br>23:59</div>
                <div class="schedule-info">
                  <strong>Wireframe Aplikasi E-Learning</strong>
                  <span>Desain UI/UX &bull; 14/30 Siswa mengumpulkan</span>
                </div>
                <a href="index.php?page=pengajar/pengumpulan" class="btn btn-outline btn-sm">Periksa</a>
              </div>

              <div class="schedule-item">
                <div class="schedule-time">05 Des<br>23:59</div>
                <div class="schedule-info">
                  <strong>Simulasi Routing Statis</strong>
                  <span>Jaringan Komputer &bull; 8/34 Siswa mengumpulkan</span>
                </div>
                <a href="index.php?page=pengajar/pengumpulan" class="btn btn-outline btn-sm">Periksa</a>
              </div>
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>

</html>