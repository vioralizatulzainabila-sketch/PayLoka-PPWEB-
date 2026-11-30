<?php
date_default_timezone_set('Asia/Jakarta');

function e($teks) { return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8'); }
function formatRupiah($n) { return 'Rp' . number_format($n, 0, ',', '.'); }
function hitungDiskon($subtotal, $toko) {
    return $subtotal >= $toko['diskon_min'] ? round($subtotal * $toko['diskon_persen'] / 100) : 0;
}
function hitungPpn($dasar, $toko) { return round($dasar * $toko['ppn'] / 100); }
function hitungKembalian($bayar, $total) { return $bayar - $total; }
function nomorTransaksi() { return 'TRX-' . date('Ymd-His'); }
function statusStok($stok) { return $stok <= 0 ? 'habis' : ($stok <= 10 ? 'menipis' : 'aman'); }