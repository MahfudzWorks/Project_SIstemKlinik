<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('pendaftaran');

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
  header('Location: index.php');
  exit;
}


/*
|--------------------------------------------------------------------------
| Cek Kunjungan
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        id_kunjungan,
        status
    FROM kunjungan
    WHERE id_kunjungan = ?
    LIMIT 1
");

$stmt->bind_param('i', $id);
$stmt->execute();

$result = $stmt->get_result();

$kunjungan = $result->fetch_assoc();


if (!$kunjungan) {

  header('Location: index.php?error=batal');
  exit;
}


/*
|--------------------------------------------------------------------------
| Hanya Status Menunggu yang Bisa Dibatalkan
|--------------------------------------------------------------------------
*/

if ($kunjungan['status'] !== 'Menunggu') {

  header('Location: index.php?error=batal');
  exit;
}


/*
|--------------------------------------------------------------------------
| Update Status
|--------------------------------------------------------------------------
*/

$stmtUpdate = $conn->prepare("
    UPDATE kunjungan
    SET status = 'Batal'
    WHERE id_kunjungan = ?
");

$stmtUpdate->bind_param('i', $id);


if ($stmtUpdate->execute()) {

  header('Location: index.php?success=batal');
  exit;
}


header('Location: index.php?error=batal');
exit;
