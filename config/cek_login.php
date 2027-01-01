<?php
/* cek_login.php — dipanggil di awal setiap halaman yang wajib login */
include __DIR__ . '/fungsi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: " . (is_file('auth/login.php') ? 'auth/login.php' : '../auth/login.php'));
    exit;
}
$id_user = (int)$_SESSION['id_user'];
?>
