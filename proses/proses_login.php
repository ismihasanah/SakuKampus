<?php
include '../config/fungsi.php';
/** @var mysqli $koneksi */

$username = aman($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username == '' || $password == '') {
    pesan('Username dan password wajib diisi.', '../auth/login.php');
}

// boleh masuk dengan username atau email
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' OR email='$username' LIMIT 1");
$data = mysqli_fetch_assoc($query);

if ($data && password_verify($password, $data['password'])) {
    session_regenerate_id(true);
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['nama'] = $data['nama'];
    // "Ingat saya": sesi login disimpan 30 hari (tanpa dicentang, sesi berakhir saat browser ditutup)
    if (isset($_POST['ingat'])) {
        setcookie(session_name(), session_id(), time() + 60 * 60 * 24 * 30, '/');
    }
    pesan('Login berhasil. Selamat datang kembali, ' . $data['nama'] . '!', '../index.php', 'success');
} else {
    pesan('Username atau password salah.', '../auth/login.php');
}
?>
