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
            <input type="search" placeholder="Cari mata pelajaran, materi, atau siswa..." aria-label="Pencarian" data-search-target=".search-item">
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

        <div class="welcome-row" data-enter>
          <div>
            <h1>Pengumpulan Tugas Siswa</h1>
            <p>Periksa berkas jawaban siswa dan berikan nilai secara langsung.</p>
          </div>
          <div style="display: flex; gap: 10px;">
            <?php if ($selectedTugasId > 0): ?>
              <a href="index.php?page=pengajar/pengumpulan" class="btn btn-outline">Semua Tugas</a>
            <?php endif; ?>
            <a href="index.php?page=pengajar/tugas" class="btn btn-outline">&larr; Daftar Tugas</a>
          </div>
        </div>

        <?php if (!empty($flash)): ?>
          <div style="padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; font-weight: 500;
            background: <?= $flash['type'] === 'error' ? 'var(--danger-soft)' : 'var(--emerald-soft)' ?>;
            color: <?= $flash['type'] === 'error' ? 'var(--danger)' : 'var(--emerald)' ?>;
            border: 1px solid <?= $flash['type'] === 'error' ? '#fecaca' : '#a7f3d0' ?>;">
            <?= htmlspecialchars($flash['message']) ?>
          </div>
        <?php endif; ?>

        <div class="filter-bar" data-filter-group=".sub-row">
          <button type="button" class="filter-pill active" data-filter="all">Semua Pengumpulan</button>
          <button type="button" class="filter-pill" data-filter="pending">Perlu Dinilai</button>
          <button type="button" class="filter-pill" data-filter="graded">Sudah Dinilai</button>
        </div>

        <div class="panel">
          <?php if (empty($submissions)): ?>
            <div style="text-align: center; padding: 40px 20px;">
              <h3 style="color: var(--navy); margin-bottom: 8px;">Belum Ada Pengumpulan Tugas</h3>
              <p style="color: var(--muted);">Jawaban siswa yang sudah bergabung ke kelas akan muncul di sini setelah mereka mengunggah berkas tugas.</p>
            </div>
          <?php else: ?>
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
                  <?php foreach ($submissions as $sub): ?>
                    <?php
                      $isGraded = ($sub['status'] === 'dinilai');
                      $cat = $isGraded ? 'graded' : 'pending';
                    ?>
                    <tr class="sub-row search-item" data-category="<?= $cat ?>">
                      <td>
                        <div class="instructor-chip">
                          <img src="assets/img/<?= htmlspecialchars($sub['avatar_siswa'] ?: 'avatar-siswa.png') ?>" alt="<?= htmlspecialchars($sub['nama_siswa']) ?>" class="avatar-xs">
                          <span><?= htmlspecialchars($sub['nama_siswa']) ?></span>
                        </div>
                      </td>
                      <td>
                        <strong><?= htmlspecialchars($sub['judul_tugas']) ?></strong>
                        <div style="font-size: 12px; color: var(--muted);"><?= htmlspecialchars($sub['nama_mapel']) ?></div>
                      </td>
                      <td><?= date('d M Y, H:i', strtotime($sub['submitted_at'])) ?></td>
                      <td>
                        <a href="<?= htmlspecialchars($sub['file_jawaban']) ?>" target="_blank" rel="noopener noreferrer" class="panel-link">
                          <?= htmlspecialchars(basename($sub['file_jawaban'])) ?> &nearr;
                        </a>
                        <?php if (!empty($sub['catatan_siswa'])): ?>
                          <div style="font-size: 12px; color: var(--muted); margin-top: 4px;"><?= htmlspecialchars($sub['catatan_siswa']) ?></div>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if ($isGraded): ?>
                          <span class="badge badge-success">Sudah Dinilai</span>
                        <?php else: ?>
                          <span class="badge badge-warning">Perlu Dinilai</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if ($isGraded): ?>
                          <strong style="font-size: 16px; color: var(--emerald);"><?= (int) $sub['nilai'] ?> / 100</strong>
                        <?php else: ?>
                          <form action="index.php?page=pengajar/proses_nilai" method="POST" style="display: flex; gap: 6px; align-items: center; margin: 0;">
                            <input type="hidden" name="id" value="<?= (int) $sub['id'] ?>">
                            <?php if ($selectedTugasId > 0): ?>
                              <input type="hidden" name="tugas_id" value="<?= $selectedTugasId ?>">
                            <?php endif; ?>
                            <input type="number" name="nilai" min="0" max="100" class="form-control" style="width: 78px; min-height: 36px; padding: 6px 10px;" placeholder="0-100" aria-label="Nilai <?= htmlspecialchars($sub['nama_siswa']) ?>" required>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                          </form>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>

      </main>
    </div>
  </div>

  <script src="assets/js/script.js?v=20261214"></script>
</body>

</html>