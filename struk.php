<?php
require 'includes/mulai.php';

// Setelah bayar: simpan transaksi, lalu pindah ke halaman struk
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baru = buatTransaksi($_POST, $produk, $toko, $metode, $bank);

    if ($baru) {
        simpanTransaksi($baru, $produk);
        header('Location: struk.php?id=' . $baru['id']);
    } else {
        header('Location: index.php');
    }
    exit;
}

$trx = cariTransaksi($_GET['id'] ?? '');
if (!$trx) {
    header('Location: index.php');
    exit;
}

$judul = 'Struk ' . $trx['id'];
$tanpaTopbar = true;
include 'includes/header.php';
?>

<main class="container">
  <article class="struk">
    <h2><?= e($toko['nama']) ?></h2>
    <p class="tengah"><?= e($toko['alamat']) ?></p>
    <p class="tengah">Telp <?= e($toko['telp']) ?></p>
    <hr>

    <p class="baris"><span>No.</span><span><?= e($trx['id']) ?></span></p>
    <p class="baris"><span>Tanggal</span><span><?= date('d/m/Y H:i', strtotime($trx['waktu'])) ?></span></p>
    <p class="baris"><span>Kasir</span><span><?= e($trx['kasir']) ?></span></p>
    <hr>

    <?php foreach ($trx['baris'] as $b): ?>
      <p class="nama-item"><?= e($b['nama']) ?> <small>(<?= e($b['kode']) ?>)</small></p>
      <p class="baris">
        <span><?= $b['jumlah'] ?> x <?= formatRupiah($b['harga']) ?></span>
        <span><?= formatRupiah($b['harga'] * $b['jumlah']) ?></span>
      </p>
    <?php endforeach; ?>
    <hr>

    <p class="baris"><span>Jumlah item</span><span><?= $trx['item'] ?></span></p>
    <p class="baris"><span>Subtotal</span><span><?= formatRupiah($trx['subtotal']) ?></span></p>
    <p class="baris"><span>Diskon</span><span>-<?= formatRupiah($trx['diskon']) ?></span></p>
    <p class="baris"><span>PPN <?= $toko['ppn'] ?>%</span><span><?= formatRupiah($trx['ppn']) ?></span></p>
    <p class="baris besar"><span>Total</span><span><?= formatRupiah($trx['total']) ?></span></p>
    <p class="baris">
      <span>Bayar (<?= e($trx['metode'] . ($trx['bank'] ? ' ' . $trx['bank'] : '')) ?>)</span>
      <span><?= formatRupiah($trx['bayar']) ?></span>
    </p>
    <?php if ($trx['ref']): ?>
      <p class="baris"><span>Ref</span><span><?= e($trx['ref']) ?></span></p>
    <?php endif; ?>
    <p class="baris besar"><span>Kembali</span><span><?= formatRupiah($trx['kembali']) ?></span></p>
    <hr>

    <p class="tengah">Terima kasih, datang lagi!</p>

    <div class="aksi">
      <button type="button" onclick="window.print()">Cetak</button>
      <a href="index.php">Transaksi Baru</a>
    </div>
  </article>
</main>

<?php include 'includes/footer.php'; ?>