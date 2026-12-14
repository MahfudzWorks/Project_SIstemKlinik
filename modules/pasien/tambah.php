<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Tambah Pasien';
$basePath = '../../';


// ============================================================
// PROSES SIMPAN
// ============================================================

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

  $errors = [];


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

      $stmtCheckNik = $conn->prepare("
                SELECT id_pasien
                FROM pasien
                WHERE nik = ?
                LIMIT 1
            ");

      $stmtCheckNik->bind_param('s', $nik);
      $stmtCheckNik->execute();

      $resultNik = $stmtCheckNik->get_result();

      if ($resultNik->num_rows > 0) {
        $errors[] = 'NIK tersebut sudah terdaftar.';
      }

      $stmtCheckNik->close();
    }
  }


  // ========================================================
  // VALIDASI TANGGAL LAHIR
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
  // JIKA TIDAK ADA ERROR
  // ========================================================

  if (empty($errors)) {

    // ----------------------------------------------------
    // Generate Nomor Rekam Medis
    // Format: RM-000001
    // ----------------------------------------------------

    $resultRM = $conn->query("
            SELECT no_rm
            FROM pasien
            ORDER BY id_pasien DESC
            LIMIT 1
        ");

    $no_rm = 'RM-000001';

    if ($resultRM && $resultRM->num_rows > 0) {

      $lastData = $resultRM->fetch_assoc();

      $lastNoRM = $lastData['no_rm'];

      if (preg_match('/RM-(\d+)/', $lastNoRM, $match)) {

        $nextNumber = (int) $match[1] + 1;

        $no_rm = 'RM-' . str_pad(
          $nextNumber,
          6,
          '0',
          STR_PAD_LEFT
        );
      }
    }


    // ----------------------------------------------------
    // Simpan Data
    // ----------------------------------------------------

    $stmt = $conn->prepare("
            INSERT INTO pasien (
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
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

    if (!$stmt) {

      $errors[] = 'Gagal menyiapkan query: ' . $conn->error;
    } else {

      $stmt->bind_param(
        'sssssssssss',
        $no_rm,
        $nik,
        $nama_pasien,
        $tempat_lahir,
        $tanggal_lahir,
        $jenis_kelamin,
        $alamat,
        $no_hp,
        $pekerjaan,
        $status_perkawinan,
        $nama_ibu
      );


      if ($stmt->execute()) {

        $stmt->close();

        header(
          'Location: index.php?success=' .
            urlencode(
              'Data pasien berhasil ditambahkan. No. RM: ' . $no_rm
            )
        );

        exit;
      } else {

        $errors[] = 'Data pasien gagal disimpan: ' . $stmt->error;

        $stmt->close();
      }
    }
  }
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
                Tambah Pasien
              </span>

            </div>

            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">
              Tambah Pasien
            </h1>

            <p class="text-sm text-gray-500 mt-2">
              Tambahkan data identitas pasien baru ke dalam sistem.
            </p>

          </div>

          <a
            href="index.php"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 bg-white text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">

            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="w-4 h-4"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="2">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>

            Kembali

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
                  Data belum dapat disimpan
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


        <!-- FORM -->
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
                  value="Otomatis"
                  disabled
                  class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-400 cursor-not-allowed">

                <p class="text-xs text-gray-400 mt-2">
                  Nomor RM akan dibuat otomatis oleh sistem.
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
                  value="<?= htmlspecialchars($_POST['nik'] ?? '') ?>"
                  maxlength="16"
                  inputmode="numeric"
                  placeholder="Masukkan 16 digit NIK"
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

                <p class="text-xs text-gray-400 mt-2">
                  NIK bersifat opsional, tetapi jika diisi harus 16 digit.
                </p>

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
                  value="<?= htmlspecialchars($_POST['nama_pasien'] ?? '') ?>"
                  required
                  placeholder="Masukkan nama lengkap pasien"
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
                  value="<?= htmlspecialchars($_POST['tempat_lahir'] ?? '') ?>"
                  placeholder="Contoh: Gresik"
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
                  value="<?= htmlspecialchars($_POST['tanggal_lahir'] ?? '') ?>"
                  required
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
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

                  <option value="">
                    -- Pilih Jenis Kelamin --
                  </option>

                  <option
                    value="L"
                    <?= (($_POST['jenis_kelamin'] ?? '') === 'L') ? 'selected' : '' ?>>
                    Laki-laki
                  </option>

                  <option
                    value="P"
                    <?= (($_POST['jenis_kelamin'] ?? '') === 'P') ? 'selected' : '' ?>>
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
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

                  <option value="">
                    -- Pilih Status --
                  </option>

                  <option
                    value="Belum Menikah"
                    <?= (($_POST['status_perkawinan'] ?? '') === 'Belum Menikah') ? 'selected' : '' ?>>
                    Belum Menikah
                  </option>

                  <option
                    value="Menikah"
                    <?= (($_POST['status_perkawinan'] ?? '') === 'Menikah') ? 'selected' : '' ?>>
                    Menikah
                  </option>

                  <option
                    value="Cerai Hidup"
                    <?= (($_POST['status_perkawinan'] ?? '') === 'Cerai Hidup') ? 'selected' : '' ?>>
                    Cerai Hidup
                  </option>

                  <option
                    value="Cerai Mati"
                    <?= (($_POST['status_perkawinan'] ?? '') === 'Cerai Mati') ? 'selected' : '' ?>>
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
                  value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>"
                  inputmode="tel"
                  placeholder="Contoh: 081234567890"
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
                  value="<?= htmlspecialchars($_POST['pekerjaan'] ?? '') ?>"
                  placeholder="Contoh: Karyawan Swasta"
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
                  placeholder="Masukkan alamat lengkap pasien"
                  class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm resize-none focus:outline-none focus:ring-2 focus:ring-black focus:border-black"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>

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
                  value="<?= htmlspecialchars($_POST['nama_ibu'] ?? '') ?>"
                  placeholder="Masukkan nama ibu kandung"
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
              class="px-6 py-3 bg-black text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition inline-flex items-center justify-center gap-2">

              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M5 13l4 4L19 7" />
              </svg>

              Simpan Pasien

            </button>

          </div>

        </form>

      </div>


      <?php require_once '../../includes/footer.php'; ?>

    </main>

  </div>

</div>