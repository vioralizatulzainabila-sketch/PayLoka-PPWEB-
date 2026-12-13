<?php
date_default_timezone_set('Asia/Jakarta');

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function formatRupiah($angka)
{
    return 'Rp' . number_format($angka, 0, ',', '.');
}

function statusStok($stok, $batas)
{
    if ($stok <= 0) return 'habis';
    return $stok <= $batas ? 'menipis' : 'aman';
}

// Mengembalikan diskon, ppn, dan total dari subtotal
function hitungTagihan($subtotal, $toko)
{
    $diskon = 0;
    if ($subtotal >= $toko['diskon_min']) {
        $diskon = (int) round($subtotal * $toko['diskon_persen'] / 100);
    }
    $ppn = (int) round(($subtotal - $diskon) * $toko['ppn'] / 100);

    return [
        'diskon' => $diskon,
        'ppn'    => $ppn,
        'total'  => $subtotal - $diskon + $ppn,
    ];
}

function nomorTransaksi()
{
    return 'TRX-' . date('Ymd-His') . '-' . rand(10, 99);
}