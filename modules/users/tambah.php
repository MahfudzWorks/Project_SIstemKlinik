<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$pageTitle = 'Tambah Pengguna';

$error = '';

/*
|--------------------------------------------------------------------------
| Proses Simpan
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nama = trim($_POST['nama'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $passwordConfirm = $_POST['password_confirm'] ?? '';
  $role = $_POST['role'] ?? '';
  $status = $_POST['status'] ?? 'aktif';


  // Validasi
  if ($nama === '' || $username === '' || $password === '' || $role === '') {

    $error = 'Semua field wajib diisi.';
  } elseif (strlen($username) < 4) {

    $error = 'Username minimal 4 karakter.';
  } elseif (strlen($password) < 6) {

    $error = 'Password minimal 6 karakter.';
  } elseif ($password !== $passwordConfirm) {

    $error = 'Konfirmasi password tidak sesuai.';
  } else {

    // Cek username
    $stmt = $conn->prepare("
            SELECT id_user
            FROM users
            WHERE username = ?
            LIMIT 1
        ");

    $stmt->bind_param('s', $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

      $error = 'Username sudah digunakan.';
    } else {

      $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
      );

      $stmtInsert = $conn->prepare("
                INSERT INTO users
                (
                    nama,
                    username,
                    password,
                    role,
                    status
                )
                VALUES (?, ?, ?, ?, ?)
            ");

      $stmtInsert->bind_param(
        'sssss',
        $nama,
        $username,
        $passwordHash,
        $role,
        $status
      );

      if ($stmtInsert->execute()) {

        header('Location: index.php?success=tambah');
        exit;
      } else {

        $error = 'Gagal menambahkan pengguna.';
      }
    }
  }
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
        <div class="mb-6">

          <a
            href="index.php"
            class="text-sm text-gray-500 hover:text-black transition">
            ← Kembali ke Pengguna
          </a>

          <h1 class="text-2xl font-bold mt-3">
            Tambah Pengguna
          </h1>

          <p class="text-sm text-gray-500 mt-1">
            Tambahkan akun pengguna baru ke dalam sistem.
          </p>

        </div>


        <!-- Error -->
        <?php if ($error !== ''): ?>

          <div class="mb-6 border border-gray-300 bg-gray-50 rounded-xl px-4 py-3 text-sm text-gray-700">
            <?= htmlspecialchars($error) ?>
          </div>

        <?php endif; ?>


        <!-- Form -->
        <div class="max-w-3xl border border-gray-200 rounded-2xl bg-white">

          <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="font-semibold">
              Informasi Pengguna
            </h2>

          </div>


          <form method="POST" class="p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


              <!-- Nama -->
              <div class="md:col-span-2">

                <label class="block text-sm font-medium mb-2">
                  Nama Lengkap
                </label>

                <input
                  type="text"
                  name="nama"
                  value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                  required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  placeholder="Masukkan nama lengkap">

              </div>


              <!-- Username -->
              <div>

                <label class="block text-sm font-medium mb-2">
                  Username
                </label>

                <input
                  type="text"
                  name="username"
                  value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                  required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  placeholder="Masukkan username">

              </div>


              <!-- Role -->
              <div>

                <label class="block text-sm font-medium mb-2">
                  Role
                </label>

                <select
                  name="role"
                  required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black">

                  <option value="">
                    -- Pilih Role --
                  </option>

                  <option value="admin"
                    <?= ($_POST['role'] ?? '') === 'admin' ? 'selected' : '' ?>>
                    Administrator
                  </option>

                  <option value="pendaftaran"
                    <?= ($_POST['role'] ?? '') === 'pendaftaran' ? 'selected' : '' ?>>
                    Pendaftaran
                  </option>

                  <option value="dokter"
                    <?= ($_POST['role'] ?? '') === 'dokter' ? 'selected' : '' ?>>
                    Dokter
                  </option>

                  <option value="perawat"
                    <?= ($_POST['role'] ?? '') === 'perawat' ? 'selected' : '' ?>>
                    Perawat
                  </option>

                  <option value="laboratorium"
                    <?= ($_POST['role'] ?? '') === 'laboratorium' ? 'selected' : '' ?>>
                    Laboratorium
                  </option>

                  <option value="apoteker"
                    <?= ($_POST['role'] ?? '') === 'apoteker' ? 'selected' : '' ?>>
                    Apoteker
                  </option>

                  <option value="rekam_medis"
                    <?= ($_POST['role'] ?? '') === 'rekam_medis' ? 'selected' : '' ?>>
                    Rekam Medis
                  </option>

                </select>

              </div>


              <!-- Password -->
              <div>

                <label class="block text-sm font-medium mb-2">
                  Password
                </label>

                <input
                  type="password"
                  name="password"
                  required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  placeholder="Minimal 6 karakter">

              </div>


              <!-- Konfirmasi Password -->
              <div>

                <label class="block text-sm font-medium mb-2">
                  Konfirmasi Password
                </label>

                <input
                  type="password"
                  name="password_confirm"
                  required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  placeholder="Ulangi password">

              </div>


              <!-- Status -->
              <div>

                <label class="block text-sm font-medium mb-2">
                  Status
                </label>

                <select
                  name="status"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black">

                  <option value="aktif"
                    <?= ($_POST['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>
                    Aktif
                  </option>

                  <option value="nonaktif"
                    <?= ($_POST['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>
                    Tidak Aktif
                  </option>

                </select>

              </div>

            </div>


            <!-- Tombol -->
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 mt-8 pt-6 border-t border-gray-200">

              <a
                href="index.php"
                class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-center hover:bg-gray-100 transition">
                Batal
              </a>

              <button
                type="submit"
                class="px-5 py-2.5 bg-black text-white rounded-lg text-sm font-medium hover:bg-gray-800 transition">
                Simpan Pengguna
              </button>

            </div>

          </form>

        </div>

      </div>


      <?php require_once '../../includes/footer.php'; ?>

    </main>

  </div>

</body>

</html>