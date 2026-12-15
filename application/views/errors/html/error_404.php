<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Halaman Tidak Ditemukan — SIJ Alumni Connect</title>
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
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        html[data-bs-theme="light"] body {
            background-color: #dde3eb;
            color: #1e293b;
        }
        html[data-bs-theme="dark"] body {
            background-color: #090d14;
            color: #cbd5e1;
        }
        .error-box {
            max-width: 460px;
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            text-align: center;
        }
        [data-bs-theme="light"] .error-box {
            background-color: #f4f7fa;
            border: 1px solid #c5d0de;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08);
        }
        [data-bs-theme="dark"] .error-box {
            background-color: #111822;
            border: 1px solid #1e293b;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        }
        .error-banner {
            background: linear-gradient(135deg, #061426 0%, #0f2d56 100%);
            color: #f1f5f9;
            padding: 2rem 1.5rem;
            border-bottom: 3px solid #f59e0b;
        }
        .error-code {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1;
            letter-spacing: -0.03em;
            color: #fbbf24;
        }
    </style>
</head>
<body>

<div class="error-box">
    <div class="error-banner">
        <div class="error-code mb-2">404</div>
        <div class="fw-semibold small text-uppercase" style="letter-spacing: 0.08em;">Direktori Alumni Sekolah Indonesia Jeddah</div>
    </div>
    <div class="p-4">
        <h5 class="fw-bold mb-2"><?= isset($heading) ? $heading : 'Halaman Tidak Ditemukan'; ?></h5>
        <div class="text-muted small mb-4">
            <?= isset($message) ? $message : 'Tautan yang Anda buka mungkin telah dipindahkan, dihapus, atau alamat URL keliru.'; ?>
        </div>
        <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm rounded-2 px-3 py-2 me-1">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <a href="/alumni_sij/" class="btn btn-primary btn-sm rounded-2 px-3 py-2 fw-semibold">
            <i class="bi bi-house-door me-1"></i> Beranda Direktori
        </a>
    </div>
</div>

</body>
</html>