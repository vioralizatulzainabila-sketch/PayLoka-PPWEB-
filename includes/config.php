<?php
$toko = [
    'nama'          => 'Toko Serba Ada Berkah Jaya',
    'alamat'        => 'Jl. Raya Merdeka No. 45',
    'telp'          => '0812-3456-7890',
    'ppn'           => 11,
    'diskon_min'    => 100000,
    'diskon_persen' => 10,
    'stok_menipis'  => 10,
];

$metode = ['Tunai', 'QRIS', 'Transfer'];

$bank = [
    ['nama' => 'BCA',     'rekening' => '1234567890',    'atas_nama' => 'Toko Berkah Jaya'],
    ['nama' => 'BRI',     'rekening' => '0987654321012', 'atas_nama' => 'Toko Berkah Jaya'],
    ['nama' => 'Mandiri', 'rekening' => '1400012345678', 'atas_nama' => 'Toko Berkah Jaya'],
    ['nama' => 'BNI',     'rekening' => '0123456789',    'atas_nama' => 'Toko Berkah Jaya'],
];

$qris = [
    'merchant'    => 'TOKO BERKAH JAYA',
    'nmid'        => 'ID1023456789012',
    'batas_menit' => 5,
];

// kategori => [ikon, warna]
$kategori = [
    'Sembako'    => ['🌾', '#E0A100'],
    'Makanan'    => ['🍜', '#E8623F'],
    'Minuman'    => ['🥤', '#1E88C8'],
    'Snack'      => ['🍪', '#8E5BC7'],
    'Bayi'       => ['🍼', '#E26DA0'],
    'Perawatan'  => ['🧴', '#12A38E'],
    'Kebersihan' => ['🧺', '#3FA34D'],
    'Kesehatan'  => ['💊', '#D9453D'],
    'Alat Tulis' => ['✏️', '#3B5BDB'],
    'Elektronik' => ['🔌', '#5C6B7A'],
];