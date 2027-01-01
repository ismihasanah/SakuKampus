<?php
include '../config/cek_login.php';
/** @var mysqli $koneksi */
/** @var int $id_user */

$judul = 'Transaksi';
$menu = 'transaksi';
$base = '../';
include '../layout/header.php';

// daftar kategori untuk pilihan di filter & form
$kategori = ambil_kategori($id_user);

// ---------- cari / filter (kata kunci, jenis, kategori, periode) ----------
$q = $_GET['q'] ?? '';
$jenis = $_GET['jenis'] ?? '';
$id_kat = (int)($_GET['kategori'] ?? 0);
$dari = tanggal_valid($_GET['dari'] ?? '') ? $_GET['dari'] : '';
$sampai = tanggal_valid($_GET['sampai'] ?? '') ? $_GET['sampai'] : '';
if ($jenis != 'Pemasukan' && $jenis != 'Pengeluaran') $jenis = '';

$where = "t.id_user='$id_user'";
if ($q != '') {
    $cari = aman($q);
    $where .= " AND (t.keterangan LIKE '%$cari%' OR k.nama_kategori LIKE '%$cari%')";
}
if ($jenis != '') $where .= " AND k.jenis='$jenis'";
if ($id_kat) $where .= " AND t.id_kategori='$id_kat'";
if ($dari != '') $where .= " AND t.tanggal >= '$dari'";
if ($sampai != '') $where .= " AND t.tanggal <= '$sampai'";
$ada_filter = $q != '' || $id_kat || $dari != '' || $sampai != '';
$periode_salah = $dari != '' && $sampai != '' && $dari > $sampai;
$kategori_filter = $jenis == '' ? $kategori : array_filter($kategori, fn($k) => $k['jenis'] == $jenis);

// total hasil filter (dihitung dari database)
$query = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah,
    COALESCE(SUM(IF(k.jenis='Pemasukan', t.nominal, 0)), 0) AS masuk,
    COALESCE(SUM(IF(k.jenis='Pengeluaran', t.nominal, 0)), 0) AS keluar
    FROM transaksi t JOIN kategori k ON k.id_kategori = t.id_kategori WHERE $where");
$total = mysqli_fetch_assoc($query);

// halaman: 10 data per halaman
$per_halaman = 10;
$jumlah_halaman = max(1, ceil($total['jumlah'] / $per_halaman));
$hal = min(max(1, (int)($_GET['hal'] ?? 1)), $jumlah_halaman);
$mulai = ($hal - 1) * $per_halaman;

// link halaman dengan filter yang sama
function link_hal(int $hal): string {
    $param = $_GET;
    $param['hal'] = $hal;
    return 'transaksi.php?' . http_build_query($param);
}
?>
<div class="page-head">
  <div>
    <h1>Transaksi</h1>
    <p class="sub">Catat, ubah, dan hapus pemasukan dan pengeluaran</p>
  </div>
  <div class="page-actions">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
      <i class="fas fa-plus me-1"></i> Tambah Transaksi
    </button>
  </div>
</div>

<!-- Ringkasan hasil (ikut filter) -->
<div class="row g-3 mb-3">
  <div class="col-md-4">
    <div class="card stat h-100"><div class="card-body">
      <div class="label"><span class="stat-icon"><i class="fas fa-arrow-down"></i></span> Total pemasukan</div>
      <div class="value up">+ <?php echo rupiah($total['masuk']); ?></div>
      <div class="meta"><?php echo $ada_filter ? 'Sesuai filter' : 'Semua waktu'; ?></div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card stat h-100"><div class="card-body">
      <div class="label"><span class="stat-icon"><i class="fas fa-arrow-up"></i></span> Total pengeluaran</div>
      <div class="value">- <?php echo rupiah($total['keluar']); ?></div>
      <div class="meta"><?php echo $ada_filter ? 'Sesuai filter' : 'Semua waktu'; ?></div>
    </div></div>
  </div>
  <div class="col-md-4">
    <?php $selisih = $total['masuk'] - $total['keluar']; ?>
    <div class="card stat primary h-100"><div class="card-body">
      <div class="label"><span class="stat-icon"><i class="fas fa-wallet"></i></span> Selisih</div>
      <div class="value"><?php echo ($selisih < 0 ? '- ' : '') . rupiah(abs($selisih)); ?></div>
      <div class="meta">Pemasukan dikurangi pengeluaran</div>
    </div></div>
  </div>
</div>

<div class="card"><div class="card-body">
  <!-- Tab jenis -->
  <div class="card-title-row">
    <div class="seg" role="tablist" aria-label="Jenis transaksi">
      <?php foreach (['' => 'Semua', 'Pemasukan' => 'Pemasukan', 'Pengeluaran' => 'Pengeluaran'] as $val => $lbl) {
          $param = $_GET; unset($param['hal'], $param['kategori']); $param['jenis'] = $val; ?>
        <a href="transaksi.php?<?php echo h(http_build_query(array_filter($param))); ?>" class="<?php echo $jenis == $val ? 'active' : ''; ?>"><?php echo $lbl; ?></a>
      <?php } ?>
    </div>
    <span class="muted small"><?php echo $total['jumlah']; ?> transaksi<?php echo $q != '' ? ' · kata kunci "' . h($q) . '"' : ''; ?></span>
  </div>

  <!-- Form cari / filter -->
  <form action="transaksi.php" method="GET" class="row g-2 align-items-end mb-3">
    <input type="hidden" name="jenis" value="<?php echo $jenis; ?>">
    <div class="col-md-3">
      <label for="q" class="form-label">Cari</label>
      <div class="search-box w-100">
        <i class="fas fa-search"></i>
        <input type="search" class="form-control" id="q" name="q" placeholder="Cari keterangan atau kategori" value="<?php echo h($q); ?>">
      </div>
    </div>
    <div class="col-md-3">
      <label for="f-kategori" class="form-label">Kategori</label>
      <select class="form-select" id="f-kategori" name="kategori">
        <option value="">Semua kategori</option>
        <?php echo pilihan_kategori($kategori_filter, $id_kat); ?>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <label for="dari" class="form-label">Dari</label>
      <input type="date" class="form-control" id="dari" name="dari" value="<?php echo $dari; ?>">
    </div>
    <div class="col-6 col-md-2">
      <label for="sampai" class="form-label">Sampai</label>
      <input type="date" class="form-control" id="sampai" name="sampai" value="<?php echo $sampai; ?>">
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn btn-primary">Terapkan</button>
    </div>
    <?php if ($ada_filter) { ?>
      <div class="col-12 small"><a href="transaksi.php<?php echo $jenis != '' ? '?jenis=' . $jenis : ''; ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-rotate-left"></i> Reset filter</a></div>
    <?php } ?>
  </form>
  <?php if ($periode_salah) { ?>
    <div class="alert alert-warning">Tanggal "Dari" tidak boleh setelah tanggal "Sampai".</div>
  <?php } ?>

  <div class="table-responsive">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">No</th>
        <th scope="col">Tanggal</th>
        <th scope="col">Keterangan</th>
        <th scope="col">Kategori</th>
        <th scope="col">Jenis</th>
        <th scope="col" class="text-end">Jumlah</th>
        <th scope="col" class="text-end">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $query = mysqli_query($koneksi, "SELECT t.*, k.nama_kategori, k.jenis
          FROM transaksi t JOIN kategori k ON k.id_kategori = t.id_kategori
          WHERE $where ORDER BY t.tanggal DESC, t.id_transaksi DESC
          LIMIT $mulai, $per_halaman");
      $no = $mulai + 1;
      while ($data = mysqli_fetch_assoc($query)) {
          $masuk = $data['jenis'] == 'Pemasukan';
      ?>
        <tr>
          <td><?php echo $no++; ?></td>
          <td class="text-nowrap"><?php echo tgl($data['tanggal']); ?></td>
          <td><?php echo $data['keterangan'] != '' ? h($data['keterangan']) : '<span class="muted">-</span>'; ?></td>
          <td class="text-nowrap"><span class="cat-dot" style="background:<?php echo warna_kategori($data['nama_kategori']); ?>"></span><?php echo h($data['nama_kategori']); ?></td>
          <td><span class="<?php echo $masuk ? 'badge-in' : 'badge-out'; ?>"><?php echo $data['jenis']; ?></span></td>
          <td class="text-end text-nowrap <?php echo $masuk ? 'amt-in' : 'amt-out'; ?>"><?php echo ($masuk ? '+ ' : '- ') . rupiah($data['nominal']); ?></td>
          <td class="text-end text-nowrap">
            <button class="btn btn-outline-primary btn-sm me-1 edit-button"
                    data-bs-toggle="modal"
                    data-bs-target="#editDataModal"
                    data-id="<?php echo $data['id_transaksi']; ?>"
                    data-tanggal="<?php echo $data['tanggal']; ?>"
                    data-jenis="<?php echo $data['jenis']; ?>"
                    data-kategori="<?php echo $data['id_kategori']; ?>"
                    data-nominal="<?php echo (float)$data['nominal']; ?>"
                    data-keterangan="<?php echo h($data['keterangan']); ?>">
              <i class="fas fa-edit"></i> Edit
            </button>
            <a href="../proses/hapus_transaksi.php?id=<?php echo $data['id_transaksi']; ?>" class="btn btn-outline-danger btn-sm btn-konfirmasi"
               data-pesan="Yakin ingin menghapus transaksi ini?"
               data-ikon="warning" data-ya="Ya, Hapus">
              <i class="fas fa-trash-alt"></i> Hapus
            </a>
          </td>
        </tr>
      <?php
      }
      if ($total['jumlah'] == 0) {
          echo '<tr><td colspan="7" class="text-center muted py-5"><i class="fas fa-inbox fa-2x d-block mb-2"></i>'
             . ($ada_filter ? 'Data tidak ditemukan' : 'Belum ada transaksi') . '</td></tr>';
      }
      ?>
    </tbody>
  </table>
  </div>

  <?php if ($total['jumlah'] > 0) { ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
      <span class="small muted">Menampilkan <?php echo $mulai + 1; ?>-<?php echo $no - 1; ?> dari <?php echo $total['jumlah']; ?> transaksi</span>
      <ul class="pagination pagination-sm mb-0">
        <li class="page-item <?php echo $hal <= 1 ? 'disabled' : ''; ?>"><a class="page-link" href="<?php echo h(link_hal($hal - 1)); ?>">Sebelumnya</a></li>
        <?php for ($p = max(1, $hal - 2); $p <= min($jumlah_halaman, $hal + 2); $p++) { ?>
          <li class="page-item <?php echo $p == $hal ? 'active' : ''; ?>"><a class="page-link" href="<?php echo h(link_hal($p)); ?>"><?php echo $p; ?></a></li>
        <?php } ?>
        <li class="page-item <?php echo $hal >= $jumlah_halaman ? 'disabled' : ''; ?>"><a class="page-link" href="<?php echo h(link_hal($hal + 1)); ?>">Berikutnya</a></li>
      </ul>
    </div>
  <?php } ?>
</div></div>

<?php include '../layout/modal_tambah_transaksi.php'; ?>

<!-- Modal Edit Data -->
<div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editDataLabel">Edit Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="../proses/ubah_transaksi.php" method="POST" novalidate>
          <input type="hidden" id="edit-id" name="id_transaksi">
          <div class="mb-3">
            <label for="edit-tanggal" class="form-label">Tanggal</label>
            <input type="date" class="form-control" id="edit-tanggal" name="tanggal" required>
          </div>
          <div class="mb-3">
            <label for="edit-jenis" class="form-label">Jenis Transaksi</label>
            <select class="form-select" id="edit-jenis" name="jenis" required>
              <option value="Pengeluaran">Pengeluaran</option>
              <option value="Pemasukan">Pemasukan</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="edit-kategori" class="form-label">Kategori</label>
            <select class="form-select" id="edit-kategori" name="id_kategori" required>
              <option value="">Pilih kategori</option>
              <?php echo pilihan_kategori($kategori); ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="edit-nominal" class="form-label">Nominal (Rp)</label>
            <input type="number" class="form-control" id="edit-nominal" name="nominal" min="1" step="1" required>
          </div>
          <div class="mb-3">
            <label for="edit-keterangan" class="form-label">Keterangan <span class="muted fw-normal">(opsional)</span></label>
            <input type="text" class="form-control" id="edit-keterangan" name="keterangan" maxlength="200">
          </div>
          <div class="d-flex justify-content-end gap-2"><button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
// mengisi form di modal edit dengan data baris yang diklik (seperti contoh P10)
$script = "<script>
  document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.edit-button');
    editButtons.forEach(button => {
      button.addEventListener('click', function () {
        document.getElementById('edit-id').value = this.getAttribute('data-id');
        document.getElementById('edit-tanggal').value = this.getAttribute('data-tanggal');
        const jenis = this.getAttribute('data-jenis');
        document.getElementById('edit-jenis').value = jenis;
        filterKategoriByJenis(document.getElementById('edit-kategori'), jenis);
        document.getElementById('edit-kategori').value = this.getAttribute('data-kategori');
        document.getElementById('edit-nominal').value = this.getAttribute('data-nominal');
        document.getElementById('edit-keterangan').value = this.getAttribute('data-keterangan');
      });
    });
  });
</script>";
include '../layout/footer.php';
?>
