<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Masuk — EduLearn</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/auth.css">
</head>

<body>
  <a class="skip-link" href="#loginForm">Lewati ke formulir login</a>

  <div class="auth-wrapper">
    <!-- Panel kiri: di desktop di sebelah kiri, di mobile tampil paling atas -->
    <aside class="auth-hero">
      <span class="auth-hero-icon" aria-hidden="true">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
          <path d="M6 12v5c3 3 9 3 12 0v-5" />
        </svg>
      </span>

      <div class="auth-hero-body" data-enter>
        <h2 class="auth-hero-title">Selamat Datang di EduLearn! <span aria-hidden="true">👋</span></h2>
        <p class="auth-hero-desc">Bagikan materi dalam berbagai format, berikan tugas dengan tenggat jelas, dan pantau perkembangan belajar kelas dari mana saja.</p>
        <a href="#formMasuk" class="auth-scroll-cta">
          Masuk ke akun
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 5v14M5 12l7 7 7-7" />
          </svg>
        </a>
      </div>

      <p class="auth-hero-foot">&copy; 2026 EduLearn — Platform E-Learning</p>
    </aside>

    <main class="auth-form-panel" id="formMasuk">
      <div class="auth-box" data-enter>
        <a href="index.php?page=home" class="brand-logo" style="margin-bottom: 20px;">
          <span class="brand-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
              <path d="M6 12v5c3 3 9 3 12 0v-5" />
            </svg></span>
          Edu<span>Learn</span>
        </a>
        <h1>Masuk ke Akun</h1>
        <p class="subtitle">Masukkan email dan kata sandi akun pengajar atau siswa Anda.</p>

        <!-- Action diarahkan ke auth/proses_login.php saat tahap backend -->
        <form id="loginForm" action="index.php?page=auth/proses_login" method="POST">
          <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="nama@edulearn.example" required>
          </div>

          <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
          </div>

          <!-- Pilihan role khusus preview frontend, akan diganti cek database pada tahap backend -->
          <div class="form-group">
            <label for="role">Mode Preview Portal (Frontend)</label>
            <select id="role" name="role_preview" class="form-control">
              <option value="pengajar">Masuk ke Dashboard Pengajar

              </option>
              <option value="siswa">Masuk ke Dashboard Siswa

              </option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary btn-full">Masuk Sekarang</button>
        </form>

        <p class="auth-switch">Belum punya akun? <a href="index.php?page=register">Daftar akun mu</a></p>

        <p style="text-align: center; margin-top: 14px; font-size: 13px; color: var(--muted);">
          <a href="index.php?page=home" class="panel-link">&larr; Kembali ke Halaman Utama</a>
        </p>
      </div>
    </main>
  </div>

  <script src="assets/js/script.js"></script>
</body>

</html>
