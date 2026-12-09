<?php
if (!isset($judul)) $judul = 'PayLoka - Kasir';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($judul) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php if (empty($tanpaTopbar)): ?>
<header class="topbar">
  <div class="container topbar-inner">
    <div>
      <div class="brand-title">PayLoka</div>
      <div class="brand-sub"><?= e($toko['nama']) ?> &middot; Malang</div>
    </div>
    <div class="topbar-right">
      <span>Kasir: <b id="nama-kasir">-</b></span>
      <span id="jam">-</span>
    </div>
  </div>
</header>
<?php endif; ?>