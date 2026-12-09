<?php
include 'includes/data.php';
include 'includes/fungsi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$items = json_decode($_POST['items'] ?? '[]', true) ?: [];
$bayar = (int) ($_POST['bayar'] ?? 0);
$kasir = mb_substr(trim($_POST['kasir'] ?? ''), 0, 40) ?: 'Kasir';
$cara = in_array($_POST['metode'] ?? '', $metode) ? $_POST['metode'] : 'Tunai';

$namaBank = '';
foreach ($bank as $b) {
    if ($cara === 'Transfer' && $b['nama'] === ($_POST['bank'] ?? '')) $namaBank = $b['nama'];
}

$baris = [];
$subtotal = 0;
$jumlahItem = 0;

foreach ($items as $item) {
    foreach ($produk as $p) {
        if ($p['kode'] === ($item['kode'] ?? '')) {
            $jumlah = max(0, min((int) $item['jumlah'], $p['stok']));
            if ($jumlah > 0) {
                $baris[] = [
                    'nama' => $p['nama'],
                    'kode' => $p['kode'],
                    'harga' => $p['harga'],
                    'jumlah' => $jumlah,
                    'total' => $p['harga'] * $jumlah,
                ];
                $subtotal += $p['harga'] * $jumlah;
                $jumlahItem += $jumlah;
            }
        }
    }
}

$diskon = hitungDiskon($subtotal, $toko);
$ppn = hitungPpn($subtotal - $diskon, $toko);
$total = $subtotal - $diskon + $ppn;

if ($cara !== 'Tunai') $bayar = $total;
if (!$baris || $bayar < $total) {
    header('Location: index.php');
    exit;
}

$kembalian = hitungKembalian($bayar, $total);
$noTrx = nomorTransaksi();
$ref = $cara === 'Tunai' ? '' : strtoupper(substr($cara, 0, 2)) . date('His') . rand(100, 999);

$judul = 'Struk ' . $noTrx;
$tanpaTopbar = true;
include 'includes/header.php';
?>

<main class="container">
  <article class="struk">
    <h2><?= e($toko['nama']) ?></h2>
    <p class="tengah"><?= e($toko['alamat']) ?></p>
    <p class="tengah">Telp <?= e($toko['telp']) ?></p>
    <hr>
    <p class="baris"><span>No.</span><span><?= $noTrx ?></span></p>
    <p class="baris"><span>Tanggal</span><span><?= date('d/m/Y H:i') ?></span></p>
    <p class="baris"><span>Kasir</span><span><?= e($kasir) ?></span></p>
    <hr>
    <?php foreach ($baris as $b): ?>
      <p class="nama-item"><?= e($b['nama']) ?> <small>(<?= e($b['kode']) ?>)</small></p>
      <p class="baris"><span><?= $b['jumlah'] ?> x <?= formatRupiah($b['harga']) ?></span><span><?= formatRupiah($b['total']) ?></span></p>
    <?php endforeach; ?>
    <hr>
    <p class="baris"><span>Jumlah item</span><span><?= $jumlahItem ?></span></p>
    <p class="baris"><span>Subtotal</span><span><?= formatRupiah($subtotal) ?></span></p>
    <p class="baris"><span>Diskon</span><span>-<?= formatRupiah($diskon) ?></span></p>
    <p class="baris"><span>PPN <?= $toko['ppn'] ?>%</span><span><?= formatRupiah($ppn) ?></span></p>
    <p class="baris besar"><span>Total</span><span><?= formatRupiah($total) ?></span></p>
    <p class="baris"><span>Bayar (<?= e($cara . ($namaBank ? ' ' . $namaBank : '')) ?>)</span><span><?= formatRupiah($bayar) ?></span></p>
    <?php if ($ref): ?><p class="baris"><span>Ref</span><span><?= $ref ?></span></p><?php endif; ?>
    <p class="baris besar"><span>Kembali</span><span><?= formatRupiah($kembalian) ?></span></p>
    <hr>
    <p class="tengah">Terima kasih, datang lagi!</p>
    <div class="aksi">
      <button type="button" onclick="window.print()">Cetak</button>
      <a href="index.php">Transaksi Baru</a>
    </div>
  </article>
</main>

<?php include 'includes/footer.php'; ?>