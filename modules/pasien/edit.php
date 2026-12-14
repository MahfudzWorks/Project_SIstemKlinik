<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Edit Pasien';
$basePath = '../../';


// ============================================================
// AMBIL ID PASIEN
// ============================================================

$idPasien = (int) ($_GET['id'] ?? 0);

if ($idPasien <= 0) {

  header(
    'Location: index.php?error=' .
      urlencode('ID pasien tidak valid.')
  );

  exit;
}


// ============================================================
// AMBIL DATA PASIEN
// ============================================================

$stmt = $conn->prepare("
    SELECT
        id_pasien,
        no_rm,
        nik,
        nama_pasien,
        tempat_lahir,
        tanggal_lahir,
        jenis_kelamin,
        alamat,
        no_hp,
        pekerjaan,
        status_perkawinan,
        nama_ibu
    FROM pasien
    WHERE id_pasien = ?
    LIMIT 1
");

$stmt->bind_param('i', $idPasien);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {

  $stmt->close();

  header(
    'Location: index.php?error=' .
      urlencode('Data pasien tidak ditemukan.')
  );

  exit;
}

$pasien = $result->fetch_assoc();

$stmt->close();


// ============================================================
// PROSES UPDATE
// ============================================================

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nik               = trim($_POST['nik'] ?? '');
  $nama_pasien       = trim($_POST['nama_pasien'] ?? '');
  $tempat_lahir      = trim($_POST['tempat_lahir'] ?? '');
  $tanggal_lahir     = $_POST['tanggal_lahir'] ?? '';
  $jenis_kelamin     = $_POST['jenis_kelamin'] ?? '';
  $alamat            = trim($_POST['alamat'] ?? '');
  $no_hp             = trim($_POST['no_hp'] ?? '');
  $pekerjaan         = trim($_POST['pekerjaan'] ?? '');
  $status_perkawinan = $_POST['status_perkawinan'] ?? '';
  $nama_ibu          = trim($_POST['nama_ibu'] ?? '');


  // ========================================================
  // VALIDASI
  // ========================================================

  if ($nama_pasien === '') {
    $errors[] = 'Nama pasien wajib diisi.';
  }

  if ($jenis_kelamin === '') {
    $errors[] = 'Jenis kelamin wajib dipilih.';
  }

  if ($tanggal_lahir === '') {
    $errors[] = 'Tanggal lahir wajib diisi.';
  }


  // ========================================================
  // VALIDASI NIK
  // ========================================================

  if ($nik !== '') {

    if (!preg_match('/^[0-9]{16}$/', $nik)) {

      $errors[] = 'NIK harus terdiri dari 16 digit angka.';
    } else {

      $stmtNik = $conn->prepare("
                SELECT id_pasien
                FROM pasien
                WHERE nik = ?
                AND id_pasien != ?
                LIMIT 1
            ");

      $stmtNik->bind_param(
        'si',
        $nik,
        $idPasien
      );

      $stmtNik->execute();

      $resultNik = $stmtNik->get_result();

      if ($resultNik->num_rows > 0) {
        $errors[] = 'NIK tersebut sudah digunakan oleh pasien lain.';
      }

      $stmtNik->close();
    }
  }


  // ========================================================
  // VALIDASI TANGGAL
  // ========================================================

  if ($tanggal_lahir !== '') {

    $tanggalObj = DateTime::createFromFormat(
      'Y-m-d',
      $tanggal_lahir
    );

    if (
      !$tanggalObj ||
      $tanggalObj->format('Y-m-d') !== $tanggal_lahir
    ) {
      $errors[] = 'Format tanggal lahir tidak valid.';
    }
  }


  // ========================================================
  // UPDATE DATA
  // ========================================================

  if (empty($errors)) {

    $stmtUpdate = $conn->prepare("
            UPDATE pasien
            SET
                nik = ?,
                nama_pasien = ?,
                tempat_lahir = ?,
                tanggal_lahir = ?,
                jenis_kelamin = ?,
                alamat = ?,
                no_hp = ?,
                pekerjaan = ?,
                status_perkawinan = ?,
                nama_ibu = ?
            WHERE id_pasien = ?
        ");

    if (!$stmtUpdate) {

      $errors[] = 'Gagal menyiapkan query: ' . $conn->error;
    } else {

      $stmtUpdate->bind_param(
        'ssssssssssi',
        $nik,
        $nama_pasien,
        $tempat_lahir,
        $tanggal_lahir,
        $jenis_kelamin,
        $alamat,
        $no_hp,
        $pekerjaan,
        $status_perkawinan,
        $nama_ibu,
        $idPasien
      );


      if ($stmtUpdate->execute()) {

        $stmtUpdate->close();

        header(
          'Location: index.php?success=' .
            urlencode('Data pasien berhasil diperbarui.')
        );

        exit;
      } else {

        $errors[] =
          'Data pasien gagal diperbarui: ' .
          $stmtUpdate->error;

        $stmtUpdate->close();
      }
    }
  }


  // ========================================================
  // JIKA ERROR, TAMPILKAN DATA YANG BARU DIINPUT
  // ========================================================

  $pasien['nik']               = $nik;
  $pasien['nama_pasien']       = $nama_pasien;
  $pasien['tempat_lahir']      = $tempat_lahir;
  $pasien['tanggal_lahir']     = $tanggal_lahir;
  $pasien['jenis_kelamin']     = $jenis_kelamin;
  $pasien['alamat']            = $alamat;
  $pasien['no_hp']             = $no_hp;
  $pasien['pekerjaan']         = $pekerjaan;
  $pasien['status_perkawinan'] = $status_perkawinan;
  $pasien['nama_ibu']          = $nama_ibu;
}

?>

<?php require_once '../../includes/header.php'; ?>

<div class="min-h-screen bg-gray-50">

  <?php require_once '../../includes/navbar.php'; ?>

  <div class="flex">

    <?php require_once '../../includes/sidebar.php'; ?>

    <main class="flex-1 min-w-0">

      <div class="p-6 lg:p-8">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

          <div>

            <div class="flex items-center gap-2 text-sm text-gray-400 mb-2">

              <a
                href="index.php"
                class="hover:text-black transition">
                Data Pasien
              </a>

              <span>/</span>

              <span class="text-gray-600">
                Edit Pasien
              </span>

            </div>

            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">
              Edit Pasien
            </h1>

            <p class="text-sm text-gray-500 mt-2">
              Perbarui informasi data pasien.
            </p>

          </div>

          <a
            href="index.php"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 bg-white text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">
            ← Kembali
          </a>

        </div>


        <!-- ERROR -->
        <?php if (!empty($errors)): ?>

          <div class="mb-6 bg-white border border-gray-300 rounded-2xl p-5">

            <div class="flex items-start gap-3">

              <div class="w-9 h-9 flex-shrink-0 rounded-xl bg-black text-white flex items-center justify-center font-bold">
                !
              </div>

              <div>

                <h3 class="text-sm font-semibold text-gray-900">
                  Data belum dapat diperbarui
                </h3>

                <ul class="mt-2 space-y-1">

                  <?php foreach ($errors as $error): ?>

                    <li class="text-sm text-gray-500">
                      • <?= htmlspecialchars($error) ?>
                    </li>

                  <?php endforeach; ?>

                </ul>

              </div>

            </div>

          </div>

        <?php endif; ?>


        <form
          method="POST"
          action=""
          class="space-y-6">

          <!-- IDENTITAS -->
          <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200">

              <h2 class="font-semibold text-gray-900">
                Identitas Pasien
              </h2>

              <p class="text-sm text-gray-500 mt-1">
                Informasi dasar pasien.
              </p>

            </div>


            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

              <!-- NO RM -->
              <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Nomor Rekam Medis
                </label>

                <input
                  type="text"
                  value="<?= htmlspecialchars($pasien['no_rm']) ?>"
                  disabled
                  class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-500">

                <p class="text-xs text-gray-400 mt-2">
                  Nomor RM tidak dapat diubah.
                </p>

              </div>


              <!-- NIK -->
              <div>

                <label
                  for="nik"
                  class="block text-sm font-medium text-gray-700 mb-2">
                  NIK
                </label>

                <input
                  type="text"
                  id="nik"
                  name="nik"
                  maxlength="16"
                  inputmode="numeric"
                  value="<?= htmlspecialchars($pasien['nik'] ?? '') ?>"
                  placeholder="Masukkan 16 digit NIK"
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

              </div>


              <!-- NAMA -->
              <div class="md:col-span-2">

                <label
                  for="nama_pasien"
                  class="block text-sm font-medium text-gray-700 mb-2">
                  Nama Pasien
                  <span class="text-black">*</span>
                </label>

                <input
                  type="text"
                  id="nama_pasien"
                  name="nama_pasien"
                  required
                  value="<?= htmlspecialchars($pasien['nama_pasien']) ?>"
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

              </div>


              <!-- TEMPAT LAHIR -->
              <div>

                <label
                  for="tempat_lahir"
                  class="block text-sm font-medium text-gray-700 mb-2">
                  Tempat Lahir
                </label>

                <input
                  type="text"
                  id="tempat_lahir"
                  name="tempat_lahir"
                  value="<?= htmlspecialchars($pasien['tempat_lahir'] ?? '') ?>"
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

              </div>


              <!-- TANGGAL LAHIR -->
              <div>

                <label
                  for="tanggal_lahir"
                  class="block text-sm font-medium text-gray-700 mb-2">
                  Tanggal Lahir
                  <span class="text-black">*</span>
                </label>

                <input
                  type="date"
                  id="tanggal_lahir"
                  name="tanggal_lahir"
                  required
                  value="<?= htmlspecialchars($pasien['tanggal_lahir'] ?? '') ?>"
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

              </div>


              <!-- JENIS KELAMIN -->
              <div>

                <label
                  for="jenis_kelamin"
                  class="block text-sm font-medium text-gray-700 mb-2">
                  Jenis Kelamin
                  <span class="text-black">*</span>
                </label>

                <select
                  id="jenis_kelamin"
                  name="jenis_kelamin"
                  required
                  class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

                  <option value="">
                    -- Pilih Jenis Kelamin --
                  </option>

                  <option
                    value="L"
                    <?= $pasien['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>
                    Laki-laki
                  </option>

                  <option
                    value="P"
                    <?= $pasien['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>
                    Perempuan
                  </option>

                </select>

              </div>


              <!-- STATUS PERKAWINAN -->
              <div>

                <label
                  for="status_perkawinan"
                  class="block text-sm font-medium text-gray-700 mb-2">
                  Status Perkawinan
                </label>

                <select
                  id="status_perkawinan"
                  name="status_perkawinan"
                  class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

                  <option value="">
                    -- Pilih Status --
                  </option>

                  <option
                    value="Belum Menikah"
                    <?= $pasien['status_perkawinan'] === 'Belum Menikah' ? 'selected' : '' ?>>
                    Belum Menikah
                  </option>

                  <option
                    value="Menikah"
                    <?= $pasien['status_perkawinan'] === 'Menikah' ? 'selected' : '' ?>>
                    Menikah
                  </option>

                  <option
                    value="Cerai Hidup"
                    <?= $pasien['status_perkawinan'] === 'Cerai Hidup' ? 'selected' : '' ?>>
                    Cerai Hidup
                  </option>

                  <option
                    value="Cerai Mati"
                    <?= $pasien['status_perkawinan'] === 'Cerai Mati' ? 'selected' : '' ?>>
                    Cerai Mati
                  </option>

                </select>

              </div>

            </div>

          </div>


          <!-- KONTAK -->
          <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200">

              <h2 class="font-semibold text-gray-900">
                Informasi Kontak
              </h2>

              <p class="text-sm text-gray-500 mt-1">
                Informasi alamat dan kontak pasien.
              </p>

            </div>


            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

              <!-- NO HP -->
              <div>

                <label
                  for="no_hp"
                  class="block text-sm font-medium text-gray-700 mb-2">
                  Nomor HP
                </label>

                <input
                  type="text"
                  id="no_hp"
                  name="no_hp"
                  value="<?= htmlspecialchars($pasien['no_hp'] ?? '') ?>"
                  inputmode="tel"
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

              </div>


              <!-- PEKERJAAN -->
              <div>

                <label
                  for="pekerjaan"
                  class="block text-sm font-medium text-gray-700 mb-2">
                  Pekerjaan
                </label>

                <input
                  type="text"
                  id="pekerjaan"
                  name="pekerjaan"
                  value="<?= htmlspecialchars($pasien['pekerjaan'] ?? '') ?>"
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

              </div>


              <!-- ALAMAT -->
              <div class="md:col-span-2">

                <label
                  for="alamat"
                  class="block text-sm font-medium text-gray-700 mb-2">
                  Alamat
                </label>

                <textarea
                  id="alamat"
                  name="alamat"
                  rows="4"
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm resize-none focus:outline-none focus:ring-2 focus:ring-black focus:border-black"><?= htmlspecialchars($pasien['alamat'] ?? '') ?></textarea>

              </div>


              <!-- NAMA IBU -->
              <div class="md:col-span-2">

                <label
                  for="nama_ibu"
                  class="block text-sm font-medium text-gray-700 mb-2">
                  Nama Ibu Kandung
                </label>

                <input
                  type="text"
                  id="nama_ibu"
                  name="nama_ibu"
                  value="<?= htmlspecialchars($pasien['nama_ibu'] ?? '') ?>"
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

              </div>

            </div>

          </div>


          <!-- BUTTON -->
          <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

            <a
              href="index.php"
              class="px-5 py-3 bg-white border border-gray-200 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition text-center">
              Batal
            </a>

            <button
              type="submit"
              class="px-6 py-3 bg-black text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition">
              Simpan Perubahan
            </button>

          </div>

        </form>

      </div>

      <?php require_once '../../includes/footer.php'; ?>

    </main>

  </div>

</div>