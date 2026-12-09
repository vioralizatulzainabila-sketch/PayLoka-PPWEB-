/* ============================================
   PayLoka - Style
   Desain simpel, fokus ke fungsi
   ============================================ */

* { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --bg: #f5f5f5;
  --white: #ffffff;
  --text: #1f2937;
  --muted: #6b7280;
  --border: #e5e7eb;
  --primary: #0f766e;
  --primary-dark: #0d5d57;
  --yellow: #f59e0b;
  --red: #dc2626;
  --green: #16a34a;
}

body {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
  background: var(--bg);
  color: var(--text);
  font-size: 14px;
  line-height: 1.5;
  padding-bottom: 80px;
}

h1, h2, h3 { font-weight: 600; }
button, input, select { font-family: inherit; font-size: inherit; color: inherit; }
button { cursor: pointer; }
[hidden] { display: none !important; }

.container { max-width: 1100px; margin: 0 auto; padding: 0 16px; }

/* ===== Topbar ===== */
.topbar { background: var(--primary); color: #fff; padding: 14px 0; }
.topbar-inner { display: flex; justify-content: space-between; align-items: center; gap: 16px; }
.brand-title { font-size: 20px; font-weight: 700; letter-spacing: 0.4px; }
.brand-sub { font-size: 12px; opacity: 0.85; }
.topbar-right { display: flex; gap: 14px; align-items: center; font-size: 13px; }
.topbar-right b { color: var(--yellow); }

/* ===== Layout ===== */
.layout { display: grid; gap: 16px; margin: 16px 0; }
@media (min-width: 900px) {
  .layout { grid-template-columns: 1fr 340px; }
}

/* ===== Panel produk ===== */
.products-panel {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: 6px;
  padding: 14px;
}

.search-input {
  width: 100%;
  padding: 8px 12px;
  border: 1px solid var(--border);
  border-radius: 4px;
  outline: none;
  margin-bottom: 10px;
}
.search-input:focus { border-color: var(--primary); }

.chips { display: flex; gap: 6px; overflow-x: auto; padding-bottom: 4px; margin-bottom: 12px; }
.chips::-webkit-scrollbar { height: 4px; }
.chip {
  white-space: nowrap;
  padding: 5px 12px;
  border: 1px solid var(--border);
  border-radius: 16px;
  background: #fff;
  color: var(--muted);
  font-size: 13px;
}
.chip:hover { border-color: var(--primary); color: var(--text); }
.chip.aktif { background: var(--primary); border-color: var(--primary); color: #fff; }

.product-count { font-size: 13px; color: var(--muted); margin-bottom: 10px; }

.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
  gap: 10px;
}

/* Kartu produk */
.kartu {
  border: 1px solid var(--border);
  border-radius: 6px;
  padding: 12px;
  background: #fff;
  display: flex;
  flex-direction: column;
  gap: 2px;
}
.kartu:hover { border-color: var(--primary); }
.kartu.dipilih { border-color: var(--primary); background: #f0faf8; }
.kartu.habis { opacity: 0.5; }

.kartu-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
.kartu-ikon {
  font-size: 22px;
  width: 36px; height: 36px;
  display: grid; place-items: center;
  background: #f3f4f6; border-radius: 4px;
}
.kartu-badge {
  font-size: 10px;
  padding: 2px 6px;
  background: #f3f4f6;
  border-radius: 3px;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: 0.3px;
}
.kartu-nama { font-size: 14px; font-weight: 600; line-height: 1.3; margin: 2px 0; }
.kartu-kode { font-size: 11px; color: var(--muted); font-family: monospace; }
.kartu-harga { font-size: 15px; font-weight: 700; color: var(--primary); margin: 4px 0 2px; }
.kartu-stok { font-size: 12px; color: var(--muted); margin-bottom: 8px; }
.kartu-stok.menipis { color: #d97706; }
.kartu-stok.habis { color: var(--red); }

/* Qty kontrol */
.qty-ctrl { display: flex; align-items: center; gap: 4px; margin-top: auto; }
.qty-ctrl button {
  width: 28px; height: 28px;
  border: 1px solid var(--border);
  background: #fff;
  border-radius: 4px;
  font-size: 16px;
  line-height: 1;
}
.qty-ctrl button:hover:not(:disabled) { background: #f3f4f6; }
.qty-ctrl .tambah { background: var(--primary); border-color: var(--primary); color: #fff; }
.qty-ctrl .tambah:hover:not(:disabled) { background: var(--primary-dark); }
.qty-ctrl button:disabled { opacity: 0.4; cursor: not-allowed; }
.jumlah { flex: 1; text-align: center; font-weight: 600; }

/* ===== Keranjang ===== */
.cart-panel {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: 6px;
  padding: 14px;
  height: fit-content;
}
.cart-panel h2 {
  font-size: 16px;
  padding-bottom: 10px;
  border-bottom: 1px solid var(--border);
  margin-bottom: 12px;
}

#daftar-belanja {
  max-height: 200px;
  overflow-y: auto;
  margin-bottom: 10px;
  min-height: 60px;
}
.kosong-teks { text-align: center; color: var(--muted); font-size: 13px; padding: 20px 0; }

.baris { display: flex; justify-content: space-between; font-size: 13px; padding: 4px 0; gap: 8px; }
.baris.abu { color: var(--muted); }
.baris.total {
  font-size: 18px;
  font-weight: 700;
  border-top: 2px solid var(--text);
  margin-top: 8px;
  padding-top: 10px;
}

/* ===== Form ===== */
#form-bayar { border-top: 1px solid var(--border); padding-top: 12px; margin-top: 12px; }
#form-bayar label {
  display: block;
  font-size: 13px;
  font-weight: 500;
  margin: 10px 0 4px;
}
#form-bayar input[type="text"],
#form-bayar input[type="number"],
#form-bayar select {
  width: 100%;
  padding: 8px 10px;
  border: 1px solid var(--border);
  border-radius: 4px;
  outline: none;
  background: #fff;
}
#form-bayar input:focus,
#form-bayar select:focus { border-color: var(--primary); }
#bayar { font-size: 16px; font-weight: 600; }

/* Metode bayar */
.metode-pilih { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 4px; }
.metode-pilih label { margin: 0 !important; cursor: pointer; }
.metode-pilih input { display: none; }
.metode-pilih span {
  display: block;
  text-align: center;
  padding: 7px 4px;
  font-size: 13px;
  border: 1px solid var(--border);
  border-radius: 4px;
  background: #fff;
}
.metode-pilih input:checked + span {
  background: var(--primary);
  border-color: var(--primary);
  color: #fff;
  font-weight: 500;
}

/* Tombol cepat */
.cepat { display: flex; gap: 4px; flex-wrap: wrap; margin-top: 6px; }
.cepat button, .tombol-kecil, .rek-no button {
  padding: 4px 10px;
  border: 1px solid var(--border);
  background: #fff;
  border-radius: 4px;
  font-size: 12px;
}
.cepat button:hover, .tombol-kecil:hover, .rek-no button:hover {
  background: #f3f4f6;
  border-color: var(--primary);
}
.tombol-kecil { display: block; margin: 8px auto 0; }

/* QRIS */
.qr-kotak {
  display: grid; place-items: center;
  min-height: 160px;
  margin-top: 10px;
  padding: 12px;
  border: 1px dashed var(--border);
  border-radius: 4px;
  text-align: center;
  font-size: 13px;
  color: var(--muted);
}
.qr-nominal {
  text-align: center;
  font-size: 18px;
  font-weight: 700;
  color: var(--primary);
  margin: 8px 0 2px;
}
.kecil { text-align: center; font-size: 12px; color: var(--muted); margin: 2px 0; }

/* Bank */
.rek {
  margin-top: 8px;
  padding: 10px;
  border: 1px solid var(--border);
  border-radius: 4px;
  background: #fafafa;
}
.rek .kecil { text-align: left; }
.rek-no {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 2px 0 6px;
  font-family: monospace;
  font-size: 15px;
  font-weight: 600;
}

/* Konfirmasi */
.konfirmasi {
  display: flex !important;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  font-weight: 400 !important;
}
.konfirmasi input { width: 16px; height: 16px; padding: 0; accent-color: var(--primary); }

/* Pesan */
#pesan { font-size: 13px; font-weight: 500; min-height: 18px; margin: 8px 0 6px; }
#pesan.kurang { color: var(--red); }
#pesan.cukup { color: var(--green); }

/* Submit */
.tombol-bayar {
  width: 100%;
  padding: 11px;
  border: 0;
  border-radius: 4px;
  background: var(--yellow);
  color: #1f2937;
  font-weight: 700;
  font-size: 15px;
}
.tombol-bayar:hover:not(:disabled) { background: #d97706; }
.tombol-bayar:disabled { opacity: 0.5; cursor: not-allowed; }
.tombol-teks {
  display: block;
  margin: 10px auto 0;
  background: none;
  border: 0;
  color: var(--muted);
  text-decoration: underline;
  font-size: 12px;
}

/* ===== Bar mobile ===== */
.bar-total {
  position: fixed;
  bottom: 12px; left: 12px; right: 12px;
  padding: 12px 16px;
  background: var(--primary);
  color: #fff;
  border-radius: 6px;
  display: flex;
  justify-content: space-between;
  text-decoration: none;
  z-index: 10;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}
.bar-total b { color: var(--yellow); font-size: 16px; }

@media (min-width: 900px) {
  .bar-total { display: none; }
  body { padding-bottom: 24px; }
}

/* ===== Footer ===== */
.foot {
  text-align: center;
  padding: 20px 16px;
  color: var(--muted);
  font-size: 12px;
}

/* ===== Struk ===== */
.struk {
  max-width: 360px;
  margin: 30px auto;
  padding: 24px 20px;
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 6px;
  font-family: "Courier New", monospace;
  font-size: 12.5px;
  line-height: 1.6;
}
.struk h2 { text-align: center; font-size: 16px; margin-bottom: 2px; }
.struk .tengah { text-align: center; color: var(--muted); font-size: 12px; }
.struk hr { border: 0; border-top: 1px dashed #bbb; margin: 10px 0; }
.struk .nama-item { font-weight: 600; margin-top: 6px; }
.struk .baris.besar { font-size: 14px; font-weight: 700; padding: 4px 0; }

.aksi { display: flex; gap: 6px; margin-top: 16px; }
.aksi button, .aksi a {
  flex: 1;
  padding: 9px;
  text-align: center;
  border: 1px solid var(--border);
  border-radius: 4px;
  background: #fff;
  font-size: 13px;
  text-decoration: none;
  color: var(--text);
}
.aksi a { background: var(--yellow); border-color: var(--yellow); font-weight: 600; }

/* ===== Print ===== */
@media print {
  body { background: #fff; padding: 0; }
  .topbar, .aksi, .foot { display: none; }
  .struk { border: 0; margin: 0; }
}

/* ===== Mobile ===== */
@media (max-width: 600px) {
  .product-grid { grid-template-columns: 1fr 1fr; }
  .brand-title { font-size: 17px; }
  .topbar-right { font-size: 12px; }
}