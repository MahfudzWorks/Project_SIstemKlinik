<?php

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'db_sistem_klinik';

$conn = new mysqli(
  $host,
  $username,
  $password,
  $database
);

/*
 * Cek koneksi database
 */
if ($conn->connect_error) {
  die('Koneksi database gagal: ' . $conn->connect_error);
}

/*
 * Set charset
 */
$conn->set_charset('utf8mb4');
