<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $judul; ?></title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23081b33'/%3E%3Cpath d='M50 22L14 39l36 17 30-14.2V64h6V39L50 22zm-22 28.5v13c0 7.5 10 13.5 22 13.5s22-6 22-13.5v-13L50 61 28 50.5z' fill='%23f59e0b'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script>
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sij_theme') || 'light');
    </script>
    <style>
        :root {
            --sij-navy-deep: #07172c;
            --sij-navy: #0b2545;
            --sij-blue: #1d4ed8;
            --sij-gold: #d97706;
            --sij-gold-bright: #f59e0b;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.01em;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        html[data-bs-theme="light"] body {
            background-color: #dfe6ee;
            color: #1e293b;
        }
        html[data-bs-theme="dark"] body {
            background-color: #090d14;
            color: #cbd5e1;
        }

        .app-navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            border-bottom: 1px solid var(--bs-border-color);
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        [data-bs-theme="light"] .app-navbar {
            background-color: #eef3f8;
            border-bottom-color: #c6d2e0;
        }
        [data-bs-theme="dark"] .app-navbar {
            background-color: #0f1520;
            border-bottom-color: #1e293b;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: linear-gradient(145deg, #0b2545 0%, #07172c 100%);
            border: 1px solid rgba(245, 158, 11, 0.35);
            color: #f59e0b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(7, 23, 44, 0.18);
        }

        .sij-card {
            border-radius: 14px;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        [data-bs-theme="light"] .sij-card {
            background-color: #f4f7fa;
            border: 1px solid #c6d2e0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.03);
        }
        [data-bs-theme="dark"] .sij-card {
            background-color: #111822;
            border: 1px solid #1e293b;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.28);
        }
        .kpi-card:hover {
            transform: translateY(-2px);
        }
        [data-bs-theme="light"] .kpi-card:hover {
            border-color: #9fb2c9;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.07);
        }
        [data-bs-theme="dark"] .kpi-card:hover {
            border-color: #334155;
        }

        [data-bs-theme="dark"] .sij-card h2,
        [data-bs-theme="dark"] .sij-card h3,
        [data-bs-theme="dark"] .sij-card h5,
        [data-bs-theme="dark"] .sij-card h6,
        [data-bs-theme="dark"] .sij-card .fw-bold,
        [data-bs-theme="dark"] .sij-card .fw-semibold {
            color: #f1f5f9;
        }

        .hero-editorial {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            color: #f1f5f9;
            background-color: #07172c;
            background-image:
                linear-gradient(270deg, #07172c 0%, rgba(7, 23, 44, 0.65) 6%, rgba(7, 23, 44, 0) 16%),
                linear-gradient(180deg, rgba(7, 23, 44, 0.50) 0%, rgba(7, 23, 44, 0.12) 40%, rgba(7, 23, 44, 0.60) 100%),
                linear-gradient(96deg,
                    #07172c 0%,
                    #0a213e 36%,
                    rgba(10, 33, 62, 0.88) 50%,
                    rgba(12, 41, 77, 0.45) 70%,
                    rgba(7, 23, 44, 0.30) 100%
                ),
                url('<?= base_url("assets/img/bg-sij.webp"); ?>');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: 88% 45%;
            min-height: 235px;
            display: flex;
            align-items: center;
            border: 1px solid #1b365d;
            box-shadow: 0 10px 28px rgba(7, 23, 44, 0.22);
        }

        .btn-hero-action {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #e2e8f0;
            font-size: 13.5px;
            transition: all 0.18s ease;
        }
        .btn-hero-action:hover {
            background: rgba(255, 255, 255, 0.16);
            border-color: rgba(255, 255, 255, 0.32);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.15rem;
        }

        .filter-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: var(--bs-secondary-color);
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }
        .filter-pill:hover {
            color: var(--bs-body-color);
            background-color: rgba(100, 116, 139, 0.10);
        }
        .filter-pill.active {
            background-color: #0b2545;
            color: #f8fafc;
            font-weight: 600;
        }
        [data-bs-theme="dark"] .filter-pill.active {
            background-color: #1d4ed8;
            color: #f8fafc;
        }

        .search-field {
            display: flex;
            align-items: center;
            border-radius: 9px;
            padding: 3px 5px 3px 12px;
            border: 1px solid var(--bs-border-color);
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        [data-bs-theme="light"] .search-field {
            background-color: #e9eff5;
            border-color: #bcc9d8;
        }
        [data-bs-theme="dark"] .search-field {
            background-color: #0b1019;
            border-color: #273449;
        }
        .search-field:focus-within {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .search-field input {
            border: none;
            background: transparent;
            outline: none;
            box-shadow: none !important;
            font-size: 13.5px;
        }

        .sij-table thead th {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 0.8rem 0.9rem;
            border-bottom-width: 1px;
        }
        [data-bs-theme="light"] .sij-table thead th {
            background-color: #e7edf4;
            color: #475569;
            border-color: #c6d2e0;
        }
        [data-bs-theme="light"] .sij-table td {
            background-color: #f4f7fa;
            border-color: #dce4ee;
        }
        [data-bs-theme="light"] .sij-table tbody tr:hover td {
            background-color: #ebf0f6;
        }
        [data-bs-theme="dark"] .sij-table thead th {
            background-color: #161f2e;
            color: #94a3b8;
            border-color: #1e293b;
        }
        [data-bs-theme="dark"] .sij-table td {
            background-color: #111822;
            border-color: #1b2432;
            color: #cbd5e1;
        }
        [data-bs-theme="dark"] .sij-table tbody tr:hover td {
            background-color: #161f2d;
        }
        .sij-table tbody td {
            padding: 0.78rem 0.9rem;
        }

        .avatar-monogram {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12.5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            letter-spacing: 0.02em;
        }
        [data-bs-theme="light"] .avatar-monogram {
            background-color: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }
        [data-bs-theme="dark"] .avatar-monogram {
            background-color: rgba(37, 99, 235, 0.16);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.25);
        }

        .nama-link {
            cursor: pointer;
            transition: color 0.15s ease;
        }
        .nama-link:hover {
            color: #1d4ed8 !important;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        [data-bs-theme="dark"] .nama-link:hover {
            color: #60a5fa !important;
        }

        .modal-content {
            border-radius: 16px !important;
        }
        [data-bs-theme="light"] .modal-content {
            background-color: #f4f7fa !important;
            border: 1px solid #c6d2e0 !important;
        }
        [data-bs-theme="dark"] .modal-content {
            background-color: #111822 !important;
            border: 1px solid #1e293b !important;
        }

        .sij-ecard {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            background: linear-gradient(140deg, #07172c 0%, #0f325e 100%);
            color: #f1f5f9;
            border: 1px solid #1e3a5f;
            box-shadow: 0 12px 28px rgba(7, 23, 44, 0.28);
        }
        .sij-ecard-gold-bar {
            height: 4px;
            background: linear-gradient(90deg, #d97706 0%, #fbbf24 50%, #d97706 100%);
        }
        .ecard-meta-panel {
            background: rgba(7, 23, 44, 0.58);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
        }

        .sij-swal-popup {
            border-radius: 14px !important;
            padding: 1.5rem !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        [data-bs-theme="light"] .sij-swal-popup {
            background-color: #f4f7fa !important;
            color: #1e293b !important;
            border: 1px solid #c6d2e0 !important;
        }
        [data-bs-theme="dark"] .sij-swal-popup {
            background-color: #111827 !important;
            color: #e2e8f0 !important;
            border: 1px solid #1f2937 !important;
        }
        .sij-swal-target-box {
            background: rgba(220, 53, 69, 0.07);
            border: 1px solid rgba(220, 53, 69, 0.22);
            border-left: 4px solid #dc3545;
            border-radius: 10px;
            padding: 12px 14px;
            margin: 14px 0;
        }

        .help-trigger-btn {
            background-color: #081b33;
            color: #f1f5f9;
            border: 1px solid rgba(245, 158, 11, 0.45);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .help-trigger-btn:hover {
            background-color: #0d284b;
            color: #ffffff;
            transform: translateY(-2px);
        }
        [data-bs-theme="light"] .help-dropdown {
            background-color: #f4f7fa;
            border: 1px solid #c6d2e0;
        }
        [data-bs-theme="dark"] .help-dropdown {
            background-color: #111822;
            border: 1px solid #1e293b;
        }

        .app-footer {
            border-top: 1px solid var(--bs-border-color);
        }
        [data-bs-theme="light"] .app-footer {
            background-color: #eef3f8;
            border-top-color: #c6d2e0;
        }
        [data-bs-theme="dark"] .app-footer {
            background-color: #0f1520;
            border-top-color: #1e293b;
        }

        @media (max-width: 767.98px) {
            .hero-editorial {
                background-image:
                    linear-gradient(to bottom,
                        #07172c 0%,
                        rgba(10, 33, 62, 0.92) 60%,
                        rgba(7, 23, 44, 0.78) 100%
                    ),
                    url('<?= base_url("assets/img/bg-sij.webp"); ?>');
                background-position: center 55%;
            }
        }

        .print-header { display: none; }
        @media print {
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }
            .print-header {
                display: block !important;
                border-bottom: 2px solid #081b33;
                padding-bottom: 12px;
                margin-bottom: 18px;
            }
            .no-print, nav, footer, .card-footer, .search-field, .filter-pill, .btn-detail, .btn-hapus, a[href*="/edit/"] {
                display: none !important;
            }
            .sij-card {
                border: 1px solid #dee2e6 !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar app-navbar py-2 px-3 no-print">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 fs-6" href="<?= base_url(); ?>">
            <span class="brand-mark">
                <i class="bi bi-mortarboard-fill"></i>
            </span>
            <div class="lh-1">
                <span>SIJ Alumni Connect</span>
                <span class="d-block text-muted fw-normal" style="font-size: 10.5px;">Direktori Lulusan Resmi</span>
            </div>
        </a>

        <div class="d-flex align-items-center gap-2 gap-md-3">
            <span class="text-muted small d-none d-md-inline">
                <i class="bi bi-geo-alt me-1"></i>Sekolah Indonesia Jeddah &bull; K.S.A.
            </span>

            <?php if ($is_admin) : ?>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-2 px-2 py-1 d-none d-sm-inline-flex align-items-center gap-1">
                    <i class="bi bi-shield-check"></i> Pengelola Aktif
                </span>
                <a href="<?= base_url('alumni/logout'); ?>" class="btn btn-outline-danger btn-sm rounded-2 px-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            <?php endif; ?>

            <button type="button" id="themeToggle" class="btn btn-outline-secondary btn-sm rounded-2" aria-label="Ganti Tema" title="Ganti Mode Terang / Gelap">
                <i class="bi bi-sun-fill" id="themeIcon"></i>
            </button>
        </div>
    </div>
</nav>

<div class="container my-4 flex-grow-1">
    <div class="print-header text-center">
        <h4 class="fw-bold mb-1 text-uppercase">Direktori & Buku Kontak Resmi Alumni</h4>
        <div class="fw-semibold">Sekolah Indonesia Jeddah (SIJ) &bull; Kingdom of Saudi Arabia</div>
        <small class="text-muted">Dicetak pada: <?= date('d/m/Y H:i'); ?> WIB &bull; Total Data: <?= $total_alumni; ?> Alumni</small>
    </div>

    <div class="p-4 p-md-5 mb-4 hero-editorial no-print">
        <div class="row align-items-center w-100 g-3">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-2">Buku Kontak & Data Alumni SIJ</h2>
                <p class="mb-4 text-white-50" style="max-width: 470px; font-size: 14.5px; line-height: 1.6;">
                    Basis data terpusat untuk pendataan jejaring akademik, karier profesional, dan silaturahmi lulusan Sekolah Indonesia Jeddah.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <?php if ($is_admin) : ?>
                        <a href="<?= base_url('alumni/tambah'); ?>" class="btn btn-warning text-dark fw-semibold px-3 py-2 rounded-2">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Data
                        </a>
                        <button type="button" class="btn btn-hero-action fw-medium px-3 py-2 rounded-2" data-bs-toggle="modal" data-bs-target="#importModal">
                            <i class="bi bi-upload me-1"></i> Import CSV
                        </button>
                        <a href="<?= base_url('alumni/export_csv'); ?>" class="btn btn-hero-action fw-medium px-3 py-2 rounded-2">
                            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
                        </a>
                        <button type="button" id="btnCopyBroadcast" class="btn btn-hero-action fw-medium px-3 py-2 rounded-2" title="Salin daftar nama & kontak pada halaman ini">
                            <i class="bi bi-clipboard me-1"></i> Salin Kontak
                        </button>
                    <?php endif; ?>
                    <button type="button" onclick="window.print()" class="btn btn-hero-action fw-medium px-3 py-2 rounded-2">
                        <i class="bi bi-printer me-1"></i> Cetak Daftar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php 
        $total_studi = $statistik['Mahasiswa (Indonesia)'] + $statistik['Studi Timur Tengah/Luar'];
        $total_kerja = $statistik['Bekerja / Profesional'];
        $base_total  = max($total_semua, 1);
        $pct_indo    = round(($statistik['Mahasiswa (Indonesia)'] / $base_total) * 100);
        $pct_luar    = round(($statistik['Studi Timur Tengah/Luar'] / $base_total) * 100);
        $pct_kerja   = max(0, 100 - $pct_indo - $pct_luar);
    ?>
    <div class="row g-3 mb-4 no-print">
        <div class="col-lg-7">
            <div class="row g-3 h-100">
                <div class="col-6">
                    <div class="sij-card kpi-card p-3 h-100 d-flex align-items-center gap-3">
                        <div class="kpi-icon bg-primary-subtle text-primary d-none d-sm-inline-flex">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Data Ditampilkan</div>
                            <h4 class="fw-bold mb-0"><?= $total_alumni; ?> <span class="fs-6 fw-normal text-muted">/ <?= $total_semua; ?></span></h4>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="sij-card kpi-card p-3 h-100 d-flex align-items-center gap-3">
                        <div class="kpi-icon bg-info-subtle text-info d-none d-sm-inline-flex">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Angkatan Kelulusan</div>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <?php if (!empty($angkatan_list)) : ?>
                                    <?php foreach ($angkatan_list as $ang) : ?>
                                        <span class="badge bg-body-secondary text-body border fw-semibold">
                                            <?= htmlspecialchars($ang['tahun_lulus']); ?> (<?= $ang['jumlah']; ?>)
                                        </span>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <span class="fw-bold">2024 SIJ</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="sij-card kpi-card p-3 h-100 d-flex align-items-center gap-3">
                        <div class="kpi-icon bg-primary-subtle text-primary d-none d-sm-inline-flex">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Melanjutkan Studi</div>
                            <h4 class="fw-bold mb-0"><?= $total_studi; ?> <span class="fs-6 fw-normal text-muted">Alumni</span></h4>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="sij-card kpi-card p-3 h-100 d-flex align-items-center gap-3">
                        <div class="kpi-icon bg-warning-subtle text-warning d-none d-sm-inline-flex">
                            <i class="bi bi-briefcase-fill"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Bekerja / Profesional</div>
                            <h4 class="fw-bold mb-0"><?= $total_kerja; ?> <span class="fs-6 fw-normal text-muted">Alumni</span></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="sij-card p-3 p-sm-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h6 class="fw-bold mb-1">Sebaran Tujuan Alumni</h6>
                        <p class="text-muted small mb-2">Proporsi studi lanjut & karier lulusan:</p>
                        <ul class="list-unstyled small mb-0">
                            <li class="mb-1">
                                <span class="d-inline-block rounded-1 me-2" style="width:9px;height:9px;background:#2563eb;"></span>
                                Studi Indonesia: <strong><?= $statistik['Mahasiswa (Indonesia)']; ?></strong> <span class="text-muted">(<?= $pct_indo; ?>%)</span>
                            </li>
                            <li class="mb-1">
                                <span class="d-inline-block rounded-1 me-2" style="width:9px;height:9px;background:#10b981;"></span>
                                Timur Tengah & Luar: <strong><?= $statistik['Studi Timur Tengah/Luar']; ?></strong> <span class="text-muted">(<?= $pct_luar; ?>%)</span>
                            </li>
                            <li>
                                <span class="d-inline-block rounded-1 me-2" style="width:9px;height:9px;background:#f59e0b;"></span>
                                Bekerja / Profesional: <strong><?= $statistik['Bekerja / Profesional']; ?></strong> <span class="text-muted">(<?= $pct_kerja; ?>%)</span>
                            </li>
                        </ul>
                    </div>
                    <div style="width: 112px; height: 112px; flex-shrink: 0;">
                        <canvas id="alumniChart"></canvas>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 6px; border-radius: 6px;">
                    <div class="progress-bar" style="width: <?= $pct_indo; ?>%; background-color: #2563eb;" title="Studi Indonesia"></div>
                    <div class="progress-bar" style="width: <?= $pct_luar; ?>%; background-color: #10b981;" title="Timur Tengah & Luar"></div>
                    <div class="progress-bar" style="width: <?= $pct_kerja; ?>%; background-color: #f59e0b;" title="Bekerja"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="sij-card overflow-hidden">
        <div class="p-3 border-bottom" style="border-color: var(--bs-border-color) !important;">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-lg-7">
                    <?php 
                        $build_url = function($kat = null) use ($keyword, $tahun) {
                            $params = [];
                            if (!empty($kat))     $params['kategori'] = $kat;
                            if (!empty($tahun))   $params['tahun']    = $tahun;
                            if (!empty($keyword)) $params['keyword']  = $keyword;
                            return base_url('alumni' . (!empty($params) ? '?' . http_build_query($params) : ''));
                        };
                    ?>
                    <div class="d-flex flex-wrap align-items-center gap-1">
                        <span class="fw-bold me-2">Direktori Alumni</span>
                        <a href="<?= $build_url(null); ?>" class="filter-pill <?= empty($kategori) ? 'active' : ''; ?>">Semua</a>
                        <a href="<?= $build_url('indo'); ?>" class="filter-pill <?= ($kategori === 'indo') ? 'active' : ''; ?>">Kuliah Indonesia</a>
                        <a href="<?= $build_url('luar'); ?>" class="filter-pill <?= ($kategori === 'luar') ? 'active' : ''; ?>">Timur Tengah & Luar</a>
                        <a href="<?= $build_url('kerja'); ?>" class="filter-pill <?= ($kategori === 'kerja') ? 'active' : ''; ?>">Bekerja</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <form action="<?= base_url('alumni'); ?>" method="get" class="d-flex flex-wrap flex-sm-nowrap justify-content-lg-end gap-2">
                        <?php if (!empty($kategori)) : ?>
                            <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori); ?>">
                        <?php endif; ?>
                        <select name="tahun" class="form-select form-select-sm rounded-2" style="width: auto; min-width: 125px;" onchange="this.form.submit()" title="Filter Tahun Lulus">
                            <option value="">Semua Lulusan</option>
                            <?php if (!empty($angkatan_list)) : ?>
                                <?php foreach ($angkatan_list as $ang) : ?>
                                    <option value="<?= htmlspecialchars($ang['tahun_lulus']); ?>" <?= (($tahun ?? '') == $ang['tahun_lulus']) ? 'selected' : ''; ?>>
                                        Lulus <?= htmlspecialchars($ang['tahun_lulus']); ?> (<?= $ang['jumlah']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div class="search-field flex-grow-1" style="max-width: 310px;">
                            <i class="bi bi-search text-muted me-2"></i>
                            <input type="text" name="keyword" class="form-control form-control-sm" 
                                   placeholder="Cari nama, kampus, nomor..." 
                                   value="<?= htmlspecialchars($keyword ?? ''); ?>">
                            <?php if (!empty($keyword)) : ?>
                                <a href="<?= $build_url($kategori); ?>" class="text-muted me-2 text-decoration-none" title="Hapus Pencarian">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            <?php endif; ?>
                            <button type="submit" class="btn btn-primary btn-sm rounded-2 px-3 fw-medium">Cari</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php if (!empty($keyword) || !empty($kategori) || !empty($tahun)) : ?>
            <?php 
                $label_kat = [
                    'indo'  => 'Kuliah di Indonesia',
                    'luar'  => 'Studi Timur Tengah & Luar Negeri',
                    'kerja' => 'Bekerja / Profesional'
                ];
            ?>
            <div class="px-3 pt-3 no-print">
                <div class="alert alert-secondary border rounded-3 py-2 px-3 small mb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span>
                        Filter aktif:
                        <?php if (!empty($kategori)) : ?>
                            <span class="badge bg-primary ms-1"><?= $label_kat[$kategori] ?? $kategori; ?></span>
                        <?php endif; ?>
                        <?php if (!empty($tahun)) : ?>
                            <span class="badge bg-info text-dark ms-1">Angkatan <?= htmlspecialchars($tahun); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($keyword)) : ?>
                            <span class="badge bg-dark ms-1">"<?= htmlspecialchars($keyword); ?>"</span>
                        <?php endif; ?>
                        &bull; Ditemukan <strong><?= $total_alumni; ?></strong> data
                    </span>
                    <a href="<?= base_url('alumni'); ?>" class="btn btn-sm btn-outline-secondary rounded-2 py-0 px-2">
                        Reset
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table sij-table table-hover align-middle mb-0">
                <thead class="text-nowrap">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>Nama Lengkap</th>
                        <th class="text-center" width="8%">Masuk</th>
                        <th class="text-center" width="8%">Lulus</th>
                        <th>Afiliasi Studi / Karier</th>
                        <th class="text-center" width="16%">Kontak</th>
                        <th class="text-center no-print" width="14%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($alumni)) : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-search d-block fs-4 mb-2 opacity-50"></i>
                                Data alumni tidak ditemukan untuk kriteria pencarian ini.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php $no = $start + 1; foreach ($alumni as $row) : ?>
                        <?php 
                            $parts     = preg_split('/\s+/', trim($row['nama']));
                            $inisial   = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                            $is_mhs    = stripos($row['pekerjaan'], 'mahasiswa') !== false;
                            $reg_id    = 'SIJ-' . $row['tahun_lulus'] . '-' . str_pad($row['id'], 3, '0', STR_PAD_LEFT);
                            $has_foto  = !empty($row['foto']) && file_exists(FCPATH . 'assets/uploads/' . $row['foto']);
                            $foto_src  = $has_foto ? base_url('assets/uploads/' . $row['foto']) : '';

                            $raw_hp    = preg_replace('/[^0-9]/', '', $row['no_hp'] ?? '');
                            if ($is_admin) {
                                $tampil_hp = $row['no_hp'] ?: '-';
                            } elseif (strlen($raw_hp) >= 7) {
                                $tampil_hp = substr($raw_hp, 0, 4) . 'xxx' . substr($raw_hp, -3);
                            } else {
                                $tampil_hp = $raw_hp ? '08xxx' : '-';
                            }
                        ?>
                        <tr>
                            <td class="text-center text-muted text-nowrap"><?= $no++; ?></td>
                            <td class="text-nowrap">
                                <div class="d-flex align-items-center gap-2">
                                    <?php if ($has_foto) : ?>
                                        <img src="<?= $foto_src; ?>" alt="<?= htmlspecialchars($row['nama']); ?>" class="rounded-2 object-fit-cover border" width="34" height="34">
                                    <?php else : ?>
                                        <span class="avatar-monogram"><?= $inisial; ?></span>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-semibold nama-link lh-sm" onclick="this.closest('tr').querySelector('.btn-detail').click()" title="Klik untuk membuka E-Card">
                                            <?= htmlspecialchars($row['nama']); ?>
                                        </div>
                                        <small class="text-muted" style="font-size: 11px;">#<?= $reg_id; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center text-nowrap text-muted"><?= htmlspecialchars($row['tahun_masuk']); ?></td>
                            <td class="text-center text-nowrap">
                                <span class="badge bg-body-secondary text-body border fw-semibold"><?= htmlspecialchars($row['tahun_lulus']); ?></span>
                            </td>
                            <td class="text-nowrap">
                                <?php if ($is_mhs) : ?>
                                    <i class="bi bi-mortarboard text-primary me-1"></i>
                                <?php else : ?>
                                    <i class="bi bi-briefcase text-warning me-1"></i>
                                <?php endif; ?>
                                <span><?= htmlspecialchars($row['pekerjaan']); ?></span>
                            </td>
                            <td class="text-center text-nowrap">
                                <?php if (!empty($row['no_hp'])) : ?>
                                    <span class="badge bg-secondary bg-opacity-15 text-body border border-secondary-subtle px-3 py-2 rounded-pill fw-medium alumni-hp-item"
                                          data-nama="<?= htmlspecialchars($row['nama']); ?>"
                                          data-hp="<?= htmlspecialchars($tampil_hp); ?>"
                                          title="<?= $is_admin ? 'Kontak penuh (Mode Pengelola)' : 'Kontak disamarkan demi privasi alumni'; ?>">
                                        <i class="bi bi-shield-lock me-1"></i><?= htmlspecialchars($tampil_hp); ?>
                                    </span>
                                <?php else : ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center text-nowrap no-print">
                                <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                    <button type="button" 
                                            class="btn btn-outline-primary btn-sm rounded-2 btn-detail px-2"
                                            data-reg="<?= $reg_id; ?>"
                                            data-nama="<?= htmlspecialchars($row['nama']); ?>"
                                            data-inisial="<?= $inisial; ?>"
                                            data-masuk="<?= htmlspecialchars($row['tahun_masuk']); ?>"
                                            data-lulus="<?= htmlspecialchars($row['tahun_lulus']); ?>"
                                            data-pekerjaan="<?= htmlspecialchars($row['pekerjaan']); ?>"
                                            data-hp="<?= htmlspecialchars($tampil_hp); ?>"
                                            data-foto="<?= $foto_src; ?>"
                                            title="Kartu Digital Alumni">
                                        <i class="bi bi-person-vcard"></i>
                                    </button>

                                    <?php if ($is_admin) : ?>
                                        <a href="<?= base_url('alumni/edit/' . $row['id']); ?>" class="btn btn-outline-warning btn-sm rounded-2 px-2" title="Edit Data">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm rounded-2 btn-hapus px-2" 
                                                data-url="<?= base_url('alumni/hapus/' . $row['id']); ?>"
                                                data-nama="<?= htmlspecialchars($row['nama']); ?>"
                                                data-pekerjaan="<?= htmlspecialchars($row['pekerjaan']); ?>"
                                                title="Hapus Data">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-color: var(--bs-border-color) !important;">
            <small class="text-muted">
                Menampilkan <strong><?= count($alumni); ?></strong> dari <strong><?= $total_alumni; ?></strong> data (Total basis data: <?= $total_semua; ?>)
            </small>
            <?= $pagination; ?>
        </div>
    </div>
</div>

<!-- MODAL KARTU KONTAK DIGITAL -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 560px;">
        <div class="modal-content overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4">
                <h6 class="modal-title fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-person-vcard text-primary"></i>
                    <span>Kartu Digital Alumni SIJ</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3 p-sm-4">
                <div id="ecardCaptureArea" class="sij-ecard mb-3">
                    <div class="sij-ecard-gold-bar"></div>
                    <div class="p-3 p-sm-4">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom border-white border-opacity-15">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-warning text-dark rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; flex-shrink: 0;">
                                    <i class="bi bi-mortarboard-fill fs-6"></i>
                                </div>
                                <div>
                                    <div class="fw-bold small text-uppercase lh-1" style="letter-spacing: 0.6px;">Sekolah Indonesia Jeddah</div>
                                    <small class="text-white-50" style="font-size: 10.5px;">Kartu Identitas Alumni &bull; Jeddah, K.S.A.</small>
                                </div>
                            </div>
                            <span class="badge bg-warning text-dark rounded-2 px-2 py-1 fw-bold" id="modalRegId">#SIJ-2024-001</span>
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-sm-5">
                                <div class="d-flex align-items-start gap-3">
                                    <div id="modalAvatarBox" style="flex-shrink: 0;">
                                        <div class="rounded-3 bg-light text-dark fw-bold fs-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;" id="modalInisial">
                                            A
                                        </div>
                                        <img id="modalFotoImg" src="" alt="Foto Alumni" class="rounded-3 object-fit-cover border border-2 border-warning d-none" width="64" height="64">
                                    </div>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="text-warning fw-semibold mb-1 text-nowrap" style="font-size: 11px;" id="modalAngkatan">Angkatan 2021 – 2024</div>
                                        <h6 class="fw-bold mb-1 text-white lh-snug" id="modalNama">Nama Alumni</h6>
                                        <div class="text-white-50" style="font-size: 10.5px;">
                                            <i class="bi bi-patch-check-fill text-warning me-1"></i>Terverifikasi &bull; SIJ Connect
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-7">
                                <div class="ecard-meta-panel p-3 d-flex flex-column justify-content-between gap-2">
                                    <div>
                                        <div class="text-white-50 text-uppercase" style="font-size: 9.5px; letter-spacing: 0.6px;">Afiliasi Studi / Karier</div>
                                        <div class="fw-semibold small text-white lh-sm mt-1" id="modalPekerjaan">-</div>
                                    </div>
                                    <div class="pt-2 border-top border-white border-opacity-10 d-flex align-items-center justify-content-between gap-2">
                                        <div>
                                            <div class="text-white-50 text-uppercase" style="font-size: 9.5px; letter-spacing: 0.6px;">
                                                <?= $is_admin ? 'Kontak Alumni' : 'Kontak Terbatas'; ?>
                                            </div>
                                            <div class="fw-bold text-warning small" id="modalHp">-</div>
                                        </div>
                                        <?php if (!$is_admin) : ?>
                                            <span class="text-white-50 text-end" style="font-size: 10px; max-width: 130px; line-height: 1.25;">
                                                Hubungi Admin untuk kontak lengkap
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-2">
                    <?php if ($is_admin) : ?>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-secondary w-100 rounded-2 btn-sm py-2 fw-medium" id="btnCopyHp">
                                <i class="bi bi-clipboard me-1"></i> Salin No
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-primary w-100 rounded-2 btn-sm py-2 fw-medium" id="btnDownloadCard">
                                <i class="bi bi-download me-1"></i> Simpan PNG
                            </button>
                        </div>
                    <?php else : ?>
                        <div class="col-12">
                            <button type="button" class="btn btn-outline-primary w-100 rounded-2 btn-sm py-2 fw-medium" id="btnDownloadCard">
                                <i class="bi bi-download me-1"></i> Simpan E-Card (PNG)
                            </button>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!$is_admin) : ?>
                    <div class="text-center mt-3 pt-2 border-top">
                        <button type="button" class="btn btn-link btn-sm text-decoration-none text-muted p-0" id="btnOpenKoreksiFromCard">
                            <i class="bi bi-pencil-square me-1"></i> Data milik Anda belum sesuai? Ajukan pembaruan data
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL AJUKAN PERUBAHAN DATA (Untuk Alumni / Pengunjung) -->
<?php if (!$is_admin) : ?>
<div class="modal fade" id="koreksiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Ajukan Pembaruan Data Alumni</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small text-muted mb-3">
                    Isi formulir berikut untuk mengirimkan permintaan koreksi data kampus, pekerjaan, atau nomor WhatsApp kepada Koordinator Direktori Alumni SIJ.
                </p>
                <form id="formKoreksiData">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap Alumni <span class="text-danger">*</span></label>
                        <input type="text" id="korNama" class="form-control form-control-sm" placeholder="Nama lengkap sesuai data direktori" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">ID Registrasi (Opsional)</label>
                            <input type="text" id="korReg" class="form-control form-control-sm" placeholder="Contoh: #SIJ-2024-001">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tahun Lulus <span class="text-danger">*</span></label>
                            <input type="number" id="korLulus" class="form-control form-control-sm" value="2024" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kampus / Pekerjaan Terbaru <span class="text-danger">*</span></label>
                        <input type="text" id="korPekerjaan" class="form-control form-control-sm" placeholder="Contoh: Mahasiswa Teknik Mesin - UI" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Nomor WhatsApp Terbaru <span class="text-danger">*</span></label>
                        <input type="text" id="korHp" class="form-control form-control-sm" placeholder="Contoh: 087816283961" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 rounded-2 fw-semibold py-2">
                        <i class="bi bi-whatsapp me-1"></i> Kirim Pengajuan via WhatsApp Admin
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- MODAL IMPORT CSV (Khusus Admin) -->
<?php if ($is_admin) : ?>
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden">
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="bi bi-file-earmark-arrow-up me-1"></i> Import Data Massal (CSV)</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('alumni/import_csv'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <p class="small text-muted">Unggah file <code>.csv</code> untuk menambahkan banyak data alumni sekaligus ke database.</p>
                    <div class="mb-3">
                        <input type="file" name="file_csv" accept=".csv" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-between align-items-center bg-body-tertiary p-3 rounded-3 border mb-3">
                        <small class="text-muted">Unduh format template CSV:</small>
                        <a href="<?= base_url('alumni/template_csv'); ?>" class="btn btn-sm btn-outline-primary rounded-2">
                            <i class="bi bi-download me-1"></i> Template CSV
                        </a>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-2 fw-medium">Upload & Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- MODAL ARSITEKTUR SISTEM -->
<div class="modal fade" id="aboutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Arsitektur Sistem — SIJ Alumni Connect</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 small">
                <p class="mb-3">Dibangun menggunakan pola arsitektur <strong>MVC (Model–View–Controller)</strong> pada framework <strong>CodeIgniter 3</strong>:</p>
                <div class="p-3 rounded-3 bg-body-tertiary border mb-2">
                    <strong>Model (Alumni_model.php)</strong>
                    <div class="text-muted mt-1">Mengelola query database MySQL (<code>db_alumni_sij</code>), filter kategori, pencarian, pagination, dan statistik.</div>
                </div>
                <div class="p-3 rounded-3 bg-body-tertiary border mb-2">
                    <strong>View (views/alumni/*.php)</strong>
                    <div class="text-muted mt-1">Antarmuka responsif berbasis Bootstrap 5, Chart.js, E-Card digital, serta mode cetak resmi.</div>
                </div>
                <div class="p-3 rounded-3 bg-body-tertiary border">
                    <strong>Controller (Alumni.php)</strong>
                    <div class="text-muted mt-1">Mengatur autentikasi session pengelola, validasi form server-side, unggah foto profil, dan import/export CSV.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pusat Bantuan Direktori -->
<div class="position-fixed bottom-0 end-0 p-3 p-md-4 no-print" style="z-index: 1040;">
    <div class="dropup">
        <button type="button" class="btn help-trigger-btn shadow d-flex align-items-center gap-2 rounded-pill px-3 py-2 fw-semibold" 
                data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-question-circle-fill text-warning"></i>
            <span class="small">Panduan Direktori</span>
        </button>
        <div class="dropdown-menu dropdown-menu-end help-dropdown p-3 shadow-lg mb-2" style="width: 310px; border-radius: 14px;">
            <div class="d-flex align-items-center gap-2 pb-2 mb-2 border-bottom">
                <div class="rounded-2 d-flex align-items-center justify-content-center text-warning" style="width: 28px; height: 28px; background-color: #081b33;">
                    <i class="bi bi-journal-bookmark-fill small"></i>
                </div>
                <div>
                    <div class="fw-bold small lh-1">Pusat Bantuan SIJ</div>
                    <small class="text-muted" style="font-size: 11px;">Informasi Penggunaan Direktori</small>
                </div>
            </div>
            <div class="small text-muted mb-2">
                <div class="fw-semibold text-body mb-1"><i class="bi bi-person-vcard text-primary me-1"></i> Kartu Digital Alumni</div>
                Klik nama alumni atau ikon kartu di kolom aksi untuk melihat E-Card dan menyimpannya sebagai gambar PNG.
            </div>
            <div class="small text-muted mb-2">
                <div class="fw-semibold text-body mb-1"><i class="bi bi-printer text-info me-1"></i> Cetak Daftar</div>
                Gunakan tombol <strong>Cetak Daftar</strong> pada banner atas untuk mencetak direktori berformat kop surat resmi.
            </div>
            <div class="small text-muted mb-0">
                <div class="fw-semibold text-body mb-1"><i class="bi bi-shield-lock text-warning me-1"></i> Privasi Kontak</div>
                Nomor kontak disamarkan sebagian untuk menjaga privasi alumni; hubungi admin jika memerlukan kontak lengkap.
            </div>
        </div>
    </div>
</div>

<footer class="app-footer py-3 mt-auto">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 text-muted small">
        <span>&copy; <?= date('Y'); ?> Direktori & Buku Kontak Alumni Sekolah Indonesia Jeddah</span>
        <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted p-0" data-bs-toggle="modal" data-bs-target="#aboutModal">
            Arsitektur Sistem
        </button>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

<script>
const btnCopyBroadcast = document.getElementById('btnCopyBroadcast');
if (btnCopyBroadcast) {
    btnCopyBroadcast.addEventListener('click', function() {
        const items = document.querySelectorAll('.alumni-hp-item');
        if (items.length === 0) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'Tidak ada kontak di daftar ini.', showConfirmButton: false, timer: 2000, customClass: { popup: 'sij-swal-popup' } });
            return;
        }
        const listText = Array.from(items).map((el, idx) => `${idx + 1}. ${el.getAttribute('data-nama')} (${el.getAttribute('data-hp')})`).join('\n');
        navigator.clipboard.writeText(listText);
        Swal.fire({
            toast: true, position: 'top-end', icon: 'success',
            title: `${items.length} kontak alumni berhasil disalin!`,
            showConfirmButton: false, timer: 2500, customClass: { popup: 'sij-swal-popup' }
        });
    });
}

const ctx = document.getElementById('alumniChart');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Studi di Indonesia', 'Timur Tengah & Luar', 'Bekerja / Profesional'],
        datasets: [{
            data: [
                <?= $statistik['Mahasiswa (Indonesia)']; ?>,
                <?= $statistik['Studi Timur Tengah/Luar']; ?>,
                <?= $statistik['Bekerja / Profesional']; ?>
            ],
            backgroundColor: ['#2563eb', '#10b981', '#f59e0b'],
            borderWidth: 2,
            borderColor: 'transparent',
            hoverOffset: 4
        }]
    },
    options: { cutout: '68%', plugins: { legend: { display: false } } }
});

const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
let currentHp = '';
let currentNama = '';

document.querySelectorAll('.btn-detail').forEach(btn => {
    btn.addEventListener('click', function() {
        const reg     = this.getAttribute('data-reg');
        const nama    = this.getAttribute('data-nama');
        const inisial = this.getAttribute('data-inisial');
        const hp      = this.getAttribute('data-hp');
        const foto    = this.getAttribute('data-foto');

        currentHp   = hp;
        currentNama = nama;

        document.getElementById('modalRegId').textContent = '#' + reg;
        document.getElementById('modalNama').textContent = nama;
        document.getElementById('modalAngkatan').textContent = `Angkatan ${this.getAttribute('data-masuk')} – ${this.getAttribute('data-lulus')}`;
        document.getElementById('modalPekerjaan').textContent = this.getAttribute('data-pekerjaan');
        document.getElementById('modalHp').textContent = hp || '-';

        const inisialEl = document.getElementById('modalInisial');
        const fotoImgEl = document.getElementById('modalFotoImg');
        if (foto) {
            fotoImgEl.src = foto;
            fotoImgEl.classList.remove('d-none');
            inisialEl.classList.add('d-none');
        } else {
            inisialEl.textContent = inisial || nama.charAt(0).toUpperCase();
            inisialEl.classList.remove('d-none');
            fotoImgEl.classList.add('d-none');
        }

        detailModal.show();
    });
});

const btnCopyHp = document.getElementById('btnCopyHp');
if (btnCopyHp) {
    btnCopyHp.addEventListener('click', function() {
        if (currentHp && currentHp !== '-') {
            navigator.clipboard.writeText(currentHp);
            Swal.fire({
                toast: true, position: 'top-end', icon: 'info',
                title: 'Nomor kontak berhasil disalin!', showConfirmButton: false, timer: 2000,
                customClass: { popup: 'sij-swal-popup' }
            });
        }
    });
}

document.getElementById('btnDownloadCard').addEventListener('click', function() {
    const cardElement = document.getElementById('ecardCaptureArea');
    html2canvas(cardElement, { scale: 2, useCORS: true, backgroundColor: null }).then(canvas => {
        const link = document.createElement('a');
        link.download = `ID_Card_Alumni_${currentNama.replace(/\s+/g, '_')}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    });
});

const btnOpenKoreksi = document.getElementById('btnOpenKoreksiFromCard');
const koreksiModalEl = document.getElementById('koreksiModal');
if (btnOpenKoreksi && koreksiModalEl) {
    const koreksiModal = new bootstrap.Modal(koreksiModalEl);
    btnOpenKoreksi.addEventListener('click', function() {
        document.getElementById('korNama').value      = currentNama;
        document.getElementById('korReg').value       = document.getElementById('modalRegId').textContent;
        document.getElementById('korPekerjaan').value = document.getElementById('modalPekerjaan').textContent;
        document.getElementById('korHp').value        = '';
        detailModal.hide();
        koreksiModal.show();
    });

    document.getElementById('formKoreksiData').addEventListener('submit', function(e) {
        e.preventDefault();
        const adminWa = '6281234567890'; // Ganti dengan nomor WhatsApp Koordinator / Admin SIJ
        const nama    = document.getElementById('korNama').value.trim();
        const reg     = document.getElementById('korReg').value.trim() || '-';
        const lulus   = document.getElementById('korLulus').value.trim();
        const pek     = document.getElementById('korPekerjaan').value.trim();
        const hp      = document.getElementById('korHp').value.trim();

        const pesan = `Assalamu'alaikum Admin Direktori Alumni SIJ,%0A%0ASaya ingin mengajukan pembaruan data alumni:%0A• *Nama:* ${encodeURIComponent(nama)}%0A• *ID Registrasi:* ${encodeURIComponent(reg)}%0A• *Tahun Lulus:* ${encodeURIComponent(lulus)}%0A• *Studi / Karier Baru:* ${encodeURIComponent(pek)}%0A• *No. WhatsApp Baru:* ${encodeURIComponent(hp)}%0A%0ATerima kasih.`;
        window.open(`https://wa.me/${adminWa}?text=${pesan}`, '_blank');
        koreksiModal.hide();
    });
}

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

<?php if ($this->session->flashdata('pesan')) : ?>
    Swal.fire({
        toast: true, position: 'top-end', icon: 'success',
        title: '<?= $this->session->flashdata('pesan'); ?>',
        showConfirmButton: false, timer: 3000, timerProgressBar: true,
        customClass: { popup: 'sij-swal-popup' }
    });
<?php endif; ?>

<?php if ($this->session->flashdata('error')) : ?>
    Swal.fire({
        toast: true, position: 'top-end', icon: 'error',
        title: '<?= $this->session->flashdata('error'); ?>',
        showConfirmButton: false, timer: 3500, timerProgressBar: true,
        customClass: { popup: 'sij-swal-popup' }
    });
<?php endif; ?>

document.querySelectorAll('.btn-hapus').forEach(button => {
    button.addEventListener('click', function() {
        const url       = this.getAttribute('data-url');
        const nama      = this.getAttribute('data-nama');
        const pekerjaan = this.getAttribute('data-pekerjaan');

        Swal.fire({
            title: '<span class="fs-5 fw-bold">Konfirmasi Hapus Data</span>',
            html: `
                <div class="small text-muted mb-1">Data alumni berikut akan dihapus permanen dari direktori:</div>
                <div class="sij-swal-target-box text-start">
                    <div class="fw-bold text-danger d-flex align-items-center gap-2">
                        <i class="bi bi-person-x-fill"></i>
                        <span>${nama}</span>
                    </div>
                    <div class="small text-muted mt-1">${pekerjaan}</div>
                </div>
                <div class="small text-muted mt-2">
                    <i class="bi bi-info-circle me-1"></i>Tindakan ini tidak dapat dibatalkan.
                </div>
            `,
            icon: 'warning',
            iconColor: '#dc3545',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-trash me-1"></i> Hapus Permanen',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'sij-swal-popup',
                confirmButton: 'btn btn-danger rounded-2 px-3 py-2 fw-semibold ms-2',
                cancelButton: 'btn btn-outline-secondary rounded-2 px-3 py-2 fw-medium'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
});
</script>
</body>
</html>
