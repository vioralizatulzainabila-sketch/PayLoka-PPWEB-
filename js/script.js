const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
const $ = s => document.querySelector(s);
const kartu = [...document.querySelectorAll('.kartu')];
const qty = {};
let terakhir = '';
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
      html += `<p class="baris${k.dataset.kode === terakhir ? ' baru' : ''}"><span>${k.dataset.nama} &times;${j}</span><span>${rp(t)}</span></p>`;
    }
  });
  const diskon = sub >= CFG.diskon_min ? Math.round(sub * CFG.diskon_persen / 100) : 0;
  const ppn = Math.round((sub - diskon) * CFG.ppn / 100);
  total = sub - diskon + ppn;

  $('#daftar-belanja').innerHTML = html || '<p class="kosong-teks">Struk masih kosong.<br>Pilih produk di sebelah kiri.</p>';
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
  $('#cepat').innerHTML = unik.map(v => `<button type="button" data-v="${v}">${v === total ? 'Uang pas' : rp(v)}</button>`).join('');
  $('#cepat').querySelectorAll('button').forEach(b => b.onclick = () => { $('#bayar').value = b.dataset.v; cek(); });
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
  if (total === 0) { kotak.textContent = 'Pilih produk dulu untuk membuat kode QR.'; $('#qr-timer').textContent = '--:--'; return; }
  if (typeof QRCode === 'undefined') { kotak.textContent = 'Kode QR gagal dimuat. Cek koneksi internet.'; return; }
  new QRCode(kotak, { text: ['QRIS', CFG.nmid, CFG.merchant, total, Date.now()].join('|'), width: 180, height: 180 });
  sisaDetik = CFG.batas_menit * 60;
  tampilWaktu();
  pewaktu = setInterval(() => { sisaDetik--; tampilWaktu(); if (sisaDetik <= 0) kedaluwarsa(); }, 1000);
}

function tampilWaktu() {
  $('#qr-timer').textContent = String(Math.floor(sisaDetik / 60)).padStart(2, '0') + ':' + String(sisaDetik % 60).padStart(2, '0');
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
    else if (bayar < total) { pesan.textContent = 'Uang kurang ' + rp(total - bayar) + '.'; pesan.className = 'kurang'; }
    else { pesan.textContent = 'Kembalian: ' + rp(bayar - total); pesan.className = 'cukup'; ok = true; }
  } else {
    bayarEl.value = total || '';
    if (total === 0) pesan.textContent = '';
    else if (m === 'QRIS' && qrHabis) { pesan.textContent = 'Kode QR kedaluwarsa. Buat ulang kode.'; pesan.className = 'kurang'; }
    else if (!$('#terima').checked) pesan.textContent = 'Centang setelah pembayaran diterima.';
    else { pesan.textContent = m + ' ' + rp(total) + ' diterima.'; pesan.className = 'cukup'; ok = true; }
  }
  if (ok && !$('#kasir').value.trim()) { ok = false; pesan.textContent = 'Isi nama kasir yang jaga.'; pesan.className = 'kurang'; }
  $('#tombol-bayar').disabled = !ok;
  $('#tombol-bayar').textContent = m === 'Tunai' ? 'Bayar dan cetak struk' : 'Konfirmasi dan cetak struk';
}

function ubah(k, d) {
  const kode = k.dataset.kode, stok = Number(k.dataset.stok);
  qty[kode] = Math.max(0, Math.min(stok, (qty[kode] || 0) + d));
  terakhir = kode;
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
$('#kosongkan').onclick = () => { for (const k in qty) delete qty[k]; $('#bayar').value = ''; hitung(); };

$('#form-bayar').addEventListener('submit', e => {
  const items = Object.entries(qty).filter(([, j]) => j > 0).map(([kode, jumlah]) => ({ kode, jumlah }));
  if (!items.length || $('#tombol-bayar').disabled) { e.preventDefault(); return; }
  $('#items').value = JSON.stringify(items);
});

function jam() {
  $('#jam').textContent = new Date().toLocaleString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}
const kasirEl = $('#kasir');
try { kasirEl.value = localStorage.getItem('payloka_kasir') || ''; } catch (e) {}
function simpanKasir() {
  const nama = kasirEl.value.trim();
  try { localStorage.setItem('payloka_kasir', nama); } catch (e) {}
  $('#nama-kasir').textContent = nama || 'belum diisi';
  cek();
}
kasirEl.oninput = simpanKasir;
$('#nama-kasir').textContent = kasirEl.value.trim() || 'belum diisi';

function statHariIni() {
  if (!$('#st-trx')) return;
  try {
    const d = JSON.parse(localStorage.getItem('payloka_hari_ini') || 'null');
    const ok = d && d.tgl === new Date().toLocaleDateString('en-CA');
    $('#st-trx').textContent = ok ? d.trx : 0;
    $('#st-omzet').textContent = rp(ok ? d.omzet : 0);
    $('#st-item').textContent = ok ? d.item : 0;
  } catch (e) {}
}

// ketik kode produk lalu Enter = seperti scan barcode
$('#cari').addEventListener('keydown', e => {
  if (e.key !== 'Enter') return;
  const hasil = kartu.filter(k => !k.hidden);
  if (hasil.length === 1) { ubah(hasil[0], 1); $('#cari').select(); }
});
// tekan / untuk langsung ke kolom cari
document.addEventListener('keydown', e => {
  if (e.key === '/' && document.activeElement.tagName !== 'INPUT') { e.preventDefault(); $('#cari').focus(); }
});

statHariIni();
jam(); setInterval(jam, 30000);
hitung();