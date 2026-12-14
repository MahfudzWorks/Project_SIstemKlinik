<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$pageTitle = 'Tambah Poli';

$error = '';


/*
|--------------------------------------------------------------------------
| Proses Form
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $namaPoli   = trim($_POST['nama_poli'] ?? '');
  $keterangan = trim($_POST['keterangan'] ?? '');
  $status     = trim($_POST['status'] ?? 'aktif');


  /*
    |--------------------------------------------------------------------------
    | Validasi
    |--------------------------------------------------------------------------
    */

  if ($namaPoli === '') {

    $error = 'Nama poli wajib diisi.';
  } elseif (!in_array($status, ['aktif', 'tidak aktif'])) {

    $error = 'Status poli tidak valid.';
  } else {

    /*
        |--------------------------------------------------------------------------
        | Cek Nama Poli
        |--------------------------------------------------------------------------
        */

    $stmtCheck = $conn->prepare("
            SELECT id_poli
            FROM poli
            WHERE nama_poli = ?
            LIMIT 1
        ");

    $stmtCheck->bind_param('s', $namaPoli);
    $stmtCheck->execute();

    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {

      $error = 'Nama poli sudah terdaftar.';
    } else {

      /*
            |--------------------------------------------------------------------------
            | Simpan Data
            |--------------------------------------------------------------------------
            */

      $stmt = $conn->prepare("
                INSERT INTO poli
                (
                    nama_poli,
                    keterangan,
                    status
                )
                VALUES (?, ?, ?)
            ");

      $stmt->bind_param(
        'sss',
        $namaPoli,
        $keterangan,
        $status
      );


      if ($stmt->execute()) {

        header(
          'Location: index.php?success=' .
            urlencode('Poli berhasil ditambahkan.')
        );

        exit;
      } else {

        $error = 'Data poli gagal disimpan: ' . $stmt->error;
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
            class="inline-flex items-center text-sm text-gray-500 hover:text-black transition mb-3">
            ← Kembali ke Data Poli
          </a>


          <h1 class="text-2xl font-bold">
            Tambah Poli
          </h1>


          <p class="text-sm text-gray-500 mt-1">
            Tambahkan unit pelayanan baru ke dalam sistem klinik.
          </p>

        </div>


        <!-- Error -->

        <?php if ($error !== ''): ?>

          <div class="mb-6 p-4 rounded-xl border border-gray-200 bg-gray-50">

            <p class="text-sm font-medium text-red-600">
              <?= htmlspecialchars($error) ?>
            </p>

          </div>

        <?php endif; ?>


        <!-- Form -->

        <div class="max-w-3xl">

          <div class="border border-gray-200 rounded-2xl overflow-hidden">


            <div class="px-6 py-5 border-b border-gray-200">

              <h2 class="font-semibold">
                Informasi Poli
              </h2>

              <p class="text-xs text-gray-500 mt-1">
                Isi informasi unit pelayanan dengan lengkap.
              </p>

            </div>


            <form method="POST">

              <div class="p-6 space-y-5">


                <!-- Nama Poli -->

                <div>

                  <label
                    for="nama_poli"
                    class="block text-sm font-medium mb-2">
                    Nama Poli
                    <span class="text-red-500">*</span>
                  </label>


                  <input
                    type="text"
                    id="nama_poli"
                    name="nama_poli"
                    value="<?= htmlspecialchars($_POST['nama_poli'] ?? '') ?>"
                    placeholder="Contoh: Poli Umum"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-black transition">


                  <p class="text-xs text-gray-400 mt-2">
                    Contoh: Poli Umum, Poli Gigi.
                  </p>

                </div>


                <!-- Keterangan -->

                <div>

                  <label
                    for="keterangan"
                    class="block text-sm font-medium mb-2">
                    Keterangan
                  </label>


                  <textarea
                    id="keterangan"
                    name="keterangan"
                    rows="4"
                    placeholder="Tuliskan keterangan mengenai poli..."
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-black transition resize-none"><?= htmlspecialchars($_POST['keterangan'] ?? '') ?></textarea>

                </div>


                <!-- Status -->

                <div>

                  <label
                    for="status"
                    class="block text-sm font-medium mb-2">
                    Status
                  </label>


                  <select
                    id="status"
                    name="status"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white outline-none focus:border-black transition">

                    <option
                      value="aktif"
                      <?= (($_POST['status'] ?? 'aktif') === 'aktif') ? 'selected' : '' ?>>
                      Aktif
                    </option>


                    <option
                      value="tidak aktif"
                      <?= (($_POST['status'] ?? '') === 'tidak aktif') ? 'selected' : '' ?>>
                      Tidak Aktif
                    </option>

                  </select>

                </div>


              </div>


              <!-- Footer -->

              <div class="px-6 py-5 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-end gap-3">


                <a
                  href="index.php"
                  class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-medium text-center hover:bg-gray-100 transition">
                  Batal
                </a>


                <button
                  type="submit"
                  class="px-5 py-2.5 rounded-xl bg-black text-white text-sm font-medium hover:bg-gray-800 transition">
                  Simpan Poli
                </button>


              </div>

            </form>

          </div>

        </div>

      </div>


      <?php require_once '../../includes/footer.php'; ?>

    </main>

  </div>

</body>

</html>