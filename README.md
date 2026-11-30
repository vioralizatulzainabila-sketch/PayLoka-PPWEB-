# PayLoka: Aplikasi Kasir Digital untuk UMKM

Proyek akhir mata kuliah Pemrograman Web, **Kelompok 11**.

| Nama | NIM |
|------|-----|
| Viora Lizatul Zainabila | 25076071 |
| Restia Afdela Putri | 25076064 |

## Deskripsi
PayLoka adalah aplikasi kasir berbasis web untuk membantu pedagang kecil mencatat transaksi tanpa salah hitung. Kasir memilih produk dan jumlahnya, lalu sistem menghitung subtotal, diskon, total, dan kembalian secara otomatis, kemudian menampilkan struk.

## Fitur
- Daftar produk dari array PHP (nama, harga, stok)
- Tombol tambah dan kurang jumlah, dibatasi sesuai stok
- Ringkasan belanja otomatis dengan JavaScript
- Diskon 10% untuk belanja minimal Rp100.000
- Validasi uang bayar dan hitung kembalian
- Halaman struk yang dihitung ulang oleh PHP, bisa dicetak

## Teknologi
HTML, CSS, JavaScript, PHP (tanpa database)

## Struktur Folder
​```
PayLoka-PPWEB-/
├── index.php         halaman kasir
├── struk.php         halaman struk
├── includes/         header, footer, data produk, fungsi
├── css/style.css     tampilan
├── js/script.js      logika di browser
└── docs/             foto rancangan
​```

## Cara Menjalankan
1. Pasang XAMPP, lalu jalankan Apache
2. Clone repo ke folder `C:\xampp\htdocs`
3. Buka `localhost/PayLoka-PPWEB-/` di browser

## Rancangan
![Rancangan 1](docs/rancangan-1.jpeg)
![Rancangan 2](docs/rancangan-2.jpeg)