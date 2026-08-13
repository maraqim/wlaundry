<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row">
<div class="col-md-4">
    <!-- Form tambah rak -->
    <div class="card mb-3" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">Tambah Penempatan Rak</h6>
        </div>
        <div class="card-body">
            <form action="/rak/simpan" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Transaksi</label>
                    <select name="id_transaksi" class="form-select" required>
                        <option value="">-- Pilih Transaksi --</option>
                        <?php foreach ($transaksi_aktif as $t): ?>
                        <option value="<?= $t['id_transaksi'] ?>">
                            <?= $t['kode_transaksi'] ?> - <?= esc($t['nama_pelanggan']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Hanya transaksi yang belum punya rak</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor Rak</label>
                    <input type="text" name="nomor_rak" class="form-control"
                           placeholder="Contoh: A1, B2, C3" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control"
                           placeholder="Opsional">
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-plus"></i> Simpan
                </button>
            </form>
        </div>
    </div>
</div>

<div class="col-md-8">
    <!-- Daftar rak -->
    <div class="card" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">Daftar Penempatan Rak</h6>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Nomor Rak</th><th>Kode Transaksi</th>
                        <th>Pelanggan</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($rak)): ?>
                    <?php foreach ($rak as $i => $r): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><span class="badge bg-primary fs-6"><?= esc($r['nomor_rak']) ?></span></td>
                        <td><code><?= $r['kode_transaksi'] ?></code></td>
                        <td><?= esc($r['nama_pelanggan']) ?></td>
                        <td>
                            <span class="badge badge-<?= $r['status'] ?> px-2 py-1">
                                <?= ucfirst($r['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="/rak/hapus/<?= $r['id_rak'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus penempatan rak ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada penempatan rak
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<?= $this->endSection() ?>