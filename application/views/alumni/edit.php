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
            font-variant-numeric: tabular-nums;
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
        .app-navbar {
            border-bottom: 1px solid var(--bs-border-color);
        }
        [data-bs-theme="light"] .app-navbar {
            background-color: #eef2f7;
            border-bottom-color: #c5d0de;
        }
        [data-bs-theme="dark"] .app-navbar {
            background-color: #111827;
            border-bottom-color: #1f2937;
        }
        .form-card {
            border-radius: 16px;
            overflow: hidden;
        }
        [data-bs-theme="light"] .form-card {
            background-color: #eef2f6;
            border: 1px solid #c2cddb;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        }
        [data-bs-theme="dark"] .form-card {
            background-color: #111827;
            border: 1px solid #1f2937;
        }
        .form-card-header {
            background: linear-gradient(135deg, #081a30 0%, #113a6e 100%);
            color: #f1f5f9;
            padding: 1.25rem 1.5rem;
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
        .preview-box {
            width: 72px;
            height: 72px;
            border-radius: 12px;
            border: 1px solid var(--bs-border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar app-navbar py-2 px-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 fs-6" href="<?= base_url('alumni'); ?>">
            <span class="d-inline-flex align-items-center justify-content-center rounded-2 text-warning" style="width: 32px; height: 32px; background-color: #0a2342;">
                <i class="bi bi-mortarboard-fill"></i>
            </span>
            <span>SIJ Alumni Connect</span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('alumni'); ?>" class="btn btn-outline-secondary btn-sm rounded-2">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <button type="button" id="themeToggle" class="btn btn-outline-secondary btn-sm rounded-2" title="Ganti Tema">
                <i class="bi bi-sun-fill" id="themeIcon"></i>
            </button>
        </div>
    </div>
</nav>

<div class="container my-4 flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="form-card">
                <div class="form-card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-0">Perbarui Data Alumni</h5>
                        <small class="text-white-50">ID Registrasi: #SIJ-<?= htmlspecialchars($alumni['tahun_lulus']); ?>-<?= str_pad($alumni['id'], 3, '0', STR_PAD_LEFT); ?></small>
                    </div>
                    <i class="bi bi-pencil-square fs-3 text-warning"></i>
                </div>

                <div class="p-4">
                    <?php if (validation_errors()) : ?>
                        <div class="alert alert-danger border-danger-subtle rounded-3 py-2 px-3 small mb-3">
                            <?= validation_errors('<div class="mb-1"><i class="bi bi-exclamation-circle me-1"></i>', '</div>'); ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('alumni/edit/' . $alumni['id']); ?>" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" value="<?= set_value('nama', $alumni['nama']); ?>" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label small fw-semibold">Tahun Masuk SIJ <span class="text-danger">*</span></label>
                                <input type="number" name="tahun_masuk" class="form-control" value="<?= set_value('tahun_masuk', $alumni['tahun_masuk']); ?>" min="1990" max="2035" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small fw-semibold">Tahun Lulus SIJ <span class="text-danger">*</span></label>
                                <input type="number" name="tahun_lulus" class="form-control" value="<?= set_value('tahun_lulus', $alumni['tahun_lulus']); ?>" min="1990" max="2035" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Pekerjaan / Kampus Saat Ini <span class="text-danger">*</span></label>
                            <input type="text" name="pekerjaan" class="form-control" value="<?= set_value('pekerjaan', $alumni['pekerjaan']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nomor HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" value="<?= set_value('no_hp', $alumni['no_hp']); ?>">
                        </div>

                        <?php 
                            $has_foto = !empty($alumni['foto']) && file_exists(FCPATH . 'assets/uploads/' . $alumni['foto']);
                            $foto_src = $has_foto ? base_url('assets/uploads/' . $alumni['foto']) : '';
                        ?>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Foto Profil Alumni</label>
                            <div class="d-flex align-items-center gap-3">
                                <div class="preview-box bg-body-tertiary">
                                    <i class="bi bi-person text-muted fs-3 <?= $has_foto ? 'd-none' : ''; ?>" id="previewPlaceholder"></i>
                                    <img id="previewImg" src="<?= $foto_src; ?>" alt="Foto Alumni" class="w-100 h-100 object-fit-cover <?= $has_foto ? '' : 'd-none'; ?>">
                                </div>
                                <div class="flex-grow-1">
                                    <input type="file" name="foto" id="fotoInput" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                                    <div class="form-text small">Biarkan kosong jika tidak ingin mengganti foto. Maksimal 2 MB.</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="<?= base_url('alumni'); ?>" class="btn btn-outline-secondary px-4 rounded-2">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 rounded-2 fw-semibold">
                                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('fotoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const img  = document.getElementById('previewImg');
        const icon = document.getElementById('previewPlaceholder');
        if (file) {
            img.src = URL.createObjectURL(file);
            img.classList.remove('d-none');
            icon.classList.add('d-none');
        }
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
