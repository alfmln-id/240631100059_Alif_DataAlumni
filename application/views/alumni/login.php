<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #0f2942, #090d14 65%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #111822;
            border: 1px solid #1e293b;
            border-radius: 1rem;
            width: 100%;
            max-width: 410px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
        }
    </style>
</head>
<body>
    <?php $is_admin_mode = (isset($mode_login) && $mode_login === 'admin'); ?>
    <div class="login-card p-4 p-sm-5 mx-3">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-success bg-opacity-10 text-success mb-3" style="width: 52px; height: 52px;">
                <i class="bi <?= $is_admin_mode ? 'bi-shield-lock-fill' : 'bi-people-fill'; ?> fs-3"></i>
            </div>
            <h5 class="fw-bold text-white mb-1">
                <?= $is_admin_mode ? 'Login Administrator' : 'Direktori Alumni SIJ'; ?>
            </h5>
            <p class="small text-secondary mb-0">
                <?= $is_admin_mode
                    ? 'Akses khusus pengelola data alumni Sekolah Indonesia Jeddah.'
                    : 'Silakan masuk menggunakan akun alumni terverifikasi untuk mengakses buku kontak.'; ?>
            </p>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger py-2 px-3 small rounded-3">
                <i class="bi bi-exclamation-circle me-1"></i> <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('pesan')): ?>
            <div class="alert alert-success py-2 px-3 small rounded-3">
                <i class="bi bi-check-circle me-1"></i> <?= $this->session->flashdata('pesan'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= $is_admin_mode ? base_url('alumni/login') : base_url('alumni/login_alumni'); ?>" method="post" autocomplete="off">
            <div class="mb-3">
                <label class="form-label small fw-medium text-light">Username</label>
                <input type="text" name="username" class="form-control bg-dark border-secondary text-white" placeholder="<?= $is_admin_mode ? 'Username admin' : 'Username alumni'; ?>" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-medium text-light">Password / Kode Akses</label>
                <div class="input-group">
                    <input type="password" name="password" id="passInput" class="form-control bg-dark border-secondary text-white" placeholder="••••••••" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePass">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100 fw-semibold py-2 rounded-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Direktori
            </button>
        </form>
    </div>

    <script>
        document.getElementById('togglePass').addEventListener('click', function() {
            const input = document.getElementById('passInput');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    </script>
</body>
</html>
