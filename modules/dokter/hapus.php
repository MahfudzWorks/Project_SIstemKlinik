<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$idDokter = (int) ($_GET['id'] ?? 0);

if ($idDokter <= 0) {
  header('Location: index.php?error=' . urlencode('ID dokter tidak valid.'));
  exit;
}


/*
|--------------------------------------------------------------------------
| Cek Dokter
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        id_dokter,
        nama_dokter
    FROM dokter
    WHERE id_dokter = ?
    LIMIT 1
");

$stmt->bind_param('i', $idDokter);
$stmt->execute();

$result = $stmt->get_result();
$dokter = $result->fetch_assoc();

if (!$dokter) {

  header(
    'Location: index.php?error=' .
      urlencode('Data dokter tidak ditemukan.')
  );

  exit;
}


/*
|--------------------------------------------------------------------------
| Cek Riwayat Kunjungan
|--------------------------------------------------------------------------
*/

$stmtKunjungan = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE id_dokter = ?
");

$stmtKunjungan->bind_param('i', $idDokter);
$stmtKunjungan->execute();

$resultKunjungan = $stmtKunjungan->get_result();
$dataKunjungan = $resultKunjungan->fetch_assoc();

$totalKunjungan = (int) $dataKunjungan['total'];


/*
|--------------------------------------------------------------------------
| Jika Sudah Memiliki Riwayat
|--------------------------------------------------------------------------
*/

if ($totalKunjungan > 0) {

  header(
    'Location: index.php?error=' .
      urlencode(
        'Dokter ' .
          $dokter['nama_dokter'] .
          ' tidak dapat dihapus karena sudah memiliki riwayat kunjungan. Ubah status menjadi Tidak Aktif.'
      )
  );

  exit;
}


/*
|--------------------------------------------------------------------------
| Hapus Dokter
|--------------------------------------------------------------------------
*/

$stmtDelete = $conn->prepare("
    DELETE FROM dokter
    WHERE id_dokter = ?
");

$stmtDelete->bind_param('i', $idDokter);

if ($stmtDelete->execute()) {

  header(
    'Location: index.php?success=' .
      urlencode('Dokter berhasil dihapus.')
  );

  exit;
}


header(
  'Location: index.php?error=' .
    urlencode('Dokter gagal dihapus: ' . $stmtDelete->error)
);

exit;
