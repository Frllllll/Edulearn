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
  <link rel="stylesheet" href="assets/css/style.css?v=20261214">
</head>

<body>
  <a class="skip-link" href="#main">Lewati ke konten utama</a>
  <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

  <div class="teacher-shell">
    <aside id="teacherSidebar" class="teacher-sidebar" aria-label="Navigasi Siswa">
      <a href="index.php?page=siswa/dashboard" class="sidebar-brand">
        <span class="sidebar-logo-badge"><img src="assets/img/logo-edulearn.png" alt="EduLearn" class="sidebar-logo-img"></span>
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
            <input type="search" placeholder="Cari mata pelajaran, materi, atau tugas..." aria-label="Pencarian" data-search-target=".search-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="11" cy="11" r="8" />
              <path d="m21 21-4.3-4.3" />
            </svg>
          </div>
        </div>

        <div class="topbar-right">
          <a href="index.php?page=profil" class="profile-chip" title="Lihat & Edit Profil" style="text-decoration: none; color: inherit;">
            <img src="assets/img/<?= htmlspecialchars($_SESSION['user']['avatar'] ?? 'avatar-siswa.png') ?>" alt="Foto profil" class="avatar-sm" style="object-fit: cover;">
            <div>
              <strong><?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Siswa') ?></strong>
              <span>Siswa</span>
            </div>
          </a>
        </div>
      </header>

      <main id="main">
        <?php
          $namaLengkap = $_SESSION['user']['nama'] ?? 'Siswa';
          $rataNilaiText = $stats['rata_nilai'] !== null
            ? str_replace('.', ',', (string) $stats['rata_nilai'])
            : '-';
        ?>

        <section class="welcome-row" data-enter>
          <div>
            <h1>Selamat Datang kembali, <?= htmlspecialchars($namaLengkap) ?>!</h1>
            <p>Anda tergabung di <?= (int) $stats['total_kelas'] ?> kelas dengan <?= (int) $stats['tugas_aktif'] ?> tugas aktif yang menunggu diselesaikan.</p>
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
            <a href="index.php?page=siswa/materi" class="quick-action-card">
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
                <div class="kpi-value"><?= (int) $stats['total_kelas'] ?></div>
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
                <div class="kpi-label">Materi Tersedia</div>
                <div class="kpi-value"><?= (int) $stats['total_materi'] ?></div>
              </div>
            </div>
            <div class="kpi-trend">Dari seluruh kelas diikuti</div>
          </article>

          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon amber"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                  <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                </svg></div>
              <div>
                <div class="kpi-label">Tugas Aktif</div>
                <div class="kpi-value"><?= (int) $stats['tugas_aktif'] ?></div>
              </div>
            </div>
            <div class="kpi-trend" style="color: var(--amber);"><?= (int) $stats['tugas_aktif'] > 0 ? 'Perlu segera dikumpulkan' : 'Semua tugas selesai' ?></div>
          </article>

          <article class="kpi-card card-lift">
            <div class="kpi-top">
              <div class="kpi-icon emerald"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                  <polyline points="22 4 12 14.01 9 11.01" />
                </svg></div>
              <div>
                <div class="kpi-label">Rata-rata Nilai</div>
                <div class="kpi-value"><?= htmlspecialchars($rataNilaiText) ?></div>
              </div>
            </div>
            <div class="kpi-trend"><?= (int) $stats['total_dinilai'] ?> Tugas sudah dinilai</div>
          </article>
        </section>

        <section class="panel target-banner-panel" aria-label="Target belajar hari ini">
          <div class="target-banner-info">
            <span class="assistant-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
              </svg></span>
            <div>
              <h2>Target Belajar Hari Ini</h2>
              <p>Gunakan kode kelas dari pengajar pada menu <strong>Mata Pelajaran</strong> untuk membuka materi dan tugas kelas Anda.</p>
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
            <?php if (empty($mapelList)): ?>
              <p style="color: var(--muted); font-size: 14px;">Belum ada kelas yang diikuti. Klik <strong>+ Gabung Kelas</strong> untuk memasukkan kode kelas.</p>
            <?php else: ?>
              <div class="progress-list">
                <?php foreach ($mapelList as $mp): ?>
                  <?php
                    $totalT = (int) $mp['total_tugas'];
                    $selesaiT = (int) $mp['tugas_selesai'];
                    $persen = $totalT > 0 ? (int) round(($selesaiT / $totalT) * 100) : 100;
                  ?>
                  <div>
                    <div class="progress-row-head">
                      <span><?= htmlspecialchars($mp['nama_mapel']) ?></span>
                      <span style="color: var(--primary);"><?= $persen ?>%</span>
                    </div>
                    <div class="progress-track">
                      <div class="progress-fill" style="width: <?= $persen ?>%;"></div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="panel">
            <div class="panel-head">
              <h2>Tugas Mendekati Deadline</h2>
              <a href="index.php?page=siswa/tugas" class="panel-link">Semua Tugas</a>
            </div>
            <?php if (empty($tugasList)): ?>
              <p style="color: var(--muted); font-size: 14px;">Belum ada tugas aktif pada kelas yang Anda ikuti.</p>
            <?php else: ?>
              <div class="schedule-list">
                <?php foreach ($tugasList as $tg): ?>
                  <?php $sudahKumpul = !empty($tg['submission_id']); ?>
                  <div class="schedule-item search-item">
                    <div class="schedule-time"><?= date('d M', strtotime($tg['deadline'])) ?><br><?= date('H:i', strtotime($tg['deadline'])) ?></div>
                    <div class="schedule-info">
                      <strong><?= htmlspecialchars($tg['judul']) ?></strong>
                      <span>
                        <?= htmlspecialchars($tg['nama_mapel']) ?> &bull;
                        <?php if (!$sudahKumpul): ?>
                          Belum Dikumpulkan
                        <?php elseif ($tg['submission_status'] === 'dinilai'): ?>
                          Nilai: <?= (int) $tg['submission_nilai'] ?>
                        <?php else: ?>
                          Menunggu Penilaian
                        <?php endif; ?>
                      </span>
                    </div>
                    <?php if ($tg['submission_status'] === 'dinilai'): ?>
                      <a href="index.php?page=siswa/riwayat_tugas" class="btn btn-outline btn-sm">Riwayat</a>
                    <?php else: ?>
                      <a href="index.php?page=siswa/detail_tugas&id=<?= (int) $tg['id'] ?>" class="btn btn-primary btn-sm">Kerjakan</a>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </section>

        <section class="panel">
          <div class="panel-head">
            <h2>Materi Terbaru</h2>
            <a href="index.php?page=siswa/materi" class="panel-link">Lihat Semua Materi &rarr;</a>
          </div>

          <?php if (empty($materiTerbaru)): ?>
            <p style="color: var(--muted); font-size: 14px;">Belum ada materi tersedia. Gabung ke kelas untuk mengakses materi pembelajaran.</p>
          <?php else: ?>
            <div class="cards-grid-3" style="margin-bottom: 0;">
              <?php foreach ($materiTerbaru as $mt): ?>
                <article class="class-card card-lift search-item">
                  <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span class="badge badge-primary"><?= htmlspecialchars($mt['nama_mapel']) ?> &bull; <?= htmlspecialchars(ucfirst($mt['tipe'])) ?></span>
                  </div>
                  <div>
                    <h3><?= htmlspecialchars($mt['judul']) ?></h3>
                    <p><?= htmlspecialchars(mb_strimwidth($mt['konten'] ?? 'Materi pembelajaran kelas.', 0, 85, '...')) ?></p>
                  </div>
                  <div class="class-card-foot">
                    <div class="instructor-chip">
                      <img src="assets/img/<?= htmlspecialchars($mt['avatar_pengajar'] ?: 'avatar-guru.png') ?>" alt="<?= htmlspecialchars($mt['nama_pengajar']) ?>" class="avatar-xs">
                      <span><?= htmlspecialchars($mt['nama_pengajar']) ?></span>
                    </div>
                    <a href="index.php?page=siswa/detail_materi&id=<?= (int) $mt['id'] ?>" class="btn btn-primary btn-sm">Buka Materi</a>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>

      </main>
    </div>
  </div>

  <script src="assets/js/script.js?v=20261214"></script>
</body>

</html>