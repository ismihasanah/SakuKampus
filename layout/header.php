<?php
/* layout/header.php — kerangka halaman: sidebar menu + area konten (Bootstrap)
 * Sebelum include, halaman mengisi: $judul (judul halaman) dan $menu (menu aktif).
 */
$menu = $menu ?? '';
$base = $base ?? '';
$nama_user = $_SESSION['nama'] ?? 'Mahasiswa';
// inisial nama untuk avatar: "Ismi Hasanah" → "IH"
$inisial = '';
foreach (array_slice(explode(' ', trim($nama_user)), 0, 2) as $kata) $inisial .= strtoupper(substr($kata, 0, 1));

// menu sesuai halaman minimum pada RPP PRO-01
$daftar_menu = [
    'dashboard' => [$base . 'index.php', 'fa-border-all', 'Dashboard'],
    'kategori'  => [$base . 'pages/kategori.php', 'fa-tags', 'Kategori'],
    'transaksi' => [$base . 'pages/transaksi.php', 'fa-arrow-right-arrow-left', 'Transaksi'],
    'laporan'   => [$base . 'pages/laporan.php', 'fa-chart-column', 'Laporan'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($judul ?? 'SakuKampus') ?> · SakuKampus</title>
  <link rel="icon" type="image/svg+xml" href="<?= $base ?>assets/img/icon/icon.svg">
  <!-- Bootstrap CSS, Font Awesome, font Plus Jakarta Sans -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>assets/style.css">
</head>
<body>
<div class="app">

  <!-- Sidebar (di layar kecil menjadi offcanvas Bootstrap) -->
  <aside class="sidebar offcanvas-lg offcanvas-start" id="sidebar" tabindex="-1" aria-label="Menu">
    <div class="sidebar-inner">
      <div class="d-flex justify-content-between align-items-center">
        <a class="brand" href="<?= $base ?>index.php">
        <img src="<?= $base ?>assets/img/icon/icon.svg" alt="Logo SakuKampus" class="brand-logo">
          <span class="brand-text">Saku<span class="brand-accent">Kampus</span><small>Keuangan Mahasiswa</small></span>
        </a>
        <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
      </div>

      <nav class="menu" aria-label="Navigasi utama">
        <div class="menu-label">Menu</div>
        <?php foreach ($daftar_menu as $key => $m) { ?>
          <a href="<?= $m[0] ?>" class="<?= $key == $menu ? 'active' : '' ?>"><i class="fas <?= $m[1] ?>"></i><span><?= $m[2] ?></span></a>
        <?php } ?>
      </nav>

      <div class="user-card">
        <span class="avatar"><?= h($inisial) ?></span>
        <div class="text-truncate">
          <div class="name text-truncate"><?= h($nama_user) ?></div>
          <a href="<?= $base ?>proses/logout.php" class="btn-konfirmasi" data-pesan="Keluar dari akun?" data-ikon="question" data-ya="Ya, Keluar">Keluar</a>
        </div>
      </div>
    </div>
  </aside>

  <div class="content">
    <!-- Bar atas khusus layar kecil -->
    <header class="topbar d-lg-none">
      <a class="brand" href="<?= $base ?>index.php">
        <img src="<?= $base ?>assets/img/icon/icon.svg" alt="Logo SakuKampus" class="brand-logo">
        <span class="brand-text">Saku<span class="brand-accent">Kampus</span></span>
      </a>
      <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Buka menu">
        <i class="fas fa-bars"></i>
      </button>
    </header>

    <main class="main">