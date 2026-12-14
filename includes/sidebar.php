<?php

$roleUser = $_SESSION['role'] ?? '';

?>

<aside class="w-64 bg-white border-r border-gray-200 min-h-screen hidden md:flex flex-col">

  <!-- LOGO -->
  <div class="p-6 border-b border-gray-200">

    <div class="flex items-center gap-3">

      <div class="w-10 h-10 bg-black text-white rounded-xl flex items-center justify-center font-bold">
        SK
      </div>

      <div>

        <h1 class="font-bold text-sm">
          Sistem Klinik
        </h1>

        <p class="text-xs text-gray-500 mt-0.5">
          <?= $roleUser === 'admin' ? 'Admin Panel' : 'Clinic System' ?>
        </p>

      </div>

    </div>

  </div>


  <!-- MENU -->
  <nav class="flex-1 p-4 space-y-1 overflow-y-auto">


    <?php if ($roleUser === 'admin'): ?>

      <!-- DASHBOARD -->
      <a
        href="../dashboard/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ▣
        </span>

        <span class="text-sm">
          Dashboard
        </span>

      </a>


      <!-- PASIEN -->
      <a
        href="../pasien/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ●
        </span>

        <span class="text-sm">
          Data Pasien
        </span>

      </a>


      <!-- PENDAFTARAN -->
      <a
        href="../pendaftaran/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ＋
        </span>

        <span class="text-sm">
          Pendaftaran
        </span>

      </a>


      <!-- DOKTER -->
      <a
        href="../dokter/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          +
        </span>

        <span class="text-sm">
          Dokter
        </span>

      </a>


      <!-- POLI -->
      <a
        href="../poli/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          □
        </span>

        <span class="text-sm">
          Poli
        </span>

      </a>


      <!-- USERS -->
      <a
        href="../users/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ♙
        </span>

        <span class="text-sm">
          Pengguna
        </span>

      </a>


      <!-- LAPORAN -->
      <a
        href="../laporan/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ▤
        </span>

        <span class="text-sm">
          Laporan
        </span>

      </a>


    <?php elseif ($roleUser === 'pendaftaran'): ?>


      <!-- PENDAFTARAN -->
      <a
        href="../pendaftaran/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ▣
        </span>

        <span class="text-sm">
          Dashboard
        </span>

      </a>


      <a
        href="../pasien/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ●
        </span>

        <span class="text-sm">
          Data Pasien
        </span>

      </a>


      <a
        href="../pendaftaran/tambah.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ＋
        </span>

        <span class="text-sm">
          Pendaftaran Baru
        </span>

      </a>


    <?php elseif ($roleUser === 'dokter'): ?>


      <?php
      $idPoli = $_SESSION['id_poli'] ?? null;
      ?>

      <a
        href="<?= $idPoli == 2
                ? '../poli_gigi/index.php'
                : '../poli_umum/index.php'
              ?>"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ▣
        </span>

        <span class="text-sm">
          Dashboard
        </span>

      </a>


      <?php if ($idPoli == 2): ?>

        <a
          href="../poli_gigi/index.php"
          class="flex items-center gap-3 px-4 py-3 rounded-lg
                           hover:bg-gray-100 transition">

          <span class="w-5 text-center">
            +
          </span>

          <span class="text-sm">
            Poli Gigi
          </span>

        </a>

      <?php else: ?>

        <a
          href="../poli_umum/index.php"
          class="flex items-center gap-3 px-4 py-3 rounded-lg
                           hover:bg-gray-100 transition">

          <span class="w-5 text-center">
            +
          </span>

          <span class="text-sm">
            Poli Umum
          </span>

        </a>

      <?php endif; ?>


    <?php elseif ($roleUser === 'laboratorium'): ?>


      <a
        href="../laboratorium/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ▣
        </span>

        <span class="text-sm">
          Dashboard
        </span>

      </a>


      <a
        href="../laboratorium/permintaan.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          +
        </span>

        <span class="text-sm">
          Permintaan Lab
        </span>

      </a>


      <a
        href="../laboratorium/hasil.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ▤
        </span>

        <span class="text-sm">
          Hasil Lab
        </span>

      </a>


    <?php elseif ($roleUser === 'apoteker'): ?>


      <a
        href="../apotek/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ▣
        </span>

        <span class="text-sm">
          Dashboard
        </span>

      </a>


      <a
        href="../apotek/resep.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          +
        </span>

        <span class="text-sm">
          Resep
        </span>

      </a>


      <a
        href="../apotek/obat.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          □
        </span>

        <span class="text-sm">
          Data Obat
        </span>

      </a>


    <?php elseif ($roleUser === 'rekam_medis'): ?>


      <a
        href="../rekam_medis/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ▣
        </span>

        <span class="text-sm">
          Dashboard
        </span>

      </a>


      <a
        href="../rekam_medis/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ▤
        </span>

        <span class="text-sm">
          Rekam Medis
        </span>

      </a>


      <a
        href="../rekam_medis/riwayat.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ◷
        </span>

        <span class="text-sm">
          Riwayat
        </span>

      </a>


    <?php elseif ($roleUser === 'perawat'): ?>


      <a
        href="../dashboard/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          ▣
        </span>

        <span class="text-sm">
          Dashboard
        </span>

      </a>


      <a
        href="../pendaftaran/index.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg
                       hover:bg-gray-100 transition">

        <span class="w-5 text-center">
          +
        </span>

        <span class="text-sm">
          Kunjungan
        </span>

      </a>

    <?php endif; ?>

  </nav>


  <!-- LOGOUT -->
  <div class="p-4 border-t border-gray-200">

    <a
      href="../../logout.php"
      class="flex items-center gap-3 px-4 py-3 rounded-lg
                   text-sm text-gray-700
                   hover:bg-gray-100
                   hover:text-black
                   transition">

      <span class="w-5 text-center">
        ←
      </span>

      <span>
        Keluar
      </span>

    </a>

  </div>

</aside>