<style>
    .rekomendasi-page {
        padding: 45px 7% 70px;
        background: #f7f9fc;
        min-height: 80vh;
    }

    .rekomendasi-header {
        background: linear-gradient(120deg, #eaf2ff, #f8faff);
        padding: 45px;
        border-radius: 18px;
        margin-bottom: 35px;
    }

    .rekomendasi-header h2 {
        color: #1e3a8a;
        font-weight: 700;
    }

    .rekomendasi-header p {
        color: #64748b;
        line-height: 1.8;
        max-width: 650px;
    }

    .metode-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 30px;
        height: 100%;
    }

    .metode-icon {
        width: 55px;
        height: 55px;
        background: #eaf2ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 25px;
        margin-bottom: 20px;
    }

    .metode-card h5 {
        color: #1e3a8a;
        font-weight: 700;
    }

    .metode-card p {
        color: #718096;
        font-size: 14px;
        line-height: 1.8;
    }

    .kriteria-box {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 30px;
        margin-top: 30px;
    }

    .kriteria-item {
        background: #f5f8ff;
        padding: 13px 16px;
        border-radius: 10px;
        color: #475569;
        font-size: 14px;
        margin-bottom: 12px;
    }

    .kriteria-item span {
        color: #2563eb;
        font-weight: 700;
        margin-right: 10px;
    }

    .rekomendasi-cta {
        background: #eaf2ff;
        padding: 35px;
        border-radius: 16px;
        text-align: center;
        margin-top: 30px;
    }

    .rekomendasi-cta h4 {
        color: #1e3a8a;
        font-weight: 700;
    }

    .btn-lihat-kost {
        display: inline-block;
        background: #2563eb;
        color: white;
        text-decoration: none;
        padding: 12px 25px;
        border-radius: 9px;
        font-weight: 600;
        margin-top: 12px;
    }

    .btn-lihat-kost:hover {
        background: #1d4ed8;
        color: white;
    }
</style>

<div class="rekomendasi-page">

    <!-- HEADER -->
    <div class="rekomendasi-header">

        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3">
            <i class="bi bi-stars me-1"></i>
            Sistem Rekomendasi
        </span>

        <h2>Bagaimana Sistem Menentukan Rekomendasi?</h2>

        <p class="mb-0">
            Sistem Pendukung Keputusan Rumah Kost dirancang untuk membantu
            mahasiswa dalam memilih tempat tinggal berdasarkan beberapa
            kriteria penilaian. Proses pemilihan menggunakan metode AHP
            dan SAW untuk menghasilkan rekomendasi rumah kost.
        </p>

    </div>

    <!-- METODE -->
    <div class="row g-4">

        <div class="col-md-6">

            <div class="metode-card">

                <div class="metode-icon">
                    <i class="bi bi-diagram-3"></i>
                </div>

                <h5>Metode AHP</h5>

                <p>
                    Analytical Hierarchy Process (AHP) digunakan untuk
                    menentukan bobot kepentingan setiap kriteria
                    berdasarkan perbandingan antar kriteria.
                </p>

            </div>

        </div>

        <div class="col-md-6">

            <div class="metode-card">

                <div class="metode-icon">
                    <i class="bi bi-bar-chart-line"></i>
                </div>

                <h5>Metode SAW</h5>

                <p>
                    Simple Additive Weighting (SAW) digunakan untuk
                    melakukan penilaian dan perangkingan alternatif
                    rumah kost berdasarkan bobot dan nilai setiap kriteria.
                </p>

            </div>

        </div>

    </div>

    <!-- KRITERIA -->
    <div class="kriteria-box">

        <h5 class="fw-bold mb-2" style="color:#1e3a8a;">
            Kriteria Pemilihan Rumah Kost
        </h5>

        <p class="text-muted small mb-4">
            Sistem menggunakan tujuh kriteria sebagai dasar penilaian.
        </p>

        <div class="row">

            <div class="col-md-6">
                <div class="kriteria-item">
                    <span>C1</span> Biaya Sewa
                </div>

                <div class="kriteria-item">
                    <span>C2</span> Fasilitas
                </div>

                <div class="kriteria-item">
                    <span>C3</span> Jarak
                </div>

                <div class="kriteria-item">
                    <span>C4</span> Luas Kamar
                </div>
            </div>

            <div class="col-md-6">
                <div class="kriteria-item">
                    <span>C5</span> Keamanan
                </div>

                <div class="kriteria-item">
                    <span>C6</span> Lingkungan
                </div>

                <div class="kriteria-item">
                    <span>C7</span> Peraturan Kost
                </div>
            </div>

        </div>

    </div>

    <!-- CTA -->
    <div class="rekomendasi-cta">

        <h4>Sedang Mencari Rumah Kost?</h4>

        <p class="text-muted mb-2">
            Jelajahi pilihan rumah kost yang tersedia dalam sistem.
        </p>

        <a href="pengguna.php?page=kost" class="btn-lihat-kost">
            <i class="bi bi-search me-2"></i>
            Lihat Daftar Kost
        </a>

    </div>

</div>