<!DOCTYPE html>
<html lang="id" data-type="software">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Tambah Mata Pelajaran — Portal Pengajar EduLearn</title>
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
        <a href="index.php?page=pengajar/dashboard"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg><span>Dashboard</span></a>
        <a href="index.php?page=pengajar/mapel" class="active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg><span>Mata Pelajaran</span></a>
        <a href="index.php?page=pengajar/materi"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg><span>Materi</span></a>
        <a href="index.php?page=pengajar/tugas"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg><span>Kelola Tugas</span></a>
        <a href="index.php?page=pengajar/pengumpulan"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg><span>Pengumpulan Siswa</span></a>
      </nav>

      <div class="sidebar-logout">
     <a href="index.php?page=home" style="margin-bottom: 6px; color: #cbd5e1;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg><span>Beranda Utama</span></a>
        <a href="index.php?page=logout"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg><span>Keluar</span></a>
      </div>
    </aside>

    <div class="teacher-main">
      <header class="teacher-topbar">
        <div class="topbar-left">
          <button id="sidebarToggle" class="mobile-menu-btn" aria-label="Buka menu sidebar" aria-expanded="false">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/></svg>
          </button>
          <div class="search-box">
            <input type="search" placeholder="Cari mata pelajaran, materi, atau siswa..." aria-label="Pencarian">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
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
            <h1>Tambah Mata Pelajaran</h1>
            <p>Buat mata pelajaran baru agar bisa ditambahkan materi dan tugas.</p>
          </div>
          <a href="index.php?page=pengajar/mapel" class="btn btn-outline">&larr; Kembali ke Daftar Mapel</a>
        </div>

        <?php if (!empty($flash)): ?>
          <div style="max-width: 760px; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; font-weight: 500;
            background: <?= $flash['type'] === 'error' ? 'var(--danger-soft)' : 'var(--emerald-soft)' ?>;
            color: <?= $flash['type'] === 'error' ? 'var(--danger)' : 'var(--emerald)' ?>;
            border: 1px solid <?= $flash['type'] === 'error' ? '#fecaca' : '#a7f3d0' ?>;">
            <?= htmlspecialchars($flash['message']) ?>
          </div>
        <?php endif; ?>

        <div class="panel" style="max-width: 760px;">
          <form action="index.php?page=pengajar/proses_tambah_mapel" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
              <div class="form-group">
                <label for="kode_mapel">Kode Mata Pelajaran</label>
                <input type="text" id="kode_mapel" name="kode_mapel" class="form-control" placeholder="Contoh: WEB-105" required>
              </div>
              <div class="form-group">
                <label for="kelas">Tingkat / Kelas / Semester</label>
                <input type="text" id="kelas" name="kelas" class="form-control" placeholder="Contoh: Kelas 10, Tingkat 2, atau Semester 1" required>
              </div>
              <div class="form-group full">
                <label for="nama_mapel">Nama Mata Pelajaran</label>
                <input type="text" id="nama_mapel" name="nama_mapel" class="form-control" placeholder="Contoh: Pemrograman PHP Native" required>
              </div>
              <div class="form-group full">
                <label for="kode_kelas">Kode Kelas (Otomatis)</label>
                <div class="input-action-group">
                  <input type="text" id="kode_kelas" name="kode_kelas" class="form-control class-code-input" value="EDU-7X9K" readonly required>
                  <button type="button" id="regenerateClassCode" class="btn btn-outline" data-regenerate-code="#kode_kelas">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polyline points="23 4 23 10 17 10" />
                      <polyline points="1 20 1 14 7 14" />
                      <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15" />
                    </svg>
                    <span>Acak Ulang</span>
                  </button>
                </div>
                <p class="form-hint">Bagikan kode kelas ini kepada siswa agar mereka dapat bergabung ke mata pelajaran Anda.</p>
              </div>
              <div class="form-group full">
                <label for="deskripsi">Deskripsi Singkat</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" placeholder="Jelaskan ruang lingkup materi yang akan dipelajari siswa..."></textarea>
              </div>
              <div class="form-group full">
                <label for="cover_mapel">Gambar Sampul (Opsional)</label>
                <div class="upload-zone">
                  <input type="file" id="cover_mapel" name="cover_mapel" accept="image/*">
                  <p style="font-weight: 600; color: var(--navy);">Klik untuk memilih gambar sampul</p>
                  <p class="upload-filename" style="font-size: 13px; color: var(--muted); margin-top: 4px;">Format JPG atau PNG, maksimal 2MB</p>
                </div>
              </div>
            </div>
            <div style="display: flex; gap: 12px; justify-content: flex-end;">
              <a href="index.php?page=pengajar/mapel" class="btn btn-outline">Batal</a>
              <button type="submit" class="btn btn-primary">Simpan Mata Pelajaran</button>
            </div>
          </form>
        </div>

      </main>
    </div>
  </div>

  <script src="assets/js/script.js?v=20261214"></script>
</body>
</html>