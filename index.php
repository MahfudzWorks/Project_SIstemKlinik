<?php
session_start();

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['id_user'])) {
  header('Location: modules/dashboard/index.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Sistem Informasi Klinik</title>

  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white text-black">

  <main class="min-h-screen flex items-center justify-center px-6">

    <div class="w-full max-w-5xl">

      <!-- HEADER -->
      <header class="border-b border-black pb-6 mb-10">

        <div class="flex items-center justify-between">

          <div>
            <p class="text-xs md:text-sm uppercase tracking-[0.25em] text-gray-500">
              Project_SistemKlinik
            </p>

            <h1 class="text-3xl md:text-4xl font-bold mt-2">
              Sistem Informasi Klinik
            </h1>
          </div>

          <div class="w-12 h-12 md:w-14 md:h-14
                                border-2 border-black
                                flex items-center justify-center">

            <span class="text-2xl font-light">
              +
            </span>

          </div>

        </div>

      </header>


      <!-- CONTENT -->
      <section class="grid md:grid-cols-2 gap-12 items-center">

        <!-- LEFT -->
        <div>

          <p class="text-sm font-medium uppercase tracking-wider mb-4">
            Sistem Informasi Manajemen Kesehatan
          </p>

          <h2 class="text-4xl md:text-5xl font-bold leading-tight">
            Pelayanan klinik
            <br>
            dalam satu sistem.
          </h2>

          <p class="text-gray-600 leading-relaxed mt-6 max-w-xl">
            Sistem informasi berbasis web untuk membantu
            pengelolaan data pasien dan pelayanan klinik
            secara lebih terstruktur.
          </p>

          <div class="mt-8">

            <a href="login.php"
              class="inline-flex items-center
                                  bg-black text-white
                                  px-6 py-3
                                  border border-black
                                  font-medium
                                  hover:bg-white hover:text-black
                                  transition duration-200">

              Masuk ke Sistem

              <span class="ml-4 text-lg">
                →
              </span>

            </a>

          </div>

        </div>


        <!-- RIGHT -->
        <div class="border border-black">

          <div class="border-b border-black px-6 py-4">

            <p class="text-sm font-semibold uppercase tracking-wider">
              Modul Pelayanan
            </p>

          </div>

          <div class="divide-y divide-gray-200">

            <div class="flex items-center justify-between px-6 py-4">
              <span>Pendaftaran</span>
              <span class="text-gray-400">01</span>
            </div>

            <div class="flex items-center justify-between px-6 py-4">
              <span>Poli Umum</span>
              <span class="text-gray-400">02</span>
            </div>

            <div class="flex items-center justify-between px-6 py-4">
              <span>Poli Gigi</span>
              <span class="text-gray-400">03</span>
            </div>

            <div class="flex items-center justify-between px-6 py-4">
              <span>Laboratorium</span>
              <span class="text-gray-400">04</span>
            </div>

            <div class="flex items-center justify-between px-6 py-4">
              <span>Apotek</span>
              <span class="text-gray-400">05</span>
            </div>

            <div class="flex items-center justify-between px-6 py-4">
              <span>Rekam Medis</span>
              <span class="text-gray-400">06</span>
            </div>

          </div>

        </div>

      </section>


      <!-- FOOTER -->
      <footer class="border-t border-black mt-14 pt-5">

        <div class="flex flex-col md:flex-row
                            justify-between gap-2
                            text-xs text-gray-500">

          <span>
            Project_SistemKlinik
          </span>

          <span>
            Sistem Informasi Kesehatan
          </span>

        </div>

      </footer>

    </div>

  </main>

</body>

</html>