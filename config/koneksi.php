<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "sakukampus"; //Nama Database

// PHP 8.1+ otomatis menghentikan program (exception) saat query gagal.
// Dimatikan agar hasil query bisa dicek sendiri seperti pada contoh praktikum.
mysqli_report(MYSQLI_REPORT_OFF);

// melakukan koneksi ke db
$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    echo "Gagal konek: " . die(mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
?>
