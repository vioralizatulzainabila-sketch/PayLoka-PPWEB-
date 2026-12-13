// Fungsi bantu dan keranjang belanja
const $ = s => document.querySelector(s);
const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');

const kartu = [...document.querySelectorAll('.kartu')];
const jumlahBeli = {};
let total = 0;
let kategoriAktif = 'Semua';


function hitung() {
  let sub = 0;
  let item = 0;
  let daftar = '';

  kartu.forEach(k => {
    const j = jumlahBeli[k.dataset.kode] || 0;
    k.querySelector('.jumlah').textContent = j;
    k.classList.toggle('dipilih', j > 0);
    if (j === 0) return;

    const harga = Number(k.dataset.harga) * j;
    sub += harga;
    item += j;
    daftar += `<p class="baris"><span>${k.dataset.nama} ×${j}</span><span>${rp(harga)}</span></p>`;
  });

  const diskon = sub >= CFG.diskon_min ? Math.round(sub * CFG.diskon_persen / 100) : 0;
  const ppn = Math.round((sub - diskon) * CFG.ppn / 100);
  total = sub - diskon + ppn;

  $('#daftar-belanja').innerHTML = daftar || '<p class="kosong-teks">Belum ada produk dipilih.</p>';
  $('#sub').textContent = rp(sub);
  $('#dis').textContent = '-' + rp(diskon);
  $('#ppn').textContent = rp(ppn);
  $('#tot').textContent = rp(total);
  $('#bar-item').textContent = item + ' item';
  $('#bar-total').textContent = rp(total);

  perbaruiPembayaran();
}


function ubah(k, selisih) {
  const kode = k.dataset.kode;
  const stok = Number(k.dataset.stok);
  const sekarang = jumlahBeli[kode] || 0;

  jumlahBeli[kode] = Math.max(0, Math.min(stok, sekarang + selisih));
  hitung();
}


function saring() {
  const kata = $('#cari').value.toLowerCase().trim();

  kartu.forEach(k => {
    const cocokKategori = kategoriAktif === 'Semua' || k.dataset.kat === kategoriAktif;
    k.hidden = !(cocokKategori && k.dataset.cari.includes(kata));
  });

  const tampil = kartu.filter(k => !k.hidden).length;
  $('#kosong').hidden = tampil > 0;
  $('#hitung-produk').textContent = tampil + ' produk';
}


kartu.forEach(k => {
  k.querySelector('.tambah').onclick = () => ubah(k, 1);
  k.querySelector('.kurang').onclick = () => ubah(k, -1);
});

document.querySelectorAll('.chip').forEach(c => {
  c.onclick = () => {
    kategoriAktif = c.dataset.kat;
    document.querySelectorAll('.chip').forEach(x => x.classList.toggle('aktif', x === c));
    saring();
  };
});

$('#cari').oninput = saring;

// Enter di kolom cari: kalau tinggal satu produk, langsung ditambahkan
$('#cari').addEventListener('keydown', e => {
  if (e.key !== 'Enter') return;

  const hasil = kartu.filter(k => !k.hidden);
  if (hasil.length === 1) {
    ubah(hasil[0], 1);
    $('#cari').select();
  }
});

// Tombol "/" langsung ke kolom cari
document.addEventListener('keydown', e => {
  if (e.key === '/' && document.activeElement.tagName !== 'INPUT') {
    e.preventDefault();
    $('#cari').focus();
  }
});

$('#kosongkan').onclick = () => {
  for (const kode in jumlahBeli) delete jumlahBeli[kode];
  $('#bayar').value = '';
  hitung();
};


function tampilJam() {
  const el = $('#jam');
  if (!el) return;

  el.textContent = new Date().toLocaleString('id-ID', {
    day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit',
  });
}

tampilJam();
setInterval(tampilJam, 30000);