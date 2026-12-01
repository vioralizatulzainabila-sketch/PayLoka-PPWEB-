<?php
$toko = [
    'nama' => 'Toko Serba Ada Berkah Jaya',
    'slogan' => 'Semua kebutuhan harian, lengkap dalam satu toko',
    'alamat' => 'Jl. Raya Merdeka No. 45, Malang',
    'telp' => '0812-3456-7890',
    'ppn' => 11,
    'diskon_min' => 100000,
    'diskon_persen' => 10,
];

$metode = ['Tunai', 'QRIS', 'Transfer'];

$bank = [
    ['nama' => 'BCA', 'rekening' => '1234567890', 'atas_nama' => 'Toko Berkah Jaya'],
    ['nama' => 'BRI', 'rekening' => '0987654321012', 'atas_nama' => 'Toko Berkah Jaya'],
    ['nama' => 'Mandiri', 'rekening' => '1400012345678', 'atas_nama' => 'Toko Berkah Jaya'],
    ['nama' => 'BNI', 'rekening' => '0123456789', 'atas_nama' => 'Toko Berkah Jaya'],
];

$qris = ['merchant' => 'TOKO BERKAH JAYA', 'nmid' => 'ID1023456789012', 'batas_menit' => 5];

// kategori => [ikon, warna]
$kategoriInfo = [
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

// Data ditulis ringkas: kategori|nama|satuan|harga|stok|ikon
// lalu diubah menjadi array produk lengkap (kode dibuat otomatis).
$daftar = <<<'DATA'
Sembako|Beras Premium 5 kg|karung|72000|8|🍚
Sembako|Gula Pasir 1 kg|kg|17000|25|🧂
Sembako|Minyak Goreng 1 L|botol|18000|20|🥫
Sembako|Telur Ayam|kg|28000|15|🥚
Sembako|Tepung Terigu 1 kg|bungkus|13000|18|🌾
Sembako|Kecap Manis 275 ml|botol|14000|16|🍶
Makanan|Indomie Goreng|bungkus|3500|40|🍜
Makanan|Mie Soto Instan|bungkus|3300|35|🍲
Makanan|Roti Tawar|bungkus|15000|12|🍞
Makanan|Sarden Kaleng|kaleng|11000|14|🐟
Makanan|Nugget Ayam 250 g|bungkus|28000|9|🍗
Makanan|Bubur Instan|sachet|4500|30|🥣
Minuman|Teh Botol|botol|5000|30|🍵
Minuman|Air Mineral 600 ml|botol|3000|50|💧
Minuman|Kopi Sachet|sachet|2000|60|☕
Minuman|Susu UHT 1 L|kotak|18000|6|🥛
Minuman|Minuman Isotonik|botol|7000|24|🥤
Minuman|Jus Jeruk|botol|6500|18|🍊
Snack|Keripik Singkong|bungkus|9000|18|🥔
Snack|Biskuit Cokelat|bungkus|8000|22|🍪
Snack|Wafer Cokelat|bungkus|2500|0|🍫
Snack|Permen Mint|bungkus|2000|45|🍬
Snack|Kacang Garing|bungkus|7000|20|🥜
Snack|Es Krim Cone|buah|5000|12|🍦
Bayi|Susu Formula 400 g|kaleng|85000|7|🍼
Bayi|Popok Bayi M|pak|65000|10|👶
Bayi|Bubur Bayi|kotak|9000|20|🥣
Bayi|Tisu Basah|pak|15000|25|🧻
Bayi|Sabun Bayi|botol|18000|12|🛁
Bayi|Minyak Telon|botol|16000|15|🌿
Perawatan|Sabun Mandi|batang|4500|20|🧼
Perawatan|Sampo 170 ml|botol|22000|14|🧴
Perawatan|Pasta Gigi|tube|12000|5|🪥
Perawatan|Sikat Gigi|buah|8000|30|🦷
Perawatan|Deodoran|botol|19000|11|🌸
Perawatan|Sabun Cuci Muka|tube|24000|9|💦
Kebersihan|Deterjen 800 g|bungkus|19000|10|🧺
Kebersihan|Sabun Cuci Piring|botol|9000|24|🍽️
Kebersihan|Pembersih Lantai|botol|16000|13|🧹
Kebersihan|Tisu Gulung|pak|14000|28|🧻
Kebersihan|Kantong Sampah|pak|8000|19|🗑️
Kebersihan|Spons Cuci|buah|5000|40|🧽
Kesehatan|Paracetamol|strip|5000|40|💊
Kesehatan|Vitamin C|botol|14000|16|🍊
Kesehatan|Plester Luka|kotak|6000|30|🩹
Kesehatan|Minyak Kayu Putih|botol|15000|12|🌿
Kesehatan|Masker Medis|kotak|10000|25|😷
Kesehatan|Hand Sanitizer|botol|12000|8|🧴
Alat Tulis|Buku Tulis|buah|5000|60|📓
Alat Tulis|Pulpen|buah|3000|80|🖊️
Alat Tulis|Pensil 2B|buah|2500|70|✏️
Alat Tulis|Penggaris 30 cm|buah|4000|35|📏
Alat Tulis|Lakban|buah|9000|22|📦
Alat Tulis|Gunting|buah|12000|15|✂️
Elektronik|Baterai AA 2 pcs|pak|8000|33|🔋
Elektronik|Lampu LED 9 W|buah|18000|21|💡
Elektronik|Kabel Charger|buah|25000|17|🔌
Elektronik|Earphone|buah|30000|9|🎧
Elektronik|Senter LED|buah|20000|11|🔦
Elektronik|Power Bank 10000 mAh|buah|120000|4|📱
DATA;

$produk = [];
$urut = [];
foreach (explode("\n", trim($daftar)) as $baris) {
    [$kat, $nama, $satuan, $harga, $stok, $ikon] = explode('|', trim($baris));
    $urut[$kat] = ($urut[$kat] ?? 0) + 1;
    $produk[] = [
        'kode' => strtoupper(substr($kat, 0, 3)) . '-' . str_pad($urut[$kat], 3, '0', STR_PAD_LEFT),
        'nama' => $nama,
        'kategori' => $kat,
        'satuan' => $satuan,
        'harga' => (int) $harga,
        'stok' => (int) $stok,
        'ikon' => $ikon,
    ];
}