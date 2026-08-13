<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Masuk Hari Ini</p>
                        <h3 class="fw-bold mb-0"><?= $statistik['total_hari_ini'] ?></h3>
                    </div>
                    <div class="rounded-circle p-2 bg-primary bg-opacity-10">
                        <i class="bi bi-basket text-primary fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Sedang Antri</p>
                        <h3 class="fw-bold mb-0"><?= $statistik['antri'] ?></h3>
                    </div>
                    <div class="rounded-circle p-2 bg-warning bg-opacity-10">
                        <i class="bi bi-hourglass text-warning fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Diproses</p>
                        <h3 class="fw-bold mb-0"><?= $statistik['diproses'] ?></h3>
                    </div>
                    <div class="rounded-circle p-2 bg-info bg-opacity-10">
                        <i class="bi bi-arrow-repeat text-info fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Pendapatan Bulan Ini</p>
                        <h3 class="fw-bold mb-0" style="font-size:1.2rem">
                            Rp <?= number_format($statistik['pendapatan_bulan'], 0, ',', '.') ?>
                        </h3>
                    </div>
                    <div class="rounded-circle p-2 bg-success bg-opacity-10">
                        <i class="bi bi-cash text-success fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Transaksi Terbaru -->
<div class="card" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold">Transaksi Terbaru</h6>
        <a href="/transaksi/tambah" class="btn btn-primary btn-sm">
            <i class="bi bi-plus"></i> Input Barang Masuk
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode</th><th>Pelanggan</th>
                        <th>Tgl Masuk</th><th>Total</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($transaksi_terbaru, 0, 8) as $t): ?>
                    <tr>
                        <td><code><?= $t['kode_transaksi'] ?></code></td>
                        <td><?= esc($t['nama_pelanggan']) ?></td>
                        <td><?= date('d/m/Y', strtotime($t['tgl_masuk'])) ?></td>
                        <td>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge badge-<?= $t['status'] ?> px-2 py-1">
                                <?= ucfirst($t['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="/transaksi/detail/<?= $t['id_transaksi'] ?>"
                               class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($transaksi_terbaru)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
