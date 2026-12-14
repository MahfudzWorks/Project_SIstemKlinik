<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$pageTitle = 'Data Poli';


/*
|--------------------------------------------------------------------------
| Ambil Data Poli
|--------------------------------------------------------------------------
*/

$query = "
    SELECT
        p.id_poli,
        p.nama_poli,
        p.keterangan,
        p.status,
        COUNT(DISTINCT d.id_dokter) AS jumlah_dokter
    FROM poli p
    LEFT JOIN dokter d
        ON p.id_poli = d.id_poli
        AND d.status = 'aktif'
    GROUP BY
        p.id_poli,
        p.nama_poli,
        p.keterangan,
        p.status
    ORDER BY p.nama_poli ASC
";

$result = $conn->query($query);

if (!$result) {
  die('Query gagal: ' . $conn->error);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
  <?php require_once '../../includes/header.php'; ?>
</head>

<body class="bg-white text-black">

  <div class="min-h-screen flex">

    <?php require_once '../../includes/sidebar.php'; ?>

    <main class="flex-1 min-w-0">

      <?php require_once '../../includes/navbar.php'; ?>


      <div class="p-6">

        <!-- Header -->

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

          <div>

            <p class="text-sm text-gray-500">
              Manajemen unit pelayanan klinik
            </p>

            <h1 class="text-2xl font-bold mt-1">
              Data Poli
            </h1>

          </div>


          <a
            href="tambah.php"
            class="inline-flex items-center justify-center px-4 py-2.5 bg-black text-white rounded-xl text-sm font-medium hover:bg-gray-800 transition">
            + Tambah Poli
          </a>

        </div>


        <!-- Notifikasi -->

        <?php if (isset($_GET['success'])): ?>

          <div class="mb-6 p-4 rounded-xl border border-gray-200 bg-gray-50">

            <p class="text-sm font-medium">
              <?= htmlspecialchars($_GET['success']) ?>
            </p>

          </div>

        <?php endif; ?>


        <?php if (isset($_GET['error'])): ?>

          <div class="mb-6 p-4 rounded-xl border border-gray-200 bg-gray-50">

            <p class="text-sm font-medium text-red-600">
              <?= htmlspecialchars($_GET['error']) ?>
            </p>

          </div>

        <?php endif; ?>


        <!-- Table -->

        <div class="border border-gray-200 rounded-2xl overflow-hidden bg-white">

          <div class="px-5 py-4 border-b border-gray-200">

            <h2 class="font-semibold">
              Daftar Poli
            </h2>

            <p class="text-xs text-gray-500 mt-1">
              Daftar unit pelayanan yang tersedia di klinik.
            </p>

          </div>


          <div class="overflow-x-auto">

            <table class="w-full text-sm">

              <thead class="bg-gray-50 border-b border-gray-200">

                <tr>

                  <th class="px-5 py-4 text-left font-semibold">
                    No
                  </th>

                  <th class="px-5 py-4 text-left font-semibold">
                    Nama Poli
                  </th>

                  <th class="px-5 py-4 text-left font-semibold">
                    Keterangan
                  </th>

                  <th class="px-5 py-4 text-center font-semibold">
                    Dokter Aktif
                  </th>

                  <th class="px-5 py-4 text-center font-semibold">
                    Status
                  </th>

                  <th class="px-5 py-4 text-center font-semibold">
                    Aksi
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-100">

                <?php if ($result->num_rows > 0): ?>

                  <?php $no = 1; ?>

                  <?php while ($poli = $result->fetch_assoc()): ?>

                    <tr class="hover:bg-gray-50 transition">

                      <td class="px-5 py-4 text-gray-500">
                        <?= $no++ ?>
                      </td>


                      <td class="px-5 py-4">

                        <p class="font-semibold">
                          <?= htmlspecialchars($poli['nama_poli']) ?>
                        </p>

                      </td>


                      <td class="px-5 py-4 text-gray-600">

                        <?= htmlspecialchars(
                          $poli['keterangan'] ?: '-'
                        ) ?>

                      </td>


                      <td class="px-5 py-4 text-center">

                        <span class="font-semibold">
                          <?= (int) $poli['jumlah_dokter'] ?>
                        </span>

                      </td>


                      <td class="px-5 py-4 text-center">

                        <?php if ($poli['status'] === 'aktif'): ?>

                          <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-black text-white">
                            Aktif
                          </span>

                        <?php else: ?>

                          <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                            Tidak Aktif
                          </span>

                        <?php endif; ?>

                      </td>


                      <td class="px-5 py-4">

                        <div class="flex items-center justify-center gap-2">

                          <a
                            href="edit.php?id=<?= $poli['id_poli'] ?>"
                            class="px-3 py-2 rounded-lg border border-gray-200 text-xs font-medium hover:bg-gray-100 transition">
                            Edit
                          </a>


                          <a
                            href="hapus.php?id=<?= $poli['id_poli'] ?>"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus poli ini?')"
                            class="px-3 py-2 rounded-lg bg-black text-white text-xs font-medium hover:bg-gray-800 transition">
                            Hapus
                          </a>

                        </div>

                      </td>

                    </tr>

                  <?php endwhile; ?>

                <?php else: ?>

                  <tr>

                    <td
                      colspan="6"
                      class="px-5 py-12 text-center">

                      <p class="font-semibold">
                        Belum ada data poli
                      </p>

                      <p class="text-sm text-gray-500 mt-1">
                        Silakan tambahkan poli terlebih dahulu.
                      </p>

                    </td>

                  </tr>

                <?php endif; ?>

              </tbody>

            </table>

          </div>

        </div>

      </div>


      <?php require_once '../../includes/footer.php'; ?>

    </main>

  </div>

</body>

</html>