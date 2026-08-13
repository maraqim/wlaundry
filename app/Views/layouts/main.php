<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'WLaundry' ?> - Sistem Informasi WLaundry</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background: #f5f6fa; }

        /* Sidebar */
        .sidebar {
            width: 240px; min-height: 100vh;
            background: #1a1f36;
            position: fixed; top: 0; left: 0;
            padding-top: 20px; z-index: 100;
        }
        .sidebar .brand {
            color: #fff; font-size: 1.2rem;
            font-weight: 700; padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 10px 20px; border-radius: 8px;
            margin: 2px 10px; transition: all 0.2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar .nav-link i { margin-right: 8px; }

        /* Main content */
        .main-content {
            margin-left: 240px;
            padding: 20px;
        }

        /* Topbar */
        .topbar {
            background: #fff;
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        /* Cards statistik */
        .stat-card {
            border-radius: 12px; border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.07);
        }

        /* Badge status */
        .badge-antri    { background: #fff3cd; color: #856404; }
        .badge-diproses { background: #cff4fc; color: #055160; }
        .badge-selesai  { background: #d1e7dd; color: #0a3622; }
        .badge-diambil  { background: #e2e3e5; color: #41464b; }

        /* Tabel */
        .table { border-radius: 12px; overflow: hidden; }
        .table thead th { background: #f8f9fa; font-weight: 600; font-size: 0.85rem; }

        @media print {
            .sidebar, .topbar, .no-print { display: none !important; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">
        <i class="bi bi-droplet-fill text-primary"></i> WLaundry
    </div>
    <nav class="nav flex-column mt-3">
    <!-- Menu untuk SEMUA role -->
    <a href="/dashboard" class="nav-link <?= (uri_string() == 'dashboard') ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <!-- Menu khusus ADMIN -->
    <?php if (session('role') == 'admin'): ?>
    <a href="/pelanggan" class="nav-link <?= str_starts_with(uri_string(), 'pelanggan') ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Data Pelanggan
    </a>
    <a href="/transaksi" class="nav-link <?= str_starts_with(uri_string(), 'transaksi') ? 'active' : '' ?>">
        <i class="bi bi-basket"></i> Transaksi
    </a>
    <a href="/rak" class="nav-link <?= str_starts_with(uri_string(), 'rak') ? 'active' : '' ?>">
        <i class="bi bi-grid-3x3"></i> Penempatan Rak
    </a>
    <?php endif; ?>

    <!-- Menu khusus PEMILIK -->
    <?php if (session('role') == 'pemilik'): ?>
    <a href="/laporan" class="nav-link <?= str_starts_with(uri_string(), 'laporan') ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan
    </a>
    <?php endif; ?>

    <hr style="border-color:rgba(255,255,255,0.1); margin: 10px 20px;">
    <a href="/logout" class="nav-link text-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</nav>
    <div style="position:absolute;bottom:20px;left:20px;right:20px;">
        <div style="background:rgba(255,255,255,0.05);border-radius:8px;padding:10px;">
            <small class="text-white-50 d-block">Login sebagai</small>
            <span class="text-white fw-bold"><?= session('nama_admin') ?></span>
            <span class="badge bg-primary ms-1 text-capitalize" style="font-size:0.7rem"><?= session('role') ?></span>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- Topbar -->
    <div class="topbar">
        <h5 class="mb-0 fw-bold"><?= $title ?? '' ?></h5>
        <span class="text-muted small"><i class="bi bi-calendar3"></i> <?= date('d F Y') ?></span>
    </div>

    <!-- Flash message sukses -->
    <?php if (session('sukses')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i> <?= session('sukses') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Flash message error -->
    <?php if (session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i> <?= session('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- KONTEN HALAMAN -->
    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
