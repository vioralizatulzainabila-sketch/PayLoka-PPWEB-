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
          <div class="kartu" style="--a:<?= e($kategoriInfo[$p['kategori']][1] ?? '#12355B') ?>" data-kode="<?= e($p['kode']) ?>" data-nama="<?= e($p['nama']) ?>"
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

      <form id="form-bayar" method="post" action="struk.php">
        <input type="hidden" name="items" id="items">

        <label for="kasir">Nama Kasir</label>
        <input type="text" name="kasir" id="kasir" maxlength="40" placeholder="Contoh: Sari" required>

        <label>Metode Pembayaran</label>
        <div class="metode-pilih">
          <?php foreach ($metode as $i => $m): ?>
            <label>
              <input type="radio" name="metode" value="<?= e($m) ?>" <?= $i === 0 ? 'checked' : '' ?>>
              <span><?= e($m) ?></span>
            </label>
          <?php endforeach; ?>
        </div>

        <!-- Tunai -->
        <div id="panel-tunai">
          <label for="bayar">Uang Dibayar</label>
          <input type="number" name="bayar" id="bayar" min="0" placeholder="0">
          <div class="cepat" id="cepat"></div>
        </div>

        <!-- QRIS -->
        <div id="panel-qris" hidden>
          <div class="qr-kotak"><div id="qr"></div></div>
          <p class="qr-nominal" id="qr-nominal">Rp0</p>
          <p class="kecil"><?= e($qris['merchant']) ?> &middot; NMID <?= e($qris['nmid']) ?></p>
          <p class="kecil">Berlaku <b id="qr-timer">--:--</b></p>
          <button type="button" id="qr-ulang" class="tombol-kecil" hidden>Buat ulang kode</button>
        </div>

        <!-- Transfer -->
        <div id="panel-transfer" hidden>
          <label for="bank">Pilih Bank</label>
          <select name="bank" id="bank">
            <?php foreach ($bank as $b): ?>
              <option><?= e($b['nama']) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="rek">
            <p class="kecil">Nomor rekening</p>
            <p class="rek-no"><span id="rek-no">-</span><button type="button" id="salin-rek">Salin</button></p>
            <p class="kecil">a.n. <b id="rek-nama">-</b></p>
            <p class="kecil" style="margin-top:8px">Nominal</p>
            <p class="rek-no"><span id="rek-nominal">Rp0</span><button type="button" id="salin-nom">Salin</button></p>
          </div>
        </div>

        <div id="konfirmasi" hidden>
          <label class="konfirmasi">
            <input type="checkbox" id="terima"> Pembayaran sudah diterima
          </label>
        </div>

        <p id="pesan"></p>

        <button type="submit" id="tombol-bayar" class="tombol-bayar" disabled>Bayar dan Cetak Struk</button>
        <button type="button" id="kosongkan" class="tombol-teks">Kosongkan keranjang</button>
      </form>
    </aside>
  </div>
</main>

<a href="#ringkasan" class="bar-total">
  <span id="bar-item">0 item</span>
  <b id="bar-total">Rp0</b>
</a>

<script>
const CFG = <?= json_encode([
  'diskon_min' => $toko['diskon_min'],
  'diskon_persen' => $toko['diskon_persen'],
  'ppn' => $toko['ppn'],
  'merchant' => $qris['merchant'],
  'nmid' => $qris['nmid'],
  'batas_menit' => $qris['batas_menit'],
  'bank' => $bank,
]) ?>;
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<?php $pakaiJs = true; include 'includes/footer.php'; ?>