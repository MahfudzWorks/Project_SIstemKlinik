<?php

session_start();

require_once 'config/database.php';

if (isset($_SESSION['id_user'])) {
  require_once 'includes/auth.php';
  redirectByRole();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($username === '' || $password === '') {

    $error = 'Username dan password wajib diisi.';
  } else {

    $stmt = $conn->prepare("
            SELECT *
            FROM users
            WHERE username = ?
            LIMIT 1
        ");

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

      if ($user['status'] !== 'aktif') {

        $error = 'Akun Anda tidak aktif. Silakan hubungi administrator.';
      } else {

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        /*
                 * Jika user adalah dokter,
                 * ambil data dokter dan poli.
                 */
        if ($user['role'] === 'dokter') {

          $stmtDokter = $conn->prepare("
                        SELECT id_dokter, id_poli
                        FROM dokter
                        WHERE nama_dokter = ?
                        LIMIT 1
                    ");

          $stmtDokter->bind_param("s", $user['nama']);
          $stmtDokter->execute();

          $resultDokter = $stmtDokter->get_result();
          $dokter = $resultDokter->fetch_assoc();

          if ($dokter) {
            $_SESSION['id_dokter'] = $dokter['id_dokter'];
            $_SESSION['id_poli'] = $dokter['id_poli'];
          }
        }

        require_once 'includes/auth.php';

        redirectByRole();
      }
    } else {

      $error = 'Username atau password salah.';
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

  <title>Login - Project Sistem Klinik</title>

  <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-white text-black">

  <div class="min-h-screen flex items-center justify-center px-6">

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
          Sistem Informasi Klinik
        </h1>

        <p class="text-sm text-gray-500 mt-2">
          Silakan masuk ke dalam sistem
        </p>

      </div>


      <!-- Card Login -->
      <div class="border border-gray-200
                    rounded-2xl
                    p-6
                    shadow-sm">

        <h2 class="text-lg font-semibold mb-6">
          Login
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


        <form method="POST">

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
          <div class="mb-6">

            <label class="block text-sm font-medium mb-2">
              Password
            </label>

            <input
              type="password"
              name="password"
              placeholder="Masukkan password"
              class="w-full
                               border border-gray-300
                               rounded-lg
                               px-4 py-3
                               outline-none
                               focus:border-black"
              required>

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

            Masuk ke Sistem

          </button>

        </form>


        <!-- Register -->
        <div class="text-center mt-6 text-sm text-gray-500">

          Belum memiliki akun?

          <a
            href="register.php"
            class="font-semibold text-black hover:underline">

            Daftar akun

          </a>

        </div>

      </div>


      <!-- Back -->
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