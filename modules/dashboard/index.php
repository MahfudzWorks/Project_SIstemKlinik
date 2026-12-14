<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$pageTitle = 'Dashboard';

/*
|--------------------------------------------------------------------------
| Statistik Dashboard
|--------------------------------------------------------------------------
*/

// Total pasien
$queryPasien = $conn->query("
    SELECT COUNT(*) AS total
    FROM pasien
");

$totalPasien = $queryPasien->fetch_assoc()['total'] ?? 0;


// Total dokter aktif
$queryDokter = $conn->query("
    SELECT COUNT(*) AS total
    FROM dokter
    WHERE status = 'aktif'
");

$totalDokter = $queryDokter->fetch_assoc()['total'] ?? 0;


// Total poli aktif
$queryPoli = $conn->query("
    SELECT COUNT(*) AS total
    FROM poli
    WHERE status = 'aktif'
");

$totalPoli = $queryPoli->fetch_assoc()['total'] ?? 0;


// Total pengguna aktif
$queryUser = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
    WHERE status = 'aktif'
");

$totalUser = $queryUser->fetch_assoc()['total'] ?? 0;


// Kunjungan hari ini
$queryKunjunganHariIni = $conn->query("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE DATE(tanggal_kunjungan) = CURDATE()
");

$totalKunjunganHariIni = $queryKunjunganHariIni->fetch_assoc()['total'] ?? 0;


// Kunjungan menunggu
$queryMenunggu = $conn->query("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE DATE(tanggal_kunjungan) = CURDATE()
    AND status = 'Menunggu'
");

$totalMenunggu = $queryMenunggu->fetch_assoc()['total'] ?? 0;


/*
|--------------------------------------------------------------------------
| Kunjungan Terbaru
|--------------------------------------------------------------------------
*/

$queryKunjungan = $conn->query("
    SELECT
        k.id_kunjungan,
        k.no_antrian,
        k.tanggal_kunjungan,
        k.jenis_kunjungan,
        k.status,
        p.no_rm,
        p.nama_pasien,
        po.nama_poli
    FROM kunjungan k
    INNER JOIN pasien p
        ON k.id_pasien = p.id_pasien
    INNER JOIN poli po
        ON k.id_poli = po.id_poli
    ORDER BY k.id_kunjungan DESC
    LIMIT 10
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

        <!-- Welcome -->
        <div class="mb-8">

          <h1 class="text-2xl font-bold">
            Selamat Datang 👋
          </h1>

          <p class="text-sm text-gray-500 mt-1">
            Berikut ringkasan aktivitas Sistem Informasi Klinik hari ini.
          </p>

        </div>


        <!-- Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">

          <!-- Pasien -->
          <div class="border border-gray-200 rounded-2xl p-5 bg-white">

            <p class="text-sm text-gray-500">
              Total Pasien
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= number_format($totalPasien) ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Data pasien
            </p>

          </div>


          <!-- Dokter -->
          <div class="border border-gray-200 rounded-2xl p-5 bg-white">

            <p class="text-sm text-gray-500">
              Dokter Aktif
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= number_format($totalDokter) ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Dokter terdaftar
            </p>

          </div>


          <!-- Poli -->
          <div class="border border-gray-200 rounded-2xl p-5 bg-white">

            <p class="text-sm text-gray-500">
              Poli Aktif
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= number_format($totalPoli) ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Poli tersedia
            </p>

          </div>


          <!-- User -->
          <div class="border border-gray-200 rounded-2xl p-5 bg-white">

            <p class="text-sm text-gray-500">
              Pengguna Aktif
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= number_format($totalUser) ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Akun sistem
            </p>

          </div>


          <!-- Kunjungan -->
          <div class="border border-gray-200 rounded-2xl p-5 bg-white">

            <p class="text-sm text-gray-500">
              Kunjungan Hari Ini
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= number_format($totalKunjunganHariIni) ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Semua kunjungan
            </p>

          </div>


          <!-- Menunggu -->
          <div class="border border-gray-200 rounded-2xl p-5 bg-white">

            <p class="text-sm text-gray-500">
              Menunggu
            </p>

            <p class="text-3xl font-bold mt-2">
              <?= number_format($totalMenunggu) ?>
            </p>

            <p class="text-xs text-gray-400 mt-2">
              Kunjungan hari ini
            </p>

          </div>

        </div>


        <!-- Kunjungan Terbaru -->
        <div class="border border-gray-200 rounded-2xl overflow-hidden">

          <div class="px-6 py-5 border-b border-gray-200">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

              <div>

                <h2 class="font-bold text-lg">
                  Kunjungan Terbaru
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                  Daftar kunjungan pasien terbaru.
                </p>

              </div>

              <a
                href="../pendaftaran/index.php"
                class="inline-flex items-center justify-center px-4 py-2 bg-black text-white rounded-lg text-sm font-medium hover:bg-gray-800 transition">
                Lihat Semua
              </a>

            </div>

          </div>


          <!-- Table -->
          <div class="overflow-x-auto">

            <table class="w-full text-sm">

              <thead class="bg-gray-50 border-b border-gray-200">

                <tr>

                  <th class="px-6 py-4 text-left font-semibold">
                    No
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
                    Tanggal
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    Status
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-100">

                <?php if ($queryKunjungan && $queryKunjungan->num_rows > 0): ?>

                  <?php $no = 1; ?>

                  <?php while ($row = $queryKunjungan->fetch_assoc()): ?>

                    <tr class="hover:bg-gray-50 transition">

                      <td class="px-6 py-4 text-gray-500">
                        <?= $no++ ?>
                      </td>

                      <td class="px-6 py-4 font-medium">
                        <?= htmlspecialchars($row['no_rm']) ?>
                      </td>

                      <td class="px-6 py-4">

                        <p class="font-medium">
                          <?= htmlspecialchars($row['nama_pasien']) ?>
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                          Antrian:
                          <?= htmlspecialchars($row['no_antrian']) ?>
                        </p>

                      </td>

                      <td class="px-6 py-4">
                        <?= htmlspecialchars($row['nama_poli']) ?>
                      </td>

                      <td class="px-6 py-4">

                        <?= date(
                          'd-m-Y',
                          strtotime($row['tanggal_kunjungan'])
                        ) ?>

                      </td>

                      <td class="px-6 py-4">

                        <?php

                        $status = $row['status'];

                        $statusClass = 'bg-gray-100 text-gray-700';

                        if ($status === 'Menunggu') {
                          $statusClass = 'bg-gray-100 text-gray-800';
                        } elseif ($status === 'Dipanggil') {
                          $statusClass = 'bg-black text-white';
                        } elseif ($status === 'Diperiksa') {
                          $statusClass = 'bg-gray-800 text-white';
                        } elseif ($status === 'Selesai') {
                          $statusClass = 'bg-gray-200 text-gray-800';
                        } elseif ($status === 'Batal') {
                          $statusClass = 'bg-gray-100 text-gray-400 line-through';
                        }

                        ?>

                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium <?= $statusClass ?>">
                          <?= htmlspecialchars($status) ?>
                        </span>

                      </td>

                    </tr>

                  <?php endwhile; ?>

                <?php else: ?>

                  <tr>

                    <td
                      colspan="6"
                      class="px-6 py-12 text-center text-gray-500">

                      Belum ada data kunjungan.

                    </td>

                  </tr>

                <?php endif; ?>

              </tbody>

            </table>

          </div>

        </div>


        <!-- Footer -->
        <?php require_once '../../includes/footer.php'; ?>

      </div>

    </main>

  </div>

</body>

</html>