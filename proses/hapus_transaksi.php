<?php
include '../config/cek_login.php';
/** @var mysqli $koneksi */
/** @var int $id_user */

$id_transaksi = (int)($_GET['id'] ?? 0);
$result = mysqli_query($koneksi, "DELETE FROM transaksi WHERE id_transaksi='$id_transaksi' AND id_user='$id_user'");

if ($result && mysqli_affected_rows($koneksi) > 0) {
    pesan('Data Berhasil Dihapus', '../pages/transaksi.php');
} else {
    pesan('Gagal Menghapus Data', '../pages/transaksi.php');
}
?>
