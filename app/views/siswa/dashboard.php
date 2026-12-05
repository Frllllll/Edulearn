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
        <a href="index.php?page=siswa/dashboard" class="active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
            <input type="search" placeholder="Cari mata pelajaran, materi, atau tugas..." aria-label="Pencarian" data-search-target=".search-item">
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

        <section class="welcome-row" data-enter>
          <div>
            <h1>Selamat Datang kembali, Farel!</h1>
            <p>Ada 3 materi baru dan 2 tugas aktif yang menunggu diselesaikan minggu ini.</p>
          </div>
          <div class="quick-actions">
            <a href="index.php?page=siswa/mapel" class="quick-action-card">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                <polyline points="10 17 15 12 10 7" />
                <line x1="15" y1="12" x2="3" y2="12" />
              </svg>
              <span>+ Gabung Kelas</span>
            </a>
            <a href="index.php?page=siswa/detail_materi" class="quick-action-card">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="5 3 19 12 5 21 5 3" />
              </svg>
              <span>Lanjut Belajar</span>
            </a>
            <a href="index.php?page=siswa/tugas" class="quick-action-card">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
              </svg>
              <span>Lihat Tugas</span>
            </a>
          </div>
        </section>

        <section class="kpi-grid" aria-label="Statistik belajar siswa">
          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon blue"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                  <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                </svg></div>
              <div>
                <div class="kpi-label">Kelas Diikuti</div>
                <div class="kpi-value">4</div>
              </div>
            </div>
            <div class="kpi-trend">Akses via kode kelas aktif</div>
          </article>

          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon sky"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                </svg></div>
              <div>
                <div class="kpi-label">Poin Belajar</div>
                <div class="kpi-value">850</div>
              </div>
            </div>
            <div class="kpi-trend">+50 Poin minggu ini</div>
          </article>

          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon amber"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                  <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                </svg></div>
              <div>
                <div class="kpi-label">Tugas Aktif</div>
                <div class="kpi-value">2</div>
              </div>
            </div>
            <div class="kpi-trend" style="color: var(--amber);">Perlu segera dikumpulkan</div>
          </article>

          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon emerald"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                  <polyline points="22 4 12 14.01 9 11.01" />
                </svg></div>
              <div>
                <div class="kpi-label">Rata-rata Nilai</div>
                <div class="kpi-value">91,7</div>
              </div>
            </div>
            <div class="kpi-trend">3 Tugas sudah dinilai</div>
          </article>
        </section>

        <section class="panel target-banner-panel" aria-label="Target belajar hari ini">
          <div class="target-banner-info">
            <span class="assistant-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
              </svg></span>
            <div>
              <h2>Target Belajar Hari Ini</h2>
              <p>Pelajari materi <strong>CSS Grid &amp; Flexbox</strong> dan unggah jawaban tugas Basis Data sebelum 26 Nov.</p>
            </div>
          </div>
          <a href="index.php?page=siswa/tugas" class="btn btn-emerald">Lihat Tugas Aktif</a>
        </section>

        <section class="dash-two-col" style="margin-bottom: 24px;">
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
                <div class="progress-track">
                  <div class="progress-fill" style="width: 75%;"></div>
                </div>
              </div>
              <div>
                <div class="progress-row-head">
                  <span>Basis Data Relasional MySQL</span>
                  <span style="color: var(--primary);">90%</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill" style="width: 90%;"></div>
                </div>
              </div>
              <div>
                <div class="progress-row-head">
                  <span>Desain Antarmuka UI/UX</span>
                  <span style="color: var(--primary);">50%</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill" style="width: 50%;"></div>
                </div>
              </div>
              <div>
                <div class="progress-row-head">
                  <span>Jaringan Komputer Dasar</span>
                  <span style="color: var(--primary);">35%</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill" style="width: 35%;"></div>
                </div>
              </div>
            </div>
          </div>

          <div class="panel">
            <div class="panel-head">
              <h2>Tugas Mendekati Deadline</h2>
              <a href="index.php?page=siswa/tugas" class="panel-link">Semua Tugas</a>
            </div>
            <div class="schedule-list">
              <div class="schedule-item search-item">
                <div class="schedule-time">26 Nov<br>23:59</div>
                <div class="schedule-info">
                  <strong>Latihan Query JOIN MySQL</strong>
                  <span>Basis Data Relasional MySQL &bull; Belum Dikumpulkan</span>
                </div>
                <a href="index.php?page=siswa/detail_tugas" class="btn btn-primary btn-sm">Kerjakan</a>
              </div>

              <div class="schedule-item search-item">
                <div class="schedule-time">29 Nov<br>23:59</div>
                <div class="schedule-info">
                  <strong>Layout Responsif Flexbox &amp; Grid</strong>
                  <span>Pemrograman Web Native &bull; Belum Dikumpulkan</span>
                </div>
                <a href="index.php?page=siswa/detail_tugas" class="btn btn-primary btn-sm">Kerjakan</a>
              </div>

              <div class="schedule-item search-item">
                <div class="schedule-time">20 Nov<br>Selesai</div>
                <div class="schedule-info">
                  <strong>Wireframe Aplikasi E-Learning</strong>
                  <span>Desain Antarmuka UI/UX &bull; Nilai: 92</span>
                </div>
                <a href="index.php?page=siswa/riwayat_tugas" class="btn btn-outline btn-sm">Riwayat</a>
              </div>
            </div>
          </div>
        </section>

        <section class="panel">
          <div class="panel-head">
            <h2>Materi Terbaru</h2>
            <a href="index.php?page=siswa/materi" class="panel-link">Lihat Semua Materi &rarr;</a>
          </div>

          <div class="cards-grid-3" style="margin-bottom: 0;">
            <article class="class-card card-lift search-item">
              <div style="display: flex; justify-content: space-between; align-items: center;">
                <span class="badge badge-primary">Baru &bull; Video</span>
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

            <article class="class-card card-lift search-item">
              <div style="display: flex; justify-content: space-between; align-items: center;">
                <span class="badge badge-sky">Basis Data &bull; PDF</span>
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

            <article class="class-card card-lift search-item">
              <div style="display: flex; justify-content: space-between; align-items: center;">
                <span class="badge badge-success">UI/UX &bull; Presentasi</span>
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

      </main>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>

</html>
