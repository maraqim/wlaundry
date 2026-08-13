<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $t = $transaksi; ?>

<div class="row">
<div class="col-md-7">
<div class="card mb-3" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
    <div class="card-header bg-white py-3 d-flex justify-content-between">
        <h6 class="mb-0 fw-bold">Detail Transaksi</h6>
        <code><?= $t['kode_transaksi'] ?></code>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <td class="text-muted" style="width:40%">Pelanggan</td>
                <td class="fw-semibold"><?= esc($t['nama_pelanggan']) ?></td>
            </tr>
            <tr>
                <td class="text-muted">No. Telepon</td>
                <td><?= $t['no_telp'] ?></td>
            </tr>
            <tr>
                <td class="text-muted">Tanggal Masuk</td>
                <td><?= date('d F Y', strtotime($t['tgl_masuk'])) ?></td>
            </tr>
            <tr>
                <td class="text-muted">Tanggal Diambil</td>
                <td><?= $t['tgl_ambil'] ? date('d F Y', strtotime($t['tgl_ambil'])) : '-' ?></td>
            </tr>
            <tr>
                <td class="text-muted">Status</td>
                <td><span class="badge badge-<?= $t['status'] ?> px-2 py-1"><?= ucfirst($t['status']) ?></span></td>
            </tr>
        </table>

        <!-- Detail item laundry -->
        <h6 class="fw-bold mt-3 mb-2">Rincian Laundry</h6>
        <table class="table table-sm table-bordered">
            <thead class="table-light">
                <tr><th>Jenis</th><th>Berat</th><th>Harga/kg</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                <?php foreach ($t['detail'] as $d): ?>
                <tr>
                    <td><?= esc($d['jenis_laundry']) ?></td>
                    <td><?= $d['berat'] ?> kg</td>
                    <td>Rp <?= number_format($d['harga_per_kg'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
</div>

<div class="col-md-5">
    <!-- Update Status -->
    <?php if ($t['status'] !== 'diambil'): ?>
    <div class="card mb-3" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">Update Status</h6>
        </div>
        <div class="card-body">
            <form action="/transaksi/updateStatus/<?= $t['id_transaksi'] ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <select name="status" class="form-select">
                        <option value="antri"    <?= $t['status']=='antri'    ? 'selected':'' ?>>Antri</option>
                        <option value="diproses" <?= $t['status']=='diproses' ? 'selected':'' ?>>Diproses</option>
                        <option value="selesai"  <?= $t['status']=='selesai'  ? 'selected':'' ?>>Selesai</option>
                    </select>
                </div>
                <button class="btn btn-primary w-100">
                    <i class="bi bi-arrow-clockwise"></i> Update Status
                </button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tombol aksi -->
    <div class="d-grid gap-2">
        <a href="/transaksi/cetak/<?= $t['id_transaksi'] ?>"
           class="btn btn-outline-info" target="_blank">
            <i class="bi bi-printer"></i> Cetak Nota
        </a>
        <?php if ($t['status'] === 'selesai'): ?>
        <a href="/transaksi/konfirmasi/<?= $t['id_transaksi'] ?>"
           class="btn btn-success"
           onclick="return confirm('Konfirmasi barang sudah diambil pelanggan?')">
            <i class="bi bi-check-circle"></i> Konfirmasi Diambil
        </a>
        <?php endif; ?>
        <a href="/transaksi" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>
</div>

<?= $this->endSection() ?>
