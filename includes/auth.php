<?php

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/**
 * Mengecek apakah user sudah login
 */
function requireLogin()
{
  if (!isset($_SESSION['id_user'])) {
    header('Location: ../../login.php');
    exit;
  }
}

/**
 * Mengecek role user
 */
function requireRole($roles = [])
{
  requireLogin();

  if (!is_array($roles)) {
    $roles = [$roles];
  }

  if (!in_array($_SESSION['role'], $roles)) {
    header('Location: ../../modules/dashboard/index.php');
    exit;
  }
}

/**
 * Mengecek apakah user memiliki salah satu role
 */
function hasRole($roles = [])
{
  if (!isset($_SESSION['role'])) {
    return false;
  }

  if (!is_array($roles)) {
    $roles = [$roles];
  }

  return in_array($_SESSION['role'], $roles);
}

/**
 * Redirect berdasarkan role
 */
function redirectByRole()
{
  if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
  }

  switch ($_SESSION['role']) {

    case 'admin':
      header('Location: modules/dashboard/index.php');
      break;

    case 'pendaftaran':
      header('Location: modules/pendaftaran/index.php');
      break;

    case 'dokter':

      if (isset($_SESSION['id_poli'])) {

        if ($_SESSION['id_poli'] == 2) {
          header('Location: modules/poli_gigi/index.php');
        } else {
          header('Location: modules/poli_umum/index.php');
        }
      } else {
        header('Location: modules/dashboard/index.php');
      }

      break;

    case 'perawat':
      header('Location: modules/dashboard/index.php');
      break;

    case 'laboratorium':
      header('Location: modules/laboratorium/index.php');
      break;

    case 'apoteker':
      header('Location: modules/apotek/index.php');
      break;

    case 'rekam_medis':
      header('Location: modules/rekam_medis/index.php');
      break;

    default:
      header('Location: login.php');
      break;
  }

  exit;
}
