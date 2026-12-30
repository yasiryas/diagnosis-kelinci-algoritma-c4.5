<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Artikel edukasi kesehatan dan perawatan kelinci berbasis algoritma C4.5.">
    <title><?= esc($title); ?> — Diagnosis Kelinci</title>
    <link href="<?= base_url('vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="<?= base_url('css/sb-admin-2.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('css/app.css'); ?>" rel="stylesheet">
</head>
<body class="bg-light">
    <a class="skip-link" href="#main">Lewati ke konten</a>

    <header class="dk-public-header">
        <a class="dk-public-brand" href="<?= base_url('/'); ?>">
            <span class="dk-public-brand-mark">
                <img src="<?= base_url('img/rabbit-mark.svg'); ?>" alt="" aria-hidden="true">
            </span>
            <span>Diagnosis Kelinci</span>
        </a>
        <nav class="dk-public-nav" aria-label="Navigasi utama">
            <a href="<?= base_url('/'); ?>">Beranda</a>
            <a href="<?= base_url('artikel'); ?>">Artikel</a>
            <a href="<?= base_url('mulai-diagnosis'); ?>">Diagnosis</a>
            <?php if (function_exists('logged_in') && logged_in()) : ?>
                <a class="dk-btn-outline" href="<?= base_url('user'); ?>">Dashboard</a>
            <?php else : ?>
                <a class="dk-btn-outline" href="<?= base_url('login'); ?>">Masuk</a>
            <?php endif; ?>
        </nav>
    </header>

    <main id="main" tabindex="-1" class="container py-4 py-md-5">
        <?= $this->renderSection('page-content'); ?>
    </main>

    <footer class="dk-footer-complex">
        <div class="dk-footer-inner">
            <div class="dk-footer-brand">
                <div class="d-flex align-items-center mb-2">
                    <img src="<?= base_url('img/rabbit-mark.svg'); ?>" alt="" style="width: 28px; height: 28px;" class="mr-2">
                    <h4 class="mb-0">Diagnosis Kelinci</h4>
                </div>
                <p>Sistem pakar pendukung keputusan diagnosis penyakit kelinci menggunakan algoritma klasifikasi pohon keputusan C4.5.</p>
            </div>
            <div class="dk-footer-col">
                <h5>Navigasi</h5>
                <ul>
                    <li><a href="<?= base_url('/'); ?>">Beranda</a></li>
                    <li><a href="<?= base_url('artikel'); ?>">Artikel & Panduan</a></li>
                    <li><a href="<?= base_url('mulai-diagnosis'); ?>">Konsultasi Diagnosis</a></li>
                </ul>
            </div>
            <div class="dk-footer-col">
                <h5>Kategori Panduan</h5>
                <ul>
                    <li><a href="<?= base_url('artikel?kategori=perawatan'); ?>">Perawatan Kelinci</a></li>
                    <li><a href="<?= base_url('artikel?kategori=penyakit'); ?>">Gejala & Penyakit</a></li>
                    <li><a href="<?= base_url('artikel?kategori=nutrisi'); ?>">Nutrisi Sehat</a></li>
                    <li><a href="<?= base_url('artikel?kategori=pencegahan'); ?>">Pencegahan & Vaksin</a></li>
                </ul>
            </div>
        </div>
        <div class="dk-footer-bottom">
            <span>&copy; <?= date('Y'); ?> Diagnosis Kelinci C4.5 · Seluruh hak cipta dilindungi.</span>
            <span class="text-muted small">Catatan: Rekomendasi sistem merupakan skrining pendukung, bukan pengganti pemeriksaan dokter hewan.</span>
        </div>
    </footer>

    <script src="<?= base_url('vendor/jquery/jquery.min.js'); ?>"></script>
    <script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
</body>
</html>
