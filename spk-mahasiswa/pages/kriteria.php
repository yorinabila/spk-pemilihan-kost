<?php

// Mengambil seluruh data kriteria
$stmt = $conn->query("
    SELECT * FROM kriteria
    ORDER BY kode ASC
");

$dataKriteria = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menghitung jumlah kriteria
$totalKriteria = count($dataKriteria);

// Notifikasi
$pesan = $_SESSION['pesan'] ?? null;
$jenis = $_SESSION['jenis'] ?? 'success';

unset($_SESSION['pesan'], $_SESSION['jenis']);

$jenis = in_array($jenis, ['success', 'danger', 'warning', 'info'])
    ? $jenis
    : 'success';

?>

<!-- HEADER -->

<div class="page-header">

    <h3>Data Kriteria</h3>

    <p>
        Kelola kriteria yang digunakan sebagai dasar penilaian
        dalam pemilihan rumah kost.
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


<!-- STATISTIK -->

<div class="row g-3 mb-3">

    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon icon-blue">
                    <i class="bi bi-list-check"></i>
                </div>

                <span class="badge bg-primary-subtle text-primary">
                    Kriteria
                </span>

            </div>

            <h6>Total Kriteria</h6>

            <h3><?= $totalKriteria ?></h3>

            <small>Jumlah kriteria yang terdaftar</small>

        </div>

    </div>


    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon icon-blue">
                    <i class="bi bi-calculator"></i>
                </div>

                <span class="badge bg-info-subtle text-info">
                    Metode AHP
                </span>

            </div>

            <h6>Perhitungan Bobot</h6>

            <h3 class="fs-4">Otomatis</h3>

            <small>Bobot diperoleh melalui perbandingan AHP</small>

        </div>

    </div>


    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon icon-blue">
                    <i class="bi bi-diagram-3"></i>
                </div>

                <span class="badge bg-success-subtle text-success">
                    Tahapan
                </span>

            </div>

            <h6>Status Pengaturan</h6>

            <h3 class="fs-4">
                <?= $totalKriteria . ' Kriteria Terdaftar' ?>
            </h3>

            <small>Jumlah kriteria yang tersimpan dalam sistem</small>

        </div>

    </div>

</div>


        <!-- INFORMASI AHP -->

        <div class="alert alert-info border-0 mb-4">

            <div class="d-flex gap-3">

                <i class="bi bi-info-circle fs-4"></i>

                <div>

                    <strong>Informasi Kriteria</strong>

                <p class="mb-0 mt-1">
                        Kriteria digunakan sebagai dasar penilaian rumah kost.
                        Bobot kriteria ditentukan melalui metode AHP.
                    </p>
                </div>

            </div>

        </div>

        <!-- DAFTAR KRITERIA -->

        <div class="card-dashboard">

         <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>
        <h6 class="fw-bold mb-1">Daftar Kriteria</h6>
        <small class="text-muted">
            Seluruh kriteria yang digunakan dalam sistem.
        </small>
    </div>

    <div class="d-flex gap-2 flex-wrap">

        <button
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalKriteria"
        >
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Kriteria
        </button>

        <div style="min-width:230px;">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input
                    type="text"
                    id="cariKriteria"
                    class="form-control"
                    placeholder="Cari kriteria..."
                >
            </div>
        </div>

    </div>

</div>

    <div class="table-responsive">

        <table class="table table-hover align-middle" id="tabelKriteria">

            <thead>
              <tr>
                <th width="60">No</th>
                <th>Kode</th>
                <th>Nama Kriteria</th>
                <th>Atribut</th>
                <th width="120">Aksi</th>
            </tr>
            </thead>


            <tbody>

                <?php if ($totalKriteria > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($dataKriteria as $kriteria): ?>

                        <tr>

                            <td><?= $no++ ?></td>


                            <td>

                                <span class="badge bg-primary-subtle text-primary">

                                    <?= htmlspecialchars($kriteria['kode']) ?>

                                </span>

                            </td>


                            <td class="fw-semibold">

                                <?= htmlspecialchars($kriteria['nama_kriteria']) ?>

                            </td>


                            <td>

                                <?php if (strtolower($kriteria['atribut']) === 'cost'): ?>

                                    <span class="badge bg-danger-subtle text-danger">
                                        Cost
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-success-subtle text-success">
                                        Benefit
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>
                            <button
                                type="button"
                                class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditKriteria"
                                data-id="<?= $kriteria['id_kriteria'] ?>"
                                data-kode="<?= htmlspecialchars($kriteria['kode']) ?>"
                                data-nama="<?= htmlspecialchars($kriteria['nama_kriteria']) ?>"
                                data-atribut="<?= htmlspecialchars($kriteria['atribut']) ?>"
                            >
                                <i class="bi bi-pencil-square"></i>
                            </button>

                            <form method="POST" action="index.php?page=kriteria"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus kriteria ini?')">

                                <input type="hidden" name="aksi" value="hapus_kriteria">
                                <input type="hidden" name="id_kriteria"
                                    value="<?= $kriteria['id_kriteria'] ?>">

                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                        </tr>

                    <?php endforeach; ?>


                <?php else: ?>

                    <tr>

                        <td colspan="5" class="text-center py-5">

                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>

                            <div class="fw-semibold">
                                Belum Ada Data Kriteria
                            </div>

                            <small class="text-muted">
                                Data kriteria belum tersedia. Periksa kembali database sistem.
                            </small>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    <div class="mt-3">

        <small class="text-muted" id="jumlahKriteria">

            Menampilkan <?= $totalKriteria ?> kriteria.

        </small>

    </div>

</div>

<!-- MODAL TAMBAH KRITERIA -->

<div class="modal fade" id="modalKriteria" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" action="index.php?page=kriteria">

                <input type="hidden" name="aksi" value="tambah_kriteria">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kriteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Kode Kriteria</label>
                        <input type="text" name="kode" class="form-control" placeholder="Contoh: C8" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria" class="form-control" placeholder="Nama kriteria" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Atribut</label>
                       <select name="atribut" id="edit_atribut" class="form-select" required>
                            <option value="Benefit">Benefit</option>
                            <option value="Cost">Cost</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Kriteria</button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- MODAL EDIT KRITERIA -->

<div class="modal fade" id="modalEditKriteria" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" action="index.php?page=kriteria">

                <input type="hidden" name="aksi" value="edit_kriteria">
                <input type="hidden" name="id_kriteria" id="edit_id">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Kriteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Kode Kriteria</label>
                        <input type="text" name="kode" id="edit_kode" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria" id="edit_nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Atribut</label>
                        <select name="atribut" id="edit_atribut" class="form-select" required>
                            <option value="Benefit">Benefit</option>
                            <option value="Cost">Cost</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- JAVASCRIPT PENCARIAN -->

<script>
document.getElementById('modalEditKriteria')
    .addEventListener('show.bs.modal', function (event) {

        const tombol = event.relatedTarget;

        document.getElementById('edit_id').value = tombol.dataset.id;
        document.getElementById('edit_kode').value = tombol.dataset.kode;
        document.getElementById('edit_nama').value = tombol.dataset.nama;
        const atribut = tombol.getAttribute('data-atribut');
        document.getElementById('edit_atribut').value =
            atribut.trim();
            });
</script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const inputCari = document.getElementById('cariKriteria');

    const tabel = document.getElementById('tabelKriteria');

    const baris = tabel.querySelectorAll('tbody tr');

    const jumlahKriteria = document.getElementById('jumlahKriteria');

    inputCari.addEventListener('input', function () {

        const kataKunci = this.value.toLowerCase();

        let jumlahTampil = 0;

        baris.forEach(function (row) {

            const isiBaris = row.textContent.toLowerCase();

            if (isiBaris.includes(kataKunci)) {

                row.style.display = '';

                if (!row.querySelector('td[colspan]')) {
                    jumlahTampil++;
                }

            } else {

                row.style.display = 'none';

            }

        });

        jumlahKriteria.textContent =
            'Menampilkan ' + jumlahTampil + ' kriteria.';

    });

});

</script>