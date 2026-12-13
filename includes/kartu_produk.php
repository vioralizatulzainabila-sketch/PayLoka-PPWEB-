<?php
$status = statusStok($p['stok'], $toko['stok_menipis']);
$warna = $kategori[$p['kategori']][1] ?? '#12355B';
?>
<div class="kartu" style="--a:<?= e($warna) ?>"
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
  <p class="kartu-stok <?= $status === 'aman' ? '' : $status ?>">
    <?= $status === 'habis' ? 'Stok habis' : 'Stok: ' . $p['stok'] ?>
  </p>

  <div class="qty-ctrl">
    <button type="button" class="kurang">−</button>
    <span class="jumlah">0</span>
    <button type="button" class="tambah" <?= $status === 'habis' ? 'disabled' : '' ?>>+</button>
  </div>
</div>