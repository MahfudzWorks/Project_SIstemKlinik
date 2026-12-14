<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();


// ============================================================
// AMBIL ID PASIEN
// ============================================================

$idPasien = (int) ($_GET['id'] ?? 0);

if ($idPasien <= 0) {

  header(
    'Location: index.php?error=' .
      urlencode('ID pasien tidak valid.')
  );

  exit;
}


// ============================================================
// CEK PASIEN
// ============================================================

$stmt = $conn->prepare("
    SELECT
        id_pasien,
        no_rm,
        nama_pasien
    FROM pasien
    WHERE id_pasien = ?
    LIMIT 1
");

$stmt->bind_param('i', $idPasien);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {

  $stmt->close();

  header(
    'Location: index.php?error=' .
      urlencode('Data pasien tidak ditemukan.')
  );

  exit;
}

$pasien = $result->fetch_assoc();

$stmt->close();


// ============================================================
// CEK RIWAYAT KUNJUNGAN
// ============================================================

$stmtKunjungan = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE id_pasien = ?
");

$stmtKunjungan->bind_param('i', $idPasien);
$stmtKunjungan->execute();

$resultKunjungan = $stmtKunjungan->get_result();
$dataKunjungan = $resultKunjungan->fetch_assoc();

$totalKunjungan = (int) $dataKunjungan['total'];

$stmtKunjungan->close();


// ============================================================
// JIKA SUDAH MEMILIKI KUNJUNGAN
// ============================================================

if ($totalKunjungan > 0) {

  header(
    'Location: index.php?error=' .
      urlencode(
        'Pasien ' .
          $pasien['nama_pasien'] .
          ' tidak dapat dihapus karena sudah memiliki ' .
          $totalKunjungan .
          ' riwayat kunjungan.'
      )
  );

  exit;
}


// ============================================================
// HAPUS PASIEN
// ============================================================

$stmtDelete = $conn->prepare("
    DELETE FROM pasien
    WHERE id_pasien = ?
");

$stmtDelete->bind_param('i', $idPasien);

if ($stmtDelete->execute()) {

  $stmtDelete->close();

  header(
    'Location: index.php?success=' .
      urlencode(
        'Pasien ' .
          $pasien['nama_pasien'] .
          ' berhasil dihapus.'
      )
  );

  exit;
} else {

  $error = $stmtDelete->error;

  $stmtDelete->close();

  header(
    'Location: index.php?error=' .
      urlencode(
        'Pasien gagal dihapus: ' . $error
      )
  );

  exit;
}
