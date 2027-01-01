<?php
include 'config/cek_login.php';
include 'config/grafik.php';
/** @var mysqli $koneksi */
/** @var int $id_user */
/** @var array $NAMA_BULAN */
$base = '';

$awal = date('Y-m-01');
$akhir = date('Y-m-t');
$awal_lalu = date('Y-m-01', strtotime('first day of last month'));
$akhir_lalu = date('Y-m-t', strtotime('last day of last month'));

// total nominal per jenis dalam rentang tanggal (dihitung dari tabel transaksi)
function total_jenis(string $jenis, string $dari = '1000-01-01', string $sampai = '9999-12-31'): float {
    global $koneksi, $id_user;
    $query = mysqli_query($koneksi, "SELECT COALESCE(SUM(t.nominal), 0) AS total FROM transaksi t
        JOIN kategori k ON k.id_kategori = t.id_kategori
        WHERE t.id_user='$id_user' AND k.jenis='$jenis' AND t.tanggal BETWEEN '$dari' AND '$sampai'");
    $data = mysqli_fetch_assoc($query);
    return (float)$data['total'];
}

// teks perubahan dibanding bulan lalu: ▲ 12% / ▼ 18%
function perubahan(float|int $sekarang, float|int $lalu, bool $naik_bagus = true): string {
    if (!$lalu && !$sekarang) return 'Belum ada data bulan lalu';
    $persen = $lalu ? ($sekarang - $lalu) / abs($lalu) * 100 : 100;
    $naik = $persen >= 0;
    $kelas = ($naik == $naik_bagus) ? 'up' : 'down';
    return '<span class="' . $kelas . '"><b>' . ($naik ? '▲' : '▼') . ' ' . abs(round($persen)) . '%</b></span> dari bulan lalu';
}

$masuk = total_jenis('Pemasukan', $awal, $akhir);
$keluar = total_jenis('Pengeluaran', $awal, $akhir);
$masuk_lalu = total_jenis('Pemasukan', $awal_lalu, $akhir_lalu);
$keluar_lalu = total_jenis('Pengeluaran', $awal_lalu, $akhir_lalu);
$total_masuk = total_jenis('Pemasukan');      // semua waktu
$total_keluar = total_jenis('Pengeluaran');   // semua waktu
$saldo = $total_masuk - $total_keluar;
$saldo_awal_bulan = $saldo - ($masuk - $keluar);

// grafik 6 bulan terakhir
$label = [];
$nilai_masuk = [];
$nilai_keluar = [];
$bulan_pendek = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
for ($i = 5; $i >= 0; $i--) {
    $b = strtotime("first day of -$i month");
    $label[] = $bulan_pendek[(int)date('n', $b)];
    $nilai_masuk[] = total_jenis('Pemasukan', date('Y-m-01', $b), date('Y-m-t', $b));
    $nilai_keluar[] = total_jenis('Pengeluaran', date('Y-m-01', $b), date('Y-m-t', $b));
}

// pengeluaran bulan ini per kategori (untuk grafik donat)
$per_kategori = [];
$query = mysqli_query($koneksi, "SELECT k.nama_kategori, SUM(t.nominal) AS total FROM transaksi t
    JOIN kategori k ON k.id_kategori = t.id_kategori
    WHERE t.id_user='$id_user' AND k.jenis='Pengeluaran' AND t.tanggal BETWEEN '$awal' AND '$akhir'
    GROUP BY k.id_kategori ORDER BY total DESC");
while ($data = mysqli_fetch_assoc($query)) {
    $per_kategori[] = $data;
}
$bagian = bagian_teratas($per_kategori, 3);

$kategori = ambil_kategori($id_user);   // untuk modal Tambah Transaksi

$judul = 'Dashboard';
$menu = 'dashboard';
include 'layout/header.php';
?>
<div class="page-head">
  <div>
    <h1>Dashboard</h1>
    <p class="sub">Ringkasan keuangan <?php echo $NAMA_BULAN[(int)date('n')] . ' ' . date('Y'); ?></p>
  </div>
  <div class="page-actions">
    <form class="search-box" action="pages/transaksi.php" method="GET" role="search">
      <i class="fas fa-search"></i>
      <input class="form-control" name="q" placeholder="Cari transaksi" aria-label="Cari transaksi">
    </form>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
      <i class="fas fa-plus me-1"></i> Tambah Transaksi
    </button>
  </div>
</div>

<!-- Kartu total (RPP: kartu total pemasukan, pengeluaran, saldo) -->
<div class="row g-3">
  <div class="col-md-4">
    <div class="card stat primary h-100"><div class="card-body">
      <div class="label"><span class="stat-icon"><i class="fas fa-wallet"></i></span> Saldo saat ini</div>
      <div class="value"><?php echo ($saldo < 0 ? '- ' : '') . rupiah(abs($saldo)); ?></div>
      <div class="meta"><?php echo perubahan($saldo, $saldo_awal_bulan); ?></div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card stat h-100"><div class="card-body">
      <div class="label"><span class="stat-icon"><i class="fas fa-arrow-down"></i></span> Total pemasukan</div>
      <div class="value"><?php echo rupiah($total_masuk); ?></div>
      <div class="meta">Bulan ini <?php echo rupiah($masuk); ?> · <?php echo perubahan($masuk, $masuk_lalu, true); ?></div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card stat h-100"><div class="card-body">
      <div class="label"><span class="stat-icon"><i class="fas fa-arrow-up"></i></span> Total pengeluaran</div>
      <div class="value"><?php echo rupiah($total_keluar); ?></div>
      <div class="meta">Bulan ini <?php echo rupiah($keluar); ?> · <?php echo perubahan($keluar, $keluar_lalu, false); ?></div>
    </div></div>
  </div>
</div>

<div class="row g-3 mt-1">
  <!-- Grafik batang 6 bulan -->
  <div class="col-lg-7 col-xl-8">
    <div class="card h-100"><div class="card-body">
      <div class="card-title-row">
        <h2>Pemasukan dan pengeluaran</h2>
        <div class="legend"><span><i style="background:#9FD0FA"></i>Pemasukan</span><span><i style="background:#1F77CB"></i>Pengeluaran</span></div>
      </div>
      <?php echo grafik_batang($label, [
          ['nama' => 'Pemasukan', 'warna' => '#9FD0FA', 'nilai' => $nilai_masuk],
          ['nama' => 'Pengeluaran', 'warna' => '#1F77CB', 'nilai' => $nilai_keluar],
      ]); ?>
    </div></div>
  </div>

  <!-- Grafik donat per kategori -->
  <div class="col-lg-5 col-xl-4">
    <div class="card h-100"><div class="card-body">
      <div class="card-title-row"><h2>Pengeluaran per kategori</h2></div>
      <div class="donut-wrap"><?php echo grafik_donat($bagian, 'Bulan ini'); ?></div>
      <?php echo $bagian ? legenda_kategori($bagian) : '<p class="muted mb-0">Belum ada pengeluaran bulan ini.</p>'; ?>
    </div></div>
  </div>
</div>

<!-- Transaksi terbaru -->
<div class="card mt-3"><div class="card-body">
  <div class="card-title-row"><h2>Transaksi terbaru</h2><a href="pages/transaksi.php" class="fw-semibold text-decoration-none">Lihat semua</a></div>
  <div class="table-responsive">
    <table class="table">
      <thead><tr><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th>Jenis</th><th class="text-end">Jumlah</th></tr></thead>
      <tbody>
        <?php
        $query = mysqli_query($koneksi, "SELECT t.*, k.nama_kategori, k.jenis FROM transaksi t
            JOIN kategori k ON k.id_kategori = t.id_kategori
            WHERE t.id_user='$id_user' ORDER BY t.tanggal DESC, t.id_transaksi DESC LIMIT 6");
        $ada = false;
        while ($data = mysqli_fetch_assoc($query)) {
            $ada = true;
            $is_masuk = $data['jenis'] == 'Pemasukan';
        ?>
          <tr>
            <td class="text-nowrap"><?php echo tgl($data['tanggal']); ?></td>
            <td><?php echo $data['keterangan'] != '' ? h($data['keterangan']) : '<span class="muted">-</span>'; ?></td>
            <td class="text-nowrap"><span class="cat-dot" style="background:<?php echo warna_kategori($data['nama_kategori']); ?>"></span><?php echo h($data['nama_kategori']); ?></td>
            <td><span class="<?php echo $is_masuk ? 'badge-in' : 'badge-out'; ?>"><?php echo $data['jenis']; ?></span></td>
            <td class="text-end text-nowrap <?php echo $is_masuk ? 'amt-in' : 'amt-out'; ?>"><?php echo ($is_masuk ? '+ ' : '- ') . rupiah($data['nominal']); ?></td>
          </tr>
        <?php } ?>
        <?php if (!$ada) { ?>
          <tr><td colspan="5" class="text-center muted py-4">Belum ada transaksi.</td></tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div></div>

<?php
include 'layout/modal_tambah_transaksi.php';
include 'layout/footer.php';
?>
