<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Mata Pelajaran — Portal Siswa EduLearn</title>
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
        <a href="index.php?page=siswa/mapel" class="active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
            <input type="search" placeholder="Cari mata pelajaran atau pengajar..." aria-label="Pencarian" data-search-target=".search-item">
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
            <h1>Mata Pelajaran Saya</h1>
            <p>Akses mata pelajaran dari kelas yang sudah Anda ikuti menggunakan kode kelas dari pengajar.</p>
          </div>
          <button type="button" id="focusJoinClassBtn" class="btn btn-primary">+ Gabung Kelas</button>
        </div>

        <?php if (!empty($flash)): ?>
          <div style="padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; font-weight: 500;
            background: <?= $flash['type'] === 'error' ? 'var(--danger-soft)' : 'var(--emerald-soft)' ?>;
            color: <?= $flash['type'] === 'error' ? 'var(--danger)' : 'var(--emerald)' ?>;
            border: 1px solid <?= $flash['type'] === 'error' ? '#fecaca' : '#a7f3d0' ?>;">
            <?= htmlspecialchars($flash['message']) ?>
          </div>
        <?php endif; ?>

        <section id="joinClassPanel" class="panel join-class-panel" aria-labelledby="joinClassHeading">
          <div class="join-class-copy">
            <div class="join-class-title">
              <span class="kpi-icon blue" style="width: 40px; height: 40px; border-radius: 10px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                  <polyline points="10 17 15 12 10 7" />
                  <line x1="15" y1="12" x2="3" y2="12" />
                </svg>
              </span>
              <div>
                <h2 id="joinClassHeading">Gabung Kelas via Kode Kelas</h2>
                <p>Masukkan kode kelas unik dari pengajar Anda untuk membuka akses materi, tugas, dan penilaian kelas.</p>
              </div>
            </div>
          </div>

          <form class="join-class-form" action="index.php?page=siswa/gabung_kelas" method="POST">
            <div class="join-input-wrap">
              <label for="kode_kelas_gabung" class="skip-link">Masukkan Kode Kelas</label>
              <input type="text" id="kode_kelas_gabung" name="kode_kelas" class="form-control class-code-input" placeholder="Masukkan Kode Kelas (Contoh: WEB-A1B2)" autocomplete="off" maxlength="12" required>
            </div>
            <button type="submit" class="btn btn-primary">Gabung Sekarang</button>
          </form>
        </section>

        <section aria-labelledby="followedClassesHeading">
          <div class="panel-head" style="margin-bottom: 12px;">
            <div>
              <h2 id="followedClassesHeading" style="font-size: 20px;">Kelas yang Diikuti</h2>
            </div>
            <span class="badge badge-sky"><?= count($mapelList) ?> Kelas Aktif</span>
          </div>

          <div class="info-notice" role="note">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="12" r="10" />
              <line x1="12" y1="16" x2="12" y2="12" />
              <line x1="12" y1="8" x2="12.01" y2="8" />
            </svg>
            <span>Materi, tugas, dan riwayat nilai yang tampil di portal Anda berasal dari kelas yang sudah diikuti.</span>
          </div>

          <?php if (empty($mapelList)): ?>
            <div class="panel" style="text-align: center; padding: 42px 20px;">
              <h3 style="color: var(--navy); margin-bottom: 8px;">Belum Mengikuti Kelas</h3>
              <p style="color: var(--muted);">Masukkan kode kelas dari pengajar pada kolom di atas untuk bergabung ke kelas pertama Anda.</p>
            </div>
          <?php else: ?>
            <div class="courses-grid" style="grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));">
              <?php foreach ($mapelList as $mp): ?>
                <?php
                  $totalT = (int) $mp['total_tugas'];
                  $selesaiT = (int) $mp['tugas_selesai'];
                  $persen = $totalT > 0 ? (int) round(($selesaiT / $totalT) * 100) : 100;
                ?>
                <article class="course-card card-lift search-item">
                  <div class="course-thumb">
                    <img src="assets/img/<?= htmlspecialchars($mp['thumbnail'] ?: 'course-web.png') ?>" alt="Sampul <?= htmlspecialchars($mp['nama_mapel']) ?>">
                    <span class="course-duration"><?= $persen ?>% Selesai</span>
                  </div>
                  <div class="course-body">
                    <div class="course-code-tag-row">
                      <span class="badge badge-primary">Kode: <?= htmlspecialchars($mp['kode_kelas']) ?></span>
                    </div>
                    <h3><?= htmlspecialchars($mp['nama_mapel']) ?></h3>
                    <div class="instructor-chip" style="margin-bottom: 12px;">
                      <img src="assets/img/<?= htmlspecialchars($mp['avatar_pengajar'] ?: 'avatar-guru.png') ?>" alt="<?= htmlspecialchars($mp['nama_pengajar']) ?>" class="avatar-xs">
                      <span><?= htmlspecialchars($mp['nama_pengajar']) ?></span>
                    </div>
                    <div class="course-meta">
                      <span><?= (int) $mp['total_materi'] ?> Materi</span>
                      <span><?= (int) $mp['total_tugas'] ?> Tugas</span>
                    </div>
                    <div class="progress-track" style="margin-bottom: 16px;">
                      <div class="progress-fill" style="width: <?= $persen ?>%;"></div>
                    </div>
                    <div class="course-footer">
                      <a href="index.php?page=siswa/materi&mapel_id=<?= (int) $mp['id'] ?>" class="btn btn-primary btn-sm">Buka Materi</a>
                      <a href="index.php?page=siswa/tugas&mapel_id=<?= (int) $mp['id'] ?>" class="btn btn-outline btn-sm">Tugas</a>
                    </div>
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