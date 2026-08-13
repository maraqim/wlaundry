<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Masuk Hari Ini</p>
                        <h3 class="fw-bold mb-0"><?php echo $statistik['total_hari_ini']; ?></h3>
                    </div>
                    <div class="rounded-circle p-2 bg-primary bg-opacity-10">
                        <i class="bi bi-basket text-primary fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Total Pelanggan</p>
                        <h3 class="fw-bold mb-0"><?php echo $total_pelanggan; ?></h3>
                    </div>
                    <div class="rounded-circle p-2 bg-success bg-opacity-10">
                        <i class="bi bi-people text-success fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Pendapatan Bulan Ini</p>
                        <h3 class="fw-bold mb-0" style="font-size:1.2rem">
                            Rp <?php echo number_format($statistik['pendapatan_bulan'], 0, ',', '.'); ?>
                        </h3>
                    </div>
                    <div class="rounded-circle p-2 bg-warning bg-opacity-10">
                        <i class="bi bi-cash text-warning fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Sedang Antri</p>
                        <h3 class="fw-bold mb-0"><?php echo $statistik['antri']; ?></h3>
                    </div>
                    <div class="rounded-circle p-2 bg-warning bg-opacity-10">
                        <i class="bi bi-hourglass text-warning fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Diproses</p>
                        <h3 class="fw-bold mb-0"><?php echo $statistik['diproses']; ?></h3>
                    </div>
                    <div class="rounded-circle p-2 bg-info bg-opacity-10">
                        <i class="bi bi-arrow-repeat text-info fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Selesai</p>
                        <h3 class="fw-bold mb-0"><?php echo $statistik['selesai']; ?></h3>
                    </div>
                    <div class="rounded-circle p-2 bg-success bg-opacity-10">
                        <i class="bi bi-check-circle text-success fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Shortcut ke laporan -->
<div class="card" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
    <div class="card-body text-center py-5">
        <i class="bi bi-file-earmark-bar-graph" style="font-size:3rem;color:#0d6efd"></i>
        <h5 class="mt-3 fw-bold">Lihat Laporan Operasional</h5>
        <p class="text-muted">Pantau pendapatan dan transaksi secara detail per bulan</p>
        <a href="/laporan" class="btn btn-primary px-4">
            <i class="bi bi-arrow-right"></i> Buka Laporan
        </a>
    </div>
</div>

<?= $this->endSection() ?>