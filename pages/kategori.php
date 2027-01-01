<?php
include '../config/cek_login.php';
/** @var mysqli $koneksi */
/** @var int $id_user */

$judul = 'Kategori';
$menu = 'kategori';
$base = '../';
include '../layout/header.php';

// filter jenis (Semua / Pemasukan / Pengeluaran)
$filter = $_GET['jenis'] ?? '';
if ($filter != 'Pemasukan' && $filter != 'Pengeluaran') $filter = '';
?>
<div class="page-head">
  <div>
    <h1>Kategori</h1>
    <p class="sub">Kelola kategori pemasukan dan pengeluaran</p>
  </div>
  <div class="page-actions">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
      <i class="fas fa-plus me-1"></i> Tambah Kategori
    </button>
  </div>
</div>

<div class="card"><div class="card-body">
  <div class="card-title-row">
    <div class="seg" role="tablist" aria-label="Filter jenis">
      <a href="kategori.php" class="<?= $filter == '' ? 'active' : '' ?>">Semua</a>
      <a href="kategori.php?jenis=Pemasukan" class="<?= $filter == 'Pemasukan' ? 'active' : '' ?>">Pemasukan</a>
      <a href="kategori.php?jenis=Pengeluaran" class="<?= $filter == 'Pengeluaran' ? 'active' : '' ?>">Pengeluaran</a>
    </div>
  </div>

<div class="table-responsive">
<table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama Kategori</th>
      <th scope="col">Jenis</th>
      <th scope="col">Dipakai</th>
      <th scope="col" class="text-end">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $where = $filter != '' ? "AND k.jenis='$filter'" : "";
    $query = mysqli_query($koneksi, "SELECT k.*, COUNT(t.id_transaksi) AS dipakai
        FROM kategori k LEFT JOIN transaksi t ON t.id_kategori = k.id_kategori
        WHERE k.id_user='$id_user' $where
        GROUP BY k.id_kategori ORDER BY k.jenis DESC, k.nama_kategori");
    $no = 1;
    while ($data = mysqli_fetch_assoc($query)) {
    ?>
      <tr>
        <td><?php echo $no++; ?></td>
        <td><span class="cat-dot" style="background:<?php echo warna_kategori($data['nama_kategori']); ?>"></span><?php echo h($data['nama_kategori']); ?></td>
        <td><span class="<?php echo $data['jenis'] == 'Pemasukan' ? 'badge-in' : 'badge-out'; ?>"><?php echo $data['jenis']; ?></span></td>
        <td class="muted"><?php echo $data['dipakai']; ?> transaksi</td>
        <td class="text-end text-nowrap">
          <button class="btn btn-outline-primary btn-sm me-1 edit-button"
                  data-bs-toggle="modal"
                  data-bs-target="#editDataModal"
                  data-id="<?php echo $data['id_kategori']; ?>"
                  data-nama="<?php echo h($data['nama_kategori']); ?>"
                  data-jenis="<?php echo $data['jenis']; ?>">
            <i class="fas fa-edit"></i> Edit
          </button>
          <a href="../proses/hapus_kategori.php?id=<?php echo $data['id_kategori']; ?>" class="btn btn-outline-danger btn-sm btn-konfirmasi"
             data-pesan="Yakin ingin menghapus kategori <?php echo h($data['nama_kategori']); ?>?"
             data-ikon="warning" data-ya="Ya, Hapus">
            <i class="fas fa-trash-alt"></i> Hapus
          </a>
        </td>
      </tr>
    <?php
    }
    if ($no == 1) {
        echo '<tr><td colspan="5" class="text-center muted py-4">Belum ada kategori. Klik "Tambah Kategori" untuk membuatnya.</td></tr>';
    }
    ?>
  </tbody>
</table>
</div>
</div></div>

<!-- Modal Tambah Data -->
<div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tambahDataLabel">Tambah Kategori</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="../proses/tambah_kategori.php" method="POST" novalidate>
          <div class="mb-3">
            <label for="jenis" class="form-label">Jenis</label>
            <select class="form-select" id="jenis" name="jenis" required>
              <option value="">Pilih jenis</option>
              <option value="Pemasukan" <?= $filter == 'Pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
              <option value="Pengeluaran" <?= $filter == 'Pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" maxlength="50" required>
          </div>
          <div class="d-flex justify-content-end gap-2"><button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Data -->
<div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editDataLabel">Edit Kategori</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="../proses/ubah_kategori.php" method="POST" novalidate>
          <input type="hidden" id="edit-id" name="id_kategori">
          <div class="mb-3">
            <label for="edit-jenis" class="form-label">Jenis</label>
            <select class="form-select" id="edit-jenis" name="jenis" required>
              <option value="Pemasukan">Pemasukan</option>
              <option value="Pengeluaran">Pengeluaran</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="edit-nama" class="form-label">Nama Kategori</label>
            <input type="text" class="form-control" id="edit-nama" name="nama_kategori" maxlength="50" required>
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
        document.getElementById('edit-nama').value = this.getAttribute('data-nama');
        document.getElementById('edit-jenis').value = this.getAttribute('data-jenis');
      });
    });
  });
</script>";
include '../layout/footer.php';
?>
