<?php
date_default_timezone_set('Asia/Jakarta');

function formatRupiah($angka) {
    return 'Rp' . number_format($angka, 0, ',', '.');
}

function hitungDiskon($subtotal) {
    return $subtotal >= 100000 ? $subtotal * 0.1 : 0;
}

function hitungKembalian($bayar, $total) {
    return $bayar - $total;
}
?>