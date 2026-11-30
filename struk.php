<?php
include 'includes/data.php';
include 'includes/fungsi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$items = json_decode($_POST['items'] ?? '[]', true);
$bayar = (int) ($_POST['bayar'] ?? 0);

$baris = [];
$subtotal = 0;

foreach ($items as $item) {
    foreach ($produk as $p) {
        if ($p['nama'] === $item['nama']) {
            $jumlah = max(0, min((int) $item['jumlah'], $p['stok']));
            if ($jumlah > 0) {
                $jumlahHarga = $p['harga'] * $jumlah;
                $baris[] = [
                    'nama'   => $p['nama'],
                    'harga'  => $p['harga'],
                    'jumlah' => $jumlah,
                    'total'  => $jumlahHarga,
                ];
                $subtotal += $jumlahHarga;
            }
        }
    }
}

$diskon = hitungDiskon($subtotal);
$total = $subtotal - $diskon;
$kembalian = hitungKembalian($bayar, $total);

if (count($baris) === 0 || $bayar < $total) {
    header('Location: index.php');
    exit;
}

include 'includes/header.php';
?>

<main class="wadah">
  <div class="struk">
    <h2>PayLoka</h2>
    <p class="tengah">Warung Contoh</p>
    <p class="tengah"><?= date('d/m/Y H:i') ?></p>
    <hr>

    <?php foreach ($baris as $b): ?>
      <p class="nama-item"><?= $b['nama'] ?></p>
      <p class="baris">
        <span><?= $b['jumlah'] ?> x <?= formatRupiah($b['harga']) ?></span>
        <span><?= formatRupiah($b['total']) ?></span>
      </p>
    <?php endforeach; ?>

    <hr>
    <p class="baris"><span>Subtotal</span><span><?= formatRupiah($subtotal) ?></span></p>
    <p class="baris"><span>Diskon</span><span>-<?= formatRupiah($diskon) ?></span></p>
    <p class="baris total"><span>Total</span><span><?= formatRupiah($total) ?></span></p>
    <p class="baris"><span>Bayar</span><span><?= formatRupiah($bayar) ?></span></p>
    <p class="baris total"><span>Kembali</span><span><?= formatRupiah($kembalian) ?></span></p>
    <hr>
    <p class="tengah">Terima kasih, datang lagi!</p>

    <div class="aksi">
      <button type="button" onclick="window.print()">Cetak</button>
      <a href="index.php">Transaksi baru</a>
    </div>
  </div>
</main>
</body>
</html>