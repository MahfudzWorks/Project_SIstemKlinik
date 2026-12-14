<?php

$namaUser = $_SESSION['nama'] ?? 'User';
$usernameUser = $_SESSION['username'] ?? '';
$roleUser = $_SESSION['role'] ?? '';

$roleLabel = [
  'admin' => 'Administrator',
  'pendaftaran' => 'Petugas Pendaftaran',
  'dokter' => 'Dokter',
  'perawat' => 'Perawat',
  'laboratorium' => 'Laboratorium',
  'apoteker' => 'Apoteker',
  'rekam_medis' => 'Rekam Medis'
];

$roleName = $roleLabel[$roleUser] ?? ucfirst($roleUser);

?>

<header class="border-b border-gray-200 bg-white">

  <div class="px-6 py-4 flex items-center justify-between gap-4">

    <!-- LEFT -->
    <div class="min-w-0">

      <p class="text-xs text-gray-400 uppercase tracking-wider">
        Sistem Informasi Klinik
      </p>

      <h2 class="text-lg md:text-xl font-bold mt-1 truncate">
        <?= htmlspecialchars($pageTitle ?? 'Dashboard') ?>
      </h2>

    </div>


    <!-- RIGHT -->
    <div class="flex items-center gap-4">

      <!-- User Info -->
      <div class="hidden sm:block text-right">

        <p class="text-sm font-semibold">
          <?= htmlspecialchars($namaUser) ?>
        </p>

        <p class="text-xs text-gray-500">
          <?= htmlspecialchars($roleName) ?>
        </p>

      </div>


      <!-- Avatar -->
      <div class="w-10 h-10 rounded-full bg-black text-white flex items-center justify-center font-semibold text-sm">

        <?= strtoupper(substr($namaUser, 0, 1)) ?>

      </div>

    </div>

  </div>

</header>