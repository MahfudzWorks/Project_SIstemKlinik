<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$idPoli = (int) ($_GET['id'] ?? 0);

if ($idPoli <= 0) {

  header(
    'Location: index.php?error=' .
      urlencode('ID poli tidak valid.')
  );

  exit;
}


/*
|--------------------------------------------------------------------------
| Cek Data Poli
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        id_poli,
        nama_poli
    FROM poli
    WHERE id_poli = ?
    LIMIT 1
");

$stmt->bind_param('i', $idPoli);
$stmt->execute();

$result = $stmt->get_result();
$poli = $result->fetch_assoc();

if (!$poli) {

  header(
    'Location: index.php?error=' .
      urlencode('Data poli tidak ditemukan.')
  );

  exit;
}


/*
|--------------------------------------------------------------------------
| Cek Dokter
|--------------------------------------------------------------------------
*/

$stmtDokter = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM dokter
    WHERE id_poli = ?
");

$stmtDokter->bind_param('i', $idPoli);
$stmtDokter->execute();

$resultDokter = $stmtDokter->get_result();
$dataDokter = $resultDokter->fetch_assoc();

$totalDokter = (int) $dataDokter['total'];


/*
|--------------------------------------------------------------------------
| Cek Kunjungan
|--------------------------------------------------------------------------
*/

$stmtKunjungan = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE id_poli = ?
");

$stmtKunjungan->bind_param('i', $idPoli);
$stmtKunjungan->execute();

$resultKunjungan = $stmtKunjungan->get_result();
$dataKunjungan = $resultKunjungan->fetch_assoc();

$totalKunjungan = (int) $dataKunjungan['total'];


/*
|--------------------------------------------------------------------------
| Tidak Bisa Dihapus Jika Masih Digunakan
|--------------------------------------------------------------------------
*/

if ($totalDokter > 0 || $totalKunjungan > 0) {

  $alasan = [];

  if ($totalDokter > 0) {
    $alasan[] = 'masih memiliki dokter';
  }

  if ($totalKunjungan > 0) {
    $alasan[] = 'sudah memiliki riwayat kunjungan';
  }

  $pesan =
    'Poli ' .
    $poli['nama_poli'] .
    ' tidak dapat dihapus karena ' .
    implode(' dan ', $alasan) .
    '. Ubah status menjadi Tidak Aktif jika sudah tidak digunakan.';


  header(
    'Location: index.php?error=' .
      urlencode($pesan)
  );

  exit;
}


/*
|--------------------------------------------------------------------------
| Hapus Poli
|--------------------------------------------------------------------------
*/

$stmtDelete = $conn->prepare("
    DELETE FROM poli
    WHERE id_poli = ?
");

$stmtDelete->bind_param('i', $idPoli);


if ($stmtDelete->execute()) {

  header(
    'Location: index.php?success=' .
      urlencode('Poli berhasil dihapus.')
  );

  exit;
}


header(
  'Location: index.php?error=' .
    urlencode('Poli gagal dihapus: ' . $stmtDelete->error)
);

exit;
