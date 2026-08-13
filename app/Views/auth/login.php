<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WLaundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #1a1f36;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            background: #fff; border-radius: 16px;
            padding: 2.5rem; width: 100%; max-width: 400px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .login-card .brand {
            text-align: center; margin-bottom: 2rem;
        }
        .login-card .brand i { font-size: 2.5rem; color: #0d6efd; }
        .login-card .brand h4 { margin-top: 8px; font-weight: 700; }
        .form-control { border-radius: 8px; padding: 10px 14px; }
        .btn-login { border-radius: 8px; padding: 10px; font-weight: 600; }
        .input-group-text { border-radius: 0 8px 8px 0 !important; cursor: pointer; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="brand">
        <i class="bi bi-droplet-fill"></i>
        <h4>WLaundry</h4>
        <p class="text-muted small mb-0">Sistem Informasi Pencatatan Laundry</p>
    </div>

    <!-- Tampilkan error kalau ada -->
    <?php if (session('error')): ?>
        <div class="alert alert-danger py-2">
            <i class="bi bi-exclamation-triangle me-1"></i> <?= session('error') ?>
        </div>
    <?php endif; ?>

    <form action="/login" method="POST">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label fw-semibold">Username</label>
            <input type="text" name="username" class="form-control"
                   placeholder="Masukkan username"
                   value="<?= old('username') ?>" required autofocus>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <input type="password" name="password" id="passInput"
                       class="form-control" placeholder="Masukkan password" required>
                <span class="input-group-text" onclick="togglePass()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </span>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-login w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
    </form>

    <p class="text-center text-muted small mt-3 mb-0">
        Default: admin / admin123
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass() {
    const input = document.getElementById('passInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>
