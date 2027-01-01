<?php
include '../config/cek_login.php';
include '../config/grafik.php';
/** @var mysqli $koneksi */
/** @var int $id_user */

// filter: periode (default bulan ini) dan kategori
$dari = tanggal_valid($_GET['dari'] ?? '') ? $_GET['dari'] : date('Y-m-01');
$sampai = tanggal_valid($_GET['sampai'] ?? '') ? $_GET['sampai'] : date('Y-m-t');
$id_kat = (int)($_GET['kategori'] ?? 0);
$err = '';
if ($dari > $sampai) {
    // BETWEEN dengan batas terbalik tidak menghasilkan baris, jadi rekap tampil kosong
    $err = 'Periode tidak valid: tanggal "dari" tidak boleh setelah tanggal "sampai".';
}

// daftar kategori untuk pilihan filter
$kategori = ambil_kategori($id_user);
$nama_kat = '';
foreach ($kategori as $k) {
    if ($k['id_kategori'] == $id_kat) $nama_kat = $k['nama_kategori'] . ' (' . $k['jenis'] . ')';
}

// rekap per kategori untuk satu jenis — dihitung langsung dari tabel transaksi
function rekap(string $jenis, string $dari, string $sampai, int $id_kat): array {
    global $koneksi, $id_user;
    $filter_kat = $id_kat ? "AND k.id_kategori='$id_kat'" : "";
    $query = mysqli_query($koneksi, "SELECT k.nama_kategori, COUNT(t.id_transaksi) AS jumlah, SUM(t.nominal) AS total
        FROM transaksi t JOIN kategori k ON k.id_kategori = t.id_kategori
        WHERE t.id_user='$id_user' AND k.jenis='$jenis' AND t.tanggal BETWEEN '$dari' AND '$sampai' $filter_kat
        GROUP BY k.id_kategori ORDER BY total DESC");
    $hasil = [];
    while ($data = mysqli_fetch_assoc($query)) {
        $hasil[] = $data;
    }
    return $hasil;
}

$rekap = ['Pemasukan' => rekap('Pemasukan', $dari, $sampai, $id_kat),
          'Pengeluaran' => rekap('Pengeluaran', $dari, $sampai, $id_kat)];
$total = [];
$jumlah = [];
foreach ($rekap as $jenis => $rows) {
    $total[$jenis] = array_sum(array_column($rows, 'total'));
    $jumlah[$jenis] = array_sum(array_column($rows, 'jumlah'));
}

// rincian transaksi bila satu kategori dipilih
$rincian = [];
if ($id_kat) {
    $query = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_user='$id_user' AND id_kategori='$id_kat'
        AND tanggal BETWEEN '$dari' AND '$sampai' ORDER BY tanggal, id_transaksi");
    while ($data = mysqli_fetch_assoc($query)) {
        $rincian[] = $data;
    }
}

// tanggal versi panjang: 6 Desember 2026
function tgl_panjang(string $tanggal): string {
    global $NAMA_BULAN;
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $NAMA_BULAN[(int)date('n', $t)] . ' ' . date('Y', $t);
}

// pilihan periode cepat
$bulan_ini = [date('Y-m-01'), date('Y-m-t')];
$bulan_lalu = [date('Y-m-01', strtotime('first day of last month')), date('Y-m-t', strtotime('last day of last month'))];
$tahun_ini = [date('Y-01-01'), date('Y-12-31')];
function link_periode(array $p, int $id_kat): string {
    return 'laporan.php?' . http_build_query(array_filter(['dari' => $p[0], 'sampai' => $p[1], 'kategori' => $id_kat]));
}

$judul = 'Laporan';
$menu = 'laporan';
$base = '../';
include '../layout/header.php';
?>
<div class="page-head">
  <div>
    <h1>Laporan</h1>
    <p class="sub">Rekapitulasi <?= tgl_panjang($dari) ?> – <?= tgl_panjang($sampai) ?><?= $nama_kat ? ' · ' . h($nama_kat) : '' ?></p>
  </div>
</div>

<?php if ($err) { ?><div class="alert alert-warning"><?= h($err) ?></div><?php } ?>

<!-- Filter periode & kategori -->
<div class="card mb-3"><div class="card-body">
  <form action="laporan.php" method="GET" class="row g-2 align-items-end">
    <div class="col-6 col-md-3">
      <label for="dari" class="form-label">Dari tanggal</label>
      <input type="date" class="form-control" id="dari" name="dari" value="<?= h($dari) ?>">
    </div>
    <div class="col-6 col-md-3">
      <label for="sampai" class="form-label">Sampai tanggal</label>
      <input type="date" class="form-control" id="sampai" name="sampai" value="<?= h($sampai) ?>">
    </div>
    <div class="col-md-4">
      <label for="kategori" class="form-label">Kategori</label>
      <select class="form-select" id="kategori" name="kategori">
        <option value="">Semua kategori</option>
        <?= pilihan_kategori($kategori, $id_kat) ?>
      </select>
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn btn-primary">Tampilkan</button>
    </div>
  </form>
  <div class="mt-3 d-flex flex-wrap align-items-center gap-2 small">
    <span class="muted">Periode cepat:</span>
    <div class="seg">
      <a href="<?= link_periode($bulan_ini, $id_kat) ?>" class="<?= [$dari, $sampai] == $bulan_ini ? 'active' : '' ?>">Bulan ini</a>
      <a href="<?= link_periode($bulan_lalu, $id_kat) ?>" class="<?= [$dari, $sampai] == $bulan_lalu ? 'active' : '' ?>">Bulan lalu</a>
      <a href="<?= link_periode($tahun_ini, $id_kat) ?>" class="<?= [$dari, $sampai] == $tahun_ini ? 'active' : '' ?>">Tahun ini</a>
    </div>
  </div>
</div></div>

<!-- Ringkasan: total pemasukan, total pengeluaran, saldo -->
<?php $saldo = $total['Pemasukan'] - $total['Pengeluaran']; ?>
<div class="row g-3 mb-3">
  <div class="col-md-4">
    <div class="card stat h-100"><div class="card-body">
      <div class="label"><span class="stat-icon"><i class="fas fa-arrow-down"></i></span> Total pemasukan</div>
      <div class="value"><?= rupiah($total['Pemasukan']) ?></div>
      <div class="meta"><?= $jumlah['Pemasukan'] ?> transaksi</div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card stat h-100"><div class="card-body">
      <div class="label"><span class="stat-icon"><i class="fas fa-arrow-up"></i></span> Total pengeluaran</div>
      <div class="value"><?= rupiah($total['Pengeluaran']) ?></div>
      <div class="meta"><?= $jumlah['Pengeluaran'] ?> transaksi</div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card stat primary h-100"><div class="card-body">
      <div class="label"><span class="stat-icon"><i class="fas fa-wallet"></i></span> Saldo periode ini</div>
      <div class="value"><?= ($saldo < 0 ? '- ' : '') . rupiah(abs($saldo)) ?></div>
      <div class="meta">Pemasukan dikurangi pengeluaran</div>
    </div></div>
  </div>
</div>

<!-- Tabel rekap pemasukan & pengeluaran per kategori -->
<div class="row g-3">
  <?php foreach ($rekap as $jenis => $rows) { $kata = strtolower($jenis); ?>
    <div class="col-lg-6">
      <div class="card h-100"><div class="card-body">
        <div class="card-title-row">
          <h2>Rekap <?= $kata ?> per kategori</h2>
          <span class="<?= $jenis == 'Pemasukan' ? 'badge-in' : 'badge-out' ?>"><?= $jenis ?></span>
        </div>
        <?php if ($rows) { ?>
          <div class="donut-wrap"><?= grafik_donat(bagian_teratas($rows, 3), $jenis, 160, 26) ?></div>
        <?php } ?>
        <div class="table-responsive">
          <table class="table">
            <thead><tr><th>No</th><th>Kategori</th><th class="text-center">Transaksi</th><th class="text-end">Total</th><th class="text-end">%</th></tr></thead>
            <tbody>
              <?php foreach ($rows as $i => $r) { ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td><span class="cat-dot" style="background:<?= warna_kategori($r['nama_kategori']) ?>"></span><?= h($r['nama_kategori']) ?></td>
                  <td class="text-center"><?= $r['jumlah'] ?></td>
                  <td class="text-end text-nowrap"><?= rupiah($r['total']) ?></td>
                  <td class="text-end"><?= $total[$jenis] ? round($r['total'] / $total[$jenis] * 100) : 0 ?>%</td>
                </tr>
              <?php } ?>
              <?php if (!$rows) { ?>
                <tr><td colspan="5" class="text-center muted py-4">Data tidak ditemukan</td></tr>
              <?php } ?>
            </tbody>
            <?php if ($rows) { ?>
              <tfoot><tr><td colspan="2">Total</td><td class="text-center"><?= $jumlah[$jenis] ?></td><td class="text-end text-nowrap"><?= rupiah($total[$jenis]) ?></td><td class="text-end">100%</td></tr></tfoot>
            <?php } ?>
          </table>
        </div>
      </div></div>
    </div>
  <?php } ?>
</div>

<?php if ($id_kat) { ?>
  <!-- Rincian transaksi untuk kategori yang dipilih -->
  <div class="card mt-3"><div class="card-body">
    <div class="card-title-row"><h2>Rincian transaksi · <?= h($nama_kat) ?></h2></div>
    <div class="table-responsive">
      <table class="table">
        <thead><tr><th>No</th><th>Tanggal</th><th>Keterangan</th><th class="text-end">Jumlah</th></tr></thead>
        <tbody>
          <?php foreach ($rincian as $i => $t) { ?>
            <tr><td><?= $i + 1 ?></td><td class="text-nowrap"><?= tgl($t['tanggal']) ?></td><td><?= $t['keterangan'] != '' ? h($t['keterangan']) : '<span class="muted">-</span>' ?></td><td class="text-end text-nowrap"><?= rupiah($t['nominal']) ?></td></tr>
          <?php } ?>
          <?php if (!$rincian) { ?>
            <tr><td colspan="4" class="text-center muted py-4">Data tidak ditemukan</td></tr>
          <?php } ?>
        </tbody>
        <?php if ($rincian) { ?>
          <tfoot><tr><td colspan="3">Total</td><td class="text-end text-nowrap"><?= rupiah(array_sum(array_column($rincian, 'nominal'))) ?></td></tr></tfoot>
        <?php } ?>
      </table>
    </div>
  </div></div>
<?php } ?>

<p class="muted small mt-3">Semua angka dihitung otomatis dari data transaksi yang tersimpan di database.</p>

<?php include '../layout/footer.php'; ?>
