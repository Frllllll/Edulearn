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
  <link rel="stylesheet" href="assets/css/style.css?v=20261214">
</head>

<body>
  <a class="skip-link" href="#main">Lewati ke konten utama</a>
  <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

  <div class="teacher-shell">
    <aside id="teacherSidebar" class="teacher-sidebar" aria-label="Navigasi Pengajar">
      <a href="index.php?page=pengajar/dashboard" class="sidebar-brand">
        <span class="sidebar-logo-badge"><img src="assets/img/logo-edulearn.png" alt="EduLearn" class="sidebar-logo-img"></span>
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
     <a href="index.php?page=home" style="margin-bottom: 6px; color: #cbd5e1;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg><span>Beranda Utama</span></a>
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
          <a href="index.php?page=profil" class="profile-chip" title="Lihat & Edit Profil" style="text-decoration: none; color: inherit;">
            <img src="assets/img/<?= htmlspecialchars($_SESSION['user']['avatar'] ?? 'avatar-guru.png') ?>" alt="Foto profil" class="avatar-sm" style="object-fit: cover;">
            <div>
              <strong><?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Pengajar') ?></strong>
              <span>Pengajar</span>
            </div>
          </a>
        </div>
      </header>

      <main id="main">

        <section class="welcome-row" data-enter>
          <div>
            <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Pengajar') ?></h1>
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
                <div class="kpi-value"><?= (int) ($stats['total_mapel'] ?? 0) ?></div>
              </div>
            </div>
            <div class="kpi-trend">Aktif semester ini</div>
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
                <div class="kpi-value"><?= (int) ($stats['total_siswa'] ?? 0) ?></div>
              </div>
            </div>
            <div class="kpi-trend">Tergabung di kelas Anda</div>
          </article>

          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon amber"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                  <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                </svg></div>
              <div>
                <div class="kpi-label">Tugas Aktif</div>
                <div class="kpi-value"><?= (int) ($stats['total_tugas'] ?? 0) ?></div>
              </div>
            </div>
            <div class="kpi-trend"><?= (int) ($stats['menunggu_penilaian'] ?? 0) ?> Menunggu penilaian</div>
          </article>

          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon emerald"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <polygon points="23 7 16 12 23 17 23 7" />
                  <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
                </svg></div>
              <div>
                <div class="kpi-label">Total Materi</div>
                <div class="kpi-value"><?= (int) ($stats['total_materi'] ?? 0) ?></div>
              </div>
            </div>
            <div class="kpi-trend">Tersedia untuk siswa</div>
          </article>
        </section>

        <section class="dash-two-col">
          <div class="panel">
            <div class="panel-head">
              <h2>Aktivitas Pengumpulan Terbaru</h2>
              <a href="index.php?page=pengajar/pengumpulan" class="panel-link">Lihat Semua</a>
            </div>
            <div class="activity-list">
              <?php if (empty($recentSubmissions)): ?>
                <p style="color: var(--muted); font-size: 14px; padding: 12px 0;">Belum ada tugas yang dikumpulkan siswa.</p>
              <?php else: ?>
                <?php foreach ($recentSubmissions as $sub): ?>
                  <div class="activity-item">
                    <div class="activity-user">
                      <img src="assets/img/<?= htmlspecialchars($sub['avatar_siswa'] ?: 'avatar-siswa.png') ?>" alt="<?= htmlspecialchars($sub['nama_siswa']) ?>" class="avatar-sm">
                      <div>
                        <strong><?= htmlspecialchars($sub['nama_siswa']) ?> mengumpulkan tugas</strong>
                        <span><?= htmlspecialchars($sub['judul_tugas']) ?> &bull; <?= htmlspecialchars($sub['nama_mapel']) ?></span>
                      </div>
                    </div>
                    <div class="activity-meta">
                      <?php if ($sub['status'] === 'dinilai'): ?>
                        <span class="badge badge-success">Dinilai: <?= (int) $sub['nilai'] ?></span>
                      <?php else: ?>
                        <span class="badge badge-warning">Perlu Dinilai</span>
                      <?php endif; ?>
                      <time><?= date('d M H:i', strtotime($sub['submitted_at'])) ?></time>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>

          <div class="panel">
            <div class="panel-head">
              <h2>Deadline Tugas Terdekat</h2>
              <a href="index.php?page=pengajar/tugas" class="panel-link">Kelola Tugas</a>
            </div>
            <div class="schedule-list">
              <?php if (empty($upcomingDeadlines)): ?>
                <p style="color: var(--muted); font-size: 14px; padding: 12px 0;">Belum ada jadwal deadline tugas.</p>
              <?php else: ?>
                <?php foreach ($upcomingDeadlines as $dl): ?>
                  <div class="schedule-item">
                    <div class="schedule-time"><?= date('d M', strtotime($dl['deadline'])) ?><br><?= date('H:i', strtotime($dl['deadline'])) ?></div>
                    <div class="schedule-info">
                      <strong><?= htmlspecialchars($dl['judul']) ?></strong>
                      <span><?= htmlspecialchars($dl['nama_mapel']) ?> &bull; <?= (int) $dl['total_kumpul'] ?>/<?= (int) $dl['total_siswa'] ?> Siswa mengumpulkan</span>
                    </div>
                    <a href="index.php?page=pengajar/pengumpulan&tugas_id=<?= (int) $dl['id'] ?>" class="btn btn-outline btn-sm">Periksa</a>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <script src="assets/js/script.js?v=20261214"></script>
</body>

</html>