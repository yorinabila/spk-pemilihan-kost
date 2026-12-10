<?php

$idKost = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $conn->prepare("
    SELECT * FROM kost
    WHERE id_kost = :id
");

$stmt->execute(['id' => $idKost]);

$kost = $stmt->fetch(PDO::FETCH_ASSOC);

// Mengubah data fasilitas JSON menjadi array
$fasilitas = [];

if ($kost && !empty($kost['fasilitas'])) {
    $fasilitas = json_decode($kost['fasilitas'], true) ?? [];
}

?>

<style>
    .detail-section {
        background: #f8faff;
        min-height: 80vh;
        padding: 45px 7%;
    }

    .detail-container {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 18px;
        overflow: hidden;
    }

    .detail-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
    }

    .detail-placeholder {
        height: 400px;
        background: #eaf2ff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
        font-size: 80px;
    }

    .detail-content {
        padding: 35px;
    }

    .detail-title {
        color: #1e3a5f;
        font-weight: 700;
    }

    .detail-price {
        font-size: 24px;
        color: #2563eb;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .detail-info {
        display: flex;
        gap: 12px;
        margin-bottom: 18px;
        color: #64748b;
        font-size: 14px;
    }

    .detail-info i {
        color: #2563eb;
        font-size: 18px;
    }

    .detail-description {
        color: #64748b;
        line-height: 1.8;
        font-size: 14px;
    }

    .fasilitas-item {
        display: inline-block;
        background: #f0f5ff;
        color: #2563eb;
        padding: 9px 14px;
        border-radius: 9px;
        font-size: 13px;
        margin: 0 6px 8px 0;
    }

    .btn-back {
        display: inline-block;
        padding: 11px 20px;
        border: 1px solid #dbe3ef;
        border-radius: 9px;
        color: #475569;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #f1f5f9;
    }

    .btn-rekomendasi {
        display: inline-block;
        padding: 11px 20px;
        background: #2563eb;
        border-radius: 9px;
        color: white;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-rekomendasi:hover {
        background: #1d4ed8;
        color: white;
    }
</style>

<?php if ($kost): ?>

<section class="detail-section">

    <div class="container">

        <a href="pengguna.php?page=kost"
           class="text-decoration-none text-secondary small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke daftar kost
        </a>

        <div class="detail-container mt-4">

            <?php if (
                !empty($kost['foto']) &&
                file_exists(__DIR__ . '/../assets/images/kost/' . basename($kost['foto']))
            ): ?>

                <img
                    src="assets/images/kost/<?= htmlspecialchars(basename($kost['foto'])) ?>"
                    class="detail-image"
                    alt="Foto <?= htmlspecialchars($kost['nama_kost']) ?>"
                >

            <?php else: ?>

                <div class="detail-placeholder">
                    <i class="bi bi-house-door"></i>
                </div>

            <?php endif; ?>

            <div class="detail-content">

                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2 mb-3">
                    Informasi Rumah Kost
                </span>

                <h2 class="detail-title mb-2">
                    <?= htmlspecialchars($kost['nama_kost']) ?>
                </h2>

                <div class="detail-price">
                    Rp<?= number_format((float)($kost['biaya_sewa'] ?? 0), 0, ',', '.') ?>
                    <span class="fs-6 text-muted fw-normal">/ bulan</span>
                </div>

                <div class="detail-info">
                    <i class="bi bi-geo-alt"></i>
                    <span>
                        <?= htmlspecialchars($kost['alamat'] ?? '-') ?>
                    </span>
                </div>

                <div class="detail-info">
                    <i class="bi bi-signpost-2"></i>
                    <span>
                        Jarak <?= number_format((float)($kost['jarak_meter'] ?? 0), 0, ',', '.') ?> meter
                    </span>
                </div>

                <div class="detail-info">
                    <i class="bi bi-telephone"></i>
                    <span>
                        <?= htmlspecialchars($kost['no_telepon'] ?? '-') ?>
                    </span>
                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Fasilitas Kost</h5>

                <?php if (!empty($fasilitas)): ?>

                    <?php foreach ($fasilitas as $item): ?>

                        <span class="fasilitas-item">
                            <i class="bi bi-check-circle me-1"></i>
                            <?= htmlspecialchars($item) ?>
                        </span>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="text-muted small">
                        Belum ada informasi fasilitas.
                    </p>

                <?php endif; ?>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Deskripsi Kost</h5>

                <p class="detail-description">
                    <?= nl2br(htmlspecialchars(
                        $kost['keterangan'] ?? 'Belum ada deskripsi kost.'
                    )) ?>
                </p>

                <div class="d-flex flex-wrap gap-2 mt-4">

                    <a href="pengguna.php?page=kost" class="btn-back">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <a href="pengguna.php?page=rekomendasi"
                       class="btn-rekomendasi">
                        Pelajari Sistem Rekomendasi
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<?php else: ?>

<section class="detail-section">

    <div class="container text-center py-5">

        <i class="bi bi-house-x text-primary" style="font-size:60px;"></i>

        <h4 class="fw-bold mt-3">Data Kost Tidak Ditemukan</h4>

        <p class="text-muted">
            Kost yang kamu cari tidak tersedia.
        </p>

        <a href="pengguna.php?page=kost" class="btn-rekomendasi">
            Kembali ke Daftar Kost
        </a>

    </div>

</section>

<?php endif; ?>