<div id="daftar-belanja">
  <p class="kosong-teks">Belum ada produk dipilih.</p>
</div>

<div class="baris abu"><span>Subtotal</span><span id="sub">Rp0</span></div>
<div class="baris abu">
  <span>Diskon <?= $toko['diskon_persen'] ?>% (min. <?= formatRupiah($toko['diskon_min']) ?>)</span>
  <span id="dis">-Rp0</span>
</div>
<div class="baris abu"><span>PPN <?= $toko['ppn'] ?>%</span><span id="ppn">Rp0</span></div>
<div class="baris total"><span>Total</span><span id="tot">Rp0</span></div>