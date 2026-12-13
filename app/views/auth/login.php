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
</head>

<body>
  <a class="skip-link" href="#loginForm">Lewati ke formulir login</a>

  <div class="auth-wrapper">
    <aside class="auth-showcase">
      <a href="index.php?page=home" class="brand-logo" style="color: #fff;">
        <span class="brand-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
            <path d="M6 12v5c3 3 9 3 12 0v-5" />
          </svg></span>
        Edu<span>Learn</span>
      </a>

      <div data-enter>
        <h2 style="font-size: 32px; line-height: 1.2; margin-bottom: 14px;">Satu Portal untuk Pengajar dan Siswa.</h2>
        <p style="color: #94a3b8; font-size: 15px; max-width: 440px;">Bagikan materi dalam berbagai format, berikan tugas dengan tenggat jelas, dan pantau perkembangan belajar kelas dari mana saja.</p>
        <div class="auth-showcase-visual">
          <img src="assets/img/about-1.png" alt="Pratinjau progres kelas EduLearn">
        </div>
      </div>

      <p style="font-size: 13px; color: #94a3b8;">&copy; 2026 EduLearn — Platform E-Learning</p>
    </aside>

    <main class="auth-form-panel">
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

        <?php if (!empty($flash)): ?>
          <div style="padding: 12px 14px; border-radius: 8px; margin-bottom: 18px; font-size: 13.5px; font-weight: 500;
            background: <?= $flash['type'] === 'error' ? 'var(--danger-soft)' : 'var(--emerald-soft)' ?>;
            color: <?= $flash['type'] === 'error' ? 'var(--danger)' : 'var(--emerald)' ?>;
            border: 1px solid <?= $flash['type'] === 'error' ? '#fecaca' : '#a7f3d0' ?>;">
            <?= htmlspecialchars($flash['message']) ?>
          </div>
        <?php endif; ?>

        <form action="index.php?page=auth/proses_login" method="POST">
          <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="nama@edulearn.example" required>
          </div>

          <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
          </div>

          <button type="submit" class="btn btn-primary btn-full">Masuk Sekarang</button>
        </form>

        <div style="margin-top: 18px; padding: 12px; background: var(--bg); border: 1px solid var(--border); border-radius: 8px; font-size: 12.5px; color: var(--muted);">
          <strong style="color: var(--navy); display: block; margin-bottom: 4px;">Akun Uji Coba (Sandi: <code>password</code>):</strong>
          Pengajar: <code>budi@edulearn.example</code><br>
          Siswa: <code>farel@edulearn.example</code>
        </div>

        <p style="text-align: center; margin-top: 20px; font-size: 13px; color: var(--muted);">
          <a href="index.php?page=home" class="panel-link">&larr; Kembali ke Halaman Utama</a>
        </p>
      </div>
    </main>
  </div>

  <script src="assets/js/script.js?v2"></script>
</body>

</html>