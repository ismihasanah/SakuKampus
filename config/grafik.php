<?php
/* grafik.php — membuat grafik batang & donat dalam bentuk SVG langsung dari PHP (tanpa JavaScript) */

// format ringkas untuk sumbu grafik: 1500000 → "1,5 jt"
function rp_singkat($n) {
    if ($n >= 1000000) return str_replace('.', ',', rtrim(rtrim(number_format($n / 1000000, 1, '.', ''), '0'), '.')) . ' jt';
    if ($n >= 1000) return round($n / 1000) . ' rb';
    return (string)round($n);
}

// nilai maksimum sumbu yang "rapi" (4 garis bantu)
function nilai_maks($v) {
    if ($v <= 0) return 4;
    $langkah_kasar = $v / 4;
    $p = pow(10, floor(log10($langkah_kasar)));
    foreach ([1, 2, 2.5, 5, 10] as $s) {
        if ($s * $p >= $langkah_kasar) return $s * $p * 4;
    }
    return $v;
}

/**
 * Grafik batang berkelompok.
 * $label  = ['Jul', 'Agu', ...]
 * $seri   = [['nama' => 'Pemasukan', 'warna' => '#9FD0FA', 'nilai' => [..]], ...]
 */
function grafik_batang($label, $seri, $lebar = 680, $tinggi = 270) {
    $pl = 52; $pr = 6; $pt = 14; $pb = 34;
    $semua = [];
    foreach ($seri as $s) $semua = array_merge($semua, $s['nilai']);
    $maks = nilai_maks(max(1, max($semua)));
    $iw = $lebar - $pl - $pr;
    $ih = $tinggi - $pt - $pb;
    $n = count($label);
    $gw = $iw / $n;
    $jarak = 5;
    $bw = min(30, ($gw * 0.72 - $jarak * (count($seri) - 1)) / count($seri));

    $svg = "<svg class=\"chart\" viewBox=\"0 0 $lebar $tinggi\" role=\"img\" aria-label=\"Grafik batang\">";
    for ($i = 0; $i <= 4; $i++) {
        $v = $maks / 4 * $i;
        $y = $pt + $ih - $ih * $i / 4;
        $garis = $i ? 'stroke="#E6EFF8" stroke-dasharray="3 4"' : 'stroke="#C8DBEE"';
        $svg .= "<line x1=\"$pl\" x2=\"" . ($lebar - $pr) . "\" y1=\"$y\" y2=\"$y\" $garis/>";
        $svg .= "<text x=\"" . ($pl - 10) . "\" y=\"" . ($y + 4) . "\" text-anchor=\"end\">" . ($i ? rp_singkat($v) : '0') . "</text>";
    }
    foreach ($label as $i => $lab) {
        $lebar_grup = $bw * count($seri) + $jarak * (count($seri) - 1);
        $x0 = $pl + $gw * $i + ($gw - $lebar_grup) / 2;
        foreach ($seri as $j => $s) {
            $v = $s['nilai'][$i] ?? 0;
            $h = max($v ? 3 : 0, $v / $maks * $ih);
            $x = round($x0 + $j * ($bw + $jarak), 1);
            $y = round($pt + $ih - $h, 1);
            $svg .= "<rect x=\"$x\" y=\"$y\" width=\"" . round($bw, 1) . "\" height=\"" . round($h, 1) . "\" rx=\"" . min(6, $bw / 3) . "\" fill=\"{$s['warna']}\">"
                  . "<title>" . h($s['nama'] . ' ' . $lab . ': ' . rupiah($v)) . "</title></rect>";
        }
        $svg .= "<text x=\"" . round($pl + $gw * $i + $gw / 2, 1) . "\" y=\"" . ($tinggi - 10) . "\" text-anchor=\"middle\">" . h($lab) . "</text>";
    }
    return $svg . '</svg>';
}

/**
 * Grafik donat.
 * $bagian = [['label' => 'Transport', 'nilai' => 120000, 'warna' => '#5DAEF2'], ...]
 */
function grafik_donat($bagian, $judul_tengah = 'Total', $ukuran = 190, $tebal = 30) {
    $total = array_sum(array_column($bagian, 'nilai'));
    $r = ($ukuran - $tebal) / 2;
    $keliling = 2 * M_PI * $r;
    $cx = $ukuran / 2;
    $offset = 0;
    $svg = "<svg width=\"$ukuran\" height=\"$ukuran\" viewBox=\"0 0 $ukuran $ukuran\" role=\"img\" aria-label=\"Grafik donat\">";
    $svg .= "<circle cx=\"$cx\" cy=\"$cx\" r=\"$r\" fill=\"none\" stroke=\"#EEF6FF\" stroke-width=\"$tebal\"/>";
    if ($total > 0) {
        foreach ($bagian as $b) {
            $panjang = $b['nilai'] / $total * $keliling;
            $isi = max(0, $panjang - 2);
            $svg .= "<circle cx=\"$cx\" cy=\"$cx\" r=\"$r\" fill=\"none\" stroke=\"{$b['warna']}\" stroke-width=\"$tebal\""
                  . " stroke-dasharray=\"" . round($isi, 2) . " " . round($keliling - $isi, 2) . "\" stroke-dashoffset=\"" . round(-$offset, 2) . "\""
                  . " transform=\"rotate(-90 $cx $cx)\"><title>" . h($b['label'] . ': ' . rupiah($b['nilai'])) . "</title></circle>";
            $offset += $panjang;
        }
    }
    $svg .= "<text x=\"$cx\" y=\"" . ($cx - 4) . "\" text-anchor=\"middle\" class=\"donut-label\">" . h($judul_tengah) . "</text>";
    $svg .= "<text x=\"$cx\" y=\"" . ($cx + 15) . "\" text-anchor=\"middle\" class=\"donut-value\">" . rp_singkat($total) . "</text>";
    return $svg . '</svg>';
}

// ambil 3 kategori terbesar, sisanya digabung menjadi "Lainnya"
function bagian_teratas($data, $n = 3) {
    $hasil = [];
    $sisa = 0;
    foreach ($data as $i => $d) {
        if ($i < $n) $hasil[] = ['label' => $d['nama_kategori'], 'nilai' => (float)$d['total'], 'warna' => warna_kategori($d['nama_kategori'])];
        else $sisa += $d['total'];
    }
    if ($sisa > 0) {
        $ada = false;
        foreach ($hasil as &$h) {
            if ($h['label'] == 'Lainnya') { $h['nilai'] += $sisa; $ada = true; }
        }
        unset($h);
        if (!$ada) $hasil[] = ['label' => 'Lainnya', 'nilai' => $sisa, 'warna' => '#C3D6EA'];
    }
    return $hasil;
}

// legenda kategori di bawah donat
function legenda_kategori($bagian) {
    $total = array_sum(array_column($bagian, 'nilai')) ?: 1;
    $html = '<ul class="cat-list">';
    foreach ($bagian as $b) {
        $html .= '<li><span><i style="background:' . $b['warna'] . '"></i>' . h($b['label']) . '</span>'
               . '<span><b>' . round($b['nilai'] / $total * 100) . '%</b> <span class="muted small">· ' . rupiah($b['nilai']) . '</span></span></li>';
    }
    return $html . '</ul>';
}
?>
