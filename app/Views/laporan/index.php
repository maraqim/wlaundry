<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$namaBulan = [
    1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
    5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
    9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
];
?>

<div class="card mb-4" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
    <div class="card-body py-3">
        <form action="/laporan" method="POST" class="row g-2 align-items-end">
            <?= csrf_field() ?>
            <div class="col-auto">
                <label class="form-label fw-semibold mb-1">Bulan</label>
                <select name="bulan" class="form-select">
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                    <option value="<?= $i ?>" <?= $bulan == $i ? 'selected' : '' ?>>
                        <?= $namaBulan[$i] ?>
                    </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-auto">
                <label class="form-label fw-semibold mb-1">Tahun</label>
                <select name="tahun" class="form-select">
                    <?php for ($y = date('Y'); $y >= date('Y') - 3; $y--): ?>
                    <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>>
                        <?= $y ?>
                    </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter"></i> Tampilkan
                </button>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                    <i class="bi bi-printer"></i> Cetak Laporan
                </button>
            </div>
        </form>
    </div>
</div>

<h6 class="fw-bold mb-3">Laporan Bulan <?= $namaBulan[(int)$bulan] ?> <?= $tahun ?></h6>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
            <div class="card-body">
                <p class="text-muted small mb-1">Total Transaksi</p>
                <h3 class="fw-bold mb-0"><?= $ringkasan['total_transaksi'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
            <div class="card-body">
                <p class="text-muted small mb-1">Total Pendapatan</p>
                <h5 class="fw-bold mb-0 text-success">
                    Rp <?= number_format($ringkasan['total_pendapatan'], 0, ',', '.') ?>
                </h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
            <div class="card-body">
                <p class="text-muted small mb-1">Sudah Diambil</p>
                <h3 class="fw-bold mb-0 text-secondary"><?= $ringkasan['sudah_diambil'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
            <div class="card-body">
                <p class="text-muted small mb-1">Belum Diambil</p>
                <h3 class="fw-bold mb-0 text-warning"><?= $ringkasan['belum_diambil'] ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">Detail Transaksi</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Kode</th><th>Pelanggan</th>
                        <th>Tgl Masuk</th><th>Tgl Ambil</th><th>Total</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($laporan)): ?>
                    <?php foreach ($laporan as $i => $l): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><code><?= $l['kode_transaksi'] ?></code></td>
                        <td><?= esc($l['nama_pelanggan']) ?></td>
                        <td><?= date('d/m/Y', strtotime($l['tgl_masuk'])) ?></td>
                        <td><?= $l['tgl_ambil'] ? date('d/m/Y', strtotime($l['tgl_ambil'])) : '-' ?></td>
                        <td>Rp <?= number_format($l['total_harga'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge badge-<?= $l['status'] ?> px-2 py-1">
                                <?= ucfirst($l['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="table-light fw-bold">
                        <td colspan="5" class="text-end">Total Pendapatan:</td>
                        <td>Rp <?= number_format($ringkasan['total_pendapatan'], 0, ',', '.') ?></td>
                        <td></td>
                    </tr>
                    <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada transaksi di bulan <?= $namaBulan[(int)$bulan] ?> <?= $tahun ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>