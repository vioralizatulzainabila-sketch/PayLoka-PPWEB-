<?php
include 'includes/data.php';
include 'includes/fungsi.php';
$judul = 'PayLoka - Kasir';
include 'includes/header.php';
?>

<main class="container">
  <div class="layout">

    <section class="products-panel">
      <input type="search" id="cari" class="search-input" placeholder="Cari nama atau kode produk...">

      <div class="chips">
        <button type="button" class="chip aktif" data-kat="Semua">Semua</button>
        <?php foreach ($kategoriInfo as $namaKat => $info): ?>
          <button type="button" class="chip" data-kat="<?= e($namaKat) ?>">
            <?= $info[0] ?> <?= e($namaKat) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <p class="product-count" id="hitung-produk"><?= count($produk) ?> produk</p>

      <div class="product-grid">
        <?php foreach ($produk as $p): $st = statusStok($p['stok']); ?>
          <div class="kartu" style="--a:<?= e($kategoriInfo[$p['kategori']][1] ?? '#12355B') ?>"
               data-kode="<?= e($p['kode']) ?>" data-nama="<?= e($p['nama']) ?>"
               data-harga="<?= $p['harga'] ?>" data-stok="<?= $p['stok'] ?>"
               data-kat="<?= e($p['kategori']) ?>"
               data-cari="<?= e(strtolower($p['nama'] . ' ' . $p['kode'])) ?>">
            <div class="kartu-top">
              <span class="kartu-ikon"><?= $p['ikon'] ?></span>
              <span class="kartu-badge"><?= e($p['kategori']) ?></span>
            </div>
            <h3 class="kartu-nama"><?= e($p['nama']) ?></h3>
            <p class="kartu-kode"><?= e($p['kode']) ?> &middot; <?= e($p['satuan']) ?></p>
            <p class="kartu-harga"><?= formatRupiah($p['harga']) ?></p>
            <p class="kartu-stok <?= $st === 'menipis' ? 'menipis' : ($st === 'habis' ? 'habis' : '') ?>">
              <?= $st === 'habis' ? 'Stok habis' : 'Stok: ' . $p['stok'] ?>
            </p>
            <div class="qty-ctrl">
              <button type="button" class="kurang">−</button>
              <span class="jumlah">0</span>
              <button type="button" class="tambah" <?= $st === 'habis' ? 'disabled' : '' ?>>+</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <p id="kosong" hidden style="text-align:center;color:#6b7280;padding:30px 0;">Produk tidak ditemukan.</p>
    </section>

    <aside class="cart-panel" id="ringkasan">
      <h2>Keranjang Belanja</h2>

      <div id="daftar-belanja">
        <p class="kosong-teks">Belum ada produk dipilih.</p>
      </div>

      <div class="cart-totals">
        <div class="baris abu"><span>Subtotal</span><span id="sub">Rp0</span></div>
        <div class="baris abu"><span>Diskon <?= $toko['diskon_persen'] ?>% (min. <?= formatRupiah($toko['diskon_min']) ?>)</span><span id="dis">-Rp0</span></div>
        <div class="baris abu"><span>PPN <?= $toko['ppn'] ?>%</span><span id="ppn">Rp0</span></div>
        <div class="baris total"><span>Total</span><span id="tot">Rp0</span></div>
      </div>

      <form id="form-bayar" method="post" action="struk.php">
        <input type="hidden" name="items" id="items">

        <label for="kasir">Nama Kasir</label>
        <input type="text" name="kasir" id="kasir" maxlength="40" placeholder="Contoh: Sari" required>

        <label>Metode Pembayaran</label>
        <div class="metode-pilih">
          <?php foreach ($metode as $i => $m): ?>
            <label>
              <input type="radio" name="metode" value="<?= e($m) ?>" <?= $i === 0 ? 'checked' : '' ?>>
              <span><?= e($m) ?></span>
            </label>
          <?php endforeach; ?>
        </div>

        <div id="panel-tunai">
          <label for="bayar">Uang Dibayar</label>
          <input type="number" name="bayar" id="bayar" min="0" placeholder="0">
          <div class="cepat" id="cepat"></div>
        </div>

        <div id="panel-qris" hidden>
          <div class="qr-kotak"><div id="qr"></div></div>
          <p class="qr-nominal" id="qr-nominal">Rp0</p>
          <p class="kecil"><?= e($qris['merchant']) ?> &middot; NMID <?= e($qris['nmid']) ?></p>
          <p class="kecil">Berlaku <b id="qr-timer">--:--</b></p>
          <button type="button" id="qr-ulang" class="tombol-kecil" hidden>Buat ulang kode</button>
        </div>

        <div id="panel-transfer" hidden>
          <label for="bank">Pilih Bank</label>
          <select name="bank" id="bank">
            <?php foreach ($bank as $b): ?>
              <option><?= e($b['nama']) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="rek">
            <p class="kecil">Nomor rekening</p>
            <p class="rek-no"><span id="rek-no">-</span><button type="button" id="salin-rek">Salin</button></p>
            <p class="kecil">a.n. <b id="rek-nama">-</b></p>
            <p class="kecil" style="margin-top:8px">Nominal</p>
            <p class="rek-no"><span id="rek-nominal">Rp0</span><button type="button" id="salin-nom">Salin</button></p>
          </div>
        </div>

        <div id="konfirmasi" hidden>
          <label class="konfirmasi">
            <input type="checkbox" id="terima"> Pembayaran sudah diterima
          </label>
        </div>

        <p id="pesan"></p>

        <button type="submit" id="tombol-bayar" class="tombol-bayar" disabled>Bayar dan Cetak Struk</button>
        <button type="button" id="kosongkan" class="tombol-teks">Kosongkan keranjang</button>
      </form>
    </aside>
  </div>
</main>

<a href="#ringkasan" class="bar-total">
  <span id="bar-item">0 item</span>
  <b id="bar-total">Rp0</b>
</a>

<script>
window.addEventListener('error', function (e) {
  var bar = document.createElement('div');
  bar.style.cssText = 'position:fixed;top:0;left:0;right:0;z-index:999;padding:12px 16px;background:#E5383B;color:#fff;font:600 14px sans-serif';
  bar.textContent = 'Error JS: ' + e.message + ' (baris ' + e.lineno + ')';
  document.body.appendChild(bar);
});
</script>
<script>
const CFG = <?php
  $cfg = json_encode([
    'diskon_min' => $toko['diskon_min'],
    'diskon_persen' => $toko['diskon_persen'],
    'ppn' => $toko['ppn'],
    'merchant' => $qris['merchant'],
    'nmid' => $qris['nmid'],
    'batas_menit' => $qris['batas_menit'],
    'bank' => $bank,
  ], JSON_PARTIAL_OUTPUT_ON_ERROR);
  echo $cfg ?: '{"diskon_min":100000,"diskon_persen":10,"ppn":11,"merchant":"TOKO BERKAH JAYA","nmid":"ID1023456789012","batas_menit":5,"bank":[]}';
?>;
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
const $ = s => document.querySelector(s);
const kartu = [...document.querySelectorAll('.kartu')];
const qty = {};
let total = 0, kategoriAktif = 'Semua', sisaDetik = 0, pewaktu = null, qrHabis = false;
const metode = () => document.querySelector('input[name="metode"]:checked').value;

function hitung() {
  let sub = 0, item = 0, html = '';
  kartu.forEach(k => {
    const j = qty[k.dataset.kode] || 0;
    k.querySelector('.jumlah').textContent = j;
    k.classList.toggle('dipilih', j > 0);
    if (j > 0) {
      const t = Number(k.dataset.harga) * j;
      sub += t; item += j;
      html += '<p class="baris"><span>' + k.dataset.nama + ' ×' + j + '</span><span>' + rp(t) + '</span></p>';
    }
  });
  const diskon = sub >= CFG.diskon_min ? Math.round(sub * CFG.diskon_persen / 100) : 0;
  const ppn = Math.round((sub - diskon) * CFG.ppn / 100);
  total = sub - diskon + ppn;

  $('#daftar-belanja').innerHTML = html || '<p class="kosong-teks">Belum ada produk dipilih.</p>';
  $('#sub').textContent = rp(sub);
  $('#dis').textContent = '-' + rp(diskon);
  $('#ppn').textContent = rp(ppn);
  $('#tot').textContent = rp(total);
  $('#bar-item').textContent = item + ' item';
  $('#bar-total').textContent = rp(total);
  tombolCepat();
  perbaruiMetode();
}

function tombolCepat() {
  const opsi = [total, Math.ceil(total / 10000) * 10000, Math.ceil(total / 50000) * 50000, Math.ceil(total / 100000) * 100000];
  const unik = [...new Set(opsi)].filter(v => v > 0);
  $('#cepat').innerHTML = unik.map(v => '<button type="button" data-v="' + v + '">' + (v === total ? 'Uang pas' : rp(v)) + '</button>').join('');
  $('#cepat').querySelectorAll('button').forEach(b => b.onclick = () => {
    $('#bayar').value = b.dataset.v;
    cek();
  });
}

function perbaruiMetode() {
  const m = metode();
  $('#panel-tunai').hidden = m !== 'Tunai';
  $('#panel-qris').hidden = m !== 'QRIS';
  $('#panel-transfer').hidden = m !== 'Transfer';
  $('#konfirmasi').hidden = m === 'Tunai';
  $('#terima').checked = false;
  clearInterval(pewaktu);
  if (m === 'QRIS') buatQr();
  if (m === 'Transfer') isiBank();
  cek();
}

function buatQr() {
  const kotak = $('#qr');
  clearInterval(pewaktu);
  qrHabis = false;
  kotak.innerHTML = '';
  $('#qr-nominal').textContent = rp(total);
  $('#qr-ulang').hidden = true;
  if (total === 0) {
    kotak.textContent = 'Pilih produk dulu.';
    $('#qr-timer').textContent = '--:--';
    return;
  }
  if (typeof QRCode === 'undefined') {
    kotak.textContent = 'QR gagal dimuat, cek internet.';
    return;
  }
  new QRCode(kotak, {
    text: ['QRIS', CFG.nmid, CFG.merchant, total, Date.now()].join('|'),
    width: 160,
    height: 160
  });
  sisaDetik = CFG.batas_menit * 60;
  tampilWaktu();
  pewaktu = setInterval(() => {
    sisaDetik--;
    tampilWaktu();
    if (sisaDetik <= 0) kedaluwarsa();
  }, 1000);
}

function tampilWaktu() {
  const m = String(Math.floor(sisaDetik / 60)).padStart(2, '0');
  const d = String(sisaDetik % 60).padStart(2, '0');
  $('#qr-timer').textContent = m + ':' + d;
}

function kedaluwarsa() {
  clearInterval(pewaktu);
  qrHabis = true;
  $('#qr').innerHTML = 'Kode QR kedaluwarsa.';
  $('#qr-ulang').hidden = false;
  cek();
}

function isiBank() {
  const b = CFG.bank.find(x => x.nama === $('#bank').value) || CFG.bank[0];
  if (!b) return;
  $('#rek-no').textContent = b.rekening;
  $('#rek-nama').textContent = b.atas_nama;
  $('#rek-nominal').textContent = rp(total);
}

function salin(teks, tombol) {
  navigator.clipboard.writeText(teks).then(() => {
    const lama = tombol.textContent;
    tombol.textContent = 'Tersalin';
    setTimeout(() => tombol.textContent = lama, 1500);
  });
}

function cek() {
  const m = metode(), pesan = $('#pesan'), bayarEl = $('#bayar');
  let ok = false;
  pesan.className = '';
  if (m === 'Tunai') {
    const bayar = parseInt(bayarEl.value) || 0;
    if (total === 0) pesan.textContent = '';
    else if (!bayar) pesan.textContent = 'Masukkan uang yang dibayar.';
    else if (bayar < total) {
      pesan.textContent = 'Uang kurang ' + rp(total - bayar) + '.';
      pesan.className = 'kurang';
    } else {
      pesan.textContent = 'Kembalian: ' + rp(bayar - total);
      pesan.className = 'cukup';
      ok = true;
    }
  } else {
    bayarEl.value = total || '';
    if (total === 0) pesan.textContent = '';
    else if (m === 'QRIS' && qrHabis) {
      pesan.textContent = 'Kode QR kedaluwarsa.';
      pesan.className = 'kurang';
    } else if (!$('#terima').checked) {
      pesan.textContent = 'Centang setelah pembayaran diterima.';
    } else {
      pesan.textContent = m + ' ' + rp(total) + ' diterima.';
      pesan.className = 'cukup';
      ok = true;
    }
  }
  if (ok && !$('#kasir').value.trim()) {
    ok = false;
    pesan.textContent = 'Isi nama kasir dulu.';
    pesan.className = 'kurang';
  }
  $('#tombol-bayar').disabled = !ok;
  $('#tombol-bayar').textContent = m === 'Tunai' ? 'Bayar dan Cetak Struk' : 'Konfirmasi dan Cetak Struk';
}

function ubah(k, d) {
  const kode = k.dataset.kode, stok = Number(k.dataset.stok);
  qty[kode] = Math.max(0, Math.min(stok, (qty[kode] || 0) + d));
  hitung();
}

function saring() {
  const q = $('#cari').value.toLowerCase().trim();
  kartu.forEach(k => {
    k.hidden = !((kategoriAktif === 'Semua' || k.dataset.kat === kategoriAktif) && k.dataset.cari.includes(q));
  });
  const tampil = kartu.filter(k => !k.hidden).length;
  $('#kosong').hidden = tampil > 0;
  $('#hitung-produk').textContent = tampil + ' produk';
}

kartu.forEach(k => {
  k.querySelector('.tambah').onclick = () => ubah(k, 1);
  k.querySelector('.kurang').onclick = () => ubah(k, -1);
});

document.querySelectorAll('.chip').forEach(c => c.onclick = () => {
  kategoriAktif = c.dataset.kat;
  document.querySelectorAll('.chip').forEach(x => x.classList.toggle('aktif', x === c));
  saring();
});

document.querySelectorAll('input[name="metode"]').forEach(r => r.onchange = perbaruiMetode);
$('#cari').oninput = saring;
$('#bayar').oninput = cek;
$('#bank').onchange = isiBank;
$('#terima').onchange = cek;
$('#qr-ulang').onclick = () => { buatQr(); cek(); };
$('#salin-rek').onclick = e => salin($('#rek-no').textContent, e.target);
$('#salin-nom').onclick = e => salin(String(total), e.target);
$('#kosongkan').onclick = () => {
  for (const k in qty) delete qty[k];
  $('#bayar').value = '';
  hitung();
};

$('#form-bayar').addEventListener('submit', e => {
  const items = Object.entries(qty)
    .filter(([, j]) => j > 0)
    .map(([kode, jumlah]) => ({ kode, jumlah }));
  if (!items.length || $('#tombol-bayar').disabled) {
    e.preventDefault();
    return;
  }
  $('#items').value = JSON.stringify(items);
});

function jam() {
  const el = $('#jam');
  if (el) el.textContent = new Date().toLocaleString('id-ID', {
    day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit'
  });
}

const kasirEl = $('#kasir');
try { kasirEl.value = localStorage.getItem('payloka_kasir') || ''; } catch (e) {}

function simpanKasir() {
  const nama = kasirEl.value.trim();
  try { localStorage.setItem('payloka_kasir', nama); } catch (e) {}
  const el = $('#nama-kasir');
  if (el) el.textContent = nama || '-';
  cek();
}
kasirEl.oninput = simpanKasir;
if ($('#nama-kasir')) $('#nama-kasir').textContent = kasirEl.value.trim() || '-';

$('#cari').addEventListener('keydown', e => {
  if (e.key !== 'Enter') return;
  const hasil = kartu.filter(k => !k.hidden);
  if (hasil.length === 1) {
    ubah(hasil[0], 1);
    $('#cari').select();
  }
});

document.addEventListener('keydown', e => {
  if (e.key === '/' && document.activeElement.tagName !== 'INPUT') {
    e.preventDefault();
    $('#cari').focus();
  }
});

jam();
setInterval(jam, 30000);
hitung();
</script>
<?php include 'includes/footer.php'; ?>