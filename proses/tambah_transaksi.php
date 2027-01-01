<?php
include '../config/cek_login.php';
/** @var mysqli $koneksi */
/** @var int $id_user */

$tanggal = $_POST['tanggal'] ?? '';
$jenis = $_POST['jenis'] ?? '';
$id_kategori = (int)($_POST['id_kategori'] ?? 0);
$nominal = $_POST['nominal'] ?? '';
$keterangan = aman($_POST['keterangan'] ?? '');

// ---------- validasi sesuai aturan RPP ----------
if (!tanggal_valid($tanggal)) pesan('Tanggal wajib diisi.', '../pages/transaksi.php');
if ($jenis != 'Pemasukan' && $jenis != 'Pengeluaran') pesan('Pilih jenis transaksi.', '../pages/transaksi.php');
if (!$id_kategori) pesan('Kategori wajib dipilih.', '../pages/transaksi.php');
if (!is_numeric($nominal)) pesan('Nominal harus berupa angka.', '../pages/transaksi.php');
if ($nominal <= 0) pesan('Nominal harus lebih besar dari 0.', '../pages/transaksi.php');
if ($nominal >= 10000000000) pesan('Nominal terlalu besar.', '../pages/transaksi.php');
if ($keterangan == '') pesan('Keterangan wajib diisi.', '../pages/transaksi.php');
if (strlen($keterangan) > 200) pesan('Keterangan maksimal 200 karakter.', '../pages/transaksi.php');

// kategori harus milik user ini dan jenisnya sesuai jenis transaksi
$query = mysqli_query($koneksi, "SELECT jenis FROM kategori WHERE id_kategori='$id_kategori' AND id_user='$id_user'");
$kat = mysqli_fetch_assoc($query);
if (!$kat) pesan('Kategori tidak ditemukan.', '../pages/transaksi.php');
if ($kat['jenis'] != $jenis) pesan("Kategori yang dipilih adalah kategori {$kat['jenis']}. Pilih kategori $jenis.", '../pages/transaksi.php');

$nominal = (float)$nominal;
$input = mysqli_query($koneksi, "INSERT INTO transaksi (id_user, id_kategori, tanggal, nominal, keterangan)
    VALUES ('$id_user', '$id_kategori', '$tanggal', '$nominal', '$keterangan')");

if ($input) {
    pesan('Data Berhasil Disimpan', '../pages/transaksi.php');
} else {
    pesan('Gagal Menyimpan Data', '../pages/transaksi.php');
}
?>
