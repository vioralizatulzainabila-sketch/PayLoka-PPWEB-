// Kalau ada error JavaScript, tampil sebagai bar merah di atas halaman
window.addEventListener('error', e => {
  const bar = document.createElement('div');
  bar.style.cssText = 'position:fixed;top:0;left:0;right:0;z-index:999;padding:12px 16px;background:#E5383B;color:#fff;font:600 14px sans-serif';
  bar.textContent = 'Error JS: ' + e.message + ' (' + (e.filename || '').split('/').pop() + ' baris ' + e.lineno + ')';
  document.body.appendChild(bar);
});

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
      html += `<p class="baris"><span>${k.dataset.nama} ×${j}</span><span>${rp(t)}</span></p>`;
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
  $('#cepat').innerHTML = unik.map(v => `<button type="button" data-v="${v}">${v === total ? 'Uang pas' : rp(v)}</button>`).join('');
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
    height: 160,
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

// Simpan nama kasir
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

// Enter di pencarian = pilih produk jika tinggal 1
$('#cari').addEventListener('keydown', e => {
  if (e.key !== 'Enter') return;
  const hasil = kartu.filter(k => !k.hidden);
  if (hasil.length === 1) {
    ubah(hasil[0], 1);
    $('#cari').select();
  }
});

// Tekan "/" = fokus ke pencarian
document.addEventListener('keydown', e => {
  if (e.key === '/' && document.activeElement.tagName !== 'INPUT') {
    e.preventDefault();
    $('#cari').focus();
  }
});

jam();
setInterval(jam, 30000);
hitung();