<?php
include '../config/cek_login.php';
/** @var mysqli $koneksi */
/** @var int $id_user */

$id_transaksi = (int)($_POST['id_transaksi'] ?? 0);
$tanggal = $_POST['tanggal'] ?? '';
$jenis = $_POST['jenis'] ?? '';
$id_kategori = (int)($_POST['id_kategori'] ?? 0);
$nominal = $_POST['nominal'] ?? '';
$keterangan = aman($_POST['keterangan'] ?? '');

// ---------- validasi sesuai instrumen pengujian FR-05 & FR-06 ----------
if (!tanggal_valid($tanggal)) pesan('Tanggal wajib diisi.', '../pages/transaksi.php');
if ($jenis != 'Pemasukan' && $jenis != 'Pengeluaran') pesan('Pilih jenis transaksi.', '../pages/transaksi.php');
if (!$id_kategori) pesan('Kategori wajib dipilih.', '../pages/transaksi.php');
if ($galat = cek_nominal($nominal)) pesan($galat, '../pages/transaksi.php');
// keterangan bersifat opsional
if (mb_strlen(trim($_POST['keterangan'] ?? '')) > 200) pesan('Keterangan maksimal 200 karakter.', '../pages/transaksi.php');

// kategori harus milik user ini dan jenisnya sesuai jenis transaksi
$query = mysqli_query($koneksi, "SELECT jenis FROM kategori WHERE id_kategori='$id_kategori' AND id_user='$id_user'");
$kat = mysqli_fetch_assoc($query);
if (!$kat) pesan('Kategori tidak ditemukan.', '../pages/transaksi.php');
if ($kat['jenis'] != $jenis) pesan("Kategori yang dipilih adalah kategori {$kat['jenis']}. Pilih kategori $jenis.", '../pages/transaksi.php');

// transaksi yang diubah harus ada dan milik user ini
$cek = mysqli_query($koneksi, "SELECT id_transaksi FROM transaksi WHERE id_transaksi='$id_transaksi' AND id_user='$id_user'");
if (mysqli_num_rows($cek) == 0) pesan('Transaksi tidak ditemukan.', '../pages/transaksi.php');

$nominal = (float)$nominal;
$result = mysqli_query($koneksi, "UPDATE transaksi SET id_kategori='$id_kategori', tanggal='$tanggal',
    nominal='$nominal', keterangan='$keterangan'
    WHERE id_transaksi='$id_transaksi' AND id_user='$id_user'");

if ($result) {
    pesan('Data Berhasil Diubah', '../pages/transaksi.php');
} else {
    pesan('Gagal Mengubah Data', '../pages/transaksi.php');
}
?>
