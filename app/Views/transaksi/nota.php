<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota - <?= $transaksi['kode_transaksi'] ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; width: 300px; margin: 0 auto; padding: 10px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; }
        td { padding: 2px 0; }
        .right { text-align: right; }
        .total { font-size: 14px; font-weight: bold; }
        .no-print { margin-top: 15px; text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <?php $t = $transaksi; ?>

    <div class="center bold" style="font-size:16px">WLaundry</div>
    <div class="center">Sistem Informasi Laundry</div>
    <div class="divider"></div>

    <div>Kode : <?= $t['kode_transaksi'] ?></div>
    <div>Tgl  : <?= date('d/m/Y', strtotime($t['tgl_masuk'])) ?></div>
    <div>Nama : <?= esc($t['nama_pelanggan']) ?></div>
    <div>Telp : <?= $t['no_telp'] ?></div>

    <div class="divider"></div>

    <table>
        <tr>
            <td class="bold">Jenis</td>
            <td class="bold center">Berat</td>
            <td class="bold right">Subtotal</td>
        </tr>
        <?php foreach ($t['detail'] as $d): ?>
        <tr>
            <td><?= esc($d['jenis_laundry']) ?></td>
            <td class="center"><?= $d['berat'] ?>kg</td>
            <td class="right">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="divider"></div>

    <table>
        <tr>
            <td class="bold total">TOTAL</td>
            <td class="right bold total">Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
        </tr>
    </table>

    <div class="divider"></div>
    <div class="center">Terima kasih atas kepercayaan Anda!</div>
    <div class="center">Simpan nota ini sebagai bukti.</div>

    <div class="no-print">
        <button onclick="window.print()" style="padding:8px 20px;cursor:pointer">
            Cetak Nota
        </button>
        <button onclick="window.close()" style="padding:8px 20px;cursor:pointer;margin-left:8px">
            Tutup
        </button>
    </div>
</body>
</html>
