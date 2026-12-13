<?php

session_start();

require_once 'config/database.php';

if (isset($_SESSION['id_user'])) {
  header('Location: modules/dashboard/index.php');
  exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nama = trim($_POST['nama'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $password_confirm = $_POST['password_confirm'] ?? '';

  if (
    $nama === '' ||
    $username === '' ||
    $password === '' ||
    $password_confirm === ''
  ) {

    $error = 'Semua field wajib diisi.';
  } elseif (strlen($username) < 4) {

    $error = 'Username minimal 4 karakter.';
  } elseif (strlen($password) < 6) {

    $error = 'Password minimal 6 karakter.';
  } elseif ($password !== $password_confirm) {

    $error = 'Konfirmasi password tidak sesuai.';
  } else {

    /*
         * Cek username
         */
    $stmt = $conn->prepare("
            SELECT id_user
            FROM users
            WHERE username = ?
            LIMIT 1
        ");

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

      $error = 'Username sudah digunakan.';
    } else {

      /*
             * Password dibuat menggunakan password_hash
             */
      $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
      );

      /*
             * Register umum diberikan role pendaftaran.
             * Role lain sebaiknya dikelola oleh admin.
             */
      $role = 'pendaftaran';
      $status = 'aktif';

      $stmtInsert = $conn->prepare("
                INSERT INTO users
                (nama, username, password, role, status)
                VALUES (?, ?, ?, ?, ?)
            ");

      $stmtInsert->bind_param(
        "sssss",
        $nama,
        $username,
        $passwordHash,
        $role,
        $status
      );

      if ($stmtInsert->execute()) {

        $success = 'Registrasi berhasil. Silakan login.';

        $_POST = [];
      } else {

        $error = 'Registrasi gagal. Silakan coba lagi.';
      }

      $stmtInsert->close();
    }

    $stmt->close();
  }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

  <meta charset="UTF-8">

  <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

  <title>Register - Project Sistem Klinik</title>

  <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-white text-black">

  <div class="min-h-screen flex items-center justify-center px-6 py-10">

    <div class="w-full max-w-md">

      <!-- Header -->
      <div class="text-center mb-8">

        <div class="inline-flex items-center justify-center
                        w-14 h-14
                        bg-black text-white
                        rounded-xl
                        mb-4">

          <span class="text-xl font-bold">
            SK
          </span>

        </div>

        <h1 class="text-2xl font-bold">
          Buat Akun
        </h1>

        <p class="text-sm text-gray-500 mt-2">
          Daftarkan akun untuk menggunakan sistem
        </p>

      </div>


      <!-- Register Card -->
      <div class="border border-gray-200
                    rounded-2xl
                    p-6
                    shadow-sm">

        <h2 class="text-lg font-semibold mb-6">
          Registrasi
        </h2>


        <?php if ($error): ?>

          <div class="mb-5
                            border border-black
                            bg-gray-100
                            px-4 py-3
                            rounded-lg
                            text-sm">

            <?= htmlspecialchars($error) ?>

          </div>

        <?php endif; ?>


        <?php if ($success): ?>

          <div class="mb-5
                            border border-black
                            bg-gray-100
                            px-4 py-3
                            rounded-lg
                            text-sm">

            <?= htmlspecialchars($success) ?>

          </div>

        <?php endif; ?>


        <form method="POST">

          <!-- Nama -->
          <div class="mb-4">

            <label class="block text-sm font-medium mb-2">
              Nama Lengkap
            </label>

            <input
              type="text"
              name="nama"
              value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
              placeholder="Masukkan nama lengkap"
              class="w-full
                               border border-gray-300
                               rounded-lg
                               px-4 py-3
                               outline-none
                               focus:border-black"
              required>

          </div>


          <!-- Username -->
          <div class="mb-4">

            <label class="block text-sm font-medium mb-2">
              Username
            </label>

            <input
              type="text"
              name="username"
              value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
              placeholder="Masukkan username"
              class="w-full
                               border border-gray-300
                               rounded-lg
                               px-4 py-3
                               outline-none
                               focus:border-black"
              required>

          </div>


          <!-- Password -->
          <div class="mb-4">

            <label class="block text-sm font-medium mb-2">
              Password
            </label>

            <input
              type="password"
              name="password"
              placeholder="Minimal 6 karakter"
              class="w-full
                               border border-gray-300
                               rounded-lg
                               px-4 py-3
                               outline-none
                               focus:border-black"
              required>

          </div>


          <!-- Konfirmasi Password -->
          <div class="mb-6">

            <label class="block text-sm font-medium mb-2">
              Konfirmasi Password
            </label>

            <input
              type="password"
              name="password_confirm"
              placeholder="Ulangi password"
              class="w-full
                               border border-gray-300
                               rounded-lg
                               px-4 py-3
                               outline-none
                               focus:border-black"
              required>

          </div>


          <!-- Role -->
          <div class="mb-6">

            <label class="block text-sm font-medium mb-2">
              Role
            </label>

            <div class="border border-gray-300
                                rounded-lg
                                px-4 py-3
                                bg-gray-100
                                text-sm">

              Petugas Pendaftaran

            </div>

            <p class="text-xs text-gray-500 mt-2">
              Akun baru secara otomatis memiliki role
              pendaftaran. Role lain dikelola oleh administrator.
            </p>

          </div>


          <!-- Button -->
          <button
            type="submit"
            class="w-full
                           bg-black
                           text-white
                           py-3
                           rounded-lg
                           font-medium
                           hover:bg-gray-800
                           transition">

            Daftar Akun

          </button>

        </form>


        <div class="text-center mt-6 text-sm text-gray-500">

          Sudah memiliki akun?

          <a
            href="login.php"
            class="font-semibold text-black hover:underline">

            Login

          </a>

        </div>

      </div>


      <div class="text-center mt-6">

        <a
          href="index.php"
          class="text-sm text-gray-500 hover:text-black">

          ← Kembali ke halaman utama

        </a>

      </div>

    </div>

  </div>

</body>

</html>