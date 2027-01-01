<?php
include '../config/fungsi.php';
/** @var mysqli $koneksi */

$nama = aman($_POST['nama'] ?? '');
$username = strtolower(aman($_POST['username'] ?? ''));
$email = aman($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';
$setuju = $_POST['setuju'] ?? '';

// validasi: kumpulkan pesan kesalahan untuk setiap kolom
$galat = [];
if ($nama == '') $galat['nama'] = 'Nama wajib diisi.';
elseif (mb_strlen($nama) < 3) $galat['nama'] = 'Nama minimal 3 huruf.';

if ($username == '') $galat['username'] = 'Username wajib diisi.';
elseif (!preg_match('/^[a-z0-9._]{3,50}$/', $username)) $galat['username'] = 'Username 3-50 karakter: huruf kecil, angka, titik, atau garis bawah.';

if ($email == '') $galat['email'] = 'Email wajib diisi.';
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $galat['email'] = 'Format email tidak valid.';

if ($password == '') $galat['password'] = 'Kata sandi wajib diisi.';
elseif (strlen($password) < 8) $galat['password'] = 'Kata sandi minimal 8 karakter.';

if ($konfirmasi == '') $galat['konfirmasi'] = 'Konfirmasi kata sandi wajib diisi.';
elseif ($konfirmasi !== $password) $galat['konfirmasi'] = 'Konfirmasi kata sandi tidak cocok.';

if ($setuju != '1') $galat['setuju'] = 'Centang persetujuan syarat & ketentuan terlebih dahulu.';

// cek data yang sudah terdaftar
$cek = mysqli_query($koneksi, "SELECT username, email FROM users WHERE username='$username' OR email='$email'");
while ($ada = mysqli_fetch_assoc($cek)) {
    if (strcasecmp($ada['username'], $username) == 0) $galat['username'] ??= 'Username sudah dipakai.';
    if (strcasecmp($ada['email'], $email) == 0) $galat['email'] ??= 'Email sudah terdaftar.';
}

if ($galat) {
    $lama = ['nama' => $_POST['nama'] ?? '', 'username' => $_POST['username'] ?? '', 'email' => $_POST['email'] ?? '', 'setuju' => $setuju];
    gagal_form($galat, $lama, '../auth/daftar.php');
}

// password disimpan dalam bentuk hash, bukan teks asli
$hash = password_hash($password, PASSWORD_DEFAULT);
$input = mysqli_query($koneksi, "INSERT INTO users (nama, username, password, email) VALUES ('$nama', '$username', '$hash', '$email')");

if ($input) {
    $id_user = mysqli_insert_id($koneksi);
    session_regenerate_id(true);
    $_SESSION['id_user'] = $id_user;
    $_SESSION['nama'] = $_POST['nama'];
    pesan('Pendaftaran berhasil. Selamat datang di SakuKampus!', '../index.php');
} else {
    pesan('Gagal mendaftar: ' . mysqli_error($koneksi), '../auth/daftar.php');
}
?>