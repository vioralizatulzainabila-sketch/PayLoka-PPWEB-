<?php
require 'includes/mulai.php';

$halaman = 'kasir';
$judul = 'PayLoka - Kasir';
$skrip = ['keranjang.js', 'pembayaran.js'];

include 'includes/header.php';
?>

<main class="container">
  <div class="layout">

    <section class="products-panel">
      <input type="search" id="cari" class="search-input" placeholder="Cari nama atau kode produk...">

      <div class="chips">
        <button type="button" class="chip aktif" data-kat="Semua">Semua</button>
        <?php foreach ($kategori as $nama => $info): ?>
          <button type="button" class="chip" data-kat="<?= e($nama) ?>"><?= $info[0] ?> <?= e($nama) ?></button>
        <?php endforeach; ?>
      </div>

      <p class="product-count" id="hitung-produk"><?= count($produk) ?> produk</p>

      <div class="product-grid">
        <?php foreach ($produk as $p) { include 'includes/kartu_produk.php'; } ?>
      </div>

      <p id="kosong" class="kosong-cari" hidden>Produk tidak ditemukan.</p>
    </section>

    <aside class="cart-panel" id="ringkasan">
      <h2>Keranjang Belanja</h2>
      <?php include 'includes/ringkasan.php'; ?>

      <form id="form-bayar" method="post" action="struk.php">
        <?php include 'includes/form_bayar.php'; ?>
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
    'diskon_min'    => $toko['diskon_min'],
    'diskon_persen' => $toko['diskon_persen'],
    'ppn'           => $toko['ppn'],
    'merchant'      => $qris['merchant'],
    'nmid'          => $qris['nmid'],
    'batas_menit'   => $qris['batas_menit'],
    'bank'          => $bank,
]) ?>;
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<?php include 'includes/footer.php'; ?>