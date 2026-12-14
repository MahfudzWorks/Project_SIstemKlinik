<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('pendaftaran');

$pageTitle = 'Pendaftaran Baru';

$error = '';

/*
|--------------------------------------------------------------------------
| Ambil Data Pasien
|--------------------------------------------------------------------------
*/

$queryPasien = $conn->query("
    SELECT
        id_pasien,
        no_rm,
        nama_pasien
    FROM pasien
    ORDER BY nama_pasien ASC
");


/*
|--------------------------------------------------------------------------
| Ambil Data Poli Aktif
|--------------------------------------------------------------------------
*/

$queryPoli = $conn->query("
    SELECT
        id_poli,
        nama_poli
    FROM poli
    WHERE status = 'aktif'
    ORDER BY nama_poli ASC
");


/*
|--------------------------------------------------------------------------
| Proses Pendaftaran
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $idPasien = (int) ($_POST['id_pasien'] ?? 0);
  $idPoli = (int) ($_POST['id_poli'] ?? 0);
  $idDokter = (int) ($_POST['id_dokter'] ?? 0);

  $jenisKunjungan = trim($_POST['jenis_kunjungan'] ?? '');
  $keluhanAwal = trim($_POST['keluhan_awal'] ?? '');


  /*
    |--------------------------------------------------------------------------
    | Validasi
    |--------------------------------------------------------------------------
    */

  if ($idPasien <= 0) {

    $error = 'Silakan pilih pasien.';
  } elseif ($idPoli <= 0) {

    $error = 'Silakan pilih poli.';
  } elseif ($idDokter <= 0) {

    $error = 'Silakan pilih dokter.';
  } elseif ($jenisKunjungan === '') {

    $error = 'Silakan pilih jenis kunjungan.';
  } else {

    /*
        |--------------------------------------------------------------------------
        | Cek Pasien
        |--------------------------------------------------------------------------
        */

    $stmtPasien = $conn->prepare("
            SELECT id_pasien
            FROM pasien
            WHERE id_pasien = ?
            LIMIT 1
        ");

    $stmtPasien->bind_param('i', $idPasien);
    $stmtPasien->execute();

    $resultPasien = $stmtPasien->get_result();


    if ($resultPasien->num_rows === 0) {

      $error = 'Data pasien tidak ditemukan.';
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

        $error = 'Poli tidak ditemukan atau tidak aktif.';
      } else {

        /*
                |--------------------------------------------------------------------------
                | Cek Dokter
                |--------------------------------------------------------------------------
                */

        $stmtDokter = $conn->prepare("
                    SELECT id_dokter
                    FROM dokter
                    WHERE id_dokter = ?
                    AND id_poli = ?
                    AND status = 'aktif'
                    LIMIT 1
                ");

        $stmtDokter->bind_param(
          'ii',
          $idDokter,
          $idPoli
        );

        $stmtDokter->execute();

        $resultDokter = $stmtDokter->get_result();


        if ($resultDokter->num_rows === 0) {

          $error = 'Dokter tidak sesuai dengan poli yang dipilih.';
        } else {

          /*
                    |--------------------------------------------------------------------------
                    | Cek Pasien Sudah Terdaftar Hari Ini
                    |--------------------------------------------------------------------------
                    */

          $stmtExisting = $conn->prepare("
                        SELECT id_kunjungan
                        FROM kunjungan
                        WHERE id_pasien = ?
                        AND DATE(tanggal_kunjungan) = CURDATE()
                        AND status != 'Batal'
                        LIMIT 1
                    ");

          $stmtExisting->bind_param(
            'i',
            $idPasien
          );

          $stmtExisting->execute();

          $resultExisting = $stmtExisting->get_result();


          if ($resultExisting->num_rows > 0) {

            $error = 'Pasien tersebut sudah memiliki pendaftaran aktif hari ini.';
          } else {

            /*
                        |--------------------------------------------------------------------------
                        | Buat Nomor Antrian
                        |--------------------------------------------------------------------------
                        */

            $stmtAntrian = $conn->query("
                            SELECT
                                MAX(CAST(no_antrian AS UNSIGNED)) AS nomor_terakhir
                            FROM kunjungan
                            WHERE DATE(tanggal_kunjungan) = CURDATE()
                        ");

            $dataAntrian = $stmtAntrian->fetch_assoc();

            $nomorTerakhir =
              (int) ($dataAntrian['nomor_terakhir'] ?? 0);

            $noAntrian = $nomorTerakhir + 1;


            /*
                        |--------------------------------------------------------------------------
                        | Simpan Kunjungan
                        |--------------------------------------------------------------------------
                        */

            $stmtInsert = $conn->prepare("
                            INSERT INTO kunjungan
                            (
                                id_pasien,
                                id_poli,
                                id_dokter,
                                tanggal_kunjungan,
                                no_antrian,
                                jenis_kunjungan,
                                keluhan_awal,
                                status
                            )
                            VALUES
                            (
                                ?,
                                ?,
                                ?,
                                NOW(),
                                ?,
                                ?,
                                ?,
                                'Menunggu'
                            )
                        ");

            $stmtInsert->bind_param(
              'iiisss',
              $idPasien,
              $idPoli,
              $idDokter,
              $noAntrian,
              $jenisKunjungan,
              $keluhanAwal
            );


            if ($stmtInsert->execute()) {

              $idKunjungan =
                $conn->insert_id;

              header(
                'Location: detail.php?id='
                  . $idKunjungan
              );

              exit;
            } else {

              $error =
                'Pendaftaran gagal disimpan.';
            }
          }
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

    <!-- Sidebar -->
    <?php require_once '../../includes/sidebar.php'; ?>


    <!-- Main -->
    <main class="flex-1 min-w-0">

      <!-- Navbar -->
      <?php require_once '../../includes/navbar.php'; ?>


      <div class="p-6">

        <!-- Header -->
        <div class="mb-6">

          <a
            href="index.php"
            class="text-sm text-gray-500 hover:text-black transition">
            ← Kembali ke Pendaftaran
          </a>

          <h1 class="text-2xl font-bold mt-3">
            Pendaftaran Baru
          </h1>

          <p class="text-sm text-gray-500 mt-1">
            Daftarkan pasien untuk melakukan kunjungan hari ini.
          </p>

        </div>


        <!-- Error -->
        <?php if ($error !== ''): ?>

          <div class="mb-6 border border-gray-300 bg-gray-50 rounded-xl px-4 py-3 text-sm text-gray-700">

            <?= htmlspecialchars($error) ?>

          </div>

        <?php endif; ?>


        <!-- Form -->
        <div class="max-w-4xl border border-gray-200 rounded-2xl bg-white">

          <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="font-semibold">
              Form Pendaftaran
            </h2>

            <p class="text-xs text-gray-500 mt-1">
              Lengkapi data kunjungan pasien.
            </p>

          </div>


          <form method="POST" class="p-6">


            <!-- Pasien -->
            <div class="mb-6">

              <label class="block text-sm font-medium mb-2">
                Pasien
              </label>

              <select
                name="id_pasien"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black">

                <option value="">
                  -- Pilih Pasien --
                </option>

                <?php while ($pasien = $queryPasien->fetch_assoc()): ?>

                  <option
                    value="<?= $pasien['id_pasien'] ?>"
                    <?= (
                      (int)($_POST['id_pasien'] ?? 0)
                      === (int)$pasien['id_pasien']
                    )
                      ? 'selected'
                      : ''
                    ?>>

                    <?= htmlspecialchars($pasien['no_rm']) ?>
                    -
                    <?= htmlspecialchars($pasien['nama_pasien']) ?>

                  </option>

                <?php endwhile; ?>

              </select>

              <p class="text-xs text-gray-400 mt-2">
                Pasien harus sudah terdaftar pada data pasien.
              </p>

            </div>


            <!-- Poli & Dokter -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">


              <!-- Poli -->
              <div>

                <label class="block text-sm font-medium mb-2">
                  Poli
                </label>

                <select
                  name="id_poli"
                  id="id_poli"
                  required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black">

                  <option value="">
                    -- Pilih Poli --
                  </option>

                  <?php while ($poli = $queryPoli->fetch_assoc()): ?>

                    <option
                      value="<?= $poli['id_poli'] ?>"
                      <?= (
                        (int)($_POST['id_poli'] ?? 0)
                        === (int)$poli['id_poli']
                      )
                        ? 'selected'
                        : ''
                      ?>>

                      <?= htmlspecialchars($poli['nama_poli']) ?>

                    </option>

                  <?php endwhile; ?>

                </select>

              </div>


              <!-- Dokter -->
              <div>

                <label class="block text-sm font-medium mb-2">
                  Dokter
                </label>

                <select
                  name="id_dokter"
                  id="id_dokter"
                  required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black">

                  <option value="">
                    -- Pilih Poli Terlebih Dahulu --
                  </option>

                </select>

              </div>

            </div>


            <!-- Jenis Kunjungan -->
            <div class="mb-6">

              <label class="block text-sm font-medium mb-2">
                Jenis Kunjungan
              </label>

              <select
                name="jenis_kunjungan"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black">

                <option value="">
                  -- Pilih Jenis Kunjungan --
                </option>

                <option
                  value="Baru"
                  <?= ($_POST['jenis_kunjungan'] ?? '') === 'Baru'
                    ? 'selected'
                    : ''
                  ?>>
                  Kunjungan Baru
                </option>

                <option
                  value="Lama"
                  <?= ($_POST['jenis_kunjungan'] ?? '') === 'Lama'
                    ? 'selected'
                    : ''
                  ?>>
                  Kunjungan Lama
                </option>

              </select>

            </div>


            <!-- Keluhan -->
            <div class="mb-6">

              <label class="block text-sm font-medium mb-2">
                Keluhan Awal
              </label>

              <textarea
                name="keluhan_awal"
                rows="4"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-black resize-none"
                placeholder="Masukkan keluhan awal pasien jika ada..."><?= htmlspecialchars($_POST['keluhan_awal'] ?? '') ?></textarea>

              <p class="text-xs text-gray-400 mt-2">
                Keluhan ini akan menjadi informasi awal bagi petugas medis.
              </p>

            </div>


            <!-- Info -->
            <div class="border border-gray-200 bg-gray-50 rounded-xl p-4 mb-6">

              <p class="text-sm font-medium">
                Informasi
              </p>

              <ul class="mt-2 text-xs text-gray-500 space-y-1">

                <li>
                  • Nomor antrian akan dibuat otomatis.
                </li>

                <li>
                  • Status awal pendaftaran adalah <strong>Menunggu</strong>.
                </li>

                <li>
                  • Satu pasien tidak dapat memiliki lebih dari satu pendaftaran aktif dalam satu hari.
                </li>

              </ul>

            </div>


            <!-- Tombol -->
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-6 border-t border-gray-200">

              <a
                href="index.php"
                class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-center hover:bg-gray-100 transition">
                Batal
              </a>

              <button
                type="submit"
                class="px-5 py-2.5 bg-black text-white rounded-lg text-sm font-medium hover:bg-gray-800 transition">
                Simpan Pendaftaran
              </button>

            </div>

          </form>

        </div>

      </div>


      <?php require_once '../../includes/footer.php'; ?>

    </main>

  </div>


  <!-- AJAX Dokter berdasarkan Poli -->
  <script>
    document.getElementById('id_poli').addEventListener('change', function() {

      const idPoli = this.value;

      const dokterSelect =
        document.getElementById('id_dokter');

      dokterSelect.innerHTML =
        '<option value="">Memuat dokter...</option>';

      if (!idPoli) {

        dokterSelect.innerHTML =
          '<option value="">-- Pilih Poli Terlebih Dahulu --</option>';

        return;
      }


      fetch('get_dokter.php?id_poli=' + idPoli)

        .then(response => response.json())

        .then(data => {

          dokterSelect.innerHTML =
            '<option value="">-- Pilih Dokter --</option>';


          if (data.length === 0) {

            dokterSelect.innerHTML =
              '<option value="">Tidak ada dokter tersedia</option>';

            return;
          }


          data.forEach(dokter => {

            const option =
              document.createElement('option');

            option.value =
              dokter.id_dokter;

            option.textContent =
              dokter.nama_dokter;

            dokterSelect.appendChild(option);

          });

        })

        .catch(error => {

          dokterSelect.innerHTML =
            '<option value="">Gagal memuat dokter</option>';

          console.error(error);

        });

    });
  </script>

</body>

</html>