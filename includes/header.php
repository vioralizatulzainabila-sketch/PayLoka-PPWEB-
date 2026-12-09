<?php
$judul = $judul ?? 'PayLoka | Kasir ' . $toko['nama'];
$beranda = basename($_SERVER['SCRIPT_NAME']) === 'index.php';
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,700;12..96,800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="papan">
  <div class="papan-isi">
    <div>
      <span class="logo">PayLoka</span>
      <h1><?= e($toko['nama']) ?></h1>
      <p><?= e($toko['slogan']) ?></p>
      <?php if ($beranda): ?>
        <p class="hero-meta"><span id="jam"></span> &middot; Kasir jaga: <b id="nama-kasir">belum diisi</b></p>
      <?php endif; ?>
    </div>
    <?php if ($beranda): ?>
      <div class="stat">
        <div><b id="st-trx">0</b><span>Transaksi hari ini</span></div>
        <div><b id="st-omzet">Rp0</b><span>Omzet hari ini</span></div>
        <div><b id="st-item">0</b><span>Item terjual</span></div>
      </div>
    <?php endif; ?>
  </div>
</header>