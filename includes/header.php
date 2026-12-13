<?php
$judul = $judul ?? 'PayLoka - Kasir';
$halaman = $halaman ?? '';

$menu = [
    'kasir'   => ['index.php', 'Kasir'],
    'laporan' => ['laporan.php', 'Laporan'],
    'stok'    => ['stok.php', 'Stok'],
];
$v = time();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($judul) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/dasar.css?v=<?= $v ?>">
  <link rel="stylesheet" href="css/kasir.css?v=<?= $v ?>">
  <link rel="stylesheet" href="css/halaman.css?v=<?= $v ?>">
</head>
<body>

<?php if (empty($tanpaTopbar)): ?>
<header class="topbar">
  <div class="container topbar-inner">
    <div>
      <div class="brand-title">PayLoka</div>
      <div class="brand-sub"><?= e($toko['nama']) ?></div>
    </div>

    <nav class="menu">
      <?php foreach ($menu as $kunci => [$link, $teks]): ?>
        <a href="<?= $link ?>" class="<?= $halaman === $kunci ? 'aktif' : '' ?>"><?= $teks ?></a>
      <?php endforeach; ?>
    </nav>

    <?php if ($halaman === 'kasir'): ?>
      <div class="topbar-right">
        <span>Kasir: <b id="nama-kasir">-</b></span>
        <span id="jam">-</span>
      </div>
    <?php endif; ?>
  </div>
</header>
<?php endif; ?>