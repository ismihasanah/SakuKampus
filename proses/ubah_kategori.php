<?php
include '../config/cek_login.php';
/** @var mysqli $koneksi */
/** @var int $id_user */

$id_kategori = (int)($_POST['id_kategori'] ?? 0);
$nama_kategori = aman($_POST['nama_kategori'] ?? '');
$jenis = $_POST['jenis'] ?? '';

// validasi
if ($nama_kategori == '') pesan('Nama kategori wajib diisi.', '../pages/kategori.php');
if (mb_strlen(trim($_POST['nama_kategori'])) > 50) pesan('Nama kategori maksimal 50 karakter.', '../pages/kategori.php');
if ($jenis != 'Pemasukan' && $jenis != 'Pengeluaran') pesan('Pilih jenis kategori.', '../pages/kategori.php');

// data lama + jumlah transaksi yang memakai kategori ini
$query = mysqli_query($koneksi, "SELECT k.jenis, COUNT(t.id_transaksi) AS dipakai FROM kategori k
    LEFT JOIN transaksi t ON t.id_kategori = k.id_kategori
    WHERE k.id_kategori='$id_kategori' AND k.id_user='$id_user' GROUP BY k.id_kategori");
$lama = mysqli_fetch_assoc($query);
if (!$lama) pesan('Kategori tidak ditemukan.', '../pages/kategori.php');

// jenis tidak boleh diubah bila sudah ada transaksinya
if ($lama['jenis'] != $jenis && $lama['dipakai'] > 0) {
    pesan('Jenis tidak bisa diubah karena kategori sudah dipakai oleh ' . $lama['dipakai'] . ' transaksi.', '../pages/kategori.php');
}

// nama kategori tidak boleh kembar untuk jenis yang sama
$cek = mysqli_query($koneksi, "SELECT id_kategori FROM kategori WHERE id_user='$id_user' AND jenis='$jenis'
    AND nama_kategori='$nama_kategori' AND id_kategori<>'$id_kategori'");
if (mysqli_num_rows($cek) > 0) pesan("Kategori $jenis tersebut sudah ada.", '../pages/kategori.php');

$result = mysqli_query($koneksi, "UPDATE kategori SET nama_kategori='$nama_kategori', jenis='$jenis'
    WHERE id_kategori='$id_kategori' AND id_user='$id_user'");

if ($result) {
    pesan('Data Berhasil Diubah', '../pages/kategori.php');
} else {
    pesan('Gagal Mengubah Data', '../pages/kategori.php');
}
?>
