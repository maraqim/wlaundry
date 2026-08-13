<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold">Data Transaksi</h6>
        <a href="/transaksi/tambah" class="btn btn-primary btn-sm">
            <i class="bi bi-plus"></i> Input Barang Masuk
        </a>
    </div>
    <div class="card-body">
        <div class="d-flex gap-2 mb-3">
            <a href="/transaksi" class="btn btn-sm <?= empty($status_aktif) ? 'btn-secondary text-white' : 'btn-outline-secondary' ?>">Semua</a>
            <a href="/transaksi?status=antri" class="btn btn-sm <?= $status_aktif=='antri' ? 'btn-warning' : '' ?>" style="<?= $status_aktif!='antri' ? 'background:#fff3cd;color:#856404' : '' ?>">Antri</a>
            <a href="/transaksi?status=diproses" class="btn btn-sm <?= $status_aktif=='diproses' ? 'btn-info text-white' : '' ?>" style="<?= $status_aktif!='diproses' ? 'background:#cff4fc;color:#055160' : '' ?>">Diproses</a>
            <a href="/transaksi?status=selesai" class="btn btn-sm <?= $status_aktif=='selesai' ? 'btn-success text-white' : '' ?>" style="<?= $status_aktif!='selesai' ? 'background:#d1e7dd;color:#0a3622' : '' ?>">Selesai</a>
            <a href="/transaksi?status=diambil" class="btn btn-sm btn-outline-secondary">Diambil</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th><th>Kode Transaksi</th><th>Pelanggan</th>
                        <th>Tgl Masuk</th><th>Total</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transaksi as $i => $t): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><code><?= $t['kode_transaksi'] ?></code></td>
                        <td>
                            <div class="fw-semibold"><?= esc($t['nama_pelanggan']) ?></div>
                            <small class="text-muted"><?= $t['no_telp'] ?></small>
                        </td>
                        <td><?= date('d/m/Y', strtotime($t['tgl_masuk'])) ?></td>
                        <td>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge badge-<?= $t['status'] ?> px-2 py-1">
                                <?= ucfirst($t['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="/transaksi/detail/<?= $t['id_transaksi'] ?>"
                                   class="btn btn-outline-secondary btn-sm" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="/transaksi/cetak/<?= $t['id_transaksi'] ?>"
                                   class="btn btn-outline-info btn-sm" title="Cetak Nota" target="_blank">
                                    <i class="bi bi-printer"></i>
                                </a>
                                <?php if ($t['status'] === 'selesai'): ?>
                                <a href="/transaksi/konfirmasi/<?= $t['id_transaksi'] ?>"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('Konfirmasi barang sudah diambil?')">
                                    <i class="bi bi-check2"></i> Ambil
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($transaksi)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">
                        Tidak ada transaksi
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>