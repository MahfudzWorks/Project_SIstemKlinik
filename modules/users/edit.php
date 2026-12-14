<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$pageTitle = 'Edit Pengguna';

$error = '';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
  header('Location: index.php');
  exit;
}


/*
|--------------------------------------------------------------------------
| Ambil Data Pengguna
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        id_user,
        nama,
        username,
        role,
        status
    FROM users
    WHERE id_user = ?
    LIMIT 1
");

$stmt->bind_param('i', $id);
$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

if (!$user) {
  header('Location: index.php');
  exit;
}


/*
|--------------------------------------------------------------------------
| Proses Update
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nama = trim($_POST['nama'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $role = $_POST['role'] ?? '';
  $status = $_POST['status'] ?? 'aktif';

  $password = $_POST['password'] ?? '';
  $passwordConfirm = $_POST['password_confirm'] ?? '';


  if ($nama === '' || $username === '' || $role === '') {

    $error = 'Nama, username, dan role wajib diisi.';
  } elseif (strlen($username) < 4) {

    $error = 'Username minimal 4 karakter.';
  } else {

    /*
        |--------------------------------------------------------------------------
        | Cek Username
        |--------------------------------------------------------------------------
        */

    $stmtCheck = $conn->prepare("
            SELECT id_user
            FROM users
            WHERE username = ?
            AND id_user != ?
            LIMIT 1
        ");

    $stmtCheck->bind_param(
      'si',
      $username,
      $id
    );

    $stmtCheck->execute();

    $resultCheck = $stmtCheck->get_result();


    if ($resultCheck->num_rows > 0) {

      $error = 'Username sudah digunakan oleh pengguna lain.';
    } elseif ($password !== '' && strlen($password) < 6) {

      $error = 'Password minimal 6 karakter.';
    } elseif ($password !== '' && $password !== $passwordConfirm) {

      $error = 'Konfirmasi password tidak sesuai.';
    } else {

      /*
            |--------------------------------------------------------------------------
            | Update dengan Password
            |--------------------------------------------------------------------------
            */

      if ($password !== '') {

        $passwordHash = password_hash(
          $password,
          PASSWORD_DEFAULT
        );

        $stmtUpdate = $conn->prepare("
                    UPDATE users
                    SET
                        nama = ?,
                        username = ?,
                        password = ?,
                        role = ?,
                        status = ?
                    WHERE id_user = ?
                ");

        $stmtUpdate->bind_param(
          'sssssi',
          $nama,
          $username,
          $passwordHash,
          $role,
          $status,
          $id
        );
      } else {

        /*
                |--------------------------------------------------------------------------
                | Update tanpa Password
                |--------------------------------------------------------------------------
                */

        $stmtUpdate = $conn->prepare("
                    UPDATE users
                    SET
                        nama = ?,
                        username = ?,
                        role = ?,
                        status = ?
                    WHERE id_user = ?
                ");

        $stmtUpdate->bind_param(
          'ssssi',
          $nama,
          $username,
          $role,
          $status,
          $id
        );
      }


      if ($stmtUpdate->execute()) {

        /*
                |--------------------------------------------------------------------------
                | Jika Admin Mengedit Akunnya Sendiri
                |--------------------------------------------------------------------------
                */

        if ($id == $_SESSION['id_user']) {

          $_SESSION['nama'] = $nama;
          $_SESSION['username'] = $username;
          $_SESSION['role'] = $role;
        }

        header('Location: index.php?success=edit');
        exit;
      } else {

        $error = 'Gagal memperbarui pengguna.';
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
            Edit Pengguna
          </h1>

          <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi akun pengguna.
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
                  value="<?= htmlspecialchars(
                            $_POST['nama'] ?? $user['nama']
                          ) ?>"
                  required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black">

              </div>


              <!-- Username -->
              <div>

                <label class="block text-sm font-medium mb-2">
                  Username
                </label>

                <input
                  type="text"
                  name="username"
                  value="<?= htmlspecialchars(
                            $_POST['username'] ?? $user['username']
                          ) ?>"
                  required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black">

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

                  <?php

                  $roles = [
                    'admin' => 'Administrator',
                    'pendaftaran' => 'Pendaftaran',
                    'dokter' => 'Dokter',
                    'perawat' => 'Perawat',
                    'laboratorium' => 'Laboratorium',
                    'apoteker' => 'Apoteker',
                    'rekam_medis' => 'Rekam Medis'
                  ];

                  $currentRole =
                    $_POST['role']
                    ?? $user['role'];

                  foreach ($roles as $value => $label):

                  ?>

                    <option
                      value="<?= $value ?>"
                      <?= $currentRole === $value ? 'selected' : '' ?>>
                      <?= $label ?>
                    </option>

                  <?php endforeach; ?>

                </select>

              </div>


              <!-- Password -->
              <div>

                <label class="block text-sm font-medium mb-2">
                  Password Baru
                </label>

                <input
                  type="password"
                  name="password"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  placeholder="Kosongkan jika tidak diubah">

                <p class="text-xs text-gray-400 mt-2">
                  Isi hanya jika ingin mengganti password.
                </p>

              </div>


              <!-- Konfirmasi Password -->
              <div>

                <label class="block text-sm font-medium mb-2">
                  Konfirmasi Password
                </label>

                <input
                  type="password"
                  name="password_confirm"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black"
                  placeholder="Ulangi password baru">

              </div>


              <!-- Status -->
              <div>

                <label class="block text-sm font-medium mb-2">
                  Status
                </label>

                <select
                  name="status"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black">

                  <?php

                  $currentStatus =
                    $_POST['status']
                    ?? $user['status'];

                  ?>

                  <option
                    value="aktif"
                    <?= $currentStatus === 'aktif' ? 'selected' : '' ?>>
                    Aktif
                  </option>

                  <option
                    value="nonaktif"
                    <?= $currentStatus === 'nonaktif' ? 'selected' : '' ?>>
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
                Simpan Perubahan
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