<?php
include 'includes/data.php';
include 'includes/fungsi.php';
$judul = 'PayLoka - Kasir';
include 'includes/header.php';
?>

<main class="container">
  <div class="layout">

    <!-- ===== PANEL PRODUK ===== -->
    <section class="products-panel">
      <input type="search" id="cari" class="search-input" placeholder="Cari nama atau kode produk...">

      <div class="chips">
        <button type="button" class="chip aktif" data-kat="Semua">Semua</button>
        <?php foreach ($kategoriInfo as $namaKat => $info): ?>
          <button type="button" class="chip" data-kat="<?= e($namaKat) ?>">
            <?= $info[0] ?> <?= e($namaKat) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <p class="product-count" id="hitung-produk"><?= count($produk) ?> produk</p>

      <div class="product-grid">
        <?php foreach ($produk as $p): $st = statusStok($p['stok']); ?>
          <div class="kartu" style="--a:<?= e($kategoriInfo[$p['kategori']][1] ?? '#12355B') ?>"
               data-kode="<?= e($p['kode']) ?>" data-nama="<?= e($p['nama']) ?>"
               data-harga="<?= $p['harga'] ?>" data-stok="<?= $p['stok'] ?>"
               data-kat="<?= e($p['kategori']) ?>"
               data-cari="<?= e(strtolower($p['nama'] . ' ' . $p['kode'])) ?>">
            <div class="kartu-top">
              <span class="kartu-ikon"><?= $p['ikon'] ?></span>
              <span class="kartu-badge"><?= e($p['kategori']) ?></span>
            </div>
            <h3 class="kartu-nama"><?= e($p['nama']) ?></h3>
            <p class="kartu-kode"><?= e($p['kode']) ?> &middot; <?= e($p['satuan']) ?></p>
            <p class="kartu-harga"><?= formatRupiah($p['harga']) ?></p>
            <p class="kartu-stok <?= $st === 'menipis' ? 'menipis' : ($st === 'habis' ? 'habis' : '') ?>">
              <?= $st === 'habis' ? 'Stok habis' : 'Stok: ' . $p['stok'] ?>
            </p>
            <div class="qty-ctrl">
              <button type="button" class="kurang">−</button>
              <span class="jumlah">0</span>
              <button type="button" class="tambah" <?= $st === 'habis' ? 'disabled' : '' ?>>+</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <p id="kosong" hidden style="text-align:center;color:#6b7280;padding:30px 0;">Produk tidak ditemukan.</p>
    </section>

    <!-- ===== PANEL KERANJANG ===== -->
    <aside class="cart-panel" id="ringkasan">
      <h2>Keranjang Belanja</h2>

      <div id="daftar-belanja">
        <p class="kosong-teks">Belum ada produk dipilih.</p>
      </div>

      <div class="cart-totals">
        <div class="baris abu"><span>Subtotal</span><span id="sub">Rp0</span></div>
        <div class="baris abu"><span>Diskon <?= $toko['diskon_persen'] ?>% (min. <?= formatRupiah($toko['diskon_min']) ?>)</span><span id="dis">-Rp0</span></div>
        <div class="baris abu"><span>PPN <?= $toko['ppn'] ?>%</span><span id="ppn">Rp0</span></div>
        <div class="baris total"><span>Total</span><span id="tot">Rp0</span></div>
      </div>

      <form id="form-bayar" met