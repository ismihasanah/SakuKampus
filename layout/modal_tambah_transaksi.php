<?php
/* layout/modal_tambah_transaksi.php — satu form Tambah Transaksi untuk pemasukan & pengeluaran
 * Dipakai di Dashboard dan halaman Transaksi. Butuh variabel $kategori (dari ambil_kategori()).
 */
/** @var array $kategori */
$base = $base ?? '';
?>
<!-- Modal Tambah Data -->
<div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tambahDataLabel">Tambah Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="<?= $base ?>proses/tambah_transaksi.php" method="POST" novalidate>
          <div class="mb-3">
            <label class="form-label d-block">Jenis</label>
            <div class="btn-group w-100" role="group" aria-label="Jenis transaksi">
              <input type="radio" class="btn-check" name="jenis" id="jenisKeluar" value="Pengeluaran" checked>
              <label class="btn btn-outline-primary" for="jenisKeluar">Pengeluaran</label>
              <input type="radio" class="btn-check" name="jenis" id="jenisMasuk" value="Pemasukan">
              <label class="btn btn-outline-primary" for="jenisMasuk">Pemasukan</label>
            </div>
          </div>
          <div class="mb-3">
            <label for="nominal" class="form-label">Jumlah (Rp)</label>
            <input type="number" class="form-control" id="nominal" name="nominal" min="1" step="1" placeholder="0" required>
          </div>
          <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan <span class="muted fw-normal">(opsional)</span></label>
            <input type="text" class="form-control" id="keterangan" name="keterangan" maxlength="200" placeholder="contoh: Makan siang kantin">
          </div>
          <div class="row">
            <div class="col-sm-6 mb-3">
              <label for="id_kategori" class="form-label">Kategori</label>
              <select class="form-select" id="id_kategori" name="id_kategori" required>
                <option value="">Pilih kategori</option>
                <?php echo pilihan_kategori($kategori); ?>
              </select>
              <?php if (!$kategori) { ?>
                <div class="form-text">Belum ada kategori. <a href="<?= $base ?>pages/kategori.php">Tambah kategori</a></div>
              <?php } ?>
            </div>
            <div class="col-sm-6 mb-3">
              <label for="tanggal" class="form-label">Tanggal</label>
              <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
