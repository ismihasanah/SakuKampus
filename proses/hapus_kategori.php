<?php
include '../config/cek_login.php';
/** @var mysqli $koneksi */
/** @var int $id_user */

$id_kategori = (int)($_GET['id'] ?? 0);

// kategori yang masih dipakai transaksi tidak boleh dihapus
$query = mysqli_query($koneksi, "SELECT COUNT(*) AS dipakai FROM transaksi WHERE id_kategori='$id_kategori' AND id_user='$id_user'");
$cek = mysqli_fetch_assoc($query);
if ($cek['dipakai'] > 0) {
    pesan('Kategori tidak bisa dihapus karena masih dipakai oleh ' . $cek['dipakai'] . ' transaksi.', '../pages/kategori.php');
}

$result = mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id_kategori' AND id_user='$id_user'");

if ($result && mysqli_affected_rows($koneksi) > 0) {
    pesan('Data Berhasil Dihapus', '../pages/kategori.php');
} else {
    pesan('Gagal Menghapus Data', '../pages/kategori.php');
}
?>
