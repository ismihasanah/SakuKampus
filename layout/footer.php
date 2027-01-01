    </main>
  </div>
</div>

<!-- Bootstrap JS & SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('click', function (e) {
  const link = e.target.closest('.btn-konfirmasi');
  if (!link) return;
  e.preventDefault();
  const href = link.getAttribute('href');
  Swal.fire({
    icon: link.dataset.ikon || 'warning',
    title: 'Konfirmasi',
    text: link.dataset.pesan || 'Apakah Anda yakin?',
    showCancelButton: true,
    confirmButtonColor: link.dataset.ikon === 'question' ? '#1F77CB' : '#dc3545',
    cancelButtonColor: '#6c757d',
    confirmButtonText: link.dataset.ya || 'Ya',
    cancelButtonText: 'Batal'
  }).then(function (result) {
    if (result.isConfirmed) {
      window.location.href = href;
    }
  });
});

function filterKategoriByJenis(selectKat, jenis) {
  if (!selectKat) return;
  selectKat.querySelectorAll('optgroup').forEach(function (group) {
    const cocok = group.label === jenis;
    group.hidden = !cocok;
    group.disabled = !cocok;
    group.querySelectorAll('option').forEach(function (opt) {
      opt.hidden = !cocok;
      opt.disabled = !cocok;
    });
  });
  const selected = selectKat.options[selectKat.selectedIndex];
  if (selected && selected.disabled) {
    selectKat.value = '';
  }
}

document.addEventListener('DOMContentLoaded', function () {
  const tambahKat = document.getElementById('id_kategori');
  const tambahJenis = document.querySelectorAll('#tambahDataModal input[name="jenis"]');
  if (tambahKat && tambahJenis.length) {
    const aktif = document.querySelector('#tambahDataModal input[name="jenis"]:checked');
    if (aktif) filterKategoriByJenis(tambahKat, aktif.value);
    tambahJenis.forEach(function (radio) {
      radio.addEventListener('change', function () {
        filterKategoriByJenis(tambahKat, this.value);
      });
    });
  }

  const editJenis = document.getElementById('edit-jenis');
  const editKat = document.getElementById('edit-kategori');
  if (editJenis && editKat) {
    editJenis.addEventListener('change', function () {
      filterKategoriByJenis(editKat, this.value);
    });
  }
});
</script>
<?= tampil_swal() ?>
<?php if (isset($script)) echo $script; // script tambahan halaman (mis. mengisi modal edit) ?>
</body>
</html>
