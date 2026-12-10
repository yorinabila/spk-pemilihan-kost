  <?php

// Daftar halaman yang tersedia

$daftarHalaman = [
    'dashboard' => 'pages/dashboard.php',
    'kost'      => 'pages/kost.php',
    'kriteria'  => 'pages/kriteria.php',
    'penilaian' => 'pages/penilaian.php',
    'ahp'       => 'pages/ahp.php',
    'proses'    => 'pages/proses.php'
];


// Memastikan halaman yang diminta tersedia
if (!isset($daftarHalaman[$page])) {
    $page = 'dashboard';
}

$fileHalaman = __DIR__ . '/' . $daftarHalaman[$page];

if (!file_exists($fileHalaman)) {
    $fileHalaman = null;
}

// Judul halaman
$judulHalaman = [
    'dashboard' => 'Beranda',
    'kost'      => 'Data Rumah Kost',
    'kriteria'  => 'Data Kriteria',
    'penilaian' => 'Penilaian',
    'ahp'       => 'Perbandingan AHP',
    'proses'    => 'Proses Perhitungan'
];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($judulHalaman[$page]) ?> | SPK Rumah Kost
    </title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            color: #263449;
        }

        /* SIDEBAR */

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #ffffff;
            border-right: 1px solid #e8edf4;
            padding: 25px 18px;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 28px;
            border-bottom: 1px solid #edf0f5;
            margin-bottom: 25px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: #eaf2ff;
            color: #2563eb;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand h5 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }

        .brand small {
            color: #8995a7;
            font-size: 11px;
        }

        .menu-title {
            font-size: 10px;
            font-weight: 700;
            color: #a0aaba;
            letter-spacing: 1px;
            margin: 20px 10px 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin-bottom: 5px;
            text-decoration: none;
            color: #68778d;
            font-size: 13px;
            font-weight: 500;
            border-radius: 9px;
            transition: .2s;
        }

        .sidebar a i {
            font-size: 17px;
        }

        .sidebar a:hover {
            background: #f1f5fd;
            color: #2563eb;
        }

        .sidebar a.active {
            background: #eaf2ff;
            color: #2563eb;
            font-weight: 700;
        }

        /* MAIN CONTENT */

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            padding: 25px 30px;
        }

        /* TOPBAR */

        .topbar {
            background: #ffffff;
            padding: 16px 22px;
            border-radius: 13px;
            border: 1px solid #edf0f5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .topbar h6 {
            font-weight: 700;
            margin: 0;
        }

        .topbar small {
            color: #8995a7;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            background: #eaf2ff;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* CARD */

        .card-dashboard {
            background: #ffffff;
            border: 1px solid #edf0f5;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #edf0f5;
            border-radius: 14px;
            padding: 20px;
            height: 100%;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .icon-blue {
            background: #eaf2ff;
            color: #2563eb;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .stat-card h6 {
            color: #718096;
            font-size: 13px;
        }

        .stat-card h3 {
            font-size: 27px;
            font-weight: 700;
            margin: 5px 0;
        }

        .stat-card small {
            color: #9aa5b5;
        }

        .page-header {
            margin-bottom: 22px;
        }

        .page-header h3 {
            font-weight: 700;
            font-size: 23px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #8995a7;
            font-size: 13px;
            margin: 0;
        }

        /* TABLE */

        .table {
            font-size: 13px;
        }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            border-bottom: 1px solid #e8edf4;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
                padding: 5px 0 20px;
            }

            .brand-text,
            .menu-title,
            .sidebar a span {
                display: none;
            }

            .sidebar a {
                justify-content: center;
                padding: 13px 5px;
            }

            .sidebar a i {
                font-size: 20px;
            }

            .main-content {
                margin-left: 70px;
                padding: 15px;
            }

        }

    </style>

</head>

<body>

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">
                <i class="bi bi-house-door-fill"></i>
            </div>

            <div class="brand-text">
                <h5>SPK Kost</h5>
                <small>Sistem Pendukung Keputusan</small>
            </div>

        </div>


        <div class="menu-title">
            MENU UTAMA
        </div>

        <a href="index.php?page=dashboard"
           class="<?= $page === 'dashboard' ? 'active' : '' ?>">

            <i class="bi bi-grid"></i>
            <span>Beranda</span>

        </a>


        <a href="index.php?page=kost"
           class="<?= $page === 'kost' ? 'active' : '' ?>">

            <i class="bi bi-buildings"></i>
            <span>Data Rumah Kost</span>

        </a>


        <a href="index.php?page=kriteria"
           class="<?= $page === 'kriteria' ? 'active' : '' ?>">

            <i class="bi bi-list-check"></i>
            <span>Data Kriteria</span>

        </a>


        <div class="menu-title">
            PERHITUNGAN
        </div>

        <a href="index.php?page=penilaian"
           class="<?= $page === 'penilaian' ? 'active' : '' ?>">

            <i class="bi bi-clipboard-check"></i>
            <span>Penilaian</span>

        </a>


        <a href="index.php?page=ahp"
           class="<?= $page === 'ahp' ? 'active' : '' ?>">

            <i class="bi bi-diagram-3"></i>
            <span>Perbandingan AHP</span>

        </a>


        <a href="index.php?page=proses"
           class="<?= $page === 'proses' ? 'active' : '' ?>">

            <i class="bi bi-calculator"></i>
            <span>Proses Perhitungan</span>

        </a>

    </aside>


    <!-- KONTEN UTAMA -->

    <main class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h6>
                    <?= htmlspecialchars($judulHalaman[$page]) ?>
                </h6>

                <small>
                    Sistem Pendukung Keputusan Rumah Kost
                </small>
            </div>


            <div class="profile">

                <div class="profile-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <div class="fw-semibold small">
                        Administrator
                    </div>

                    <small>
                        Pengelola Sistem
                    </small>
                </div>

            </div>

        </div>


        <!-- ISI HALAMAN -->

        <?php if ($fileHalaman): ?>

            <?php include $fileHalaman; ?>

        <?php else: ?>

            <div class="card-dashboard text-center py-5">

                <i class="bi bi-file-earmark-x text-secondary"
                style="font-size: 45px;"></i>

                <h5 class="mt-3 fw-bold">Halaman Tidak Ditemukan</h5>

                <p class="text-muted small">
                    Halaman yang kamu cari belum tersedia.
                </p>

                <a href="index.php?page=dashboard"
                class="btn btn-primary btn-sm mt-2">
                    Kembali ke Beranda
                </a>

            </div>

        <?php endif; ?>


        <!-- FOOTER -->

        <footer class="text-center text-muted small mt-4 mb-2">

            © <?= date('Y') ?> SPK Rumah Kost

        </footer>

    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>