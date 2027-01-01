<?php
/* fungsi.php — session, koneksi, dan fungsi bantu yang dipakai semua halaman */
session_start();
include __DIR__ . '/koneksi.php';
/** @var mysqli $koneksi */

// tampilkan teks ke HTML dengan aman (mencegah XSS)
function h(mixed $teks): string {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// amankan teks sebelum dimasukkan ke query SQL (mencegah SQL injection)
function aman(mixed $teks): string {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, trim((string)$teks));
}

// 1500000 → Rp 1.500.000
function rupiah(float|int|string $angka): string {
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}

// 2026-12-06 → 06/12/2026
function tgl(string $tanggal): string {
    return date('d/m/Y', strtotime($tanggal));
}

// cek format tanggal YYYY-MM-DD
function tanggal_valid(mixed $tanggal): bool {
    $d = DateTime::createFromFormat('Y-m-d', (string)$tanggal);
    return $d && $d->format('Y-m-d') === $tanggal;
}

// tampilkan pesan SweetAlert2 via session flash lalu pindah halaman
function pesan(string $teks, string $halaman, string $ikon = ''): never {
    if ($ikon === '') {
        // hanya pesan "... berhasil ..." yang dianggap sukses ("tidak bisa dihapus" tetap error)
        $ikon = preg_match('/berhasil/i', $teks) ? 'success' : 'error';
    }
    $_SESSION['swal'] = [
        'icon'  => $ikon,
        'title' => $ikon === 'success' ? 'Berhasil' : 'Perhatian',
        'text'  => $teks,
    ];
    header("Location: $halaman");
    exit;
}

// kembali ke form dengan pesan kesalahan per kolom; isian lama (selain kata sandi) disimpan
function gagal_form(array $galat, array $lama, string $halaman): never {
    $_SESSION['form'] = ['galat' => $galat, 'lama' => $lama];
    header("Location: $halaman");
    exit;
}

// ambil pesan kesalahan & isian lama dari session (sekali pakai)
function ambil_form(): array {
    $form = $_SESSION['form'] ?? ['galat' => [], 'lama' => []];
    unset($_SESSION['form']);
    return $form;
}

// pesan kesalahan di bawah kolom form
function teks_galat(array $galat, string $kolom): string {
    return isset($galat[$kolom]) ? '<div class="invalid-feedback">' . h($galat[$kolom]) . '</div>' : '';
}

// pesan kesalahan nominal transaksi, atau '' bila valid
function cek_nominal(mixed $nominal): string {
    if (!is_string($nominal) || trim($nominal) === '') return 'Nominal wajib diisi dengan angka.';
    if (!is_numeric($nominal)) return 'Nominal harus berupa angka.';
    if ($nominal < 0) return 'Nominal tidak boleh negatif.';
    if ($nominal < 1) return 'Nominal harus lebih besar dari 0.';
    if ($nominal >= 10000000000) return 'Nominal terlalu besar.';
    return '';
}

// render script SweetAlert2 jika ada pesan di session
function tampil_swal() {
    if (empty($_SESSION['swal'])) return '';
    $swal = $_SESSION['swal'];
    unset($_SESSION['swal']);
    return "<script>
    Swal.fire({
        icon: " . json_encode($swal['icon']) . ",
        title: " . json_encode($swal['title']) . ",
        text: " . json_encode($swal['text']) . ",
        confirmButtonColor: '#1F77CB',
        confirmButtonText: 'OK'
    });
    </script>";
}

// ambil semua kategori milik user (untuk pilihan di form & filter)
function ambil_kategori(int $id_user): array {
    global $koneksi;
    $kategori = [];
    $query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_user='$id_user' ORDER BY jenis DESC, nama_kategori");
    while ($k = mysqli_fetch_assoc($query)) {
        $kategori[] = $k;
    }
    return $kategori;
}

// <option> kategori dikelompokkan per jenis (optgroup Pemasukan / Pengeluaran)
function pilihan_kategori(array $kategori, int $terpilih = 0): string {
    $html = '';
    foreach (['Pemasukan', 'Pengeluaran'] as $jenis) {
        $html .= '<optgroup label="' . $jenis . '">';
        foreach ($kategori as $k) {
            if ($k['jenis'] != $jenis) continue;
            $sel = $k['id_kategori'] == $terpilih ? ' selected' : '';
            $html .= '<option value="' . $k['id_kategori'] . '"' . $sel . '>' . h($k['nama_kategori']) . '</option>';
        }
        $html .= '</optgroup>';
    }
    return $html;
}

// warna titik/grafik per kategori
function warna_kategori(string $nama): string {
    $warna = ['Makan dan minum' => '#1F77CB', 'Transport' => '#5DAEF2', 'Kos dan tagihan' => '#0D3460', 'Hiburan' => '#9FD0FA',
              'Pendidikan' => '#2BB3A3', 'Lainnya' => '#C3D6EA', 'Uang saku' => '#1F77CB', 'Beasiswa' => '#2BB3A3',
              'Kerja paruh waktu' => '#5DAEF2'];
    $cadangan = ['#7C9CF5', '#3FC1D9', '#88A9C7', '#4E7BB5', '#A5B8FF', '#62C6B5'];
    return $warna[$nama] ?? $cadangan[abs(crc32($nama)) % count($cadangan)];
}

$NAMA_BULAN = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
?>
