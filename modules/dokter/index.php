<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$pageTitle = 'Data Dokter';

$query = "
    SELECT
        d.id_dokter,
        d.nama_dokter,
        d.no_sip,
        d.jenis_kelamin,
        d.no_hp,
        d.status,
        p.nama_poli
    FROM dokter d
    LEFT JOIN poli p ON d.id_poli = p.id_poli
    ORDER BY d.nama_dokter ASC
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
              Manajemen data tenaga medis
            </p>

            <h1 class="text-2xl font-bold mt-1">
              Data Dokter
            </h1>
          </div>

          <a
            href="tambah.php"
            class="inline-flex items-center justify-center px-4 py-2.5 bg-black text-white rounded-xl text-sm font-medium hover:bg-gray-800 transition">
            + Tambah Dokter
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
              Daftar Dokter
            </h2>

            <p class="text-xs text-gray-500 mt-1">
              Data dokter yang terdaftar pada sistem klinik.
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
                    Dokter
                  </th>

                  <th class="px-5 py-4 text-left font-semibold">
                    No. SIP
                  </th>

                  <th class="px-5 py-4 text-left font-semibold">
                    Poli
                  </th>

                  <th class="px-5 py-4 text-left font-semibold">
                    Jenis Kelamin
                  </th>

                  <th class="px-5 py-4 text-left font-semibold">
                    No. HP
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

                  <?php while ($dokter = $result->fetch_assoc()): ?>

                    <tr class="hover:bg-gray-50 transition">

                      <td class="px-5 py-4 text-gray-500">
                        <?= $no++ ?>
                      </td>

                      <td class="px-5 py-4">

                        <p class="font-semibold">
                          <?= htmlspecialchars($dokter['nama_dokter']) ?>
                        </p>

                      </td>

                      <td class="px-5 py-4">
                        <?= htmlspecialchars($dokter['no_sip'] ?: '-') ?>
                      </td>

                      <td class="px-5 py-4">
                        <?= htmlspecialchars($dokter['nama_poli'] ?: '-') ?>
                      </td>

                      <td class="px-5 py-4">
                        <?= htmlspecialchars($dokter['jenis_kelamin'] ?: '-') ?>
                      </td>

                      <td class="px-5 py-4">
                        <?= htmlspecialchars($dokter['no_hp'] ?: '-') ?>
                      </td>

                      <td class="px-5 py-4 text-center">

                        <?php if ($dokter['status'] === 'aktif'): ?>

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
                            href="edit.php?id=<?= $dokter['id_dokter'] ?>"
                            class="px-3 py-2 rounded-lg border border-gray-200 text-xs font-medium hover:bg-gray-100 transition">
                            Edit
                          </a>

                          <a
                            href="hapus.php?id=<?= $dokter['id_dokter'] ?>"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus dokter ini?')"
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
                      colspan="8"
                      class="px-5 py-12 text-center">

                      <p class="font-semibold">
                        Belum ada data dokter
                      </p>

                      <p class="text-sm text-gray-500 mt-1">
                        Silakan tambahkan dokter terlebih dahulu.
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