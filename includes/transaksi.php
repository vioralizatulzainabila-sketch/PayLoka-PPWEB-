<?php
// Membuat data transaksi dari form kasir. Hasil null kalau data tidak valid.
function buatTransaksi($input, $produk, $toko, $metode, $bank)
{
    $items = json_decode($input['items'] ?? '[]', true) ?: [];
    $baris = [];
    $subtotal = 0;

    foreach ($items as $item) {
        $p = $produk[$item['kode'] ?? ''] ?? null;
        if (!$p) continue;

        // jumlah tidak boleh melebihi stok yang ada
        $jumlah = max(0, min((int) $item['jumlah'], $p['stok']));
        if ($jumlah === 0) continue;

        $baris[] = [
            'kode'   => $p['kode'],
            'nama'   => $p['nama'],
            'harga'  => $p['harga'],
            'jumlah' => $jumlah,
        ];
        $subtotal += $p['harga'] * $jumlah;
    }

    if (!$baris) return null;

    $tagihan = hitungTagihan($subtotal, $toko);
    $cara = in_array($input['metode'] ?? '', $metode) ? $input['metode'] : 'Tunai';
    $bayar = $cara === 'Tunai' ? (int) ($input['bayar'] ?? 0) : $tagihan['total'];

    if ($bayar < $tagihan['total']) return null;

    $namaBank = '';
    if ($cara === 'Transfer') {
        foreach ($bank as $b) {
            if ($b['nama'] === ($input['bank'] ?? '')) $namaBank = $b['nama'];
        }
    }

    return [
        'id'       => nomorTransaksi(),
        'waktu'    => date('Y-m-d H:i:s'),
        'kasir'    => mb_substr(trim($input['kasir'] ?? ''), 0, 40) ?: 'Kasir',
        'metode'   => $cara,
        'bank'     => $namaBank,
        'ref'      => $cara === 'Tunai' ? '' : strtoupper(substr($cara, 0, 2)) . date('His') . rand(100, 999),
        'baris'    => $baris,
        'item'     => array_sum(array_column($baris, 'jumlah')),
        'subtotal' => $subtotal,
        'diskon'   => $tagihan['diskon'],
        'ppn'      => $tagihan['ppn'],
        'total'    => $tagihan['total'],
        'bayar'    => $bayar,
        'kembali'  => $bayar - $tagihan['total'],
    ];
}

// Simpan transaksi ke riwayat, lalu kurangi stok barang yang terjual
function simpanTransaksi($trx, $produk)
{
    $semua = bacaJson('transaksi.json');
    $semua[] = $trx;
    tulisJson('transaksi.json', $semua);

    $stok = bacaJson('stok.json');
    foreach ($trx['baris'] as $b) {
        $stok[$b['kode']] = $produk[$b['kode']]['stok'] - $b['jumlah'];
    }
    tulisJson('stok.json', $stok);
}

function cariTransaksi($id)
{
    foreach (bacaJson('transaksi.json') as $t) {
        if ($t['id'] === $id) return $t;
    }
    return null;
}