<?php
session_start();
session_unset();
session_destroy();
session_start();
$_SESSION['swal'] = [
    'icon'  => 'success',
    'title' => 'Berhasil Keluar',
    'text'  => 'Anda telah keluar dari akun.'
];
header("Location: ../auth/login.php");
exit;
?>
