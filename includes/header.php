<?php $judul = $judul ?? 'PayLoka'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="hero">
  <div class="hero-isi">
    <div>
      <div class="logo">Pay<b>Loka</b><i></i></div>
      <p>Kasir digital untuk UMKM</p>
    </div>
    <div class="hero-info">
      <span><?= e($toko['nama']) ?></span>
      <span>Kasir: <?= e($toko['kasir']) ?></span>
      <span id="jam"><?= date('d/m/Y H:i') ?></span>
    </div>
  </div>
</header>