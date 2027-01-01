<?php
/* auth/login.php — form login (diproses oleh proses/proses_login.php) */
include '../config/fungsi.php';
if (isset($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit;
}
['galat' => $galat, 'lama' => $lama] = ambil_form();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login · SakuKampus</title>
  <link rel="icon" type="image/svg+xml" href="../assets/img/icon/icon.svg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-card">
    <a class="brand" href="login.php">
      <img src="../assets/img/icon/icon.svg" alt="Logo SakuKampus" class="brand-logo">
    <span class="brand-text">Saku<span class="brand-accent">Kampus</span><small>Keuangan Mahasiswa</small></span>
    </a>
    <h1>Masuk</h1>
    <p class="sub">Masuk untuk melihat dashboard keuanganmu.</p>

    <form action="../proses/proses_login.php" method="POST" novalidate>
      <div class="mb-3">
        <label for="username" class="form-label">Username / Email</label>
        <div class="input-group has-validation">
          <span class="input-group-text"><i class="fas fa-user"></i></span>
          <input type="text" class="form-control<?= isset($galat['username']) ? ' is-invalid' : '' ?>" id="username" name="username"
            placeholder="Username atau email" value="<?= h($lama['username'] ?? '') ?>" required>
          <?= teks_galat($galat, 'username') ?>
        </div>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Kata sandi</label>
        <div class="input-group has-validation">
          <span class="input-group-text"><i class="fas fa-lock"></i></span>
          <input type="password" class="form-control<?= isset($galat['password']) ? ' is-invalid' : '' ?>" id="password" name="password" placeholder="Masukkan kata sandi" required>
          <?= teks_galat($galat, 'password') ?>
        </div>
      </div>
      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="ingat" name="ingat" value="1">
        <label class="form-check-label" for="ingat">Ingat saya</label>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
    </form>
    <p class="text-center mt-4 mb-0">Belum punya akun? <a href="daftar.php" class="link-primary">Daftar Sekarang</a></p>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <?= tampil_swal() ?>
</div>
</body>
</html>