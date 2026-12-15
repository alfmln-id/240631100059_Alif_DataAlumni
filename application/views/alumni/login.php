<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $judul; ?></title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%230a2342'/%3E%3Cpath d='M50 22L14 39l36 17 30-14.2V64h6V39L50 22zm-22 28.5v13c0 7.5 10 13.5 22 13.5s22-6 22-13.5v-13L50 61 28 50.5z' fill='%23f59e0b'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script>
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sij_theme') || 'light');
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        html[data-bs-theme="light"] body {
            background-color: #dce3ec;
            color: #1e293b;
        }
        html[data-bs-theme="dark"] body {
            background-color: #0b111a;
            color: #cbd5e1;
        }
        .login-card {
            border-radius: 16px;
            overflow: hidden;
            max-width: 420px;
            width: 100%;
        }
        [data-bs-theme="light"] .login-card {
            background-color: #eef2f6;
            border: 1px solid #c2cddb;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        [data-bs-theme="dark"] .login-card {
            background-color: #111827;
            border: 1px solid #1f2937;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        }
        .login-header {
            background: linear-gradient(135deg, #081a30 0%, #113a6e 100%);
            color: #f1f5f9;
            padding: 1.75rem 1.75rem 1.5rem;
            border-bottom: 3px solid #f59e0b;
        }
        [data-bs-theme="light"] .form-control {
            background-color: #f8fafc;
            border-color: #bcc8d8;
            color: #1e293b;
        }
        [data-bs-theme="dark"] .form-control {
            background-color: #0f172a;
            border-color: #334155;
            color: #e2e8f0;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
        }
    </style>
</head>
<body>

<div class="container flex-grow-1 d-flex flex-column align-items-center justify-content-center py-4">
    <div class="login-card">
        <div class="login-header text-center">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-warning text-dark mb-2" style="width: 46px; height: 46px;">
                <i class="bi bi-shield-lock-fill fs-4"></i>
            </div>
            <h5 class="fw-bold mb-1">Portal Administrator</h5>
            <div class="small text-white-50">Direktori Alumni Sekolah Indonesia Jeddah</div>
        </div>

        <div class="p-4">
            <?php if ($this->session->flashdata('error')) : ?>
                <div class="alert alert-danger border-danger-subtle rounded-3 py-2 px-3 small d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span><?= $this->session->flashdata('error'); ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('alumni/login'); ?>" method="post">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Username Admin</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" id="passInput" class="form-control" placeholder="Masukkan password" required>
                        <button type="button" class="btn btn-outline-secondary" id="togglePass" title="Lihat Password">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 rounded-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                </button>
            </form>

            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <a href="<?= base_url('alumni'); ?>" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Direktori
                </a>
                <button type="button" id="themeToggle" class="btn btn-sm btn-outline-secondary rounded-2" title="Ganti Tema">
                    <i class="bi bi-sun-fill" id="themeIcon"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const passInput = document.getElementById('passInput');
    const eyeIcon   = document.getElementById('eyeIcon');
    document.getElementById('togglePass').addEventListener('click', () => {
        const isPass = passInput.type === 'password';
        passInput.type = isPass ? 'text' : 'password';
        eyeIcon.className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
    });

    const themeToggle = document.getElementById('themeToggle');
    const themeIcon   = document.getElementById('themeIcon');
    function applyTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        localStorage.setItem('sij_theme', theme);
        themeIcon.className = theme === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
    }
    applyTheme(localStorage.getItem('sij_theme') || 'light');
    themeToggle.addEventListener('click', () => {
        applyTheme(document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
    });
</script>
</body>
</html>