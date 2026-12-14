<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('pendaftaran');

$pageTitle = 'Pendaftaran';


// ======================================================
// STATISTIK PENDAFTARAN HARI INI
// ======================================================

// Total kunjungan hari ini
$queryTotal = $conn->query("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE tanggal_kunjungan = CURDATE()
");

$totalKunjungan = $queryTotal->fetch_assoc()['total'];


// Pasien menunggu
$queryMenunggu = $conn->query("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE tanggal_kunjungan = CURDATE()
    AND status = 'Menunggu'
");

$totalMenunggu = $queryMenunggu->fetch_assoc()['total'];


// Pasien sedang diperiksa
$queryDiperiksa = $conn->query("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE tanggal_kunjungan = CURDATE()
    AND status = 'Diperiksa'
");

$totalDiperiksa = $queryDiperiksa->fetch_assoc()['total'];


// Pasien selesai
$querySelesai = $conn->query("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE tanggal_kunjungan = CURDATE()
    AND status = 'Selesai'
");

$totalSelesai = $querySelesai->fetch_assoc()['total'];


// ======================================================
// DATA PENDAFTARAN TERBARU
// ======================================================

$queryPendaftaran = $conn->query("
    SELECT
        k.id_kunjungan,
        k.no_antrian,
        k.tanggal_kunjungan,
        k.jenis_kunjungan,
        k.keluhan_awal,
        k.status,

        p.no_rm,
        p.nama_pasien,

        po.nama_poli

    FROM kunjungan k

    INNER JOIN pasien p
        ON k.id_pasien = p.id_pasien

    INNER JOIN poli po
        ON k.id_poli = po.id_poli

    WHERE k.tanggal_kunjungan = CURDATE()

    ORDER BY k.no_antrian ASC, k.id_kunjungan ASC
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

  <meta charset="UTF-8">

  <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

  <title>
    <?= htmlspecialchars($pageTitle) ?> - Sistem Informasi Klinik
  </title>

  <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-white text-black">

  <div class="min-h-screen flex">


    <!-- ==================================================
         SIDEBAR
    =================================================== -->

    <aside class="w-64
                  border-r border-gray-200
                  min-h-screen
                  hidden md:flex
                  flex-col">


      <!-- Logo -->
      <div class="p-6 border-b border-gray-200">

        <div class="flex items-center gap-3">

          <div class="w-10 h-10
                            bg-black
                            text-white
                            rounded-lg
                            flex items-center justify-center
                            font-bold">

            SK

          </div>

          <div>

            <h1 class="font-bold">
              Sistem Klinik
            </h1>

            <p class="text-xs text-gray-500">
              Pendaftaran
            </p>

          </div>

        </div>

      </div>


      <!-- Menu -->
      <nav class="p-4 space-y-1 flex-1">

        <!-- Dashboard Pendaftaran -->
        <a
          href="index.php"
          class="flex items-center gap-3
                       px-4 py-3
                       rounded-lg
                       bg-black text-white">

          <span>▣</span>

          <span class="text-sm font-medium">
            Dashboard
          </span>

        </a>


        <!-- Data Pasien -->
        <a
          href="../pasien/index.php"
          class="flex items-center gap-3
                       px-4 py-3
                       rounded-lg
                       hover:bg-gray-100">

          <span>●</span>

          <span class="text-sm">
            Data Pasien
          </span>

        </a>


        <!-- Pendaftaran -->
        <a
          href="tambah.php"
          class="flex items-center gap-3
                       px-4 py-3
                       rounded-lg
                       hover:bg-gray-100">

          <span>＋</span>

          <span class="text-sm">
            Pendaftaran Baru
          </span>

        </a>


        <!-- Riwayat -->
        <a
          href="index.php"
          class="flex items-center gap-3
                       px-4 py-3
                       rounded-lg
                       hover:bg-gray-100">

          <span>▤</span>

          <span class="text-sm">
            Pendaftaran Hari Ini
          </span>

        </a>

      </nav>


      <!-- Logout -->
      <div class="p-4 border-t border-gray-200">

        <a
          href="../../logout.php"
          class="flex items-center gap-3
                       px-4 py-3
                       rounded-lg
                       text-sm
                       text-gray-700
                       hover:bg-gray-100">

          <span>←</span>

          <span>
            Keluar
          </span>

        </a>

      </div>

    </aside>


    <!-- ==================================================
         MAIN CONTENT
    =================================================== -->

    <main class="flex-1 min-w-0">


      <!-- Header -->
      <header class="border-b border-gray-200">

        <div class="px-6 py-5
                        flex items-center
                        justify-between">

          <div>

            <p class="text-sm text-gray-500">
              Pendaftaran
            </p>

            <h2 class="text-2xl font-bold mt-1">
              Selamat datang,
              <?= htmlspecialchars($_SESSION['nama']) ?>
            </h2>

          </div>


          <!-- User -->
          <div class="text-right">

            <p class="text-sm font-medium">
              <?= htmlspecialchars($_SESSION['username']) ?>
            </p>

            <p class="text-xs text-gray-500">
              Petugas Pendaftaran
            </p>

          </div>

        </div>

      </header>


      <!-- Content -->
      <div class="p-6">


        <!-- ==================================================
                 JUDUL + BUTTON
            =================================================== -->

        <div class="flex flex-col
                        sm:flex-row
                        sm:items-center
                        sm:justify-between
                        gap-4
                        mb-6">

          <div>

            <h3 class="text-xl font-bold">
              Pendaftaran Pasien
            </h3>

            <p class="text-sm text-gray-500 mt-1">
              Kelola pendaftaran dan kunjungan pasien hari ini.
            </p>

          </div>


          <a
            href="tambah.php"
            class="inline-flex
                           items-center
                           justify-center
                           bg-black
                           text-white
                           px-5 py-3
                           rounded-lg
                           text-sm
                           font-medium
                           hover:bg-gray-800
                           transition">

            + Pendaftaran Baru

          </a>

        </div>


        <!-- ==================================================
                 STATISTIK
            =================================================== -->

        <div class="grid grid-cols-1
                        sm:grid-cols-2
                        lg:grid-cols-4
                        gap-4
                        mb-6">


          <!-- Total -->
          <div class="border border-gray-200
                            rounded-xl
                            p-5">

            <p class="text-sm text-gray-500">
              Kunjungan Hari Ini
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= $totalKunjungan ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Total pendaftaran
            </p>

          </div>


          <!-- Menunggu -->
          <div class="border border-gray-200
                            rounded-xl
                            p-5">

            <p class="text-sm text-gray-500">
              Menunggu
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= $totalMenunggu ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Menunggu pelayanan
            </p>

          </div>


          <!-- Diperiksa -->
          <div class="border border-gray-200
                            rounded-xl
                            p-5">

            <p class="text-sm text-gray-500">
              Sedang Diperiksa
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= $totalDiperiksa ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Sedang mendapatkan pelayanan
            </p>

          </div>


          <!-- Selesai -->
          <div class="border border-gray-200
                            rounded-xl
                            p-5">

            <p class="text-sm text-gray-500">
              Selesai
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= $totalSelesai ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Pelayanan selesai
            </p>

          </div>

        </div>


        <!-- ==================================================
                 TABEL PENDAFTARAN
            =================================================== -->

        <div class="border border-gray-200
                        rounded-xl
                        overflow-hidden">


          <!-- Table Header -->
          <div class="p-5
                            border-b border-gray-200
                            flex flex-col
                            sm:flex-row
                            sm:items-center
                            sm:justify-between
                            gap-2">

            <div>

              <h3 class="font-semibold">
                Pendaftaran Hari Ini
              </h3>

              <p class="text-sm text-gray-500 mt-1">

                <?= date('d/m/Y') ?>

              </p>

            </div>

          </div>


          <!-- Table -->
          <div class="overflow-x-auto">

            <table class="w-full text-sm">

              <thead class="bg-gray-50">

                <tr class="border-b border-gray-200">

                  <th class="text-left
                                           px-5 py-3
                                           font-medium">

                    Antrian

                  </th>

                  <th class="text-left
                                           px-5 py-3
                                           font-medium">

                    No. RM

                  </th>

                  <th class="text-left
                                           px-5 py-3
                                           font-medium">

                    Nama Pasien

                  </th>

                  <th class="text-left
                                           px-5 py-3
                                           font-medium">

                    Poli

                  </th>

                  <th class="text-left
                                           px-5 py-3
                                           font-medium">

                    Jenis Kunjungan

                  </th>

                  <th class="text-left
                                           px-5 py-3
                                           font-medium">

                    Status

                  </th>

                </tr>

              </thead>


              <tbody>

                <?php if ($queryPendaftaran->num_rows > 0): ?>

                  <?php while ($row = $queryPendaftaran->fetch_assoc()): ?>

                    <tr class="border-b
                                           border-gray-100
                                           hover:bg-gray-50">


                      <!-- Antrian -->
                      <td class="px-5 py-4">

                        <span class="font-bold">

                          <?= htmlspecialchars(
                            $row['no_antrian'] ?? '-'
                          ) ?>

                        </span>

                      </td>


                      <!-- No RM -->
                      <td class="px-5 py-4">

                        <?= htmlspecialchars(
                          $row['no_rm']
                        ) ?>

                      </td>


                      <!-- Nama -->
                      <td class="px-5 py-4">

                        <div class="font-medium">

                          <?= htmlspecialchars(
                            $row['nama_pasien']
                          ) ?>

                        </div>

                        <?php if (!empty($row['keluhan_awal'])): ?>

                          <div class="text-xs
                                                        text-gray-500
                                                        mt-1
                                                        max-w-xs">

                            <?= htmlspecialchars(
                              $row['keluhan_awal']
                            ) ?>

                          </div>

                        <?php endif; ?>

                      </td>


                      <!-- Poli -->
                      <td class="px-5 py-4">

                        <?= htmlspecialchars(
                          $row['nama_poli']
                        ) ?>

                      </td>


                      <!-- Jenis -->
                      <td class="px-5 py-4">

                        <?= htmlspecialchars(
                          $row['jenis_kunjungan']
                        ) ?>

                      </td>


                      <!-- Status -->
                      <td class="px-5 py-4">

                        <?php

                        $status = $row['status'];

                        ?>

                        <span
                          class="inline-flex
                                                   px-3 py-1
                                                   rounded-full
                                                   text-xs
                                                   border
                                                   border-gray-300">

                          <?= htmlspecialchars($status) ?>

                        </span>

                      </td>

                    </tr>

                  <?php endwhile; ?>

                <?php else: ?>

                  <tr>

                    <td
                      colspan="6"
                      class="px-5 py-10
                                           text-center
                                           text-gray-500">

                      Belum ada pendaftaran
                      untuk hari ini.

                    </td>

                  </tr>

                <?php endif; ?>

              </tbody>

            </table>

          </div>

        </div>


      </div>

    </main>

  </div>

</body>

</html>