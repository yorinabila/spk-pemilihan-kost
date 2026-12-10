<style>
    body {
        background: #f7f9fc;
        font-family: Arial, sans-serif;
        color: #263449;
    }

    .navbar {
        background: #fff;
        padding: 16px 7%;
        border-bottom: 1px solid #e9eef5;
    }

    .navbar-brand {
        font-weight: 700;
        color: #2563eb;
        font-size: 21px;
    }

    .nav-link {
        color: #526176;
        font-size: 14px;
        margin-left: 18px;
    }

    .nav-link:hover,
    .nav-link.active {
        color: #2563eb;
    }

    .hero {
        padding: 85px 7%;
        background: linear-gradient(120deg, #eaf2ff, #f8faff);
    }

    .hero h1 {
        font-size: 46px;
        font-weight: 700;
        line-height: 1.25;
        color: #1e3a5f;
    }

    .hero p {
        color: #718096;
        font-size: 15px;
        line-height: 1.9;
        max-width: 520px;
        margin-top: 20px;
    }

    .hero-image {
        background: #fff;
        border-radius: 22px;
        padding: 15px;
        box-shadow: 0 15px 40px rgba(30, 58, 95, .08);
    }

    .hero-image img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 15px;
    }

    .btn-primary-custom {
        background: #2563eb;
        color: white;
        padding: 13px 25px;
        border-radius: 9px;
        text-decoration: none;
        display: inline-block;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-primary-custom:hover {
        background: #1d4ed8;
        color: white;
    }

    .btn-outline-custom {
        border: 1px solid #2563eb;
        color: #2563eb;
        padding: 13px 25px;
        border-radius: 9px;
        text-decoration: none;
        display: inline-block;
        font-size: 14px;
        font-weight: 600;
        margin-left: 8px;
    }

    .btn-outline-custom:hover {
        background: #2563eb;
        color: white;
    }

    .section-info {
        padding: 70px 7%;
    }

    .info-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        border: 1px solid #edf0f5;
        height: 100%;
        transition: .2s;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(30, 58, 95, .07);
    }

    .info-icon {
        width: 50px;
        height: 50px;
        background: #eaf2ff;
        color: #2563eb;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 20px;
    }

    .info-card h5 {
        font-weight: 700;
        font-size: 17px;
    }

    .info-card p {
        color: #8995a7;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .cta-section {
        margin: 0 7% 70px;
        padding: 45px;
        background: #eaf2ff;
        border-radius: 18px;
        text-align: center;
    }

    .cta-section h3 {
        color: #1e3a5f;
        font-weight: 700;
    }

    footer {
        background: white;
        border-top: 1px solid #e9eef5;
        padding: 25px;
        color: #8995a7;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .hero {
            padding: 55px 7%;
        }

        .hero h1 {
            font-size: 34px;
        }

        .hero-image {
            margin-top: 35px;
        }

        .cta-section {
            padding: 30px 20px;
        }
    }
    .kost-card {
    border-radius: 15px;
    overflow: hidden;
    transition: .2s;
    }

    .kost-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(30, 58, 95, .10);
    }
</style>

<?php
$totalKost = $conn->query("SELECT COUNT(*) FROM kost")->fetchColumn();
$totalKriteria = $conn->query("SELECT COUNT(*) FROM kriteria")->fetchColumn();
$dataKostTerbaru = $conn->query("
    SELECT * FROM kost
    ORDER BY id_kost DESC
    LIMIT 3
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- HERO -->
<section class="hero">
    <div class="container-fluid">
        <div class="row align-items-center">

            <div class="col-lg-7">

                <span class="badge rounded-pill text-primary bg-white px-3 py-2 mb-3">
                    <i class="bi bi-house-check me-1"></i>
                    Sistem Pendukung Keputusan Rumah Kost
                </span>

               <h1>
                    Temukan Tempat Tinggal yang Nyaman untukmu.
                </h1>

                <p>
                    Jelajahi pilihan rumah kost berdasarkan harga, fasilitas,
                    lokasi, dan kebutuhanmu. Temukan tempat tinggal yang
                    sesuai dengan prioritas melalui sistem rekomendasi.
                </p>

                <div class="mt-4">
                    <a href="pengguna.php?page=kost" class="btn-primary-custom">
                        <i class="bi bi-search me-2"></i>Cari Kost
                    </a>

                    <a href="pengguna.php?page=rekomendasi" class="btn-outline-custom">
                        Dapatkan Rekomendasi
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>

            </div>

            <div class="col-lg-5">
                <div class="hero-image">
                    <img
                        src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=900"
                        alt="Ilustrasi rumah tempat tinggal">
                </div>
            </div>

        </div>
    </div>
</section>

<section class="container py-4">
    <div class="row g-3 text-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4">
                <h2 class="fw-bold text-primary">
                    <?= $totalKost ?>
                </h2>
                <p class="text-muted mb-0">Rumah Kost Tersedia</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4">
                <h2 class="fw-bold text-primary">
                    <?= $totalKriteria ?>
                </h2>
                <p class="text-muted mb-0">Kriteria Penilaian</p>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Kost Terbaru</h2>
            <p class="text-muted">Pilihan rumah kost yang baru ditambahkan.</p>
        </div>
        <a href="pengguna.php?page=kost" class="btn btn-outline-primary">
            Lihat Semua
        </a>
    </div>

    <div class="row g-4">
        <?php if (count($dataKostTerbaru) > 0): ?>
        <?php foreach ($dataKostTerbaru as $kost): ?>
            <div class="col-md-4">
                <div class="card kost-card border-0 shadow-sm h-100">
                    <img
                        src="<?= !empty($kost['foto']) ? 'assets/images/kost/' . htmlspecialchars($kost['foto']) : 'https://placehold.co/600x400?text=Foto+Kost' ?>"
                        class="card-img-top"
                        style="height: 210px; object-fit: cover;"
                    >

                    <div class="card-body">
                        <h5 class="fw-bold">
                            <?= htmlspecialchars($kost['nama_kost']) ?>
                        </h5>

                        <p class="text-muted small">
                            <i class="bi bi-geo-alt"></i>
                            <?= htmlspecialchars($kost['alamat']) ?>
                        </p>

                        <h6 class="text-primary fw-bold">
                            Rp<?= number_format($kost['biaya_sewa'] ?? 0, 0, ',', '.') ?>
                            <small class="text-muted">/ bulan</small>
                        </h6>

                        <a href="pengguna.php?page=detail&id=<?= $kost['id_kost'] ?>"
                           class="btn btn-primary w-100 mt-2">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-4">
                    <p class="text-muted">Belum ada data rumah kost tersedia.</p>
                </div>
            <?php endif; ?>

    </div>
</section>

<!-- INFORMASI -->
<section class="section-info">

    <div class="text-center mb-5">
        <h3 class="fw-bold">Temukan Kost dengan Lebih Mudah</h3>
        <p class="text-muted small">
            Beberapa fitur yang tersedia untuk membantu proses pemilihan kost.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon">
                    <i class="bi bi-search"></i>
                </div>

                <h5>Cari Rumah Kost</h5>

                <p>
                    Lihat berbagai pilihan rumah kost beserta informasi,
                    alamat, dan fasilitas yang tersedia.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon">
                    <i class="bi bi-sliders"></i>
                </div>

                <h5>Tentukan Kebutuhan</h5>

                <p>
                    Masukkan preferensi berdasarkan kriteria yang
                    digunakan dalam pemilihan rumah kost.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon">
                    <i class="bi bi-trophy"></i>
                </div>

                <h5>Dapatkan Rekomendasi</h5>

                <p>
                    Lihat hasil rekomendasi rumah kost berdasarkan
                    kriteria dan preferensi yang dipilih.
                </p>
            </div>
        </div>

    </div>

</section>

<!-- CTA -->
<section class="cta-section">

    <h3>Sudah Menemukan Kost yang Cocok?</h3>

    <p class="text-muted mt-2 mb-4">
        Mulai pencarian dan temukan pilihan rumah kost yang sesuai
        dengan kebutuhanmu.
    </p>

    <a href="pengguna.php?page=kost" class="btn-primary-custom">
        Mulai Cari Kost
        <i class="bi bi-arrow-right ms-2"></i>
    </a>

</section>

<!-- FOOTER -->
<footer class="text-center">
    © <?= date('Y') ?> SPK Rumah Kost. Sistem Pendukung Keputusan Pemilihan Rumah Kost.
</footer>