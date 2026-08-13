<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold">Daftar Pelanggan</h6>
        <a href="/pelanggan/tambah" class="btn btn-primary btn-sm">
            <i class="bi bi-plus"></i> Tambah Pelanggan
        </a>
    </div>
    <div class="card-body">
        <!-- Form cari -->
        <form action="/pelanggan" method="GET" class="mb-3">
            <div class="input-group" style="max-width:350px">
                <input type="text" name="cari" class="form-control"
                       placeholder="Cari nama / no. telp..."
                       value="<?= esc($keyword ?? '') ?>">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
                <?php if (!empty($keyword)): ?>
                <a href="/pelanggan" class="btn btn-outline-danger">
                    <i class="bi bi-x"></i>
                </a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th><th>Nama Pelanggan</th>
                        <th>No. Telepon</th><th>Alamat</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pelanggan as $i => $p): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td class="fw-semibold"><?= esc($p['nama_pelanggan']) ?></td>
                        <td><?= esc($p['no_telp']) ?></td>
                        <td class="text-muted"><?= esc($p['alamat']) ?></td>
                        <td>
                            <a href="/pelanggan/edit/<?= $p['id_pelanggan'] ?>"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="/pelanggan/hapus/<?= $p['id_pelanggan'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus pelanggan ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pelanggan)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">
                        Tidak ada data pelanggan
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
