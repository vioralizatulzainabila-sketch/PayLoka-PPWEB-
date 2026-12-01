<?php
include 'includes/data.php';
include 'includes/fungsi.php';
include 'includes/header.php';
?>
<main class="wadah">
  <section class="kasir">
    <div class="kiri">
      <div class="toolbar">
        <input type="search" id="cari" placeholder="Cari nama atau kode produk">
        <div class="chips">
          <button type="button" class="chip aktif" data-kat="Semua">✨ Semua</button>
          <?php foreach ($kategoriInfo as $namaKat => $info): ?>
            <button type="button" class="chip" data-kat="<?= e($namaKat) ?>"><?= $info[0] ?> <?= e($namaKat) ?></button>
          <?php endforeach; ?>
        </div>
      </div>

      <p class="hitung-produk" id="hitung-produk"><?= count($produk) ?> produk</p>
      <div class="daftar-produk">
        <?php foreach ($produk as $p): $st = statusStok($p['stok']); ?>
          <article class="kartu" style="--a:<?= e($kategoriInfo[$p['kategori']][1] ?? '#0E6B5C') ?>" data-kode="<?= e($p['kode']) ?>" data-nama="<?= e($p['nama']) ?>"
                   data-harga="<?= $p['harga'] ?>" data-stok="<?= $p['stok'] ?>" data-kat="<?= e($p['kategori']) ?>"
                   data-cari="<?= e(strtolower($p['nama'] . ' ' . $p['kode'])) ?>">
            <div class="kartu-atas">
              <span class="ikon"><?= $p['ikon'] ?></span>
              <span class="badge"><?= e($p['kategori']) ?></span>
            </div>
            <h3 class="nama"><?= e($p['nama']) ?></h3>
            <p class="kode"><?= e($p['kode']) ?> &middot; per <?= e($p['satuan']) ?></p>
            <p class="harga"><?= formatRupiah($p['harga']) ?></p>
            <p class="stok stok-<?= $st ?>">
              <?= $st === 'habis' ? 'Stok habis' : ($st === 'menipis' ? 'Stok menipis: ' . $p['stok'] : 'Stok ' . $p['stok']) ?>
            </p>
            <div class="qty">
              <button type="button" class="kurang" aria-label="Kurangi <?= e($p['nama']) ?>">-</button>
              <span class="jumlah">0</span>
              <button type="button" class="tambah" aria-label="Tambah <?= e($p['nama']) ?>" <?= $st === 'habis' ? 'disabled' : '' ?>>+</button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <p id="kosong" hidden>Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>
    </div>

    <aside class="ringkasan" id="ringkasan">
      <h2>Ringkasan belanja</h2>
      <div id="daftar-belanja"><p class="kosong-teks">Belum ada produk dipilih.</p></div>
      <p class="baris abu"><span>Subtotal</span><span id="sub">Rp0</span></p>
      <p class="baris abu"><span>Diskon <?= $toko['diskon_persen'] ?>% (min. <?= formatRupiah($toko['diskon_min']) ?>)</span><span id="dis">-Rp0</span></p>
      <p class="baris abu"><span>PPN <?= $toko['ppn'] ?>%</span><span id="ppn">Rp0</span></p>
      <p class="baris total"><span>Total</span><span id="tot">Rp0</span></p>

      <form id="form-bayar" method="post" action="struk.php">
        <input type="hidden" name="items" id="items">
        <label for="kasir">Nama kasir yang jaga</label>
        <input type="text" name="kasir" id="kasir" maxlength="40" placeholder="Contoh: Sari" required>
        <label>Metode pembayaran</label>
        <div class="metode-pilih">
          <?php foreach ($metode as $i => $m): ?>
            <label><input type="radio" name="metode" value="<?= e($m) ?>" <?= $i === 0 ? 'checked' : '' ?>><span><?= e($m) ?></span></label>
          <?php endforeach; ?>
        </div>

        <div id="panel-tunai" class="panel-bayar">
          <label for="bayar">Uang dibayar</label>
          <input type="number" name="bayar" id="bayar" min="0" placeholder="0">
          <div class="cepat" id="cepat"></div>
        </div>

        <div id="panel-qris" class="panel-bayar" hidden>
          <div class="qr-kotak"><div id="qr"></div></div>
          <p class="qr-nominal" id="qr-nominal">Rp0</p>
          <p class="kecil"><?= e($qris['merchant']) ?> &middot; NMID <?= e($qris['nmid']) ?></p>
          <p class="kecil">Scan dengan e-wallet atau mobile banking. Berlaku <b id="qr-timer">--:--</b></p>
          <button type="button" id="qr-ulang" class="tombol-kecil" hidden>Buat ulang kode</button>
        </div>

        <div id="panel-transfer" class="panel-bayar" hidden>
          <label for="bank">Bank tujuan</label>
          <select name="bank" id="bank">
            <?php foreach ($bank as $b): ?><option><?= e($b['nama']) ?></option><?php endforeach; ?>
          </select>
          <div class="rek">
            <p class="kecil">Nomor rekening</p>
            <p class="rek-no"><span id="rek-no">-</span><button type="button" id="salin-rek">Salin</button></p>
            <p class="kecil">Atas nama <b id="rek-nama">-</b></p>
            <p class="kecil" style="margin-top:10px">Nominal transfer</p>
            <p class="rek-no"><span id="rek-nominal">Rp0</span><button type="button" id="salin-nom">Salin</button></p>
          </div>
        </div>

        <div id="konfirmasi" hidden>
          <label class="konfirmasi"><input type="checkbox" id="terima"> Pembayaran sudah diterima</label>
        </div>
        <p id="pesan" role="status"></p>
        <button type="submit" id="tombol-bayar" class="tombol-bayar" disabled>Bayar dan cetak struk</button>
        <button type="button" id="kosongkan" class="tombol-teks">Kosongkan keranjang</button>
      </form>
    </aside>
  </section>
</main>

<a href="#ringkasan" class="bar-total"><span id="bar-item">0 item</span><b id="bar-total">Rp0</b></a>

<script>
const CFG = <?= json_encode(['diskon_min' => $toko['diskon_min'], 'diskon_persen' => $toko['diskon_persen'], 'ppn' => $toko['ppn'], 'merchant' => $qris['merchant'], 'nmid' => $qris['nmid'], 'batas_menit' => $qris['batas_menit'], 'bank' => $bank]) ?>;
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<?php $pakaiJs = true; include 'includes/footer.php'; ?>