<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$pageTitle = 'Manajemen Pengguna';

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

/*
|--------------------------------------------------------------------------
| Ambil Data Pengguna
|--------------------------------------------------------------------------
*/

$query = $conn->query("
    SELECT
        id_user,
        nama,
        username,
        role,
        status,
        created_at
    FROM users
    ORDER BY id_user DESC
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


      <!-- Content -->
      <div class="p-6">
        <?php if ($success === 'tambah'): ?>

          <div class="mb-5 border border-gray-300 bg-gray-50 rounded-xl px-4 py-3 text-sm">
            Pengguna berhasil ditambahkan.
          </div>

        <?php elseif ($success === 'edit'): ?>

          <div class="mb-5 border border-gray-300 bg-gray-50 rounded-xl px-4 py-3 text-sm">
            Data pengguna berhasil diperbarui.
          </div>

        <?php elseif ($success === 'hapus'): ?>

          <div class="mb-5 border border-gray-300 bg-gray-50 rounded-xl px-4 py-3 text-sm">
            Pengguna berhasil dihapus.
          </div>

        <?php elseif ($error === 'self_delete'): ?>

          <div class="mb-5 border border-gray-300 bg-gray-50 rounded-xl px-4 py-3 text-sm">
            Anda tidak dapat menghapus akun yang sedang digunakan.
          </div>

        <?php elseif ($error === 'not_found'): ?>

          <div class="mb-5 border border-gray-300 bg-gray-50 rounded-xl px-4 py-3 text-sm">
            Data pengguna tidak ditemukan.
          </div>

        <?php elseif ($error === 'hapus'): ?>

          <div class="mb-5 border border-gray-300 bg-gray-50 rounded-xl px-4 py-3 text-sm">
            Pengguna gagal dihapus.
          </div>

        <?php endif; ?>

        <!-- Header Halaman -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

          <div>

            <h1 class="text-2xl font-bold">
              Manajemen Pengguna
            </h1>

            <p class="text-sm text-gray-500 mt-1">
              Kelola akun pengguna yang dapat mengakses sistem klinik.
            </p>

          </div>


          <a
            href="tambah.php"
            class="inline-flex items-center justify-center px-4 py-2.5 bg-black text-white rounded-lg text-sm font-medium hover:bg-gray-800 transition">
            + Tambah Pengguna
          </a>

        </div>


        <!-- Tabel Pengguna -->
        <div class="border border-gray-200 rounded-2xl overflow-hidden bg-white">

          <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="font-semibold">
              Daftar Pengguna
            </h2>

            <p class="text-xs text-gray-500 mt-1">
              Daftar seluruh akun pengguna sistem.
            </p>

          </div>


          <div class="overflow-x-auto">

            <table class="w-full text-sm">

              <thead class="bg-gray-50 border-b border-gray-200">

                <tr>

                  <th class="px-6 py-4 text-left font-semibold">
                    No
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    Nama
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    Username
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    Role
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    Status
                  </th>

                  <th class="px-6 py-4 text-left font-semibold">
                    Dibuat
                  </th>

                  <th class="px-6 py-4 text-center font-semibold">
                    Aksi
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-100">

                <?php if ($query && $query->num_rows > 0): ?>

                  <?php $no = 1; ?>

                  <?php while ($row = $query->fetch_assoc()): ?>

                    <tr class="hover:bg-gray-50 transition">

                      <!-- No -->
                      <td class="px-6 py-4 text-gray-500">
                        <?= $no++ ?>
                      </td>


                      <!-- Nama -->
                      <td class="px-6 py-4">

                        <div class="flex items-center gap-3">

                          <div class="w-9 h-9 rounded-full bg-black text-white flex items-center justify-center text-xs font-semibold">

                            <?= strtoupper(
                              substr(
                                $row['nama'],
                                0,
                                1
                              )
                            ) ?>

                          </div>

                          <div>

                            <p class="font-medium">
                              <?= htmlspecialchars($row['nama']) ?>
                            </p>

                          </div>

                        </div>

                      </td>


                      <!-- Username -->
                      <td class="px-6 py-4 text-gray-600">
                        <?= htmlspecialchars($row['username']) ?>
                      </td>


                      <!-- Role -->
                      <td class="px-6 py-4">

                        <?php

                        $roleLabel = [

                          'admin' => 'Administrator',

                          'pendaftaran' => 'Pendaftaran',

                          'dokter' => 'Dokter',

                          'perawat' => 'Perawat',

                          'laboratorium' => 'Laboratorium',

                          'apoteker' => 'Apoteker',

                          'rekam_medis' => 'Rekam Medis'

                        ];

                        $roleName =
                          $roleLabel[$row['role']]
                          ?? ucfirst($row['role']);

                        ?>

                        <span class="inline-flex px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-medium">

                          <?= htmlspecialchars($roleName) ?>

                        </span>

                      </td>


                      <!-- Status -->
                      <td class="px-6 py-4">

                        <?php if ($row['status'] === 'aktif'): ?>

                          <span class="inline-flex px-3 py-1 rounded-full bg-black text-white text-xs font-medium">
                            Aktif
                          </span>

                        <?php else: ?>

                          <span class="inline-flex px-3 py-1 rounded-full bg-gray-100 text-gray-500 text-xs font-medium">
                            Tidak Aktif
                          </span>

                        <?php endif; ?>

                      </td>


                      <!-- Created -->
                      <td class="px-6 py-4 text-gray-500">

                        <?= date(
                          'd-m-Y',
                          strtotime($row['created_at'])
                        ) ?>

                      </td>


                      <!-- Aksi -->
                      <td class="px-6 py-4">

                        <div class="flex items-center justify-center gap-2">

                          <a
                            href="edit.php?id=<?= $row['id_user'] ?>"
                            class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs font-medium hover:bg-gray-100 transition">
                            Edit
                          </a>


                          <?php if ($row['id_user'] != $_SESSION['id_user']): ?>

                            <a
                              href="hapus.php?id=<?= $row['id_user'] ?>"
                              onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')"
                              class="px-3 py-1.5 bg-black text-white rounded-lg text-xs font-medium hover:bg-gray-800 transition">
                              Hapus
                            </a>

                          <?php endif; ?>

                        </div>

                      </td>

                    </tr>

                  <?php endwhile; ?>

                <?php else: ?>

                  <tr>

                    <td
                      colspan="7"
                      class="px-6 py-12 text-center text-gray-500">

                      Belum ada data pengguna.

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