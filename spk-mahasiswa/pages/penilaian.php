<?php



// Mengambil seluruh data rumah kost
$stmt = $conn->query("
    SELECT * FROM kost
    ORDER BY nama_kost ASC
");

$dataKost = $stmt->fetchAll();


// Mengambil seluruh kriteria
$stmt = $conn->query("
    SELECT * FROM kriteria
    ORDER BY kode ASC
");

$dataKriteria = $stmt->fetchAll();

// Mengambil seluruh data penilaian
$stmt = $conn->query("
    SELECT
        penilaian.*,
        kost.nama_kost,
        kriteria.kode,
        kriteria.nama_kriteria
    FROM penilaian
    JOIN kost ON penilaian.id_kost = kost.id_kost
    JOIN kriteria ON penilaian.id_kriteria = kriteria.id_kriteria
");

$dataPenilaian = $stmt->fetchAll();


// Mengelompokkan penilaian berdasarkan rumah kost
$nilaiKost = [];

foreach ($dataPenilaian as $nilai) {

    $nilaiKost[$nilai['id_kost']][$nilai['id_kriteria']] =
        $nilai['nilai'];

}

// Mengambil notifikasi
$pesan = $_SESSION['pesan'] ?? null;
$jenis = $_SESSION['jenis'] ?? 'success';

unset($_SESSION['pesan'], $_SESSION['jenis']);

$jenis = in_array($jenis, ['success', 'danger', 'warning', 'info'])
    ? $jenis
    : 'success';


// Menghitung statistik penilaian
$totalKost = count($dataKost);
$totalKriteria = count($dataKriteria);

$jumlahLengkap = 0;
$jumlahBelum = 0;

foreach ($dataKost as $kost) {

    $jumlahNilai = count(
        $nilaiKost[$kost['id_kost']] ?? []
    );

    if ($totalKriteria > 0 && $jumlahNilai === $totalKriteria) {
        $jumlahLengkap++;
    } else {
        $jumlahBelum++;
    }

}

?>


<style>

.penilaian-info {
    border: 1px solid #e8edf5;
    border-radius: 12px;
    padding: 16px;
    background: #f8fafc;
}

.penilaian-item {
    border: 1px solid #e9edf3;
    border-radius: 12px;
    padding: 18px;
    margin-bottom: 14px;
}

.penilaian-item:last-child {
    margin-bottom: 0;
}

.status-lengkap {
    background: #dcfce7;
    color: #15803d;
}

.status-belum {
    background: #fff1f2;
    color: #be123c;
}

.penilaian-item {
    border: 1px solid #e9edf3;
    border-radius: 12px;
    padding: 18px;
    margin-bottom: 14px;
    background: #fff;
}

.penilaian-item:hover {
    border-color: #bfdbfe;
}

</style>


<!-- HEADER -->

<div class="page-header">

    <h3>Data Penilaian</h3>

    <p>
        Pantau kelengkapan nilai setiap rumah kost berdasarkan kriteria
        yang tersedia dalam sistem.
    </p>
</div>


<!-- NOTIFIKASI -->

<?php if ($pesan): ?>

    <div class="alert alert-<?= $jenis ?> alert-dismissible fade show">

        <i class="bi bi-info-circle me-2"></i>

        <?= htmlspecialchars($pesan) ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

<?php endif; ?>

<div class="penilaian-info mb-4">
    <div class="d-flex gap-3 align-items-start">
        <i class="bi bi-info-circle-fill text-primary fs-4"></i>
        <div>
            <h6 class="fw-bold mb-1">Informasi Penilaian</h6>
            <p class="text-muted small mb-2">
                Nilai rumah kost dikelola melalui formulir Data Kost.
                Halaman ini hanya digunakan untuk memantau kelengkapan penilaian.
            </p>
            <a href="index.php?page=kost" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-buildings me-1"></i>
                Kelola Data Kost
            </a>
        </div>
    </div>
</div>

<!-- STATISTIK -->

<div class="row g-3 mb-3">

    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon icon-blue">
                    <i class="bi bi-buildings"></i>
                </div>

                <span class="badge bg-primary-subtle text-primary">
                    Alternatif
                </span>

            </div>

            <h6>Total Rumah Kost</h6>

            <h3><?= $totalKost ?></h3>

            <small>Jumlah rumah kost terdaftar</small>

        </div>

    </div>


    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon icon-blue">
                    <i class="bi bi-check-circle"></i>
                </div>

                <span class="badge bg-success-subtle text-success">
                    Lengkap
                </span>

            </div>

            <h6>Penilaian Lengkap</h6>

            <h3><?= $jumlahLengkap ?></h3>

            <small>Rumah kost yang sudah dinilai seluruhnya</small>

        </div>

    </div>


    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon icon-blue">
                    <i class="bi bi-clock-history"></i>
                </div>

                <span class="badge bg-warning-subtle text-warning">
                    Proses
                </span>

            </div>

            <h6>Belum Lengkap</h6>

            <h3><?= $jumlahBelum ?></h3>

            <small>Rumah kost yang nilainya belum lengkap</small>

        </div>

    </div>

</div>

<!-- DAFTAR STATUS PENILAIAN -->

<div class="card-dashboard">

    <div class="mb-4">

        <h6 class="fw-bold mb-1">
            Status Penilaian Rumah Kost
        </h6>

        <small class="text-muted">
            Daftar rumah kost beserta kelengkapan penilaiannya.
        </small>

    </div>

    <div class="row g-2 mb-3">

    <div class="col-md-6">
        <input
            type="text"
            id="cariPenilaian"
            class="form-control"
            placeholder="Cari nama rumah kost..."
        >
    </div>

    <div class="col-md-6">
        <select id="filterStatus" class="form-select">
            <option value="semua">Semua Status</option>
            <option value="lengkap">Lengkap</option>
            <option value="belum lengkap">Belum Lengkap</option>
        </select>
    </div>

</div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th width="60">No</th>

                    <th>Nama Rumah Kost</th>

                    <th>Jumlah Nilai</th>

                    <th>Status</th>

                </tr>

            </thead>


            <tbody>

                <?php if ($totalKost > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($dataKost as $kost): ?>

                        <?php

                        $idKost = $kost['id_kost'];

                        $jumlahNilai = count(
                            $nilaiKost[$idKost] ?? []
                        );

                        $lengkap = $totalKriteria > 0
                            && $jumlahNilai === $totalKriteria;

                        ?>

                        <tr class="baris-penilaian"
                            data-nama="<?= htmlspecialchars(strtolower($kost['nama_kost'])) ?>"
                            data-status="<?= $lengkap ? 'lengkap' : 'belum lengkap' ?>">
                            <?php endforeach; ?>


                <?php else: ?>

                    <tr>

                        <td colspan="4" class="text-center py-5">

                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>

                            <div class="fw-semibold">
                                Belum Ada Rumah Kost
                            </div>

                            <small class="text-muted">
                                Tambahkan rumah kost terlebih dahulu.
                            </small>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<script>
const cari = document.getElementById('cariPenilaian');
const filter = document.getElementById('filterStatus');
const baris = document.querySelectorAll('.baris-penilaian');

function filterPenilaian() {
    const kata = cari.value.toLowerCase();
    const status = filter.value;

    baris.forEach(row => {
        const cocokNama = row.dataset.nama.includes(kata);
        const cocokStatus = status === 'semua' || row.dataset.status === status;

        row.style.display = cocokNama && cocokStatus ? '' : 'none';
    });
}

cari.addEventListener('input', filterPenilaian);
filter.addEventListener('change', filterPenilaian);
</script>