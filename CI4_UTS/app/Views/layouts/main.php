<?php
// Menentukan menu yang aktif berdasarkan segmen pertama URL
$segmen = service('request')->getUri()->getSegment(1);
$menu = [
    'beranda'    => ['Home',       ''],
    'profile'    => ['Profile',    'profile'],
    'portofolio' => ['Portofolio', 'portofolio'],
    'artikel'    => ['Artikel',    'artikel'],
    'kontak'     => ['Contact',    'kontak'],
];
$aktif = ($segmen === '' || $segmen === 'index.php') ? 'beranda' : $segmen;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Ainiha Web') ?> | Ainiha Web</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Ukuran website diperkecil: huruf dasar lebih kecil dan lebar konten dibatasi */
        html { font-size: 14px; }
        .container { max-width: 960px; }
    </style>
</head>

<body>

<!-- Navbar (sama di semua halaman) -->
<nav class="navbar navbar-expand-lg bg-danger-subtle sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">
            Ainiha Web
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php foreach ($menu as $kunci => [$label, $url]) : ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $aktif === $kunci ? 'active' : '' ?>"
                           href="<?= base_url($url) ?>"><?= esc($label) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Isi halaman (berbeda tiap menu) -->
<?= $this->renderSection('content') ?>

<!-- Footer (sama di semua halaman) -->
<footer class="bg-danger-subtle text-center py-3">
    <p class="mb-0">
        © 2026 Ainiha | Portfolio Pemrograman Web
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
