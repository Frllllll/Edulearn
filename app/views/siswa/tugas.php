<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Daftar Tugas — Portal Siswa EduLearn</title>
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
        <a href="index.php?page=siswa/materi"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="23 7 16 12 23 17 23 7" />
            <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
          </svg><span>Materi</span></a>
        <a href="index.php?page=siswa/tugas" class="active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
            <input type="search" placeholder="Cari judul tugas atau mata pelajaran..." aria-label="Pencarian" data-search-target=".search-item">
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
            <h1>Daftar Tugas</h1>
            <p>Pantau seluruh tugas aktif, tenggat waktu, dan status pengumpulan dari kelas yang Anda ikuti.</p>
          </div>
          <div style="display: flex; gap: 10px;">
            <?php if ($selectedMapelId > 0): ?>
              <a href="index.php?page=siswa/tugas" class="btn btn-outline">Semua Mapel</a>
            <?php endif; ?>
            <a href="index.php?page=siswa/riwayat_tugas" class="btn btn-outline">Lihat Riwayat Nilai</a>
          </div>
        </div>

        <div class="filter-bar" data-filter-group=".tugas-row">
          <button type="button" class="filter-pill active" data-filter="all">Semua Tugas</button>
          <button type="button" class="filter-pill" data-filter="belum">Belum Dikerjakan</button>
          <button type="button" class="filter-pill" data-filter="selesai">Sudah Dikumpulkan</button>
        </div>

        <div class="panel">
          <?php if (empty($tugasList)): ?>
            <div style="text-align: center; padding: 40px 20px;">
              <h3 style="color: var(--navy); margin-bottom: 8px;">Belum Ada Tugas</h3>
              <p style="color: var(--muted); margin-bottom: 18px;">Belum ada tugas yang diberikan pada kelas yang Anda ikuti.</p>
              <a href="index.php?page=siswa/mapel" class="btn btn-primary">Lihat Kelas Diikuti</a>
            </div>
          <?php else: ?>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Judul Tugas</th>
                    <th>Mata Pelajaran</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($tugasList as $tg): ?>
                    <?php
                      $sudahKumpul = !empty($tg['submission_id']);
                      $cat = $sudahKumpul ? 'selesai' : 'belum';
                    ?>
                    <tr class="tugas-row search-item" data-category="<?= $cat ?>">
                      <td><strong><?= htmlspecialchars($tg['judul']) ?></strong></td>
                      <td><span class="badge badge-sky"><?= htmlspecialchars($tg['nama_mapel']) ?></span></td>
                      <td><?= date('d M Y, H:i', strtotime($tg['deadline'])) ?></td>
                      <td>
                        <?php if (!$sudahKumpul): ?>
                          <span class="badge badge-warning">Belum Dikumpulkan</span>
                        <?php elseif ($tg['submission_status'] === 'dinilai'): ?>
                          <span class="badge badge-success">Sudah Dinilai (<?= (int) $tg['submission_nilai'] ?>)</span>
                        <?php else: ?>
                          <span class="badge badge-primary">Menunggu Nilai</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if (!$sudahKumpul): ?>
                          <a href="index.php?page=siswa/detail_tugas&id=<?= (int) $tg['id'] ?>" class="btn btn-primary btn-sm">Kerjakan</a>
                        <?php elseif ($tg['submission_status'] === 'dinilai'): ?>
                          <a href="index.php?page=siswa/riwayat_tugas" class="btn btn-outline btn-sm">Lihat Riwayat</a>
                        <?php else: ?>
                          <a href="index.php?page=siswa/detail_tugas&id=<?= (int) $tg['id'] ?>" class="btn btn-outline btn-sm">Detail / Edit</a>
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