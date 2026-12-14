<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$pageTitle = 'Edit Dokter';

$idDokter = (int) ($_GET['id'] ?? 0);

if ($idDokter <= 0) {
  header('Location: index.php?error=' . urlencode('ID dokter tidak valid.'));
  exit;
}


/*
|--------------------------------------------------------------------------
| Ambil Data Dokter
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        id_dokter,
        nama_dokter,
        no_sip,
        jenis_kelamin,
        no_hp,
        id_poli,
        status
    FROM dokter
    WHERE id_dokter = ?
    LIMIT 1
");

$stmt->bind_param('i', $idDokter);
$stmt->execute();

$result = $stmt->get_result();
$dokter = $result->fetch_assoc();

if (!$dokter) {
  header('Location: index.php?error=' . urlencode('Data dokter tidak ditemukan.'));
  exit;
}


/*
|--------------------------------------------------------------------------
| Ambil Data Poli
|--------------------------------------------------------------------------
*/

$poliQuery = "
    SELECT
        id_poli,
        nama_poli
    FROM poli
    WHERE status = 'aktif'
    ORDER BY nama_poli ASC
";

$poliResult = $conn->query($poliQuery);

if (!$poliResult) {
  die('Gagal mengambil data poli: ' . $conn->error);
}


$error = '';


/*
|--------------------------------------------------------------------------
| Proses Update
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $namaDokter   = trim($_POST['nama_dokter'] ?? '');
  $noSip        = trim($_POST['no_sip'] ?? '');
  $jenisKelamin = trim($_POST['jenis_kelamin'] ?? '');
  $noHp         = trim($_POST['no_hp'] ?? '');
  $idPoli       = (int) ($_POST['id_poli'] ?? 0);
  $status       = trim($_POST['status'] ?? 'aktif');


  if ($namaDokter === '') {

    $error = 'Nama dokter wajib diisi.';
  } elseif ($jenisKelamin === '') {

    $error = 'Jenis kelamin wajib dipilih.';
  } elseif ($idPoli <= 0) {

    $error = 'Poli wajib dipilih.';
  } elseif (!in_array($status, ['aktif', 'tidak aktif'])) {

    $error = 'Status dokter tidak valid.';
  } else {

    /*
        |--------------------------------------------------------------------------
        | Cek Poli
        |--------------------------------------------------------------------------
        */

    $stmtPoli = $conn->prepare("
            SELECT id_poli
            FROM poli
            WHERE id_poli = ?
            AND status = 'aktif'
            LIMIT 1
        ");

    $stmtPoli->bind_param('i', $idPoli);
    $stmtPoli->execute();

    $resultPoli = $stmtPoli->get_result();

    if ($resultPoli->num_rows === 0) {

      $error = 'Poli yang dipilih tidak ditemukan atau tidak aktif.';
    } else {

      /*
            |--------------------------------------------------------------------------
            | Cek Nomor SIP
            |--------------------------------------------------------------------------
            */

      if ($noSip !== '') {

        $stmtSip = $conn->prepare("
                    SELECT id_dokter
                    FROM dokter
                    WHERE no_sip = ?
                    AND id_dokter != ?
                    LIMIT 1
                ");

        $stmtSip->bind_param('si', $noSip, $idDokter);
        $stmtSip->execute();

        $resultSip = $stmtSip->get_result();

        if ($resultSip->num_rows > 0) {
          $error = 'Nomor SIP sudah digunakan oleh dokter lain.';
        }
      }


      /*
            |--------------------------------------------------------------------------
            | Update
            |--------------------------------------------------------------------------
            */

      if ($error === '') {

        $stmtUpdate = $conn->prepare("
                    UPDATE dokter
                    SET
                        nama_dokter = ?,
                        no_sip = ?,
                        jenis_kelamin = ?,
                        no_hp = ?,
                        id_poli = ?,
                        status = ?
                    WHERE id_dokter = ?
                ");

        $stmtUpdate->bind_param(
          'ssssisi',
          $namaDokter,
          $noSip,
          $jenisKelamin,
          $noHp,
          $idPoli,
          $status,
          $idDokter
        );

        if ($stmtUpdate->execute()) {

          header(
            'Location: index.php?success=' .
              urlencode('Data dokter berhasil diperbarui.')
          );

          exit;
        } else {

          $error = 'Data dokter gagal diperbarui: ' . $stmtUpdate->error;
        }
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

        <div class="mb-6">

          <a
            href="index.php"
            class="inline-flex items-center text-sm text-gray-500 hover:text-black transition mb-3">
            ← Kembali ke Data Dokter
          </a>

          <h1 class="text-2xl font-bold">
            Edit Dokter
          </h1>

          <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi dokter.
          </p>

        </div>


        <?php if ($error !== ''): ?>

          <div class="mb-6 p-4 rounded-xl border border-gray-200 bg-gray-50">

            <p class="text-sm font-medium text-red-600">
              <?= htmlspecialchars($error) ?>
            </p>

          </div>

        <?php endif; ?>


        <div class="max-w-3xl">

          <div class="border border-gray-200 rounded-2xl overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200">

              <h2 class="font-semibold">
                Informasi Dokter
              </h2>

            </div>


            <form method="POST">

              <div class="p-6 space-y-5">

                <!-- Nama -->

                <div>

                  <label
                    for="nama_dokter"
                    class="block text-sm font-medium mb-2">
                    Nama Dokter
                    <span class="text-red-500">*</span>
                  </label>

                  <input
                    type="text"
                    id="nama_dokter"
                    name="nama_dokter"
                    value="<?= htmlspecialchars($_POST['nama_dokter'] ?? $dokter['nama_dokter']) ?>"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-black">

                </div>


                <!-- SIP -->

                <div>

                  <label
                    for="no_sip"
                    class="block text-sm font-medium mb-2">
                    Nomor SIP
                  </label>

                  <input
                    type="text"
                    id="no_sip"
                    name="no_sip"
                    value="<?= htmlspecialchars($_POST['no_sip'] ?? $dokter['no_sip']) ?>"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-black">

                </div>


                <!-- Jenis Kelamin -->

                <div>

                  <label
                    for="jenis_kelamin"
                    class="block text-sm font-medium mb-2">
                    Jenis Kelamin
                    <span class="text-red-500">*</span>
                  </label>

                  <?php
                  $selectedGender =
                    $_POST['jenis_kelamin']
                    ?? $dokter['jenis_kelamin'];
                  ?>

                  <select
                    id="jenis_kelamin"
                    name="jenis_kelamin"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white outline-none focus:border-black">

                    <option value="">
                      -- Pilih Jenis Kelamin --
                    </option>

                    <option
                      value="Laki-laki"
                      <?= $selectedGender === 'Laki-laki' ? 'selected' : '' ?>>
                      Laki-laki
                    </option>

                    <option
                      value="Perempuan"
                      <?= $selectedGender === 'Perempuan' ? 'selected' : '' ?>>
                      Perempuan
                    </option>

                  </select>

                </div>


                <!-- HP -->

                <div>

                  <label
                    for="no_hp"
                    class="block text-sm font-medium mb-2">
                    Nomor HP
                  </label>

                  <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    value="<?= htmlspecialchars($_POST['no_hp'] ?? $dokter['no_hp']) ?>"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-black">

                </div>


                <!-- Poli -->

                <div>

                  <label
                    for="id_poli"
                    class="block text-sm font-medium mb-2">
                    Poli
                    <span class="text-red-500">*</span>
                  </label>

                  <?php
                  $selectedPoli =
                    (int) ($_POST['id_poli'] ?? $dokter['id_poli']);
                  ?>

                  <select
                    id="id_poli"
                    name="id_poli"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white outline-none focus:border-black">

                    <option value="">
                      -- Pilih Poli --
                    </option>

                    <?php while ($poli = $poliResult->fetch_assoc()): ?>

                      <option
                        value="<?= $poli['id_poli'] ?>"
                        <?= $selectedPoli === (int) $poli['id_poli'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($poli['nama_poli']) ?>
                      </option>

                    <?php endwhile; ?>

                  </select>

                </div>


                <!-- Status -->

                <div>

                  <label
                    for="status"
                    class="block text-sm font-medium mb-2">
                    Status
                  </label>

                  <?php
                  $selectedStatus =
                    $_POST['status']
                    ?? $dokter['status'];
                  ?>

                  <select
                    id="status"
                    name="status"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white outline-none focus:border-black">

                    <option
                      value="aktif"
                      <?= $selectedStatus === 'aktif' ? 'selected' : '' ?>>
                      Aktif
                    </option>

                    <option
                      value="tidak aktif"
                      <?= $selectedStatus === 'tidak aktif' ? 'selected' : '' ?>>
                      Tidak Aktif
                    </option>

                  </select>

                </div>

              </div>


              <div class="px-6 py-5 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-end gap-3">

                <a
                  href="index.php"
                  class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-medium text-center hover:bg-gray-100">
                  Batal
                </a>

                <button
                  type="submit"
                  class="px-5 py-2.5 rounded-xl bg-black text-white text-sm font-medium hover:bg-gray-800">
                  Simpan Perubahan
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