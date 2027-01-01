<?php
include '../config/fungsi.php';
/** @var mysqli $koneksi */

$nama = aman($_POST['nama'] ?? '');
$username = strtolower(aman($_POST['username'] ?? ''));
$email = aman($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$setuju = $_POST['setuju'] ?? '';

// validasi: field wajib tidak boleh kosong
if (strlen($nama) < 3) pesan('Nama wajib diisi, minimal 3 huruf.', '../auth/daftar.php');
if (!preg_match('/^[a-z0-9._]{3,50}$/', $username)) pesan('Username 3-50 karakter: huruf kecil, angka, titik, atau garis bawah.', '../auth/daftar.php');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) pesan('Masukkan email yang valid.', '../auth/daftar.php');
if (strlen($password) < 8) pesan('Kata sandi minimal 8 karakter.', '../auth/daftar.php');
if ($setuju != '1') pesan('Centang persetujuan syarat & ketentuan terlebih dahulu.', '../auth/daftar.php');

// cek data yang sudah terdaftar
$cek = mysqli_query($koneksi, "SELECT username, email FROM users WHERE username='$username' OR email='$email'");
if ($ada = mysqli_fetch_assoc($cek)) {
    if ($ada['username'] == $username) pesan('Username sudah dipakai.', '../auth/daftar.php');
    pesan('Email sudah terdaftar.', '../auth/daftar.php');
}

// password disimpan dalam bentuk hash, bukan teks asli
$hash = password_hash($password, PASSWORD_DEFAULT);
$input = mysqli_query($koneksi, "INSERT INTO users (nama, username, password, email) VALUES ('$nama', '$username', '$hash', '$email')");

if ($input) {
    $id_user = mysqli_insert_id($koneksi);
    // kategori awal untuk akun baru (bisa diubah/dihapus di menu Kategori)
    mysqli_query($koneksi, "INSERT INTO kategori (id_user, nama_kategori, jenis) VALUES
        ($id_user, 'Uang saku', 'Pemasukan'), ($id_user, 'Beasiswa', 'Pemasukan'),
        ($id_user, 'Kerja paruh waktu', 'Pemasukan'), ($id_user, 'Makan dan minum', 'Pengeluaran'),
        ($id_user, 'Kos dan tagihan', 'Pengeluaran'), ($id_user, 'Transport', 'Pengeluaran'),
        ($id_user, 'Pendidikan', 'Pengeluaran')");

    session_regenerate_id(true);
    $_SESSION['id_user'] = $id_user;
    $_SESSION['nama'] = $_POST['nama'];
    pesan('Pendaftaran berhasil. Selamat datang di SakuKampus!', '../index.php');
} else {
    pesan('Gagal mendaftar: ' . mysqli_error($koneksi), '../auth/daftar.php');
}
?>