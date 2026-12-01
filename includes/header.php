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
      <h1><?= e($toko['nama']) ?></h1>
      <p><?= e($toko['slogan']) ?></p>
      <div class="hero-chip">
        <span><?= count($produk) ?> produk</span>
        <span><?= count($kategoriInfo) ?> kategori</span>
        <span>Buka 07.00 - 22.00</span>
      </div>
    </div>
    <div class="hero-info">
      <span>Kasir: <b id="nama-kasir"><?= e($namaKasir ?? 'belum diisi') ?></b></span>
      <span id="jam"><?= date('d/m/Y H:i') ?></span>
    </div>
  </div>
</header>