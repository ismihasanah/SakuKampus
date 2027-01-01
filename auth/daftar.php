<?php
/* auth/daftar.php — form registrasi (diproses oleh proses/proses_daftar.php) */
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
  <title>Daftar · SakuKampus</title>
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
    <h1>Daftar</h1>
    <p class="sub">Daftar akun untuk mulai mencatat keuangan harianmu.</p>

    <form action="../proses/proses_daftar.php" method="POST" novalidate>
      <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control<?= isset($galat['nama']) ? ' is-invalid' : '' ?>" id="nama" name="nama" maxlength="100" placeholder="Nama lengkap" value="<?= h($lama['nama'] ?? '') ?>" required>
        <?= teks_galat($galat, 'nama') ?>
      </div>
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control<?= isset($galat['username']) ? ' is-invalid' : '' ?>" id="username" name="username" maxlength="50" placeholder="contoh: budi.santoso" value="<?= h($lama['username'] ?? '') ?>" required>
        <?= teks_galat($galat, 'username') ?>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control<?= isset($galat['email']) ? ' is-invalid' : '' ?>" id="email" name="email" maxlength="120" placeholder="nama@kampus.ac.id" value="<?= h($lama['email'] ?? '') ?>" required>
        <?= teks_galat($galat, 'email') ?>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Kata sandi</label>
        <input type="password" class="form-control<?= isset($galat['password']) ? ' is-invalid' : '' ?>" id="password" name="password" minlength="8" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
        <?= teks_galat($galat, 'password') ?>
      </div>
      <div class="mb-3">
        <label for="konfirmasi" class="form-label">Konfirmasi kata sandi</label>
        <input type="password" class="form-control<?= isset($galat['konfirmasi']) ? ' is-invalid' : '' ?>" id="konfirmasi" name="konfirmasi" minlength="8" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
        <?= teks_galat($galat, 'konfirmasi') ?>
      </div>
      <div class="form-check mb-4">
        <input class="form-check-input<?= isset($galat['setuju']) ? ' is-invalid' : '' ?>" type="checkbox" id="setuju" name="setuju" value="1"<?= !empty($lama['setuju']) ? ' checked' : '' ?> required>
        <label class="form-check-label" for="setuju">Saya setuju dengan syarat &amp; ketentuan</label>
        <?= teks_galat($galat, 'setuju') ?>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2">Daftar</button>
    </form>
    <p class="text-center mt-4 mb-0">Sudah punya akun? <a href="login.php" class="link-primary">Masuk</a></p>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?= tampil_swal() ?>
</body>
</html>