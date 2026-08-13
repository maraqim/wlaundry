<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
<div class="col-md-6">
<div class="card" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><?= $title ?></h6>
    </div>
    <div class="card-body">

        <!-- Tampilkan error validasi -->
        <?php if (session('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
            <?php foreach (session('errors') as $err): ?>
                <li><?= $err ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <?php
        // Tentukan action form: simpan (tambah) atau update (edit)
        $isEdit  = $pelanggan !== null;
        $action  = $isEdit ? "/pelanggan/update/{$pelanggan['id_pelanggan']}" : '/pelanggan/simpan';
        ?>

        <form action="<?= $action ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Pelanggan <span class="text-danger">*</span></label>
                <input type="text" name="nama_pelanggan" class="form-control"
                       placeholder="Contoh: Budi Santoso"
                       value="<?= old('nama_pelanggan', $pelanggan['nama_pelanggan'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                <input type="text" name="no_telp" class="form-control"
                       placeholder="Contoh: 081234567890"
                       value="<?= old('no_telp', $pelanggan['no_telp'] ?? '') ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"
                          placeholder="Alamat lengkap pelanggan"><?= old('alamat', $pelanggan['alamat'] ?? '') ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> <?= $isEdit ? 'Update' : 'Simpan' ?>
                </button>
                <a href="/pelanggan" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

<?= $this->endSection() ?>
