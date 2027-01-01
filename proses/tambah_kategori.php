<?php
include '../config/cek_login.php';
/** @var mysqli $koneksi */
/** @var int $id_user */

$nama_kategori = aman($_POST['nama_kategori'] ?? '');
$jenis = $_POST['jenis'] ?? '';

// validasi
if ($nama_kategori == '') pesan('Nama kategori wajib diisi.', '../pages/kategori.php');
if (mb_strlen(trim($_POST['nama_kategori'])) > 50) pesan('Nama kategori maksimal 50 karakter.', '../pages/kategori.php');
if ($jenis != 'Pemasukan' && $jenis != 'Pengeluaran') pesan('Pilih jenis kategori.', '../pages/kategori.php');

// nama kategori tidak boleh kembar untuk jenis yang sama
$cek = mysqli_query($koneksi, "SELECT id_kategori FROM kategori WHERE id_user='$id_user' AND jenis='$jenis' AND nama_kategori='$nama_kategori'");
if (mysqli_num_rows($cek) > 0) pesan("Kategori $jenis tersebut sudah ada.", '../pages/kategori.php');

$input = mysqli_query($koneksi, "INSERT INTO kategori (id_user, nama_kategori, jenis) VALUES ('$id_user', '$nama_kategori', '$jenis')");

if ($input) {
    pesan('Data Berhasil Disimpan', '../pages/kategori.php');
} else {
    pesan('Gagal Menyimpan Data', '../pages/kategori.php');
}
?>
