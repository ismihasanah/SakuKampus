<?php
/* install.php — inisialisasi database SakuKampus
 * Jalankan sekali melalui browser: http://localhost/sakukampus/database/install.php
 * 1) Menjalankan db.sql  → membuat database, tabel users/kategori/transaksi, akun demo & kategori
 * 2) Mengisi transaksi contoh 3 bulan (kebutuhan pokok mahasiswa) ke tabel transaksi
 * PERHATIAN: semua tabel dibuat ulang, data lama di database `sakukampus` akan hilang.
 */

// Kredensial MySQL (samakan dengan koneksi.php).
// Tidak memakai koneksi.php karena database sakukampus mungkin belum ada.
$host = "localhost";
$user = "root";
$pass = "";
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("Gagal konek ke MySQL: " . mysqli_connect_error() .
        "<br><br>Periksa kredensial di <b>install.php</b> dan pastikan layanan MySQL sedang berjalan.");
}
mysqli_set_charset($conn, "utf8mb4");

// -------------------------------------------------------
// 1. Jalankan db.sql (struktur tabel + akun demo)
// -------------------------------------------------------
$sqlFile = file_get_contents(__DIR__ . '/db.sql');
if ($sqlFile === false) die("File db.sql tidak ditemukan di folder yang sama dengan install.php.");
if (!mysqli_multi_query($conn, $sqlFile)) {
    die("Gagal menjalankan db.sql: " . mysqli_error($conn));
}
do {
    if ($res = mysqli_store_result($conn)) mysqli_free_result($res);
} while (mysqli_more_results($conn) && mysqli_next_result($conn));
if (mysqli_errno($conn)) {
    die("Gagal menjalankan db.sql: " . mysqli_error($conn));
}
mysqli_select_db($conn, 'sakukampus');

// -------------------------------------------------------
// 2. Data contoh: kebutuhan pokok mahasiswa selama 3 bulan terakhir
//    [mundur_bulan, tanggal, jenis, kategori, keterangan, nominal]
//    mundur_bulan 0 = bulan ini, 1 = bulan lalu, 2 = dua bulan lalu
// -------------------------------------------------------
$contoh = [
    // dua bulan lalu
    [2, 1,  'Pemasukan',   'Uang saku',         'Uang saku bulanan',     1500000],
    [2, 3,  'Pengeluaran', 'Kos dan tagihan',   'Bayar kos',             600000],
    [2, 5,  'Pengeluaran', 'Makan dan minum',   'Belanja kebutuhan dapur', 150000],
    [2, 8,  'Pengeluaran', 'Transport',         'Isi bensin',            30000],
    [2, 12, 'Pengeluaran', 'Pendidikan',        'Fotokopi modul kuliah', 25000],
    [2, 15, 'Pengeluaran', 'Kos dan tagihan',   'Paket kuota internet',  60000],
    [2, 18, 'Pengeluaran', 'Makan dan minum',   'Makan di kantin (seminggu)', 105000],
    [2, 25, 'Pemasukan',   'Kerja paruh waktu', 'Honor asisten lab',     300000],
    [2, 27, 'Pengeluaran', 'Makan dan minum',   'Makan di kantin (seminggu)', 98000],
    // bulan lalu
    [1, 1,  'Pemasukan',   'Uang saku',         'Uang saku bulanan',     1500000],
    [1, 3,  'Pengeluaran', 'Kos dan tagihan',   'Bayar kos',             600000],
    [1, 4,  'Pengeluaran', 'Makan dan minum',   'Belanja kebutuhan dapur', 165000],
    [1, 7,  'Pengeluaran', 'Transport',         'Isi bensin',            30000],
    [1, 10, 'Pengeluaran', 'Pendidikan',        'Beli buku referensi',   85000],
    [1, 14, 'Pemasukan',   'Beasiswa',          'Beasiswa semester',     1000000],
    [1, 15, 'Pengeluaran', 'Kos dan tagihan',   'Paket kuota internet',  60000],
    [1, 17, 'Pengeluaran', 'Makan dan minum',   'Makan di kantin (seminggu)', 112000],
    [1, 20, 'Pengeluaran', 'Pendidikan',        'Print laporan praktikum', 18000],
    [1, 22, 'Pengeluaran', 'Transport',         'Isi bensin',            30000],
    [1, 26, 'Pengeluaran', 'Kos dan tagihan',   'Token listrik',         50000],
    // bulan ini
    [0, 1,  'Pemasukan',   'Uang saku',         'Uang saku bulanan',     1500000],
    [0, 2,  'Pengeluaran', 'Kos dan tagihan',   'Bayar kos',             600000],
    [0, 3,  'Pengeluaran', 'Makan dan minum',   'Belanja kebutuhan dapur', 140000],
    [0, 4,  'Pengeluaran', 'Transport',         'Isi bensin',            30000],
    [0, 5,  'Pengeluaran', 'Pendidikan',        'Fotokopi modul kuliah', 20000],
    [0, 6,  'Pengeluaran', 'Makan dan minum',   'Makan di kantin',       15000],
    [0, 9,  'Pengeluaran', 'Kos dan tagihan',   'Paket kuota internet',  60000],
    [0, 12, 'Pengeluaran', 'Makan dan minum',   'Makan di kantin (seminggu)', 100000],
    [0, 16, 'Pemasukan',   'Kerja paruh waktu', 'Honor asisten lab',     300000],
    [0, 20, 'Pengeluaran', 'Pendidikan',        'Print tugas akhir semester', 35000],
];

$uid = 1; // akun demo dari db.sql

// -------------------------------------------------------
// 3. Simpan transaksi contoh ke tabel transaksi
//    (id_kategori diambil dari tabel kategori sesuai nama & jenis)
// -------------------------------------------------------
$idKategori = [];
$q = mysqli_query($conn, "SELECT `id_kategori`, `nama_kategori`, `jenis` FROM `kategori` WHERE `id_user` = $uid");
foreach ($q as $k) $idKategori[$k['jenis'] . '|' . $k['nama_kategori']] = (int)$k['id_kategori'];

$stmt = mysqli_prepare($conn, "INSERT INTO `transaksi` (`id_user`, `id_kategori`, `tanggal`, `nominal`, `keterangan`) VALUES (?, ?, ?, ?, ?)");
$hari_ini = date('Y-m-d');
$jumlahTx = 0;
mysqli_begin_transaction($conn);
foreach ($contoh as [$mundur, $hari, $jenis, $kat, $keterangan, $nominal]) {
    $bulan = strtotime("first day of -$mundur month");
    $hari = min($hari, (int)date('t', $bulan));
    $tanggal = date('Y-m-', $bulan) . str_pad($hari, 2, '0', STR_PAD_LEFT);
    if ($tanggal > $hari_ini) continue;               // tidak membuat transaksi di masa depan
    $idKat = $idKategori[$jenis . '|' . $kat] ?? null;
    if (!$idKat) continue;
    $nominal = (float)$nominal;
    mysqli_stmt_bind_param($stmt, 'iisds', $uid, $idKat, $tanggal, $nominal, $keterangan);
    if (!mysqli_stmt_execute($stmt)) {
        mysqli_rollback($conn);
        die("Gagal mengisi data contoh: " . htmlspecialchars(mysqli_stmt_error($stmt)));
    }
    $jumlahTx++;
}
mysqli_commit($conn);

// -------------------------------------------------------
// 4. Selesai
// -------------------------------------------------------
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Instalasi SakuKampus</title>
  <link rel="icon" type="image/svg+xml" href="../assets/img/icon/icon.svg">
  <style>
    body { font-family: system-ui, sans-serif; background: #F3F8FE; color: #0F2B46; display: grid; place-items: center; min-height: 100vh; margin: 0; }
    .card { background: #fff; border: 1px solid #DFEBF7; border-radius: 16px; padding: 32px 36px; box-shadow: 0 6px 20px rgba(31,118,203,.08); max-width: 480px; text-align: center; }
    h1 { font-size: 22px; margin: 0 0 12px; }
    .ok { color: #12906A; font-weight: 700; }
    .sub { color: #6C86A1; font-size: 14px; margin-bottom: 18px; }
    a.btn { display: inline-block; background: #3492E5; color: #fff; text-decoration: none; padding: 10px 22px; border-radius: 10px; font-weight: 700; }
  </style>
</head>
<body>
  <div class="card">
    <h1>✔ Instalasi SakuKampus berhasil</h1>
    <p class="sub">Database <b>sakukampus</b> dengan tabel <b>users</b>, <b>kategori</b>, dan <b>transaksi</b> sudah dibuat, lengkap dengan <?php echo $jumlahTx; ?> transaksi contoh (3 bulan terakhir).</p>
    <p style="margin-bottom:22px">Masuk dengan akun demo:<br>
      username <b>ismi</b> atau email <b>ismi@kampus.ac.id</b><br>
      Kata sandi: <b>Demo1234</b></p>
    <a class="btn" href="../auth/login.php">Buka Aplikasi</a>
  </div>
</body>
</html>