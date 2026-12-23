<?php
$isPengajar   = (($user['role'] ?? '') === 'pengajar');
$rolePrefix   = $isPengajar ? 'pengajar' : 'siswa';
$roleLabel    = $isPengajar ? 'Pengajar' : 'Siswa';
$defaultAvt   = $isPengajar ? 'avatar-guru.png' : 'avatar-siswa.png';
$currentAvt   = !empty($user['avatar']) ? $user['avatar'] : $defaultAvt;
?>
<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Profil Saya — EduLearn</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=20261215">
  <style>
    .profile-layout {
      display: grid;
      grid-template-columns: 360px 1fr;
      gap: 24px;
      align-items: start;
    }

    .profile-summary-head {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding-bottom: 20px;
      margin-bottom: 20px;
      border-bottom: 1px solid var(--border);
    }

    .profile-avatar-xl {
      width: 112px;
      height: 112px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid var(--primary-soft);
      box-shadow: 0 8px 20px rgba(37, 99, 235, 0.14);
      margin-bottom: 14px;
      background: #f1f5f9;
    }

    /* Area Cropper Bulat Interaktif */
    .cropper-panel {
      display: none;
      margin-top: 16px;
      padding: 16px;
      border-radius: 14px;
      background: var(--bg);
      border: 1px solid var(--border);
    }

    .cropper-panel.active {
      display: block;
    }

    .cropper-stage-wrap {
      position: relative;
      width: 240px;
      height: 240px;
      margin: 0 auto 14px;
      border-radius: 14px;
      overflow: hidden;
      background: #0f172a;
      cursor: grab;
      user-select: none;
      touch-action: none;
      box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.12);
    }

    .cropper-stage-wrap:active {
      cursor: grabbing;
    }

    #cropPreviewCanvas {
      width: 240px;
      height: 240px;
      display: block;
    }

    .cropper-hint {
      text-align: center;
      font-size: 12px;
      color: var(--muted);
      margin-bottom: 12px;
    }

    .zoom-control-row {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 14px;
    }

    .zoom-control-row input[type="range"] {
      flex: 1;
      accent-color: var(--primary);
      cursor: pointer;
    }

    .zoom-btn {
      width: 30px;
      height: 30px;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: #ffffff;
      color: var(--navy);
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .zoom-btn:hover {
      border-color: var(--primary);
      color: var(--primary);
    }

    .profile-forms-col {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    @media (max-width: 960px) {
      .profile-layout {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  <a class="skip-link" href="#main">Lewati ke konten utama</a>
  <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

  <div class="teacher-shell">
    <aside id="teacherSidebar" class="teacher-sidebar" aria-label="Navigasi Portal">
      <a href="index.php?page=<?= $rolePrefix ?>/dashboard" class="sidebar-brand">
        <span class="sidebar-logo-badge"><img src="assets/img/logo-edulearn.png" alt="EduLearn" class="sidebar-logo-img"></span>
        <div>
          <strong>EduLearn</strong>
          <span>Portal <?= $roleLabel ?></span>
        </div>
      </a>

      <nav class="sidebar-nav">
        <?php if ($isPengajar): ?>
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
              <polygon points="23 7 16 12 23 17 23 7" />
              <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
            </svg><span>Materi</span></a>
          <a href="index.php?page=pengajar/tugas"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
              <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
            </svg><span>Kelola Tugas</span></a>
          <a href="index.php?page=pengajar/pengumpulan"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
              <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
            </svg><span>Pengumpulan Siswa</span></a>
        <?php else: ?>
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
          <a href="index.php?page=siswa/tugas"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
              <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
            </svg><span>Daftar Tugas</span></a>
          <a href="index.php?page=siswa/riwayat_tugas"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
              <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
            </svg><span>Riwayat Tugas</span></a>
        <?php endif; ?>
      </nav>

      <div class="sidebar-logout">
        <a href="index.php?page=home" style="margin-bottom: 6px; color: #cbd5e1;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
            <polyline points="9 22 9 12 15 12 15 22" />
          </svg><span>Beranda Utama</span></a>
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
          <span style="font-size: 14px; font-weight: 600; color: var(--muted);">Pengaturan Akun &amp; Profil</span>
        </div>

        <div class="topbar-right">
          <a href="index.php?page=profil" class="profile-chip" style="text-decoration: none; color: inherit; border-color: var(--primary);">
            <img src="assets/img/<?= htmlspecialchars($currentAvt) ?>" alt="Foto profil" class="avatar-sm" style="object-fit: cover;">
            <div>
              <strong><?= htmlspecialchars($user['nama']) ?></strong>
              <span><?= $roleLabel ?></span>
            </div>
          </a>
        </div>
      </header>

      <main id="main">
        <div class="welcome-row" data-enter>
          <div>
            <h1>Profil Saya</h1>
            <p>Kelola nama tampilan, kata sandi akun, dan sesuaikan area foto profil Anda.</p>
          </div>
          <a href="index.php?page=<?= $rolePrefix ?>/dashboard" class="btn btn-outline">&larr; Kembali ke Dashboard</a>
        </div>

        <?php if (!empty($flash)): ?>
          <div style="padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; font-weight: 500;
            background: <?= $flash['type'] === 'error' ? 'var(--danger-soft)' : 'var(--emerald-soft)' ?>;
            color: <?= $flash['type'] === 'error' ? 'var(--danger)' : 'var(--emerald)' ?>;
            border: 1px solid <?= $flash['type'] === 'error' ? '#fecaca' : '#a7f3d0' ?>;">
            <?= htmlspecialchars($flash['message']) ?>
          </div>
        <?php endif; ?>

        <div class="profile-layout" data-enter>
          <!-- Kolom Kiri: Kartu Profil & Ubah Foto Profil + Atur Bulat -->
          <section class="panel">
            <div class="profile-summary-head">
              <img src="assets/img/<?= htmlspecialchars($currentAvt) ?>" alt="Foto profil <?= htmlspecialchars($user['nama']) ?>" class="profile-avatar-xl">
              <h2 style="font-size: 19px; color: var(--navy); margin-bottom: 4px;"><?= htmlspecialchars($user['nama']) ?></h2>
              <p style="font-size: 13px; color: var(--muted); margin-bottom: 10px;"><?= htmlspecialchars($user['email']) ?></p>
              <span class="badge <?= $isPengajar ? 'badge-primary' : 'badge-sky' ?>"><?= $roleLabel ?></span>
            </div>

            <div>
              <h3 style="font-size: 15px; color: var(--navy); margin-bottom: 6px;">Ubah Foto Profil</h3>
              <p style="font-size: 13px; color: var(--muted); margin-bottom: 14px;">Pilih gambar (JPG, PNG, atau WEBP), lalu geser dan atur perbesaran agar pas di dalam lingkaran.</p>

              <input type="file" id="avatarFileInput" accept="image/jpeg,image/png,image/webp" style="display: none;">
              <button type="button" id="chooseAvatarBtn" class="btn btn-outline" style="width: 100%; justify-content: center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                  <circle cx="8.5" cy="8.5" r="1.5" />
                  <polyline points="21 15 16 10 5 21" />
                </svg>
                Pilih Foto dari Perangkat
              </button>

              <!-- Editor Posisi Lingkaran Foto -->
              <div id="cropperPanel" class="cropper-panel">
                <div id="cropperStage" class="cropper-stage-wrap" title="Geser foto untuk mengatur posisi lingkaran">
                  <canvas id="cropPreviewCanvas" width="240" height="240"></canvas>
                </div>

                <p class="cropper-hint">Geser foto ke atas/bawah atau kiri/kanan untuk memposisikan wajah di dalam lingkaran.</p>

                <div class="zoom-control-row">
                  <button type="button" id="zoomOutBtn" class="zoom-btn" aria-label="Perkecil">&minus;</button>
                  <input type="range" id="zoomRange" min="1" max="3" step="0.02" value="1" aria-label="Perbesaran foto">
                  <button type="button" id="zoomInBtn" class="zoom-btn" aria-label="Perbesar">+</button>
                </div>

                <form id="avatarForm" action="index.php?page=profil/update_avatar" method="POST">
                  <input type="hidden" name="cropped_image" id="croppedImageInput">
                  <div style="display: flex; gap: 8px;">
                    <button type="button" id="cancelCropBtn" class="btn btn-outline btn-sm" style="flex: 1; justify-content: center;">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" style="flex: 2; justify-content: center;">Simpan Foto Profil</button>
                  </div>
                </form>
              </div>
            </div>
          </section>

          <!-- Kolom Kanan: Edit Nama & Ganti Kata Sandi -->
          <div class="profile-forms-col">
            <!-- Form 1: Informasi Dasar -->
            <section class="panel">
              <div class="panel-head">
                <h2>Informasi Dasar</h2>
              </div>

              <form action="index.php?page=profil/update_nama" method="POST">
                <div class="form-group">
                  <label for="nama">Nama Lengkap</label>
                  <input type="text" id="nama" name="nama" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>" minlength="2" maxlength="100" required>
                </div>

                <div class="form-group">
                  <label for="email_readonly">Alamat Email</label>
                  <input type="email" id="email_readonly" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background: var(--bg); color: var(--muted);">
                </div>

                <div style="display: flex; justify-content: flex-end;">
                  <button type="submit" class="btn btn-primary">Simpan Perubahan Nama</button>
                </div>
              </form>
            </section>

            <!-- Form 2: Ganti Kata Sandi -->
            <section class="panel">
              <div class="panel-head">
                <h2>Ganti Kata Sandi</h2>
              </div>

              <form action="index.php?page=profil/update_password" method="POST" autocomplete="off">
                <div class="form-group">
                  <label for="current_password">Kata Sandi Saat Ini</label>
                  <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Masukkan kata sandi lama Anda" required>
                </div>

                <div class="form-group">
                  <label for="new_password">Kata Sandi Baru</label>
                  <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Minimal 8 karakter" minlength="8" required>
                </div>

                <div class="form-group">
                  <label for="confirm_password">Ulangi Kata Sandi Baru</label>
                  <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Ketik ulang kata sandi baru" minlength="8" required>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                  <button type="submit" class="btn btn-primary">Perbarui Kata Sandi</button>
                </div>
              </form>
            </section>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="assets/js/script.js?v=20261215"></script>
  <script>
    (function () {
      const fileInput      = document.getElementById('avatarFileInput');
      const chooseBtn      = document.getElementById('chooseAvatarBtn');
      const cropperPanel   = document.getElementById('cropperPanel');
      const stage          = document.getElementById('cropperStage');
      const previewCanvas  = document.getElementById('cropPreviewCanvas');
      const ctx            = previewCanvas.getContext('2d');
      const zoomRange      = document.getElementById('zoomRange');
      const zoomInBtn      = document.getElementById('zoomInBtn');
      const zoomOutBtn     = document.getElementById('zoomOutBtn');
      const cancelCropBtn  = document.getElementById('cancelCropBtn');
      const avatarForm     = document.getElementById('avatarForm');
      const croppedInput   = document.getElementById('croppedImageInput');

      const STAGE_SIZE = 240;
      const OUTPUT_SIZE = 400;

      let loadedImg = null;
      let baseScale = 1;
      let zoom      = 1;
      let offsetX   = 0;
      let offsetY   = 0;
      let isDragging = false;
      let startX    = 0;
      let startY    = 0;

      function clampOffsets() {
        if (!loadedImg) return;
        const scale = baseScale * zoom;
        const drawW = loadedImg.width * scale;
        const drawH = loadedImg.height * scale;
        const maxX  = Math.max(0, (drawW - STAGE_SIZE) / 2);
        const maxY  = Math.max(0, (drawH - STAGE_SIZE) / 2);
        offsetX = Math.min(maxX, Math.max(-maxX, offsetX));
        offsetY = Math.min(maxY, Math.max(-maxY, offsetY));
      }

      function renderPreview() {
        if (!loadedImg) return;
        clampOffsets();

        const scale = baseScale * zoom;
        const drawW = loadedImg.width * scale;
        const drawH = loadedImg.height * scale;
        const dx    = (STAGE_SIZE - drawW) / 2 + offsetX;
        const dy    = (STAGE_SIZE - drawH) / 2 + offsetY;

        ctx.clearRect(0, 0, STAGE_SIZE, STAGE_SIZE);
        ctx.drawImage(loadedImg, dx, dy, drawW, drawH);

        // Gelapkan area di luar lingkaran agar batas bulatan terlihat jelas
        ctx.save();
        ctx.fillStyle = 'rgba(15, 23, 42, 0.58)';
        ctx.beginPath();
        ctx.rect(0, 0, STAGE_SIZE, STAGE_SIZE);
        ctx.arc(STAGE_SIZE / 2, STAGE_SIZE / 2, STAGE_SIZE / 2 - 4, 0, Math.PI * 2, true);
        ctx.fill();

        // Garis tepi lingkaran putih
        ctx.strokeStyle = '#ffffff';
        ctx.lineWidth = 2.5;
        ctx.beginPath();
        ctx.arc(STAGE_SIZE / 2, STAGE_SIZE / 2, STAGE_SIZE / 2 - 4, 0, Math.PI * 2);
        ctx.stroke();
        ctx.restore();
      }

      chooseBtn.addEventListener('click', function () {
        fileInput.click();
      });

      fileInput.addEventListener('change', function (e) {
        const file = e.target.files && e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (ev) {
          const img = new Image();
          img.onload = function () {
            loadedImg = img;
            // Sisi terpendek pas memenuhi diameter lingkaran (foto vertikal langsung bisa digeser atas-bawah)
            baseScale = STAGE_SIZE / Math.min(img.width, img.height);
            zoom      = 1;
            offsetX   = 0;
            offsetY   = 0;
            zoomRange.value = '1';
            cropperPanel.classList.add('active');
            renderPreview();
          };
          img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
      });

      // Drag dengan mouse atau sentuhan jari
      stage.addEventListener('pointerdown', function (e) {
        if (!loadedImg) return;
        isDragging = true;
        startX = e.clientX - offsetX;
        startY = e.clientY - offsetY;
        stage.setPointerCapture(e.pointerId);
      });

      stage.addEventListener('pointermove', function (e) {
        if (!isDragging) return;
        offsetX = e.clientX - startX;
        offsetY = e.clientY - startY;
        renderPreview();
      });

      stage.addEventListener('pointerup', function () {
        isDragging = false;
      });

      stage.addEventListener('pointercancel', function () {
        isDragging = false;
      });

      // Zoom lewat slider, tombol +/-, atau scroll mouse
      zoomRange.addEventListener('input', function () {
        zoom = parseFloat(zoomRange.value);
        renderPreview();
      });

      zoomInBtn.addEventListener('click', function () {
        zoom = Math.min(3, +(zoom + 0.15).toFixed(2));
        zoomRange.value = String(zoom);
        renderPreview();
      });

      zoomOutBtn.addEventListener('click', function () {
        zoom = Math.max(1, +(zoom - 0.15).toFixed(2));
        zoomRange.value = String(zoom);
        renderPreview();
      });

      stage.addEventListener('wheel', function (e) {
        if (!loadedImg) return;
        e.preventDefault();
        const delta = e.deltaY < 0 ? 0.1 : -0.1;
        zoom = Math.min(3, Math.max(1, +(zoom + delta).toFixed(2)));
        zoomRange.value = String(zoom);
        renderPreview();
      }, { passive: false });

      cancelCropBtn.addEventListener('click', function () {
        loadedImg = null;
        fileInput.value = '';
        cropperPanel.classList.remove('active');
      });

      // Render hasil potongan bulat ke kanvas 400x400 saat form dikirim
      avatarForm.addEventListener('submit', function (e) {
        if (!loadedImg) {
          e.preventDefault();
          return;
        }

        const outCanvas = document.createElement('canvas');
        outCanvas.width = OUTPUT_SIZE;
        outCanvas.height = OUTPUT_SIZE;
        const outCtx = outCanvas.getContext('2d');

        const ratio = OUTPUT_SIZE / STAGE_SIZE;
        const scale = baseScale * zoom * ratio;
        const drawW = loadedImg.width * scale;
        const drawH = loadedImg.height * scale;
        const dx    = (OUTPUT_SIZE - drawW) / 2 + offsetX * ratio;
        const dy    = (OUTPUT_SIZE - drawH) / 2 + offsetY * ratio;

        outCtx.fillStyle = '#ffffff';
        outCtx.fillRect(0, 0, OUTPUT_SIZE, OUTPUT_SIZE);
        outCtx.drawImage(loadedImg, dx, dy, drawW, drawH);

        croppedInput.value = outCanvas.toDataURL('image/jpeg', 0.92);
      });
    })();
  </script>
</body>

</html>