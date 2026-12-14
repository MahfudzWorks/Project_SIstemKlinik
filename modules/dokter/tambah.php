<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('admin');

$pageTitle = 'Tambah Dokter';

$error = '';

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


/*
|--------------------------------------------------------------------------
| Proses Form
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $namaDokter   = trim($_POST['nama_dokter'] ?? '');
  $noSip        = trim($_POST['no_sip'] ?? '');
  $jenisKelamin = trim($_POST['jenis_kelamin'] ?? '');
  $noHp         = trim($_POST['no_hp'] ?? '');
  $idPoli       = (int) ($_POST['id_poli'] ?? 0);
  $status       = trim($_POST['status'] ?? 'aktif');


  /*
    |--------------------------------------------------------------------------
    | Validasi
    |--------------------------------------------------------------------------
    */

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
                    LIMIT 1
                ");

        $stmtSip->bind_param('s', $noSip);
        $stmtSip->execute();

        $resultSip = $stmtSip->get_result();

        if ($resultSip->num_rows > 0) {
          $error = 'Nomor SIP sudah digunakan oleh dokter lain.';
        }
      }


      /*
            |--------------------------------------------------------------------------
            | Simpan Data
            |--------------------------------------------------------------------------
            */

      if ($error === '') {

        $stmt = $conn->prepare("
                    INSERT INTO dokter
                    (
                        nama_dokter,
                        no_sip,
                        jenis_kelamin,
                        no_hp,
                        id_poli,
                        status
                    )
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

        $stmt->bind_param(
          'ssssis',
          $namaDokter,
          $noSip,
          $jenisKelamin,
          $noHp,
          $idPoli,
          $status
        );

        if ($stmt->execute()) {

          header('Location: index.php?success=' . urlencode('Dokter berhasil ditambahkan.'));
          exit;
        } else {

          $error = 'Data dokter gagal disimpan: ' . $stmt->error;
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

        <!-- Header -->

        <div class="mb-6">

          <a
            href="index.php"
            class="inline-flex items-center text-sm text-gray-500 hover:text-black transition mb-3">
            ← Kembali ke Data Dokter
          </a>

          <h1 class="text-2xl font-bold">
            Tambah Dokter
          </h1>

          <p class="text-sm text-gray-500 mt-1">
            Tambahkan data dokter baru ke dalam sistem klinik.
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
                Informasi Dokter
              </h2>

              <p class="text-xs text-gray-500 mt-1">
                Isi data dokter dengan lengkap.
              </p>

            </div>


            <form method="POST">

              <div class="p-6 space-y-5">


                <!-- Nama Dokter -->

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
                    value="<?= htmlspecialchars($_POST['nama_dokter'] ?? '') ?>"
                    placeholder="Contoh: dr. Ahmad Fauzi"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-black transition">

                </div>


                <!-- No SIP -->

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
                    value="<?= htmlspecialchars($_POST['no_sip'] ?? '') ?>"
                    placeholder="Contoh: SIP-001/2026"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-black transition">

                  <p class="text-xs text-gray-400 mt-2">
                    Nomor SIP bersifat opsional.
                  </p>

                </div>


                <!-- Jenis Kelamin -->

                <div>

                  <label
                    for="jenis_kelamin"
                    class="block text-sm font-medium mb-2">
                    Jenis Kelamin
                    <span class="text-red-500">*</span>
                  </label>

                  <select
                    id="jenis_kelamin"
                    name="jenis_kelamin"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white outline-none focus:border-black transition">

                    <option value="">
                      -- Pilih Jenis Kelamin --
                    </option>

                    <option
                      value="Laki-laki"
                      <?= (($_POST['jenis_kelamin'] ?? '') === 'Laki-laki') ? 'selected' : '' ?>>
                      Laki-laki
                    </option>

                    <option
                      value="Perempuan"
                      <?= (($_POST['jenis_kelamin'] ?? '') === 'Perempuan') ? 'selected' : '' ?>>
                      Perempuan
                    </option>

                  </select>

                </div>


                <!-- No HP -->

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
                    value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>"
                    placeholder="Contoh: 081234567890"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-black transition">

                </div>


                <!-- Poli -->

                <div>

                  <label
                    for="id_poli"
                    class="block text-sm font-medium mb-2">
                    Poli
                    <span class="text-red-500">*</span>
                  </label>

                  <select
                    id="id_poli"
                    name="id_poli"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white outline-none focus:border-black transition">

                    <option value="">
                      -- Pilih Poli --
                    </option>

                    <?php while ($poli = $poliResult->fetch_assoc()): ?>

                      <option
                        value="<?= $poli['id_poli'] ?>"
                        <?= ((int) ($_POST['id_poli'] ?? 0) === (int) $poli['id_poli']) ? 'selected' : '' ?>>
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


              <!-- Footer Form -->

              <div class="px-6 py-5 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-end gap-3">

                <a
                  href="index.php"
                  class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-medium text-center hover:bg-gray-100 transition">
                  Batal
                </a>

                <button
                  type="submit"
                  class="px-5 py-2.5 rounded-xl bg-black text-white text-sm font-medium hover:bg-gray-800 transition">
                  Simpan Dokter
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