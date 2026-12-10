<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

session_start();

require_once __DIR__ . '/config/database.php';

$page = $_GET['page'] ?? 'dashboard';


// =====================================
// FUNGSI UPLOAD FOTO KOST
// =====================================

function uploadFotoKost($file)
{
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Gagal mengunggah foto.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('Ukuran foto maksimal 5 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $format = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($format[$mime])) {
        throw new Exception('Format foto harus JPG, PNG, atau WEBP.');
    }

    $folder = __DIR__ . '/assets/images/kost/';

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $namaFile = 'kost_' . bin2hex(random_bytes(8)) . '.' . $format[$mime];

    if (!move_uploaded_file($file['tmp_name'], $folder . $namaFile)) {
        throw new Exception('Foto gagal disimpan.');
    }

    return 'assets/images/kost/' . $namaFile;
}


// =====================================
// FUNGSI HAPUS FOTO KOST
// =====================================

function hapusFotoKost($path)
{
    if (empty($path)) {
        return;
    }

    $folder = 'assets/images/kost/';

    if (strpos($path, $folder) !== 0) {
        return;
    }

    $namaFile = substr($path, strlen($folder));

    if ($namaFile === '' || basename($namaFile) !== $namaFile) {
        return;
    }

    $file = __DIR__ . '/' . $folder . $namaFile;

    if (is_file($file)) {
        unlink($file);
    }
}


// =====================================
// PROSES FORM
// =====================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';

   try {

    // =====================================
    // DATA RUMAH KOST + PENILAIAN
    // =====================================

    if ($page === 'kost') {

        // TAMBAH KOST DAN PENILAIAN
        if ($aksi === 'simpan' || $aksi === 'edit') {

        $idKost = (int) ($_POST['id_kost'] ?? 0);
        $nilai = $_POST['nilai'] ?? [];

        $namaKost = trim($_POST['nama_kost'] ?? '');

            if ($namaKost === '') {
                throw new Exception('Nama kost harus diisi.');
            }

        // DAFTAR FASILITAS
        $daftarFasilitas = [
            'Kipas',
            'Kasur',
            'Lemari',
            'Meja',
            'Kamar mandi dalam',
            'WiFi'
        ];

        // Ambil fasilitas dari form
        $inputFasilitas = $_POST['fasilitas'] ?? [];

        if (!is_array($inputFasilitas)) {
            $inputFasilitas = [];
        }

        $fasilitas = array_values(array_intersect(
            $daftarFasilitas,
            $inputFasilitas
        ));

        // Hitung nilai C2
        $jumlahFasilitas = count($fasilitas);

        $nilaiC2 = min($jumlahFasilitas, 5);

        // Ambil biaya dan jarak
        $biayaSewa = (int) ($_POST['biaya_sewa'] ?? 0);
        $jarakMeter = (float) ($_POST['jarak_meter'] ?? -1);

        if ($biayaSewa <= 0) {
            throw new Exception('Biaya sewa harus diisi.');
        }

        if ($jarakMeter < 0) {
            throw new Exception('Jarak kost harus diisi.');
        }

        if ($jumlahFasilitas === 0) {
            throw new Exception('Pilih minimal satu fasilitas.');
        }

        // KONVERSI C1
        if ($biayaSewa <= 2000000) {
            $nilaiC1 = 1;
        } elseif ($biayaSewa <= 3000000) {
            $nilaiC1 = 2;
        } elseif ($biayaSewa <= 4000000) {
            $nilaiC1 = 3;
        } elseif ($biayaSewa <= 5000000) {
            $nilaiC1 = 4;
        } else {
            $nilaiC1 = 5;
        }

        // KONVERSI C3
        if ($jarakMeter <= 50) {
            $nilaiC3 = 1;
        } elseif ($jarakMeter <= 350) {
            $nilaiC3 = 2;
        } elseif ($jarakMeter <= 700) {
            $nilaiC3 = 3;
        } elseif ($jarakMeter <= 1000) {
            $nilaiC3 = 4;
        } else {
            $nilaiC3 = 5;
        }

        // AMBIL SELURUH KRITERIA
        $stmt = $conn->query("
            SELECT id_kriteria, kode
            FROM kriteria
            ORDER BY kode ASC
        ");

        $daftarKriteria = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($daftarKriteria) !== 7) {
            throw new Exception(
                'Jumlah kriteria harus tepat 7.'
            );
        }

        // MASUKKAN NILAI OTOMATIS C1, C2, C3
        foreach ($daftarKriteria as $kriteria) {

            $idKriteria = $kriteria['id_kriteria'];

            switch ($kriteria['kode']) {

                case 'C1':
                    $nilai[$idKriteria] = $nilaiC1;
                    break;

                case 'C2':
                    $nilai[$idKriteria] = $nilaiC2;
                    break;

                case 'C3':
                    $nilai[$idKriteria] = $nilaiC3;
                    break;
            }
        }

        // BATAS NILAI SETIAP KRITERIA
        $nilaiDiizinkan = [
            'C1' => [1, 2, 3, 4, 5],
            'C2' => [1, 2, 3, 4, 5],
            'C3' => [1, 2, 3, 4, 5],
            'C4' => [1, 2, 3, 4, 5],
            'C5' => [1, 2, 3, 4, 5],
            'C6' => [1, 2, 3],
            'C7' => [1, 2, 3, 4]
        ];

        $kodeDitemukan = [];

        // VALIDASI SELURUH KRITERIA
        foreach ($daftarKriteria as $kriteria) {

            $idKriteria = $kriteria['id_kriteria'];
            $kode = $kriteria['kode'];

            if (!isset($nilaiDiizinkan[$kode])) {
                throw new Exception(
                    'Kode kriteria tidak sesuai: ' . $kode
                );
            }

            $kodeDitemukan[] = $kode;

            if (
                !isset($nilai[$idKriteria]) ||
                !is_numeric($nilai[$idKriteria])
            ) {
                throw new Exception(
                    'Semua kriteria C1 sampai C7 wajib diisi.'
                );
            }

            if (!in_array(
                (int) $nilai[$idKriteria],
                $nilaiDiizinkan[$kode],
                true
            )) {
                throw new Exception(
                    'Nilai ' . $kode . ' tidak sesuai konversi.'
                );
            }
        }

        sort($kodeDitemukan);

        if ($kodeDitemukan !== [
            'C1', 'C2', 'C3', 'C4', 'C5', 'C6', 'C7'
        ]) {
            throw new Exception(
                'Kriteria harus lengkap dari C1 sampai C7.'
            );
        }

        // CEK FOTO LAMA
        $fotoBaru = null;
        $fotoLama = null;

        if ($aksi === 'edit') {

            $stmt = $conn->prepare("
                SELECT foto
                FROM kost
                WHERE id_kost = ?
            ");

            $stmt->execute([$idKost]);

            $kostLama = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$kostLama) {
                throw new Exception('Data kost tidak ditemukan.');
            }

            $fotoLama = $kostLama['foto'];
        }

        // UPLOAD FOTO
        $fotoBaru = uploadFotoKost($_FILES['foto'] ?? null);

        $fotoFinal = $fotoBaru ?? $fotoLama;

        try {

            $conn->beginTransaction();

            // SIMPAN KOST BARU
            if ($aksi === 'simpan') {

                $stmt = $conn->prepare("
                    INSERT INTO kost
                    (
                        nama_kost,
                        foto,
                        biaya_sewa,
                        jarak_meter,
                        fasilitas
                    )
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $namaKost,
                    $fotoFinal,
                    $biayaSewa,
                    $jarakMeter,
                    json_encode($fasilitas)
                ]);

                $idKost = (int) $conn->lastInsertId();

            }

            // EDIT KOST
            else {

                $stmt = $conn->prepare("
                    UPDATE kost SET
                        nama_kost = ?,
                        foto = ?,
                        biaya_sewa = ?,
                        jarak_meter = ?,
                        fasilitas = ?
                    WHERE id_kost = ?
                ");

                $stmt->execute([
                    $namaKost,
                    $fotoFinal,
                    $biayaSewa,
                    $jarakMeter,
                    json_encode($fasilitas),
                    $idKost
                ]);

                // Hapus penilaian lama
                $stmt = $conn->prepare("
                    DELETE FROM penilaian
                    WHERE id_kost = ?
                ");

                $stmt->execute([$idKost]);
            }

            // SIMPAN TUJUH PENILAIAN
            $stmt = $conn->prepare("
                INSERT INTO penilaian
                (id_kost, id_kriteria, nilai)
                VALUES (?, ?, ?)
            ");

            foreach ($daftarKriteria as $kriteria) {

                $idKriteria = $kriteria['id_kriteria'];

                $stmt->execute([
                    $idKost,
                    $idKriteria,
                    (int) $nilai[$idKriteria]
                ]);
            }

            $conn->commit();

            // HAPUS FOTO LAMA JIKA DIGANTI
            if ($fotoBaru !== null && $fotoLama !== null) {
                hapusFotoKost($fotoLama);
            }

            $_SESSION['pesan'] =
                $aksi === 'simpan'
                ? 'Data kost dan penilaian berhasil ditambahkan!'
                : 'Data kost dan penilaian berhasil diperbarui!';

            $_SESSION['jenis'] = 'success';

        } catch (Throwable $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            hapusFotoKost($fotoBaru);

            throw $e;
        }
    }

    // HAPUS KOST
    elseif ($aksi === 'hapus') {

        $idKost = (int) $_POST['id_kost'];

        $stmt = $conn->prepare("
            SELECT foto
            FROM kost
            WHERE id_kost = ?
        ");

        $stmt->execute([$idKost]);

        $kost = $stmt->fetch(PDO::FETCH_ASSOC);

        $conn->beginTransaction();

        $stmt = $conn->prepare("
            DELETE FROM penilaian
            WHERE id_kost = ?
        ");

        $stmt->execute([$idKost]);

        $stmt = $conn->prepare("
            DELETE FROM kost
            WHERE id_kost = ?
        ");

        $stmt->execute([$idKost]);

        $conn->commit();

        if ($kost) {
            hapusFotoKost($kost['foto']);
        }

        $_SESSION['pesan'] =
            'Data kost dan penilaiannya berhasil dihapus!';

        $_SESSION['jenis'] = 'success';
    }

    header('Location: index.php?page=kost');
    exit;
}

        // =====================================
// TAMBAH KRITERIA
// =====================================

elseif ($page === 'kriteria' && $aksi === 'tambah_kriteria') {

    $kode = strtoupper(trim($_POST['kode'] ?? ''));
    $nama = trim($_POST['nama_kriteria'] ?? '');
    $atribut = $_POST['atribut'] ?? '';

        if (!preg_match('/^[A-Z][0-9]+$/', $kode)) {
        throw new Exception('Format kode harus seperti C1, C2, C8.');
    }

    if ($kode === '' || $nama === '' || !in_array($atribut, ['Benefit', 'Cost'])) {
        throw new Exception('Semua data kriteria wajib diisi.');
    }

    $cek = $conn->prepare("SELECT COUNT(*) FROM kriteria WHERE kode = ?");
    $cek->execute([$kode]);

    if ($cek->fetchColumn() > 0) {
        throw new Exception('Kode kriteria sudah digunakan.');
    }

    $stmt = $conn->prepare("
        INSERT INTO kriteria (kode, nama_kriteria, atribut, bobot)
        VALUES (?, ?, ?, 0)
    ");

    $stmt->execute([$kode, $nama, $atribut]);

    $_SESSION['pesan'] = 'Kriteria berhasil ditambahkan.';
    $_SESSION['jenis'] = 'success';

    header('Location: index.php?page=kriteria');
    exit;
}


// =====================================
// EDIT KRITERIA
// =====================================

elseif ($page === 'kriteria' && $aksi === 'edit_kriteria') {

    $id = (int) ($_POST['id_kriteria'] ?? 0);
    $kode = strtoupper(trim($_POST['kode'] ?? ''));
    $nama = trim($_POST['nama_kriteria'] ?? '');
    $atribut = $_POST['atribut'] ?? '';

    if ($id <= 0 || $kode === '' || $nama === '') {
        throw new Exception('Data kriteria belum lengkap.');
    }

    if (!preg_match('/^[A-Z][0-9]+$/', $kode)) {
        throw new Exception('Format kode tidak valid.');
    }

    if (!in_array($atribut, ['Benefit', 'Cost'], true)) {
        throw new Exception('Atribut tidak valid.');
    }
    $stmt = $conn->prepare("
        UPDATE kriteria
        SET kode = ?, nama_kriteria = ?, atribut = ?
        WHERE id_kriteria = ?
    ");

    $stmt->execute([$kode, $nama, $atribut, $id]);

    }


    elseif ($page === 'kriteria' && $aksi === 'hapus_kriteria') {

    $id = (int) ($_POST['id_kriteria'] ?? 0);

    if ($id <= 0) {
        throw new Exception('ID kriteria tidak valid.');
    }

    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("
            DELETE FROM penilaian WHERE id_kriteria = ?
        ");
        $stmt->execute([$id]);

        $stmt = $conn->prepare("
            DELETE FROM ahp_perbandingan
            WHERE id_kriteria_1 = ? OR id_kriteria_2 = ?
        ");
        $stmt->execute([$id, $id]);

        $stmt = $conn->prepare("
            DELETE FROM kriteria WHERE id_kriteria = ?
        ");
        $stmt->execute([$id]);

        $conn->commit();

        $_SESSION['pesan'] = 'Kriteria berhasil dihapus.';
        $_SESSION['jenis'] = 'success';

    } catch (Throwable $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        throw $e;
    }

    header('Location: index.php?page=kriteria');
    exit;
}
        // =====================================
        // DATA PENILAIAN (DIKUNCI)
        // =====================================

        elseif ($page === 'penilaian') {

    $_SESSION['pesan'] = 'Penilaian dikelola otomatis melalui Data Kost.';
    $_SESSION['jenis'] = 'info';

    header('Location: index.php?page=penilaian');
    exit;
}
// =====================================
// PERBANDINGAN AHP
// =====================================

elseif ($page === 'ahp' && $aksi === 'simpan_ahp') {

    // Ambil seluruh kriteria
    $stmt = $conn->query("
        SELECT id_kriteria
        FROM kriteria
        ORDER BY kode ASC
    ");

    $daftarKriteria = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $jumlahKriteria = count($daftarKriteria);

    if ($jumlahKriteria !== 7) {
        throw new Exception(
            'Jumlah kriteria harus tepat 7 sesuai jurnal.'
        );
    }

    // Ambil input perbandingan
    $inputPerbandingan = $_POST['perbandingan'] ?? [];

    if (!is_array($inputPerbandingan)) {
        throw new Exception('Data perbandingan tidak valid.');
    }

    // Nilai skala AHP dan kebalikannya
    $skalaAHP = [
        0.111,
        0.125,
        0.143,
        0.167,
        0.2,
        0.25,
        0.333,
        0.5,
        1,
        2,
        3,
        4,
        5,
        6,
        7,
        8,
        9
    ];

    $totalPasangan = (
        $jumlahKriteria * ($jumlahKriteria - 1)
    ) / 2;

    $conn->beginTransaction();

    $stmt = $conn->prepare("
        INSERT INTO ahp_perbandingan
        (id_kriteria_1, id_kriteria_2, nilai)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE
        nilai = VALUES(nilai)
    ");

    $jumlahTersimpan = 0;

    // Proses setiap pasangan
    for ($i = 0; $i < $jumlahKriteria; $i++) {

        for ($j = $i + 1; $j < $jumlahKriteria; $j++) {

            $id1 = (int) $daftarKriteria[$i];
            $id2 = (int) $daftarKriteria[$j];

            if (
                !isset($inputPerbandingan[$id1]) ||
                !is_array($inputPerbandingan[$id1]) ||
                !isset($inputPerbandingan[$id1][$id2])
            ) {
                throw new Exception(
                    'Masih ada perbandingan yang belum diisi.'
                );
            }

            $nilaiInput = $inputPerbandingan[$id1][$id2];

            if (!is_numeric($nilaiInput)) {
                throw new Exception(
                    'Nilai perbandingan harus berupa angka.'
                );
            }

            $nilai = round((float) $nilaiInput, 3);

            if (!in_array($nilai, $skalaAHP, true)) {
                throw new Exception(
                    'Nilai perbandingan tidak sesuai skala AHP.'
                );
            }

            $stmt->execute([
                $id1,
                $id2,
                $nilai
            ]);

            $jumlahTersimpan++;
        }
    }

    if ($jumlahTersimpan != $totalPasangan) {
        throw new Exception(
            'Jumlah pasangan perbandingan tidak sesuai.'
        );
    }

    $conn->commit();

    $_SESSION['pesan'] =
        'Perbandingan AHP berhasil disimpan!';

    $_SESSION['jenis'] = 'success';

    header('Location: index.php?page=ahp');
    exit;
}

        } catch (Throwable $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $_SESSION['pesan'] = $e->getMessage();
            $_SESSION['jenis'] = 'danger';

            header('Location: index.php?page=' . $page);
            exit;
        } }
        require_once __DIR__ . '/layout.php';
    
