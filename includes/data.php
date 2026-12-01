<?php
$toko = [
    'nama' => 'Warung Bu Sari',
    'alamat' => 'Jl. Merdeka No. 12, Malang',
    'telp' => '0812-3456-7890',
    'kasir' => 'Sari',
    'ppn' => 11,
    'diskon_min' => 100000,
    'diskon_persen' => 10,
];
$metode = ['Tunai', 'QRIS', 'Transfer'];
$produk = [
    ['kode'=>'MKN-001','nama'=>'Indomie Goreng','kategori'=>'Makanan','satuan'=>'bungkus','harga'=>3500,'stok'=>40,'ikon'=>'🍜'],
    ['kode'=>'MKN-002','nama'=>'Roti Tawar','kategori'=>'Makanan','satuan'=>'bungkus','harga'=>15000,'stok'=>12,'ikon'=>'🍞'],
    ['kode'=>'MKN-003','nama'=>'Telur Ayam','kategori'=>'Makanan','satuan'=>'kg','harga'=>28000,'stok'=>15,'ikon'=>'🥚'],
    ['kode'=>'MKN-004','nama'=>'Beras 5 kg','kategori'=>'Makanan','satuan'=>'karung','harga'=>72000,'stok'=>8,'ikon'=>'🍚'],
    ['kode'=>'MKN-005','nama'=>'Minyak Goreng 1 L','kategori'=>'Makanan','satuan'=>'botol','harga'=>18000,'stok'=>20,'ikon'=>'🥫'],
    ['kode'=>'MKN-006','nama'=>'Gula Pasir','kategori'=>'Makanan','satuan'=>'kg','harga'=>17000,'stok'=>25,'ikon'=>'🧂'],
    ['kode'=>'MNM-001','nama'=>'Teh Botol','kategori'=>'Minuman','satuan'=>'botol','harga'=>5000,'stok'=>30,'ikon'=>'🍵'],
    ['kode'=>'MNM-002','nama'=>'Air Mineral 600 ml','kategori'=>'Minuman','satuan'=>'botol','harga'=>3000,'stok'=>50,'ikon'=>'💧'],
    ['kode'=>'MNM-003','nama'=>'Kopi Sachet','kategori'=>'Minuman','satuan'=>'sachet','harga'=>2000,'stok'=>60,'ikon'=>'☕'],
    ['kode'=>'MNM-004','nama'=>'Susu UHT 1 L','kategori'=>'Minuman','satuan'=>'kotak','harga'=>18000,'stok'=>6,'ikon'=>'🥛'],
    ['kode'=>'SNK-001','nama'=>'Keripik Singkong','kategori'=>'Snack','satuan'=>'bungkus','harga'=>9000,'stok'=>18,'ikon'=>'🥔'],
    ['kode'=>'SNK-002','nama'=>'Biskuit Cokelat','kategori'=>'Snack','satuan'=>'bungkus','harga'=>8000,'stok'=>22,'ikon'=>'🍪'],
    ['kode'=>'SNK-003','nama'=>'Wafer Cokelat','kategori'=>'Snack','satuan'=>'bungkus','harga'=>2500,'stok'=>0,'ikon'=>'🍫'],
    ['kode'=>'KBT-001','nama'=>'Sabun Mandi','kategori'=>'Kebutuhan','satuan'=>'batang','harga'=>4500,'stok'=>20,'ikon'=>'🧼'],
    ['kode'=>'KBT-002','nama'=>'Deterjen 800 g','kategori'=>'Kebutuhan','satuan'=>'bungkus','harga'=>19000,'stok'=>10,'ikon'=>'🧺'],
    ['kode'=>'KBT-003','nama'=>'Pasta Gigi','kategori'=>'Kebutuhan','satuan'=>'tube','harga'=>12000,'stok'=>5,'ikon'=>'🪥'],
];
$bank = [
    ['nama' => 'BCA', 'rekening' => '1234567890', 'atas_nama' => 'Warung Bu Sari'],
    ['nama' => 'BRI', 'rekening' => '0987654321012', 'atas_nama' => 'Warung Bu Sari'],
    ['nama' => 'Mandiri', 'rekening' => '1400012345678', 'atas_nama' => 'Warung Bu Sari'],
    ['nama' => 'BNI', 'rekening' => '0123456789', 'atas_nama' => 'Warung Bu Sari'],
];
$qris = ['merchant' => 'WARUNG BU SARI', 'nmid' => 'ID1023456789012', 'batas_menit' => 5];