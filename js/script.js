const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
const $ = s => document.querySelector(s);
const kartu = [...document.querySelectorAll('.kartu')];
const qty = {};
let total = 0;
let kategoriAktif = 'Semua';

function hitung() {
  let sub = 0, item = 0, html = '';
  kartu.forEach(k => {
    const j = qty[k.dataset.kode] || 0;
    k.querySelector('.jumlah').textContent = j;
    k.classList.toggle('dipilih', j > 0);
    if (j > 0) {
      const t = Number(k.dataset.harga) * j;
      sub += t; item += j;
      html += `<p class="baris"><span>${k.dataset.nama} &times;${j}</span><span>${rp(t)}</span></p>`;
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
  cek();
}

function tombolCepat() {
  const opsi = [total, Math.ceil(total / 10000) * 10000, Math.ceil(total / 50000) * 50000, Math.ceil(total / 100000) * 100000];
  const unik = [...new Set(opsi)].filter(v => v > 0);
  $('#cepat').innerHTML = unik.map(v => `<button type="button" data-v="${v}">${v === total ? 'Uang pas' : rp(v)}</button>`).join('');
  $('#cepat').querySelectorAll('button').forEach(b => b.onclick = () => { $('#bayar').value = b.dataset.v; cek(); });
}

function cek() {
  const bayarEl = $('#bayar'), pesan = $('#pesan');
  if ($('#metode').value !== 'Tunai') { bayarEl.value = total || ''; bayarEl.readOnly = true; }
  else bayarEl.readOnly = false;
  const bayar = parseInt(bayarEl.value) || 0;
  let ok = false;
  pesan.className = '';
  if (total === 0) pesan.textContent = '';
  else if (!bayar) pesan.textContent = 'Masukkan uang yang dibayar.';
  else if (bayar < total) { pesan.textContent = 'Uang kurang ' + rp(total - bayar) + '.'; pesan.className = 'kurang'; }
  else { pesan.textContent = 'Kembalian: ' + rp(bayar - total); pesan.className = 'cukup'; ok = true; }
  $('#tombol-bayar').disabled = !ok;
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
  $('#kosong').hidden = kartu.some(k => !k.hidden);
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

$('#cari').oninput = saring;
$('#bayar').oninput = cek;
$('#metode').onchange = cek;
$('#kosongkan').onclick = () => { for (const k in qty) delete qty[k]; $('#bayar').value = ''; hitung(); };

$('#form-bayar').addEventListener('submit', e => {
  const items = Object.entries(qty).filter(([, j]) => j > 0).map(([kode, jumlah]) => ({ kode, jumlah }));
  if (!items.length || $('#tombol-bayar').disabled) { e.preventDefault(); return; }
  $('#items').value = JSON.stringify(items);
});

function jam() {
  $('#jam').textContent = new Date().toLocaleString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}
jam(); setInterval(jam, 30000);
hitung();