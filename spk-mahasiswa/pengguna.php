<?php

session_start();

require_once __DIR__ . '/config/database.php';

$page = $_GET['page'] ?? 'beranda';

$halamanPengguna = [
    'beranda'     => 'pages/beranda.php',
    'kost'        => 'pages/cari_kost.php',
    'detail'      => 'pages/detail_kost.php',
    'rekomendasi' => 'pages/rekomendasi.php'
];

if (!isset($halamanPengguna[$page])) {
    $page = 'beranda';
}

$fileHalaman = __DIR__ . '/' . $halamanPengguna[$page];

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPK Rumah Kost</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top"
         style="background:white; padding:16px 7%; border-bottom:1px solid #e9eef5;">

        <div class="container-fluid">

            <a class="navbar-brand fw-bold text-primary" href="pengguna.php">
                <i class="bi bi-house-door-fill me-2"></i>SPK Kost
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuNavbar"
                    aria-controls="menuNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="menuNavbar">

                <div class="navbar-nav ms-auto">

                    <a class="nav-link <?= $page === 'beranda' ? 'active fw-semibold text-primary' : '' ?>"
                       href="pengguna.php">
                        Beranda
                    </a>

                    <a class="nav-link <?= in_array($page, ['kost', 'detail']) ? 'active fw-semibold text-primary' : '' ?>"
                       href="pengguna.php?page=kost">
                        Cari Kost
                    </a>

                    <a class="nav-link <?= $page === 'rekomendasi' ? 'active fw-semibold text-primary' : '' ?>"
                       href="pengguna.php?page=rekomendasi">
                        Rekomendasi
                    </a>

                </div>

            </div>

        </div>

    </nav>

    <!-- KONTEN HALAMAN -->
    <?php include $fileHalaman; ?>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>