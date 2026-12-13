<?php
require 'includes/mulai.php';

$halaman = 'stok';
$judul = 'PayLoka - Stok Barang';
$batas = $toko['stok_menipis'];

// Tambah stok
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = $_POST['kode'] ?? '';
    $tambah = (int) ($_POST['tambah'] ?? 0);

    if (isset($produk[$kode]) && $tambah > 0) {
        $stok = bacaJson('stok.json');
        $stok[$kode] = $produk[$kode]['stok'] + $tambah;
        tulisJson('stok.json', $stok);

        header('Location: stok.php?filter=' . urlencode($_POST['filter'] ?? '') . '&ok=' . urlencode($produk[$kode]['nama']));
        exit;
    }
}

$filter = $_GET['filter'] ?? '';
$tampil = $produk;
if ($filter === 'tipis') {
    $tampil = array_filter($produk, function ($p) use ($batas) {
        return $p['stok'] <= $batas;
    });
}

include 'includes/header.php';
?>

<main class="container halaman">
  <h1>Stok Barang</h1>

  <?php if (!empty($_GET['ok'])): ?>
    <p class="sukses">Stok ditambah: <?= e($_GET['ok']) ?></p>
  <?php endif; ?>

  <div class="filter">
    <a href="stok.php" class="<?= $filter === '' ? 'aktif' : '' ?>">Semua</a>
    <a href="stok.php?filter=tipis" class="<?= $filter === 'tipis' ? 'aktif' : '' ?>">Menipis &amp; habis</a>
  </div>

  <div class="tabel-bungkus">
    <table>
      <tr><th>Kode</th><th>Produk</th><th>Stok</th><th>Status</th><th>Tambah stok</th></tr>
      <?php foreach ($tampil as $p): $status = statusStok($p['stok'], $batas); ?>
        <tr>
          <td><?= e($p['kode']) ?></td>
          <td><?= e($p['nama']) ?></td>
          <td><?= $p['stok'] ?> <?= e($p['satuan']) ?></td>
          <td><span class="label <?= $status ?>"><?= ucfirst($status) ?></span></td>
          <td>
            <form method="post" class="form-stok">
              <input type="hidden" name="kode" value="<?= e($p['kode']) ?>">
              <input type="hidden" name="filter" value="<?= e($filter) ?>">
              <input type="number" name="tambah" min="1" value="10">
              <button type="submit">Tambah</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$tampil): ?>
        <tr><td colspan="5">Semua stok masih aman.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</main>

<?php include 'includes/footer.php'; ?>