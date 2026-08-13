<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row">
<div class="col-md-8">
<div class="card" style="border-radius:12px;border:none;box-shadow:0 1px 3px rgba(0,0,0,0.07)">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">Input Barang Masuk</h6>
    </div>
    <div class="card-body">
        <form action="/transaksi/simpan" method="POST" id="formTransaksi">
            <?= csrf_field() ?>

            <!-- Kode Transaksi (otomatis) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Transaksi</label>
                <input type="text" name="kode_transaksi" class="form-control bg-light"
                       value="<?= $kode_baru ?>" readonly>
                <small class="text-muted">Kode generate otomatis oleh sistem</small>
            </div>

            <!-- Pilih Pelanggan -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                <select name="id_pelanggan" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php foreach ($pelanggan as $p): ?>
                    <option value="<?= $p['id_pelanggan'] ?>">
                        <?= esc($p['nama_pelanggan']) ?> - <?= $p['no_telp'] ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <small><a href="/pelanggan/tambah" target="_blank">+ Tambah pelanggan baru</a></small>
            </div>

            <!-- Tanggal Masuk -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Masuk <span class="text-danger">*</span></label>
                <input type="date" name="tgl_masuk" class="form-control"
                       value="<?= date('Y-m-d') ?>" required>
            </div>

            <!-- Detail Laundry (bisa tambah baris) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Detail Laundry</label>
                <div id="detailContainer">
                    <!-- Baris pertama (default) -->
                    <div class="row g-2 mb-2 detail-row">
                        <div class="col-md-4">
                            <select name="jenis_laundry[]" class="form-select" required>
                                <option value="Reguler">Reguler (Rp 7.000/kg)</option>
                                <option value="Express">Express (Rp 10.500/kg)</option>
                                <option value="Dry Clean">Dry Clean (Rp 17.000/kg)</option>
                                <option value="Setrika">Setrika saja (Rp 4.000/kg)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="berat[]" class="form-control berat"
                                   placeholder="Berat (kg)" step="0.1" min="0.1" required>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="harga_per_kg[]" class="form-control harga"
                                   placeholder="Harga/kg" value="7000" required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-danger btn-hapus-row w-100"
                                    onclick="hapusRow(this)" disabled>
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="tambahRow()">
                    <i class="bi bi-plus"></i> Tambah Jenis Laundry
                </button>
            </div>

            <!-- Total (kalkulasi otomatis) -->
            <div class="alert alert-light border d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Estimasi Total:</span>
                <span class="fw-bold text-primary fs-5" id="totalHarga">Rp 0</span>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan & Cetak Nota
                </button>
                <a href="/transaksi" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Harga default per jenis laundry
const hargaMap = {
    'Reguler': 7000, 'Express': 10500,
    'Dry Clean': 17000, 'Setrika': 4000
};

// Tambah baris detail laundry baru
function tambahRow() {
    const container = document.getElementById('detailContainer');
    const row = document.createElement('div');
    row.className = 'row g-2 mb-2 detail-row';
    row.innerHTML = `
        <div class="col-md-4">
            <select name="jenis_laundry[]" class="form-select" onchange="ubahHarga(this)" required>
                <option value="Reguler">Reguler (Rp 7.000/kg)</option>
                <option value="Express">Express (Rp 10.500/kg)</option>
                <option value="Dry Clean">Dry Clean (Rp 17.000/kg)</option>
                <option value="Setrika">Setrika saja (Rp 4.000/kg)</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" name="berat[]" class="form-control berat"
                   placeholder="Berat (kg)" step="0.1" min="0.1" oninput="hitungTotal()" required>
        </div>
        <div class="col-md-3">
            <input type="number" name="harga_per_kg[]" class="form-control harga"
                   placeholder="Harga/kg" value="7000" oninput="hitungTotal()" required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-outline-danger btn-hapus-row w-100" onclick="hapusRow(this)">
                <i class="bi bi-trash"></i>
            </button>
        </div>`;
    container.appendChild(row);
    // Enable semua tombol hapus kalau lebih dari 1 baris
    document.querySelectorAll('.btn-hapus-row').forEach(b => b.disabled = false);
}

// Hapus baris detail
function hapusRow(btn) {
    const rows = document.querySelectorAll('.detail-row');
    if (rows.length > 1) {
        btn.closest('.detail-row').remove();
        if (document.querySelectorAll('.detail-row').length === 1) {
            document.querySelector('.btn-hapus-row').disabled = true;
        }
        hitungTotal();
    }
}

// Otomatis ubah harga saat ganti jenis
function ubahHarga(select) {
    const harga = hargaMap[select.value] || 7000;
    const row   = select.closest('.detail-row');
    row.querySelector('.harga').value = harga;
    hitungTotal();
}

// Hitung total semua baris
function hitungTotal() {
    let total = 0;
    document.querySelectorAll('.detail-row').forEach(row => {
        const berat = parseFloat(row.querySelector('.berat').value) || 0;
        const harga = parseFloat(row.querySelector('.harga').value) || 0;
        total += berat * harga;
    });
    document.getElementById('totalHarga').textContent =
        'Rp ' + total.toLocaleString('id-ID');
}

// Pasang event listener ke baris pertama
document.querySelector('.berat').addEventListener('input', hitungTotal);
document.querySelector('.harga').addEventListener('input', hitungTotal);
</script>
<?= $this->endSection() ?>
