<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('pendaftaran');

$pageTitle = 'Pendaftaran Pasien';

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

/*
|--------------------------------------------------------------------------
| Statistik Pendaftaran Hari Ini
|--------------------------------------------------------------------------
*/

// Total kunjungan hari ini
$queryTotal = $conn->query("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE DATE(tanggal_kunjungan) = CURDATE()
");

$totalHariIni = $queryTotal->fetch_assoc()['total'] ?? 0;


// Menunggu
$queryMenunggu = $conn->query("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE DATE(tanggal_kunjungan) = CURDATE()
    AND status = 'Menunggu'
");

$totalMenunggu = $queryMenunggu->fetch_assoc()['total'] ?? 0;


// Sedang diperiksa
$queryDiperiksa = $conn->query("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE DATE(tanggal_kunjungan) = CURDATE()
    AND status = 'Diperiksa'
");

$totalDiperiksa = $queryDiperiksa->fetch_assoc()['total'] ?? 0;


// Selesai
$querySelesai = $conn->query("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE DATE(tanggal_kunjungan) = CURDATE()
    AND status = 'Selesai'
");

$totalSelesai = $querySelesai->fetch_assoc()['total'] ?? 0;


/*
|--------------------------------------------------------------------------
| Data Kunjungan Hari Ini
|--------------------------------------------------------------------------
*/

$queryKunjungan = $conn->query("
    SELECT
        k.id_kunjungan,
        k.no_antrian,
        k.tanggal_kunjungan,
        k.jenis_kunjungan,
        k.keluhan_awal,
        k.status,
        p.no_rm,
        p.nama_pasien,
        po.nama_poli,
        d.nama_dokter
    FROM kunjungan k

    INNER JOIN pasien p
        ON k.id_pasien = p.id_pasien

    INNER JOIN poli po
        ON k.id_poli = po.id_poli

    LEFT JOIN dokter d
        ON k.id_dokter = d.id_dokter

    WHERE DATE(k.tanggal_kunjungan) = CURDATE()

    ORDER BY
        k.status = 'Menunggu' DESC,
        k.no_antrian ASC
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

  <?php require_once '../../includes/header.php'; ?>

</head>

<body class="bg-white text-black">

  <div class="min-h-screen flex">

    <!-- Sidebar -->
    <?php require_once '../../includes/sidebar.php'; ?>


    <!-- Main Content -->
    <main class="flex-1 min-w-0">

      <!-- Navbar -->
      <?php require_once '../../includes/navbar.php'; ?>


      <div class="p-6">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

          <div>

            <h1 class="text-2xl font-bold">
              Pendaftaran Pasien
            </h1>

            <p class="text-sm text-gray-500 mt-1">
              Kelola pendaftaran dan kunjungan pasien hari ini.
            </p>

          </div>


          <a
            href="tambah.php"
            class="inline-flex items-center justify-center px-4 py-2.5 bg-black text-white rounded-lg text-sm font-medium hover:bg-gray-800 transition">
            + Pendaftaran Baru
          </a>

        </div>


        <!-- Notifikasi -->
        <?php if ($success === 'tambah'): ?>

          <div class="mb-6 border border-gray-300 bg-gray-50 rounded-xl px-4 py-3 text-sm">
            Pendaftaran pasien berhasil ditambahkan.
          </div>

        <?php elseif ($success === 'batal'): ?>

          <div class="mb-6 border border-gray-300 bg-gray-50 rounded-xl px-4 py-3 text-sm">
            Pendaftaran berhasil dibatalkan.
          </div>

        <?php elseif ($error === 'batal'): ?>

          <div class="mb-6 border border-gray-300 bg-gray-50 rounded-xl px-4 py-3 text-sm">
            Pendaftaran gagal dibatalkan.
          </div>

        <?php endif; ?>


        <!-- Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

          <!-- Total -->
          <div class="border border-gray-200 rounded-2xl p-5">

            <p class="text-sm text-gray-500">
              Total Hari Ini
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= number_format($totalHariIni) ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Semua kunjungan
            </p>

          </div>


          <!-- Menunggu -->
          <div class="border border-gray-200 rounded-2xl p-5">

            <p class="text-sm text-gray-500">
              Menunggu
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= number_format($totalMenunggu) ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Belum diperiksa
            </p>

          </div>


          <!-- Diperiksa -->
          <div class="border border-gray-200 rounded-2xl p-5">

            <p class="text-sm text-gray-500">
              Diperiksa
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= number_format($totalDiperiksa) ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Sedang dalam pelayanan
            </p>

          </div>


          <!-- Selesai -->
          <div class="border border-gray-200 rounded-2xl p-5">

            <p class="text-sm text-gray-500">
              Selesai
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= number_format($totalSelesai) ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Pelayanan selesai
            </p>

          </div>

        </div>


        <!-- Tabel Kunjungan -->
        <div class="border border-gray-200 rounded-2xl overflow-hidden">

          <div class="px-6 py-5 border-b border-gray-200">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

              <div>

                <h2 class="font-semibold text-lg">
                  Pendaftaran Hari Ini
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                  Daftar pasien yang melakukan kunjungan hari ini.
                </p>

              </div>

              <div class="text-sm text-gray-500">

                <?= date('d-m-Y') ?>

              </div>

            </div>

          </div>


          <div class="overflow-x-auto">

            <table class="w-full text-sm">

              <thead class="bg-gray-50 border-b border-gray-200">

                <tr>

                  <th class="px-6 py-4 text-left font-semibold">
                    Antrian
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    No. RM
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    Pasien
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    Poli
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    Dokter
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    Jenis
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    Status
                  </th>

                  <th class="px-6 py-4 text-center font-semibold">
                    Aksi
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-100">

                <?php if ($queryKunjungan && $queryKunjungan->num_rows > 0): ?>

                  <?php while ($row = $queryKunjungan->fetch_assoc()): ?>

                    <tr class="hover:bg-gray-50 transition">

                      <!-- Antrian -->
                      <td class="px-6 py-4">

                        <span class="font-bold">
                          <?= htmlspecialchars($row['no_antrian']) ?>
                        </span>

                      </td>


                      <!-- No RM -->
                      <td class="px-6 py-4 font-medium">
                        <?= htmlspecialchars($row['no_rm']) ?>
                      </td>


                      <!-- Pasien -->
                      <td class="px-6 py-4">

                        <p class="font-medium">
                          <?= htmlspecialchars($row['nama_pasien']) ?>
                        </p>

                        <?php if (!empty($row['keluhan_awal'])): ?>

                          <p class="text-xs text-gray-400 mt-1 max-w-xs truncate">
                            <?= htmlspecialchars($row['keluhan_awal']) ?>
                          </p>

                        <?php endif; ?>

                      </td>


                      <!-- Poli -->
                      <td class="px-6 py-4">
                        <?= htmlspecialchars($row['nama_poli']) ?>
                      </td>


                      <!-- Dokter -->
                      <td class="px-6 py-4 text-gray-600">

                        <?= !empty($row['nama_dokter'])
                          ? htmlspecialchars($row['nama_dokter'])
                          : '-'
                        ?>

                      </td>


                      <!-- Jenis -->
                      <td class="px-6 py-4">

                        <?= htmlspecialchars(
                          $row['jenis_kunjungan']
                        ) ?>

                      </td>


                      <!-- Status -->
                      <td class="px-6 py-4">

                        <?php

                        $status = $row['status'];

                        $statusClass = 'bg-gray-100 text-gray-700';

                        if ($status === 'Menunggu') {

                          $statusClass =
                            'bg-gray-100 text-gray-800';
                        } elseif ($status === 'Dipanggil') {

                          $statusClass =
                            'bg-black text-white';
                        } elseif ($status === 'Diperiksa') {

                          $statusClass =
                            'bg-gray-800 text-white';
                        } elseif ($status === 'Selesai') {

                          $statusClass =
                            'bg-gray-200 text-gray-800';
                        } elseif ($status === 'Batal') {

                          $statusClass =
                            'bg-gray-100 text-gray-400';
                        }

                        ?>

                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium <?= $statusClass ?>">

                          <?= htmlspecialchars($status) ?>

                        </span>

                      </td>


                      <!-- Aksi -->
                      <td class="px-6 py-4">

                        <div class="flex items-center justify-center gap-2">

                          <a
                            href="detail.php?id=<?= $row['id_kunjungan'] ?>"
                            class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs font-medium hover:bg-gray-100 transition">
                            Detail
                          </a>


                          <?php if (
                            $row['status'] === 'Menunggu'
                          ): ?>

                            <a
                              href="batal.php?id=<?= $row['id_kunjungan'] ?>"
                              onclick="return confirm('Apakah Anda yakin ingin membatalkan pendaftaran ini?')"
                              class="px-3 py-1.5 bg-black text-white rounded-lg text-xs font-medium hover:bg-gray-800 transition">
                              Batal
                            </a>

                          <?php endif; ?>

                        </div>

                      </td>

                    </tr>

                  <?php endwhile; ?>

                <?php else: ?>

                  <tr>

                    <td
                      colspan="8"
                      class="px-6 py-12 text-center text-gray-500">

                      <div>

                        <p class="font-medium">
                          Belum ada pendaftaran hari ini.
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                          Silakan tambahkan pendaftaran baru.
                        </p>

                      </div>

                    </td>

                  </tr>

                <?php endif; ?>

              </tbody>

            </table>

          </div>

        </div>

      </div>


      <!-- Footer -->
      <?php require_once '../../includes/footer.php'; ?>

    </main>

  </div>

</body>

</html>