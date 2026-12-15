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
            <input type="search" placeholder="Cari mata pelajaran, materi, atau tugas..." aria-label="Pencarian">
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

        <div class="welcome-row" data-enter>
          <div>
            <h1>Detail Materi</h1>
            <p>Pelajari materi pembelajaran dan lanjutkan ke tugas terkait.</p>
          </div>
          <a href="index.php?page=siswa/materi" class="btn btn-outline">&larr; Kembali ke Katalog Materi</a>
        </div>

        <div class="video-stage" data-enter>
          <div>
            <?php if (($materi['tipe'] ?? '') === 'video' && !empty($materi['file_atau_url'])): ?>
              <div class="player-box" style="background: #0f172a;">
                <video controls style="width: 100%; height: 100%; object-fit: contain;">
                  <source src="<?= htmlspecialchars($materi['file_atau_url']) ?>">
                  Browser Anda tidak mendukung pemutar video HTML5.
                </video>
              </div>
            <?php else: ?>
              <div class="player-box">
                <img src="assets/img/<?= htmlspecialchars($materi['thumbnail'] ?: 'course-web.png') ?>" alt="<?= htmlspecialchars($materi['judul']) ?>">
              </div>
            <?php endif; ?>

            <div class="panel">
              <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 12px;">
                <span class="badge badge-primary"><?= htmlspecialchars($materi['nama_mapel']) ?></span>
                <span style="font-size: 13px; color: var(--muted);">
                  <?= htmlspecialchars(ucfirst($materi['tipe'] ?? 'dokumen')) ?> &bull; Diunggah <?= date('d M Y', strtotime($materi['created_at'])) ?>
                </span>
              </div>

              <h2 style="font-size: 22px; color: var(--navy); margin-bottom: 12px;"><?= htmlspecialchars($materi['judul']) ?></h2>
              <p style="color: var(--muted); font-size: 15px; margin-bottom: 20px; white-space: pre-line;">
                <?= htmlspecialchars($materi['konten'] ?: 'Simak materi pembelajaran ini dan kerjakan tugas terkait pada mata pelajaran ini.') ?>
              </p>

              <?php if (!empty($materi['file_atau_url'])): ?>
                <div class="activity-item" style="margin-bottom: 20px; background: var(--bg);">
                  <div class="activity-user">
                    <span class="kpi-icon blue" style="width: 42px; height: 42px;">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                      </svg>
                    </span>
                    <div>
                      <strong><?= htmlspecialchars(basename($materi['file_atau_url'])) ?></strong>
                      <span>Lampiran / Tautan Materi</span>
                    </div>
                  </div>
                  <a href="<?= htmlspecialchars($materi['file_atau_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">
                    Buka Materi &nearr;
                  </a>
                </div>
              <?php endif; ?>

              <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; padding-top: 16px; border-top: 1px solid var(--border);">
                <div class="instructor-chip">
                  <img src="assets/img/<?= htmlspecialchars($materi['avatar_pengajar'] ?: 'avatar-guru.png') ?>" alt="<?= htmlspecialchars($materi['nama_pengajar']) ?>" class="avatar-sm">
                  <div>
                    <strong style="display: block;"><?= htmlspecialchars($materi['nama_pengajar']) ?></strong>
                    <span style="font-size: 12px; color: var(--muted);">Pengajar <?= htmlspecialchars($materi['nama_mapel']) ?></span>
                  </div>
                </div>
                <a href="index.php?page=siswa/tugas&mapel_id=<?= (int) $materi['mapel_id'] ?>" class="btn btn-primary">Lihat Tugas Mapel Ini</a>
              </div>
            </div>
          </div>

          <aside class="panel" style="align-self: start;">
            <div class="panel-head">
              <h3>Daftar Materi Mapel Ini</h3>
            </div>
            <div class="activity-list">
              <?php foreach ($playlist as $idx => $item): ?>
                <?php $isCurrent = ((int) $item['id'] === (int) $materi['id']); ?>
                <a href="index.php?page=siswa/detail_materi&id=<?= (int) $item['id'] ?>"
                   class="activity-item <?= $isCurrent ? '' : 'card-lift' ?>"
                   style="<?= $isCurrent ? 'border-color: var(--primary); background: var(--primary-soft);' : '' ?>">
                  <div>
                    <strong style="<?= $isCurrent ? 'color: var(--primary);' : '' ?>">
                      <?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?>. <?= htmlspecialchars($item['judul']) ?>
                    </strong>
                    <span style="display: block; font-size: 12px; color: var(--muted);">
                      <?= htmlspecialchars(ucfirst($item['tipe'])) ?><?= $isCurrent ? ' &bull; Sedang Dibuka' : '' ?>
                    </span>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          </aside>
        </div>

      </main>
    </div>
  </div>

  <script src="assets/js/script.js?v=20261214"></script>
</body>

</html>