<!DOCTYPE html>
<html lang="id" data-type="software">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="page-type" content="software">
  <meta name="site-kind" content="software">
  <title>Daftar — EduLearn</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/auth.css">
</head>

<body>
  <a class="skip-link" href="#registerForm">Lewati ke formulir pendaftaran</a>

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
        <h2 class="auth-hero-title">Yuk, Bergabung di EduLearn! <span aria-hidden="true">🎓</span></h2>
        <p class="auth-hero-desc">Buat akun sebagai pengajar atau siswa, lalu mulai kelola kelas, materi, dan tugas dalam satu portal.</p>
        <a href="#formDaftar" class="auth-scroll-cta">
          Daftar sekarang
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 5v14M5 12l7 7 7-7" />
          </svg>
        </a>
      </div>

      <p class="auth-hero-foot">&copy; 2026 EduLearn — Platform E-Learning</p>
    </aside>

    <main class="auth-form-panel" id="formDaftar">
      <div class="auth-box" data-enter>
        <a href="index.php?page=home" class="brand-logo" style="margin-bottom: 20px;">
          <span class="brand-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
              <path d="M6 12v5c3 3 9 3 12 0v-5" />
            </svg></span>
          Edu<span>Learn</span>
        </a>
        <h1>Daftar Akun</h1>
        <p class="subtitle">Isi data berikut untuk membuat akun pengajar atau siswa.</p>

        <!-- Action diarahkan ke auth/proses_register saat tahap backend -->
        <form id="registerForm" action="index.php?page=auth/proses_register" method="POST" data-demo-submit="Akun berhasil dibuat (Mode Frontend). Mengalihkan ke halaman masuk...">
          <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap" autocomplete="name" required>
          </div>

          <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="nama@edulearn.example" autocomplete="email" required>
          </div>

          <div class="form-group">
            <label for="peran">Daftar Sebagai</label>
            <select id="peran" name="peran" class="form-control">
              <option value="siswa">Siswa</option>
              <option value="pengajar">Pengajar</option>
            </select>
          </div>

          <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter" minlength="8" autocomplete="new-password" required>
          </div>

          <div class="form-group">
            <label for="konfirmasi">Ulangi Kata Sandi</label>
            <input type="password" id="konfirmasi" name="konfirmasi" class="form-control" placeholder="Ketik ulang kata sandi" autocomplete="new-password" required>
          </div>

          <button type="submit" class="btn btn-primary btn-full">Buat Akun</button>
        </form>

        <p class="auth-switch">Sudah punya akun? <a href="index.php?page=login">Masuk</a></p>

        <p style="text-align: center; margin-top: 14px; font-size: 13px; color: var(--muted);">
          <a href="index.php?page=home" class="panel-link">&larr; Kembali ke Halaman Utama</a>
        </p>
      </div>
    </main>
  </div>

  <script src="assets/js/script.js"></script>
  <script>
    // Frontend saja: cek kedua kata sandi sama, lalu pindah ke halaman masuk setelah pesan tampil.
    // TODO (Tahap Backend): hapus script ini dan lakukan validasi di AuthController::prosesRegister().
    (function () {
      var form = document.getElementById("registerForm");
      var pass = document.getElementById("password");
      var konfirmasi = document.getElementById("konfirmasi");

      function cekKataSandi() {
        konfirmasi.setCustomValidity(
          konfirmasi.value && konfirmasi.value !== pass.value ? "Kata sandi tidak sama." : ""
        );
      }
      pass.addEventListener("input", cekKataSandi);
      konfirmasi.addEventListener("input", cekKataSandi);

      form.addEventListener("submit", function () {
        setTimeout(function () {
          window.location.href = "index.php?page=login";
        }, 1500);
      });
    })();
  </script>
</body>

</html>
