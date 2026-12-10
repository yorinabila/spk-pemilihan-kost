<?php

$stmt = $conn->query("
    SELECT *
    FROM kost
    ORDER BY id_kost DESC
");

$dataKost = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<style>
    .hasil-header {
        background: #eaf2ff;
        padding: 45px 25px;
        border-radius: 18px;
        margin-bottom: 30px;
    }

    .hasil-header h2 {
        color: #1e3a8a;
        font-weight: 700;
    }

    .hasil-header p {
        color: #64748b;
        margin-bottom: 0;
    }

    .hasil-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        height: 100%;
        transition: 0.2s;
    }

    .hasil-card:hover {
        transform: translateY(-4px);
    }

    .hasil-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .hasil-card-body {
        padding: 20px;
    }

    .hasil-card h5 {
        color: #1e3a8a;
        font-weight: 700;
    }

    .hasil-info {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .btn-detail {
        display: block;
        text-align: center;
        background: #2563eb;
        color: white;
        padding: 10px;
        border-radius: 9px;
        text-decoration: none;
        margin-top: 18px;
    }

    .btn-detail:hover {
        background: #1d4ed8;
        color: white;
    }

    .kos-kosong {
        background: white;
        padding: 45px 20px;
        text-align: center;
        border-radius: 16px;
        color: #64748b;
    }
</style>

<div class="container py-4">

    <div class="hasil-header">
        <h2>Rekomendasi Rumah Kost</h2>
        <p>
            Berikut pilihan rumah kost yang tersedia dalam sistem.
            Temukan informasi kost yang sesuai dengan kebutuhanmu.
        </p>
    </div>

    <div class="row g-4">

        <?php if (count($dataKost) > 0): ?>

            <?php foreach ($dataKost as $kost): ?>

                <div class="col-md-6 col-xl-4">

                    <div class="hasil-card">

                        <?php if (!empty($kost['foto'])): ?>
                            <img
                                src="assets/images/kost/<?= htmlspecialchars($kost['foto']) ?>"
                                alt="Foto Kost"
                            >
                        <?php else: ?>
                            <div style="
                                height:200px;
                                background:#eaf2ff;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                color:#64748b;
                            ">
                                <i class="bi bi-house-door" style="font-size:45px;"></i>
                            </div>
                        <?php endif; ?>

                        <div class="hasil-card-body">

                            <h5>
                                <?= htmlspecialchars($kost['nama_kost']) ?>
                            </h5>

                            <div class="hasil-info">
                                <i class="bi bi-cash text-primary me-2"></i>
                                Rp<?= number_format((float)($kost['biaya_sewa'] ?? 0), 0, ',', '.') ?>/bulan
                            </div>

                            <div class="hasil-info">
                                <i class="bi bi-geo-alt text-primary me-2"></i>
                                <?= number_format((float)($kost['jarak_meter'] ?? 0), 0, ',', '.') ?> meter
                            </div>

                            <a
                                href="pengguna.php?page=detail&id=<?= (int)$kost['id_kost'] ?>"
                                class="btn-detail"
                            >
                                Lihat Detail
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="kos-kosong">
                    <i class="bi bi-house-x" style="font-size:45px;"></i>
                    <h5 class="mt-3">Belum Ada Data Kost</h5>
                    <p>Data rumah kost belum ditambahkan oleh administrator.</p>
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>