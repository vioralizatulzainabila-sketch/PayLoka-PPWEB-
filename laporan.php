<?php
require 'includes/mulai.php';

$halaman = 'laporan';
$judul = 'PayLoka - Laporan Harian';

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$semua = bacaJson('transaksi.json');

// transaksi pada tanggal yang dipilih
$hariIni = array_values(array_filter($semua, function ($t) use ($tanggal) {
    return substr($t['waktu'], 0, 10) === $tanggal;
}));

$totalMasuk = array_sum(array_column($hariIni, 'total'));
$totalPpn = array_sum(array_column($hariIni, 'ppn'));
$pendapatan = $totalMasuk - $totalPpn;
$itemTerjual = array_sum(array_column($hariIni, 'item'));

// rekap semua hari
$perHari = [];
foreach ($semua as $t) {
    $hari = substr($t['waktu'], 0, 10);
    $perHari[$hari]['trx'] = ($perHari[$hari]['trx'] ?? 0) + 1;
    $perHari[$hari]['total'] = ($perHari[$hari]['total'] ?? 0) + $t['total'];
}
krsort($perHari);

include 'includes/header.php';
?>

<main class="container halaman">
  <h1>Laporan Harian</h1>

  <form method="get" class="filter-tanggal">
    <label for="tanggal">Tanggal</label>
    <input type="date" name="tanggal" id="tanggal" value="<?= e($tanggal) ?>" onchange="this.form.submit()">
  </form>

  <div class="ringkas">
    <div><small>Jumlah transaksi</small><b><?= count($hariIni) ?></b></div>
    <div><small>Item terjual</small><b><?= $itemTerjual ?></b></div>
    <div><small>Total uang masuk</small><b><?= formatRupiah($totalMasuk) ?></b></div>
    <div><small>Pendapatan (tanpa PPN)</small><b><?= formatRupiah($pendapatan) ?></b></div>
  </div>

  <h2>Transaksi tanggal <?= date('d/m/Y', strtotime($tanggal)) ?></h2>
  <div class="tabel-bungkus">
    <table>
      <tr><th>Jam</th><th>No. transaksi</th><th>Kasir</th><th>Metode</th><th class="kanan">Total</th></tr>
      <?php foreach ($hariIni as $t): ?>
        <tr>
          <td><?= date('H:i', strtotime($t['waktu'])) ?></td>
          <td><a href="struk.php?id=<?= e($t['id']) ?>"><?= e($t['id']) ?></a></td>
          <td><?= e($t['kasir']) ?></td>
          <td><?= e($t['metode']) ?></td>
          <td class="kanan"><?= formatRupiah($t['total']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$hariIni): ?>
        <tr><td colspan="5">Belum ada transaksi di tanggal ini.</td></tr>
      <?php endif; ?>
    </table>
  </div>

  <h2>Rekap per hari</h2>
  <div class="tabel-bungkus">
    <table>
      <tr><th>Tanggal</th><th>Transaksi</th><th class="kanan">Total uang masuk</th></tr>
      <?php foreach ($perHari as $hari => $data): ?>
        <tr>
          <td><a href="laporan.php?tanggal=<?= e($hari) ?>"><?= date('d/m/Y', strtotime($hari)) ?></a></td>
          <td><?= $data['trx'] ?></td>
          <td class="kanan"><?= formatRupiah($data['total']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$perHari): ?>
        <tr><td colspan="3">Belum ada data.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</main>

<?php include 'includes/footer.php'; ?>