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