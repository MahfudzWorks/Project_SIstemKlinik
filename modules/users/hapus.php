<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$id = (int) ($_GET['id'] ?? 0);


// ID tidak valid
if ($id <= 0) {
  header('Location: index.php');
  exit;
}


// Tidak boleh menghapus akun sendiri
if ($id == $_SESSION['id_user']) {
  header('Location: index.php');
  exit;
}


// Cek apakah user ada
$stmt = $conn->prepare(
  "SELECT id_user
     FROM users
     WHERE id_user = ?
     LIMIT 1"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
  header('Location: index.php');
  exit;
}


// Hapus user
$stmt = $conn->prepare(
  "DELETE FROM users
     WHERE id_user = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();


// Kembali ke halaman users
header('Location: index.php');
exit;
