// Pembayaran: tunai, QRIS, dan transfer
let sisaDetik = 0;
let pewaktu = null;
let qrHabis = false;

const metodeDipilih = () => document.querySelector('input[name="metode"]:checked').value;


// Dipanggil setiap keranjang atau metode berubah
function perbaruiPembayaran() {
  const m = metodeDipilih();

  $('#panel-tunai').hidden = m !== 'Tunai';
  $('#panel-qris').hidden = m !== 'QRIS';
  $('#panel-transfer').hidden = m !== 'Transfer';
  $('#konfirmasi').hidden = m === 'Tunai';
  $('#terima').checked = false;

  clearInterval(pewaktu);
  if (m === 'QRIS') buatQr();
  if (m === 'Transfer') isiBank();

  buatUangCepat();
  periksaBayar();
}


function buatUangCepat() {
  const pilihan = [
    total,
    Math.ceil(total / 10000) * 10000,
    Math.ceil(total / 50000) * 50000,
    Math.ceil(total / 100000) * 100000,
  ];
  const unik = [...new Set(pilihan)].filter(v => v > 0);

  $('#cepat').innerHTML = unik
    .map(v => `<button type="button" data-v="${v}">${v === total ? 'Uang pas' : rp(v)}</button>`)
    .join('');

  $('#cepat').querySelectorAll('button').forEach(b => {
    b.onclick = () => {
      $('#bayar').value = b.dataset.v;
      periksaBayar();
    };
  });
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
    if (sisaDetik <= 0) kodeKedaluwarsa();
  }, 1000);
}

function tampilWaktu() {
  const menit = String(Math.floor(sisaDetik / 60)).padStart(2, '0');
  const detik = String(sisaDetik % 60).padStart(2, '0');
  $('#qr-timer').textContent = menit + ':' + detik;
}

function kodeKedaluwarsa() {
  clearInterval(pewaktu);
  qrHabis = true;
  $('#qr').innerHTML = 'Kode QR kedaluwarsa.';
  $('#qr-ulang').hidden = false;
  periksaBayar();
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


// Cek apakah pembayaran sudah cukup, lalu aktifkan tombol bayar
function periksaBayar() {
  const m = metodeDipilih();
  const pesan = $('#pesan');
  const inputBayar = $('#bayar');
  let siap = false;

  pesan.className = '';

  if (m === 'Tunai') {
    const bayar = parseInt(inputBayar.value) || 0;

    if (total === 0) {
      pesan.textContent = '';
    } else if (!bayar) {
      pesan.textContent = 'Masukkan uang yang dibayar.';
    } else if (bayar < total) {
      pesan.textContent = 'Uang kurang ' + rp(total - bayar) + '.';
      pesan.className = 'kurang';
    } else {
      pesan.textContent = 'Kembalian: ' + rp(bayar - total);
      pesan.className = 'cukup';
      siap = true;
    }
  } else {
    inputBayar.value = total || '';

    if (total === 0) {
      pesan.textContent = '';
    } else if (m === 'QRIS' && qrHabis) {
      pesan.textContent = 'Kode QR kedaluwarsa.';
      pesan.className = 'kurang';
    } else if (!$('#terima').checked) {
      pesan.textContent = 'Centang setelah pembayaran diterima.';
    } else {
      pesan.textContent = m + ' ' + rp(total) + ' diterima.';
      pesan.className = 'cukup';
      siap = true;
    }
  }

  if (siap && !$('#kasir').value.trim()) {
    siap = false;
    pesan.textContent = 'Isi nama kasir dulu.';
    pesan.className = 'kurang';
  }

  $('#tombol-bayar').disabled = !siap;
  $('#tombol-bayar').textContent = m === 'Tunai' ? 'Bayar dan Cetak Struk' : 'Konfirmasi dan Cetak Struk';
}


// Nama kasir diingat di browser
const inputKasir = $('#kasir');
try { inputKasir.value = localStorage.getItem('payloka_kasir') || ''; } catch (e) {}

function tampilKasir() {
  const el = $('#nama-kasir');
  if (el) el.textContent = inputKasir.value.trim() || '-';
}

inputKasir.oninput = () => {
  try { localStorage.setItem('payloka_kasir', inputKasir.value.trim()); } catch (e) {}
  tampilKasir();
  periksaBayar();
};


document.querySelectorAll('input[name="metode"]').forEach(r => r.onchange = perbaruiPembayaran);
$('#bayar').oninput = periksaBayar;
$('#bank').onchange = isiBank;
$('#terima').onchange = periksaBayar;
$('#qr-ulang').onclick = () => { buatQr(); periksaBayar(); };
$('#salin-rek').onclick = e => salin($('#rek-no').textContent, e.target);
$('#salin-nom').onclick = e => salin(String(total), e.target);

// Kirim isi keranjang ke struk.php
$('#form-bayar').addEventListener('submit', e => {
  const items = Object.entries(jumlahBeli)
    .filter(([, jumlah]) => jumlah > 0)
    .map(([kode, jumlah]) => ({ kode, jumlah }));

  if (!items.length || $('#tombol-bayar').disabled) {
    e.preventDefault();
    return;
  }
  $('#items').value = JSON.stringify(items);
});


tampilKasir();
hitung();