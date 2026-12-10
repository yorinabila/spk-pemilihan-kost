<?php
$totalKost = $conn->query("SELECT COUNT(*) FROM kost")->fetchColumn();

$totalKriteria = $conn->query("SELECT COUNT(*) FROM kriteria")->fetchColumn();

$totalPenilaian = $conn->query(
    "SELECT COUNT(DISTINCT id_kost) FROM penilaian"
)->fetchColumn();

$totalBobot = $conn->query(
    "SELECT COALESCE(SUM(bobot), 0) FROM kriteria"
)->fetchColumn();
?>

<!-- HEADER DASHBOARD -->
<div class="page-header">
    <h3>Dashboard</h3>
    <p>Ringkasan sistem pendukung keputusan pemilihan rumah kost.</p>
</div>

<!-- WELCOME -->
<div style="
    background: linear-gradient(120deg, #244b75, #477da8);
    padding: 35px;
    border-radius: 15px;
    color: white;
    margin-bottom: 25px;
">
    <h2 class="fw-bold">Selamat Datang di SPK Rumah Kost</h2>

    <p style="max-width: 650px; opacity: .9;">
    Kelola data rumah kost, kriteria penilaian, dan proses
    pengambilan keputusan untuk membantu mahasiswa memilih
    rumah kost sesuai kebutuhan.
</p>

    <a href="index.php?page=kost" class="btn btn-light text-primary fw-semibold mt-2">
        <i class="bi bi-buildings me-2"></i>
        Kelola Data Kost
    </a>
</div>

<!-- STATISTIK -->
<h5 class="fw-bold mb-3">Ringkasan Data</h5>

<div class="row g-3">

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-top">
                <div>
                    <h6>Total Rumah Kost</h6>
                    <h3><?= $totalKost ?></h3>
                    <small>Data alternatif kost</small>
                </div>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-buildings"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-top">
                <div>
                    <h6>Total Kriteria</h6>
                    <h3><?= $totalKriteria ?></h3>
                    <small>Kriteria penilaian</small>
                </div>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-list-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-top">
                <div>
                    <h6>Kost Dinilai</h6>
                    <h3><?= $totalPenilaian ?></h3>
                    <small>Kost yang telah dinilai</small>
                </div>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-clipboard-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-top">
                <div>
                    <h6>Total Bobot</h6>
                    <h3><?= number_format((float)$totalBobot, 3) ?></h3>
                    <small>Bobot seluruh kriteria</small>
                </div>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-bar-chart"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- INFORMASI SISTEM -->
<div class="card-dashboard mt-4">
    <h5 class="fw-bold mb-3">Tentang Sistem</h5>

    <p class="text-secondary">
        Sistem Pendukung Keputusan Rumah Kost merupakan aplikasi
        yang dirancang untuk membantu mahasiswa dalam menentukan
        pilihan rumah kost berdasarkan beberapa kriteria penilaian.
    </p>

    <div class="row g-3 mt-2">

        <div class="col-md-6">
            <div class="p-3 rounded-3" style="background:#f5f8fc;">
                <h6 class="fw-bold">
                    <i class="bi bi-diagram-3 text-primary me-2"></i>
                    Metode AHP
                </h6>
                <p class="text-secondary small mb-0">
                    Digunakan untuk menentukan bobot prioritas
                    setiap kriteria berdasarkan perbandingan berpasangan.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="p-3 rounded-3" style="background:#f5f8fc;">
                <h6 class="fw-bold">
                    <i class="bi bi-calculator text-primary me-2"></i>
                    Metode SAW
                </h6>
                <p class="text-secondary small mb-0">
                    Digunakan untuk menghitung nilai preferensi
                    dan menentukan peringkat alternatif rumah kost.
                </p>
            </div>
        </div>

    </div>
</div>

<div class="card-dashboard mt-4">
    <h5 class="fw-bold mb-3">Akses Cepat</h5>

    <a href="index.php?page=kost" class="btn btn-outline-primary me-2">
        <i class="bi bi-buildings me-1"></i> Data Kost
    </a>

    <a href="index.php?page=kriteria" class="btn btn-outline-primary me-2">
        <i class="bi bi-list-check me-1"></i> Data Kriteria
    </a>

    <a href="index.php?page=penilaian" class="btn btn-outline-primary">
        <i class="bi bi-clipboard-check me-1"></i> Penilaian
    </a>
</div>