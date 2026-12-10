<?php

$stmt = $conn->query("
    SELECT *
    FROM kost
    ORDER BY id_kost DESC
");

$dataKost = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<style>
    .kost-header {
        background: linear-gradient(120deg, #eaf2ff, #f8faff);
        padding: 55px 7%;
    }

    .kost-header h2 {
        color: #1e3a5f;
        font-weight: 700;
    }

    .kost-header p {
        color: #718096;
    }

    .kost-section {
        padding: 45px 7% 70px;
    }

    .search-box {
        background: white;
        border: 1px solid #e8edf5;
        border-radius: 12px;
        padding: 10px 15px;
        display: flex;
        align-items: center;
        max-width: 400px;
    }

    .search-box i {
        color: #8995a7;
        margin-right: 10px;
    }

    .search-box input {
        border: none;
        outline: none;
        width: 100%;
        font-size: 14px;
    }

    .kost-card {
        border: 1px solid #edf0f5;
        border-radius: 15px;
        overflow: hidden;
        background: white;
        height: 100%;
        transition: .2s;
    }

    .kost-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(30, 58, 95, .09);
    }

    .kost-image {
        width: 100%;
        height: 210px;
        object-fit: cover;
        background: #eaf2ff;
    }

    .kost-placeholder {
        width: 100%;
        height: 210px;
        background: #eaf2ff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
        font-size: 55px;
    }

    .kost-card-body {
        padding: 22px;
    }

    .kost-card h5 {
        font-size: 17px;
        font-weight: 700;
        color: #263449;
    }

    .kost-address {
        font-size: 13px;
        color: #8995a7;
        min-height: 38px;
    }

    .kost-description {
        color: #718096;
        font-size: 13px;
        line-height: 1.7;
        min-height: 44px;
    }

    .btn-detail {
        display: inline-block;
        background: #2563eb;
        color: white;
        text-decoration: none;
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-detail:hover {
        background: #1d4ed8;
        color: white;
    }

    .empty-state {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 65px 20px;
    }

    .kost-count {
        color: #2563eb;
        background: #eaf2ff;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

        .kost-price {
        color: #2563eb;
        font-size: 17px;
        font-weight: 700;
    }

    .kost-distance {
        color: #718096;
        font-size: 13px;
    }

    .kost-card-body {
        display: flex;
        flex-direction: column;
        min-height: 190px;
    }

    .btn-detail {
        margin-top: auto;
        align-self: flex-start;
    }
</style>

<!-- HEADER -->
<section class="kost-header">

    <div class="container-fluid">

        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3">
            <i class="bi bi-buildings me-1"></i>
            Pilihan Rumah Kost
        </span>

        <h2>Temukan Rumah Kost</h2>

        <p class="mb-0">
            Jelajahi berbagai pilihan rumah kost dan temukan tempat tinggal
            yang sesuai dengan kebutuhanmu.
        </p>

    </div>

</section>

<!-- DAFTAR KOST -->
<section class="kost-section">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="fw-bold mb-2">Daftar Rumah Kost</h4>

            <span class="kost-count">
                <i class="bi bi-house me-1"></i>
                <?= count($dataKost) ?> kost tersedia
            </span>
        </div>

       <div class="d-flex flex-wrap gap-2">

            <div class="search-box">
                <i class="bi bi-search"></i>

                <input type="text" id="cariKost"
                    placeholder="Cari nama kost...">
            </div>

            <select id="filterHarga" class="form-select"
                    style="width:200px; border-radius:12px;">

                <option value="">Semua Harga</option>
                <option value="1">Di bawah Rp1 juta</option>
                <option value="2">Rp1 juta - Rp1,5 juta</option>
                <option value="3">Rp1,5 juta - Rp2 juta</option>
                <option value="4">Di atas Rp2 juta</option>

            </select>

        </div>

    </div>

    <div class="row g-4" id="daftarKost">

        <?php if (count($dataKost) > 0): ?>

            <?php foreach ($dataKost as $kost): ?>

                <div class="col-md-6 col-lg-4 item-kost"
                     data-harga="<?= (float)($kost['biaya_sewa'] ?? 0) ?>">

                    <div class="kost-card">

                        <?php if (
                            !empty($kost['foto']) &&
                            file_exists(__DIR__ . '/../assets/images/kost/' . basename($kost['foto']))
                        ): ?>

                            <img
                                src="assets/images/kost/<?= htmlspecialchars(basename($kost['foto'])) ?>"
                                class="kost-image"
                                alt="Foto <?= htmlspecialchars($kost['nama_kost']) ?>"
                            >

                        <?php else: ?>

                            <div class="kost-placeholder">
                                <i class="bi bi-house-door"></i>
                            </div>

                        <?php endif; ?>

                        <div class="kost-card-body">

                            <h5 class="nama-kost">
                                <?= htmlspecialchars($kost['nama_kost']) ?>
                            </h5>

                            <div class="kost-info mt-3 mb-3">

                        <p class="kost-price mb-2">
                            Rp<?= number_format((float)($kost['biaya_sewa'] ?? 0), 0, ',', '.') ?>
                            <span class="text-muted fw-normal" style="font-size:12px;">
                                / bulan
                            </span>
                        </p>

                        <p class="kost-distance mb-0">
                            <i class="bi bi-geo-alt text-primary me-2"></i>
                            <?= number_format((float)($kost['jarak_meter'] ?? 0), 0, ',', '.') ?>
                            meter
                        </p>

                    </div>

                            <a href="pengguna.php?page=detail&id=<?= (int) $kost['id_kost'] ?>"
                               class="btn-detail">
                                Lihat Detail
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="empty-state text-center">

                    <i class="bi bi-house-x text-primary"
                       style="font-size:55px;"></i>

                    <h5 class="fw-bold mt-3">Belum Ada Data Kost</h5>

                    <p class="text-muted small mb-0">
                        Data rumah kost belum tersedia.
                    </p>

                </div>
            </div>

        <?php endif; ?>

        <div class="col-12 text-center d-none" id="kostTidakDitemukan">

            <div class="empty-state">

                <i class="bi bi-search text-primary" style="font-size:45px;"></i>

                <h5 class="fw-bold mt-3">Kost Tidak Ditemukan</h5>

                <p class="text-muted small mb-0">
                    Coba gunakan kata kunci pencarian lainnya.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer class="text-center"
        style="background:white; border-top:1px solid #e9eef5; padding:25px; color:#8995a7; font-size:12px;">

    © <?= date('Y') ?> SPK Rumah Kost.
    Sistem Pendukung Keputusan Pemilihan Rumah Kost.

</footer>

<script>
    const inputCari = document.getElementById('cariKost');
    const filterHarga = document.getElementById('filterHarga');

    function filterKost() {

        const kataKunci = inputCari.value.toLowerCase();
        const harga = filterHarga.value;

        const daftar = document.querySelectorAll('.item-kost');

        let jumlahTampil = 0;

        daftar.forEach(function(item) {

            const nama = item.querySelector('.nama-kost')
                .textContent.toLowerCase();

            const biaya = parseFloat(item.dataset.harga);

            let cocokNama = nama.includes(kataKunci);
            let cocokHarga = true;

            if (harga === '1') {
                cocokHarga = biaya < 1000000;
            } else if (harga === '2') {
                cocokHarga = biaya >= 1000000 && biaya < 1500000;
            } else if (harga === '3') {
                cocokHarga = biaya >= 1500000 && biaya <= 2000000;
            } else if (harga === '4') {
                cocokHarga = biaya > 2000000;
            }

            const tampil = cocokNama && cocokHarga;

            item.style.display = tampil ? '' : 'none';

            if (tampil) {
                jumlahTampil++;
            }

        });

            document.getElementById('kostTidakDitemukan')
            .classList.toggle(
                'd-none',
                jumlahTampil > 0 || daftar.length === 0
            );

    }

    inputCari.addEventListener('input', filterKost);
    filterHarga.addEventListener('change', filterKost);
</script>