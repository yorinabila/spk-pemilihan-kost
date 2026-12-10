<?php

// Mengambil seluruh kriteria
$stmt = $conn->query("
    SELECT * FROM kriteria
    ORDER BY kode ASC
");

$dataKriteria = $stmt->fetchAll();


// Mengambil data perbandingan yang sudah tersimpan
$stmt = $conn->query("
    SELECT * FROM ahp_perbandingan
");

$dataPerbandingan = $stmt->fetchAll();


// Menyusun data perbandingan agar mudah dipanggil
$perbandingan = [];

foreach ($dataPerbandingan as $data) {

    $perbandingan[
        $data['id_kriteria_1'] . '_' . $data['id_kriteria_2']
    ] = $data['nilai'];

}


// Menghitung jumlah pasangan
$n = count($dataKriteria);

$totalPasangan = ($n * ($n - 1)) / 2;


// Menghitung jumlah pasangan yang sudah diisi
$jumlahTerisi = 0;

foreach ($dataKriteria as $i => $k1) {

    foreach ($dataKriteria as $j => $k2) {

        if ($i < $j) {

            $key = $k1['id_kriteria'] . '_' . $k2['id_kriteria'];

            if (isset($perbandingan[$key])) {
                $jumlahTerisi++;
            }

        }

    }

}


// Notifikasi
$pesan = $_SESSION['pesan'] ?? null;
$jenis = $_SESSION['jenis'] ?? 'success';

unset($_SESSION['pesan'], $_SESSION['jenis']);

$jenis = in_array($jenis, ['success', 'danger', 'warning', 'info'])
    ? $jenis
    : 'success';

?>

<style>

.ahp-row {
    border: 1px solid #e9edf3;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 12px;
}

.ahp-select {
    max-width: 260px;
}

.ahp-progress {
    height: 8px;
    border-radius: 10px;
}

</style>


<!-- HEADER -->

<div class="page-header">

    <h3>Perbandingan Kriteria AHP</h3>

    <p>
        Tentukan tingkat kepentingan setiap kriteria
        melalui perbandingan berpasangan.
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


<!-- PROGRESS -->

<div class="card-dashboard mb-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>

            <h6 class="fw-bold mb-1">
                Kelengkapan Perbandingan
            </h6>

            <small class="text-muted">
                Jumlah pasangan kriteria yang sudah diisi.
            </small>

        </div>

        <span class="badge bg-primary-subtle text-primary">

            <?= $jumlahTerisi ?> / <?= $totalPasangan ?>

        </span>

    </div>


    <?php

    $persentase = $totalPasangan > 0
        ? ($jumlahTerisi / $totalPasangan) * 100
        : 0;

    ?>

    <div class="progress ahp-progress">

        <div
            class="progress-bar"
            style="width: <?= $persentase ?>%;"
        ></div>

    </div>

</div>


<!-- PETUNJUK -->

<div class="card-dashboard mb-4">

    <h6 class="fw-bold mb-3">
        Skala Perbandingan AHP
    </h6>

    <div class="table-responsive">

        <table class="table table-sm align-middle">

            <thead>

                <tr>
                    <th>Nilai</th>
                    <th>Keterangan</th>
                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>Sama penting</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Di antara sama dan sedikit lebih penting</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Sedikit lebih penting</td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>Di antara sedikit dan lebih penting</td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>Lebih penting</td>
                </tr>

                <tr>
                    <td>6</td>
                    <td>Di antara lebih dan sangat penting</td>
                </tr>

                <tr>
                    <td>7</td>
                    <td>Sangat lebih penting</td>
                </tr>

                <tr>
                    <td>8</td>
                    <td>Di antara sangat dan mutlak penting</td>
                </tr>

                <tr>
                    <td>9</td>
                    <td>Mutlak lebih penting</td>
                </tr>

            </tbody>

        </table>

    </div>

</div>


<!-- FORM PERBANDINGAN -->

<div class="card-dashboard">

    <div class="mb-4">

        <h6 class="fw-bold mb-1">
            Form Perbandingan Berpasangan
        </h6>

        <small class="text-muted">
            Pilih nilai kepentingan antara dua kriteria.
        </small>

    </div>


    <?php if (count($dataKriteria) < 2): ?>

        <div class="alert alert-warning">

            Minimal harus tersedia dua kriteria untuk melakukan perbandingan AHP.

        </div>


    <?php else: ?>


        <form method="POST" action="index.php?page=ahp">

            <input
                type="hidden"
                name="aksi"
                value="simpan_ahp"
            >


            <?php foreach ($dataKriteria as $i => $k1): ?>

                <?php foreach ($dataKriteria as $j => $k2): ?>

                    <?php if ($i < $j): ?>

                        <?php

                        $id1 = $k1['id_kriteria'];
                        $id2 = $k2['id_kriteria'];

                        $key = $id1 . '_' . $id2;

                        $nilaiLama = $perbandingan[$key] ?? '';

                        ?>

                        <div class="ahp-row">

                            <div class="row align-items-center">

                                <div class="col-md-7 mb-3 mb-md-0">

                                    <div class="d-flex align-items-center gap-2 mb-2">

                                        <span class="badge bg-primary-subtle text-primary">

                                            <?= htmlspecialchars($k1['kode']) ?>

                                        </span>

                                        <span class="text-muted">
                                            dibandingkan dengan
                                        </span>

                                        <span class="badge bg-primary-subtle text-primary">

                                            <?= htmlspecialchars($k2['kode']) ?>

                                        </span>

                                    </div>


                                    <div class="fw-semibold">

                                        <?= htmlspecialchars($k1['nama_kriteria']) ?>

                                    </div>

                                    <small class="text-muted">
                                        dibandingkan dengan
                                    </small>

                                    <div class="fw-semibold">

                                        <?= htmlspecialchars($k2['nama_kriteria']) ?>

                                    </div>

                                </div>


                                <div class="col-md-5">

                                    <label class="form-label small fw-semibold">

                                        Tingkat Kepentingan

                                    </label>


                                    <select
                                        name="perbandingan[<?= $id1 ?>][<?= $id2 ?>]"
                                        class="form-select ahp-select"
                                        required
                                    >

                                        <option value="">
                                            Pilih nilai
                                        </option>


                                     <?php
                                        $skala = [
                                            ['0.111', '1/9'],
                                            ['0.125', '1/8'],
                                            ['0.143', '1/7'],
                                            ['0.167', '1/6'],
                                            ['0.2', '1/5'],
                                            ['0.25', '1/4'],
                                            ['0.333', '1/3'],
                                            ['0.5', '1/2'],
                                            ['1', '1'],
                                            ['2', '2'],
                                            ['3', '3'],
                                            ['4', '4'],
                                            ['5', '5'],
                                            ['6', '6'],
                                            ['7', '7'],
                                            ['8', '8'],
                                            ['9', '9']
                                        ];
                                        ?>

                                        <?php foreach ($skala as [$nilai, $label]): ?>
                                            <option
                                                value="<?= $nilai ?>"
                                                <?= $nilaiLama !== '' && abs((float)$nilaiLama - (float)$nilai) < 0.0005 ? 'selected' : '' ?>
                                            >
                                                <?= $label ?>
                                            </option>
                                        <?php endforeach; ?>

                                    </select>

                                    <small class="text-muted">
                                        Nilai menunjukkan kriteria pertama dibandingkan kriteria kedua.
                                    </small>

                                </div>

                            </div>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>

            <?php endforeach; ?>


            <div class="d-flex gap-2 mt-4">

                <button type="submit" class="btn btn-primary">

                    <i class="bi bi-save me-1"></i>

                    Simpan Perbandingan

                </button>

            </div>

        </form>

    <?php endif; ?>

</div>