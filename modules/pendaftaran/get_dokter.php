<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('pendaftaran');

header('Content-Type: application/json');

$idPoli = (int) ($_GET['id_poli'] ?? 0);

if ($idPoli <= 0) {

  echo json_encode([]);

  exit;
}


$stmt = $conn->prepare("
    SELECT
        id_dokter,
        nama_dokter
    FROM dokter
    WHERE id_poli = ?
    AND status = 'aktif'
    ORDER BY nama_dokter ASC
");

$stmt->bind_param('i', $idPoli);

$stmt->execute();

$result = $stmt->get_result();

$dokter = [];

while ($row = $result->fetch_assoc()) {

  $dokter[] = [
    'id_dokter' => (int) $row['id_dokter'],
    'nama_dokter' => $row['nama_dokter']
  ];
}

echo json_encode($dokter);
