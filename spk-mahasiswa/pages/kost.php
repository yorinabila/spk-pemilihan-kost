<?php

// Mengambil seluruh data rumah kost
$stmt = $conn->query("
    SELECT * FROM kost
    ORDER BY id_kost DESC
");

$dataKost = $stmt->fetchAll();

// Mengambil data kost jika sedang diedit
$editKost = null;

if (isset($_GET['edit'])) {

    $stmt = $conn->prepare("
        SELECT * FROM kost WHERE id_kost = ?
    ");

    $stmt->execute([(int) $_GET['edit']]);

    $editKost = $stmt->fetch();

}
// Mengambil seluruh kriteria
$stmt = $conn->query("
    SELECT * FROM kriteria
    ORDER BY kode ASC
");

$dataKriteria = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Mengambil penilaian kost jika sedang diedit
$nilaiEdit = [];

// Mengambil fasilitas kost yang sedang diedit
$fasilitasEdit = [];

if ($editKost && !empty($editKost['fasilitas'])) {
    $fasilitasEdit = json_decode($editKost['fasilitas'], true) ?? [];
}

$daftarFasilitas = [
    'Kipas',
    'Kasur',
    'Lemari',
    'Meja',
    'Kamar mandi dalam',
    'WiFi'
];

if ($editKost) {

    $stmt = $conn->prepare("
        SELECT id_kriteria, nilai
        FROM penilaian
        WHERE id_kost = ?
    ");

    $stmt->execute([$editKost['id_kost']]);

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $penilaian) {

        $nilaiEdit[$penilaian['id_kriteria']] = $penilaian['nilai'];

    }
}


// Pilihan nilai berdasarkan tabel konversi jurnal
$opsiKonversi = [

    'C1' => [
        1 => 'Rp1.000.000 - Rp2.000.000',
        2 => '> Rp2.000.000 - Rp3.000.000',
        3 => '> Rp3.000.000 - Rp4.000.000',
        4 => '> Rp4.000.000 - Rp5.000.000',
        5 => '> Rp5.000.000'
    ],

'C2' => [
    1 => 'Sangat sedikit',
    2 => 'Sedikit',
    3 => 'Cukup lengkap',
    4 => 'Lengkap',
    5 => 'Sangat lengkap'
],

    'C3' => [
        1 => '< 50 meter',
        2 => '51 - 350 meter',
        3 => '351 - 700 meter',
        4 => '701 meter - 1 km',
        5 => '> 1 km'
    ],

    'C4' => [
        1 => '3 x 4 meter',
        2 => '4 x 5 meter',
        3 => '5 x 6 meter',
        4 => '6 x 7 meter',
        5 => '7 x 8 meter'
    ],

    'C5' => [
        1 => 'Tidak aman',
        2 => 'Sedikit aman',
        3 => 'Cukup aman',
        4 => 'Aman',
        5 => 'Sangat aman'
    ],

    'C6' => [
        1 => 'Sangat jauh',
        2 => 'Jauh',
        3 => 'Dekat'
    ],

    'C7' => [
        1 => 'Bebas',
        2 => 'Sedikit ketat',
        3 => 'Ketat',
        4 => 'Sangat ketat'
    ]

];

// Notifikasi
$pesan = $_SESSION['pesan'] ?? null;
$jenis = $_SESSION['jenis'] ?? 'success';

unset($_SESSION['pesan'], $_SESSION['jenis']);

$jenis = in_array($jenis, ['success', 'danger', 'warning', 'info'])
    ? $jenis
    : 'success';

?>

<style>

/* KARTU KOST */

.kost-card {
    border: 1px solid #e9edf3;
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
    height: 100%;
    transition: 0.2s;
}

.kost-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.07);
}

.kost-image {
    width: 100%;
    height: 190px;
    object-fit: cover;
    background: #f1f4f8;
}

.kost-image-placeholder {
    width: 100%;
    height: 190px;
    background: #f1f4f8;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #aab4c3;
    font-size: 45px;
}

.kost-card-body {
    padding: 18px;
}

.kost-description {
    color: #718096;
    font-size: 13px;
    min-height: 40px;
    white-space: normal;
    overflow-wrap: anywhere;
}

.kost-address {
    font-size: 13px;
    color: #64748b;
    min-height: 40px;
}

.preview-container {
    display: none;
    margin-top: 12px;
}

.preview-container img {
    width: 180px;
    height: 120px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #ddd;
}

</style>


<!-- HEADER HALAMAN -->

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">

    <div>
        <h3>Data Rumah Kost</h3>
        <p>
            Kelola informasi rumah kost sebagai alternatif pengambilan keputusan.
        </p>
    </div>

    <button
        class="btn btn-primary"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#formKost"
    >
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Rumah Kost
    </button>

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

<div class="row mb-3">

    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon icon-blue">
                    <i class="bi bi-buildings"></i>
                </div>

                <span class="badge bg-primary-subtle text-primary">
                    Data Alternatif
                </span>

            </div>

            <h6>Total Rumah Kost</h6>

            <h3><?= count($dataKost) ?></h3>

            <small>Jumlah rumah kost yang terdaftar</small>

        </div>

    </div>

</div>


<!-- FORM IDENTITAS RUMAH KOST -->

<div class="collapse <?= $editKost ? 'show' : '' ?>" id="formKost">
    <div class="card-dashboard">

    <div class="d-flex align-items-center gap-3 mb-4">

        <div class="stat-icon icon-blue">

            <i class="bi bi-<?= $editKost ? 'pencil-square' : 'plus-circle' ?>"></i>

        </div>

        <div>

            <h6 class="fw-bold mb-1">

                <?= $editKost
                    ? 'Edit Identitas Rumah Kost'
                    : 'Tambah Rumah Kost' ?>

            </h6>

            <small class="text-muted">

                <?= $editKost
                    ? 'Perbarui informasi rumah kost.'
                    : 'Masukkan informasi rumah kost baru.' ?>

            </small>

        </div>

    </div>


    <!-- FORM -->

    <form
        method="POST"
        action="index.php?page=kost"
        enctype="multipart/form-data"
    >

        <input
            type="hidden"
            name="aksi"
            value="<?= $editKost ? 'edit' : 'simpan' ?>"
        >

        <?php if ($editKost): ?>

            <input
                type="hidden"
                name="id_kost"
                value="<?= $editKost['id_kost'] ?>"
            >

        <?php endif; ?>


        <div class="row">

            <!-- NAMA KOST -->

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Nama Rumah Kost <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="nama_kost"
                    class="form-control"
                    placeholder="Contoh: Kost Melati"
                    value="<?= htmlspecialchars($editKost['nama_kost'] ?? '') ?>"
                    maxlength="150"
                    required
                >

            </div>

            <!-- FOTO KOST -->

            <div class="col-md-12 mb-4">

                <label class="form-label">
                    Foto Rumah Kost
                </label>

                <input
                    type="file"
                    name="foto"
                    id="fotoKost"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                </small>


                <!-- FOTO LAMA -->

                <?php if ($editKost && !empty($editKost['foto'])): ?>

                    <div class="mt-3">

                        <p class="small text-muted mb-2">
                            Foto yang tersimpan saat ini:
                        </p>

                        <img
                            src="assets/images/kost/<?= htmlspecialchars(basename($editKost['foto'])) ?>"
                            alt="Foto rumah kost"
                            style="width:180px;height:120px;object-fit:cover;border-radius:10px;"
                        >

                    </div>

                <?php endif; ?>


                <!-- PREVIEW FOTO BARU -->

                <div class="preview-container" id="previewContainer">

                    <p class="small text-muted mb-2">
                        Preview foto baru:
                    </p>

                    <img
                        src=""
                        id="previewFoto"
                        alt="Preview foto"
                    >

                </div>

            </div>

                        <!-- PENILAIAN 7 KRITERIA -->

            <div class="col-12 mb-4">

                <hr class="my-3">

                <h6 class="fw-bold mb-2">
                    <i class="bi bi-clipboard-check text-primary me-2"></i>
                    Penilaian Kriteria Rumah Kost
                </h6>

                <p class="text-muted small mb-3">
                    Pilih nilai berdasarkan kondisi masing-masing rumah kost.
                </p>

                <div class="row">
<?php foreach ($dataKriteria as $kriteria): ?>

    <?php
        $idKriteria = $kriteria['id_kriteria'];
        $kode = $kriteria['kode'];
        $nilaiSekarang = $nilaiEdit[$idKriteria] ?? '';
    ?>

    <div class="col-md-6 mb-3">

        <label class="form-label fw-semibold">
            <?= htmlspecialchars($kode) ?> -
            <?= htmlspecialchars($kriteria['nama_kriteria']) ?>
            <span class="text-danger">*</span>
        </label>

        <?php if ($kode === 'C1'): ?>

            <input
                type="number"
                name="biaya_sewa"
                id="biayaSewa"
                class="form-control"
                min="1"
                placeholder="Contoh: 1500000"
                value="<?= htmlspecialchars($editKost['biaya_sewa'] ?? '') ?>"
                required
            >

            <input
                type="hidden"
                name="nilai[<?= $idKriteria ?>]"
                id="nilaiC1"
                value="<?= $nilaiSekarang ?>"
            >

            <small class="text-muted">
                Masukkan biaya sewa per bulan dalam rupiah.
            </small>

            <div class="mt-2 text-primary fw-semibold" id="hasilC1">
                Nilai konversi: -
            </div>

            <?php elseif ($kode === 'C2'): ?>

    <div class="border rounded p-3">

        <div class="row">

            <?php foreach ($daftarFasilitas as $fasilitas): ?>

                <div class="col-md-6 mb-2">

                    <div class="form-check">

                        <input
                            type="checkbox"
                            name="fasilitas[]"
                            value="<?= htmlspecialchars($fasilitas) ?>"
                            class="form-check-input fasilitas-kost"
                            <?= in_array($fasilitas, $fasilitasEdit) ? 'checked' : '' ?>
                        >

                        <label class="form-check-label">
                            <?= htmlspecialchars($fasilitas) ?>
                        </label>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

    <input
        type="hidden"
        name="nilai[<?= $idKriteria ?>]"
        id="nilaiC2"
        value="<?= htmlspecialchars($nilaiSekarang) ?>"
    >

    <div class="mt-2 text-primary fw-semibold" id="hasilC2">
        Nilai konversi: -
    </div>

        <?php elseif ($kode === 'C3'): ?>

            <input
                type="number"
                name="jarak_meter"
                id="jarakMeter"
                class="form-control"
                min="0"
                step="0.01"
                placeholder="Contoh: 200"
                value="<?= htmlspecialchars($editKost['jarak_meter'] ?? '') ?>"
                required
            >

            <input
                type="hidden"
                name="nilai[<?= $idKriteria ?>]"
                id="nilaiC3"
                value="<?= $nilaiSekarang ?>"
            >

            <small class="text-muted">
                Masukkan jarak dalam meter.
            </small>

            <div class="mt-2 text-primary fw-semibold" id="hasilC3">
                Nilai konversi: -
            </div>

       <?php else: ?>

    <select
        name="nilai[<?= $idKriteria ?>]"
        class="form-select select-konversi"
        data-kode="<?= htmlspecialchars($kode) ?>"
        data-output="hasil<?= htmlspecialchars($kode) ?>"
        required
    >

        <option value="">Pilih <?= htmlspecialchars($kode) ?></option>

        <?php foreach ($opsiKonversi[$kode] as $nilai => $label): ?>

            <option
                value="<?= $nilai ?>"
                <?= (string) $nilaiSekarang === (string) $nilai ? 'selected' : '' ?>
            >
                <?= $nilai ?> - <?= htmlspecialchars($label) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <div
        class="mt-2 text-primary fw-semibold hasil-konversi"
        id="hasil<?= htmlspecialchars($kode) ?>"
    >
        Nilai konversi: -
    </div>

<?php endif; ?>
    </div>

<?php endforeach; ?>

                </div>

            </div>
        </div>


        <!-- TOMBOL -->

        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-<?= $editKost ? 'check-circle' : 'save' ?> me-1"></i>

                <?= $editKost ? 'Simpan Perubahan' : 'Simpan Data' ?>

            </button>


            <?php if ($editKost): ?>

                <a
                    href="index.php?page=kost"
                    class="btn btn-light border"
                >

                    <i class="bi bi-x-circle me-1"></i>
                    Batal

                </a>

            <?php else: ?>

                <button
                    type="reset"
                    class="btn btn-light border"
                >

                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Reset

                </button>

            <?php endif; ?>

        </div>

    </form>

</div>
</div>  

<!-- DAFTAR RUMAH KOST -->

<div class="card-dashboard">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>

            <h6 class="fw-bold mb-1">
                Daftar Rumah Kost
            </h6>

            <small class="text-muted">
                Informasi seluruh rumah kost yang terdaftar dalam sistem.
            </small>

        </div>


        <div class="d-flex gap-2 flex-wrap">

            <select id="urutkanKost" class="form-select" style="width:180px;">
                <option value="terbaru">Terbaru</option>
                <option value="nama">Nama A-Z</option>
                <option value="mahal">Biaya Tertinggi</option>
                <option value="murah">Biaya Terendah</option>
            </select>

            <div class="input-group" style="min-width:230px;">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input
                    type="text"
                    id="cariKost"
                    class="form-control"
                    placeholder="Cari nama kost..."
                >
            </div>

        </div>

    </div>


    <!-- KARTU DATA KOST -->

    <div class="row g-4" id="daftarKost">

        <?php if (count($dataKost) > 0): ?>

            <?php foreach ($dataKost as $kost): ?>

                <div
                    class="col-md-6 col-xl-4 item-kost"
                    data-search="<?= htmlspecialchars(strtolower($kost['nama_kost'])) ?>"
                    data-biaya="<?= (float) $kost['biaya_sewa'] ?>"
                    data-id="<?= (int) $kost['id_kost'] ?>"
                >

                <div class="kost-card">

                        <!-- FOTO -->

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

                            <div class="kost-image-placeholder">

                                <i class="bi bi-buildings"></i>

                            </div>

                        <?php endif; ?>


                        <!-- INFORMASI -->

                        <div class="kost-card-body">

                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">

                                <h6 class="fw-bold mb-0">
                                    <?= htmlspecialchars($kost['nama_kost']) ?>
                                </h6>

                                <span class="badge bg-primary-subtle text-primary">
                                    Alternatif
                                </span>

                            </div>


                            <div class="kost-address mb-2">

                                <div class="mb-2">
                                    <i class="bi bi-cash text-primary me-1"></i>
                                    <strong>Biaya Sewa:</strong>
                                    Rp<?= number_format((float) $kost['biaya_sewa'], 0, ',', '.') ?>/bulan
                                </div>

                                <div class="mb-2">
                                    <i class="bi bi-wifi text-primary me-1"></i>
                                    <strong>Fasilitas:</strong>
                                    <?= htmlspecialchars(
                                        implode(', ', json_decode($kost['fasilitas'] ?? '[]', true) ?: [])
                                    ) ?>
                                </div>

                                <div>
                                    <i class="bi bi-geo-alt text-primary me-1"></i>
                                    <strong>Jarak:</strong>
                                    <?= htmlspecialchars((string) ($kost['jarak_meter'] ?? '-')) ?> meter
                                </div>

                            </div>
                            <hr>


                            <!-- AKSI -->

                            <div class="d-flex justify-content-end gap-2">

                                <a
                                    href="index.php?page=kost&edit=<?= (int) $kost['id_kost'] ?>"
                                    class="btn btn-sm btn-warning"
                                >

                                    <i class="bi bi-pencil-square me-1"></i>
                                    Edit

                                </a>


                                <form
                                    method="POST"
                                    action="index.php?page=kost"
                                    onsubmit="return confirm('Yakin ingin menghapus rumah kost ini? Data penilaian terkait juga akan terhapus.')"
                                >

                                    <input
                                        type="hidden"
                                        name="aksi"
                                        value="hapus"
                                    >

                                    <input
                                        type="hidden"
                                        name="id_kost"
                                        value="<?= (int) $kost['id_kost'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger"
                                    >

                                        <i class="bi bi-trash me-1"></i>
                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>


        <?php else: ?>

            <div class="col-12 text-center py-5">

                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>

                <h6 class="fw-semibold">
                    Belum Ada Data Rumah Kost
                </h6>

                <p class="text-muted small">
                    Silakan tambahkan data rumah kost melalui formulir di atas.
                </p>

            </div>

        <?php endif; ?>

    </div>


    <!-- PESAN PENCARIAN -->

    <div
        id="pesanKosong"
        class="text-center py-4 text-muted"
        style="display:none;"
    >

        <i class="bi bi-search fs-3 d-block mb-2"></i>

        Data rumah kost tidak ditemukan.

    </div>


    <div class="mt-4">

        <small class="text-muted" id="jumlahData">

            Menampilkan <?= count($dataKost) ?> data rumah kost.

        </small>

    </div>

</div>


<!-- JAVASCRIPT -->

<script>

// PREVIEW FOTO

document.getElementById('fotoKost').addEventListener('change', function () {

    const file = this.files[0];

    const previewContainer = document.getElementById('previewContainer');
    const previewFoto = document.getElementById('previewFoto');

    if (file) {

        const formatDiizinkan = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!formatDiizinkan.includes(file.type)) {

            alert('Format foto harus JPG, PNG, atau WEBP.');

            this.value = '';
            previewContainer.style.display = 'none';

            return;
        }

        if (file.size > 5 * 1024 * 1024) {

            alert('Ukuran foto maksimal 5 MB.');

            this.value = '';
            previewContainer.style.display = 'none';

            return;
        }

        previewFoto.src = URL.createObjectURL(file);

        previewContainer.style.display = 'block';

    } else {

        previewContainer.style.display = 'none';

    }

});


// PENCARIAN DATA KOST

document.addEventListener('DOMContentLoaded', function () {

    const inputCari = document.getElementById('cariKost');

    const kartuKost = document.querySelectorAll('.item-kost');

    const jumlahData = document.getElementById('jumlahData');

    const pesanKosong = document.getElementById('pesanKosong');

    inputCari.addEventListener('input', function () {

        const kataKunci = this.value.toLowerCase();

        let jumlahTampil = 0;

        kartuKost.forEach(function (kartu) {

            const isiKartu = kartu.dataset.search;

            if (isiKartu.includes(kataKunci)) {

                kartu.style.display = '';

                jumlahTampil++;

            } else {

                kartu.style.display = 'none';

            }

        });

        jumlahData.textContent =
            'Menampilkan ' + jumlahTampil + ' data rumah kost.';

        pesanKosong.style.display =
            jumlahTampil === 0 ? 'block' : 'none';

    });

});


// URUTKAN DATA KOST

const urutkanKost = document.getElementById('urutkanKost');
const daftarKost = document.getElementById('daftarKost');

urutkanKost.addEventListener('change', function () {

    const kartu = Array.from(daftarKost.querySelectorAll('.item-kost'));

    kartu.sort((a, b) => {
        const namaA = a.dataset.search;
        const namaB = b.dataset.search;

        const biayaA = Number(a.dataset.biaya);
        const biayaB = Number(b.dataset.biaya);

        switch (this.value) {
            case 'nama':
                return namaA.localeCompare(namaB);
            case 'mahal':
                return biayaB - biayaA;
            case 'murah':
                return biayaA - biayaB;
            default:
                return Number(b.dataset.id) - Number(a.dataset.id);
        }
    });

    kartu.forEach(kartu => daftarKost.appendChild(kartu));
});

// KONVERSI BIAYA SEWA (C1)

const biayaSewa = document.getElementById('biayaSewa');

if (biayaSewa) {

    biayaSewa.addEventListener('input', function () {

        const angka = Number(this.value);
        let nilai = '';

        if (this.value !== '' && angka > 0) {

            if (angka <= 2000000) nilai = 1;
            else if (angka <= 3000000) nilai = 2;
            else if (angka <= 4000000) nilai = 3;
            else if (angka <= 5000000) nilai = 4;
            else nilai = 5;

        }

        document.getElementById('nilaiC1').value = nilai;

        document.getElementById('hasilC1').textContent =
            nilai ? 'Nilai konversi: ' + nilai : 'Nilai konversi: -';

    });

    biayaSewa.dispatchEvent(new Event('input'));

}


// KONVERSI JARAK (C3)

const jarakMeter = document.getElementById('jarakMeter');

if (jarakMeter) {

    jarakMeter.addEventListener('input', function () {

        const angka = Number(this.value);
        let nilai = '';

        if (this.value !== '' && angka >= 0) {

            if (angka <= 50) nilai = 1;
            else if (angka <= 350) nilai = 2;
            else if (angka <= 700) nilai = 3;
            else if (angka <= 1000) nilai = 4;
            else nilai = 5;

        }

        document.getElementById('nilaiC3').value = nilai;

        document.getElementById('hasilC3').textContent =
            nilai ? 'Nilai konversi: ' + nilai : 'Nilai konversi: -';

    });

    jarakMeter.dispatchEvent(new Event('input'));

}


// KONVERSI FASILITAS KAMAR (C2)

const checkboxFasilitas = document.querySelectorAll('.fasilitas-kost');

function hitungFasilitas() {

    let jumlah = 0;

    checkboxFasilitas.forEach(function (checkbox) {

        if (checkbox.checked) {
            jumlah++;
        }

    });

    let nilai = '';

   nilai = Math.min(jumlah, 5);

    document.getElementById('nilaiC2').value = nilai;

    document.getElementById('hasilC2').textContent =
        nilai
        ? 'Jumlah fasilitas: ' + jumlah + ' | Nilai konversi: ' + nilai
        : 'Nilai konversi: -';

}

checkboxFasilitas.forEach(function (checkbox) {

    checkbox.addEventListener('change', hitungFasilitas);

});

hitungFasilitas();

// KONVERSI OTOMATIS C4-C7

document.querySelectorAll('.select-konversi').forEach(function(select) {

    function tampilkanKonversi() {

        const nilai = select.value;

        const output = document.getElementById(
            select.dataset.output
        );

        output.textContent = nilai
            ? 'Nilai konversi: ' + nilai
            : 'Nilai konversi: -';

    }

    select.addEventListener('change', tampilkanKonversi);

    tampilkanKonversi();

});
</script>