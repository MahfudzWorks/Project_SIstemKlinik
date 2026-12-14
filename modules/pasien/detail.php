<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Detail Pasien';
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
        nama_ibu,
        created_at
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
// HITUNG TOTAL KUNJUNGAN
// ============================================================

$stmtTotal = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE id_pasien = ?
");

$stmtTotal->bind_param('i', $idPasien);
$stmtTotal->execute();

$resultTotal = $stmtTotal->get_result();
$dataTotal = $resultTotal->fetch_assoc();

$totalKunjungan = (int) $dataTotal['total'];

$stmtTotal->close();


// ============================================================
// HITUNG KUNJUNGAN SELESAI
// ============================================================

$stmtSelesai = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM kunjungan
    WHERE id_pasien = ?
    AND status = 'Selesai'
");

$stmtSelesai->bind_param('i', $idPasien);
$stmtSelesai->execute();

$resultSelesai = $stmtSelesai->get_result();
$dataSelesai = $resultSelesai->fetch_assoc();

$totalSelesai = (int) $dataSelesai['total'];

$stmtSelesai->close();


// ============================================================
// RIWAYAT KUNJUNGAN
// ============================================================

$stmtRiwayat = $conn->prepare("
    SELECT
        k.id_kunjungan,
        k.tanggal_kunjungan,
        k.no_antrian,
        k.jenis_kunjungan,
        k.keluhan_awal,
        k.status,

        p.nama_poli,

        d.nama_dokter

    FROM kunjungan k

    LEFT JOIN poli p
        ON k.id_poli = p.id_poli

    LEFT JOIN dokter d
        ON k.id_dokter = d.id_dokter

    WHERE k.id_pasien = ?

    ORDER BY
        k.tanggal_kunjungan DESC,
        k.id_kunjungan DESC
");

$stmtRiwayat->bind_param('i', $idPasien);
$stmtRiwayat->execute();

$riwayat = $stmtRiwayat->get_result();

?>

<?php require_once '../../includes/header.php'; ?>

<div class="min-h-screen bg-gray-50">

  <?php require_once '../../includes/navbar.php'; ?>

  <div class="flex">

    <?php require_once '../../includes/sidebar.php'; ?>

    <main class="flex-1 min-w-0">

      <div class="p-6 lg:p-8">

        <!-- ================================================= -->
        <!-- HEADER -->
        <!-- ================================================= -->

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
                Detail Pasien
              </span>

            </div>

            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">
              Detail Pasien
            </h1>

            <p class="text-sm text-gray-500 mt-2">
              Informasi lengkap dan riwayat kunjungan pasien.
            </p>

          </div>


          <div class="flex flex-wrap gap-2">

            <a
              href="index.php"
              class="inline-flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 bg-white text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">
              ← Kembali
            </a>

            <a
              href="edit.php?id=<?= $pasien['id_pasien'] ?>"
              class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-black text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition">
              Edit Pasien
            </a>

          </div>

        </div>


        <!-- ================================================= -->
        <!-- IDENTITAS UTAMA -->
        <!-- ================================================= -->

        <div class="bg-black text-white rounded-2xl overflow-hidden mb-6">

          <div class="p-6 lg:p-8">

            <div class="flex flex-col md:flex-row md:items-center gap-5">

              <!-- AVATAR -->

              <div class="w-20 h-20 flex-shrink-0 rounded-2xl bg-white text-black flex items-center justify-center text-3xl font-bold">

                <?= strtoupper(
                  substr(
                    $pasien['nama_pasien'],
                    0,
                    1
                  )
                ) ?>

              </div>


              <!-- DATA UTAMA -->

              <div class="flex-1">

                <div class="flex flex-wrap items-center gap-3">

                  <h2 class="text-2xl font-bold">
                    <?= htmlspecialchars($pasien['nama_pasien']) ?>
                  </h2>

                  <?php if ($pasien['jenis_kelamin'] === 'L'): ?>

                    <span class="px-3 py-1 rounded-full bg-white/10 text-xs">
                      Laki-laki
                    </span>

                  <?php elseif ($pasien['jenis_kelamin'] === 'P'): ?>

                    <span class="px-3 py-1 rounded-full bg-white/10 text-xs">
                      Perempuan
                    </span>

                  <?php endif; ?>

                </div>


                <div class="flex flex-wrap gap-x-6 gap-y-2 mt-3 text-sm text-gray-300">

                  <span>
                    No. RM:
                    <strong class="text-white">
                      <?= htmlspecialchars($pasien['no_rm']) ?>
                    </strong>
                  </span>

                  <?php if (!empty($pasien['nik'])): ?>

                    <span>
                      NIK:
                      <strong class="text-white">
                        <?= htmlspecialchars($pasien['nik']) ?>
                      </strong>
                    </span>

                  <?php endif; ?>

                </div>

              </div>

            </div>

          </div>

        </div>


        <!-- ================================================= -->
        <!-- STATISTIK -->
        <!-- ================================================= -->

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">

          <!-- TOTAL KUNJUNGAN -->

          <div class="bg-white border border-gray-200 rounded-2xl p-5">

            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">
              Total Kunjungan
            </p>

            <div class="flex items-end justify-between mt-3">

              <p class="text-3xl font-bold text-gray-900">
                <?= number_format($totalKunjungan) ?>
              </p>

              <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center">

                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="w-5 h-5 text-gray-600"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="2">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                </svg>

              </div>

            </div>

          </div>


          <!-- SELESAI -->

          <div class="bg-white border border-gray-200 rounded-2xl p-5">

            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">
              Kunjungan Selesai
            </p>

            <div class="flex items-end justify-between mt-3">

              <p class="text-3xl font-bold text-gray-900">
                <?= number_format($totalSelesai) ?>
              </p>

              <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center">

                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="w-5 h-5 text-gray-600"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="2">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M5 13l4 4L19 7" />

                </svg>

              </div>

            </div>

          </div>


          <!-- STATUS DATA -->

          <div class="bg-white border border-gray-200 rounded-2xl p-5">

            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">
              Status Data
            </p>

            <div class="flex items-end justify-between mt-3">

              <p class="text-xl font-bold text-gray-900">
                Terdaftar
              </p>

              <div class="w-10 h-10 rounded-xl bg-black text-white flex items-center justify-center">

                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="w-5 h-5"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="2">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M5 13l4 4L19 7" />

                </svg>

              </div>

            </div>

          </div>

        </div>


        <!-- ================================================= -->
        <!-- INFORMASI PASIEN -->
        <!-- ================================================= -->

        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden mb-6">

          <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="font-semibold text-gray-900">
              Informasi Pasien
            </h2>

            <p class="text-sm text-gray-500 mt-1">
              Data identitas dan informasi pribadi pasien.
            </p>

          </div>


          <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-6">

            <!-- NAMA -->

            <div>

              <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">
                Nama Pasien
              </p>

              <p class="text-sm font-semibold text-gray-900">
                <?= htmlspecialchars($pasien['nama_pasien']) ?>
              </p>

            </div>


            <!-- NO RM -->

            <div>

              <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">
                Nomor Rekam Medis
              </p>

              <p class="text-sm font-semibold text-gray-900">
                <?= htmlspecialchars($pasien['no_rm']) ?>
              </p>

            </div>


            <!-- NIK -->

            <div>

              <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">
                NIK
              </p>

              <p class="text-sm font-semibold text-gray-900">
                <?= !empty($pasien['nik'])
                  ? htmlspecialchars($pasien['nik'])
                  : '-' ?>
              </p>

            </div>


            <!-- TEMPAT LAHIR -->

            <div>

              <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">
                Tempat Lahir
              </p>

              <p class="text-sm font-semibold text-gray-900">
                <?= !empty($pasien['tempat_lahir'])
                  ? htmlspecialchars($pasien['tempat_lahir'])
                  : '-' ?>
              </p>

            </div>


            <!-- TANGGAL LAHIR -->

            <div>

              <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">
                Tanggal Lahir
              </p>

              <p class="text-sm font-semibold text-gray-900">

                <?php if (!empty($pasien['tanggal_lahir'])): ?>

                  <?= date(
                    'd F Y',
                    strtotime($pasien['tanggal_lahir'])
                  ) ?>

                <?php else: ?>

                  -

                <?php endif; ?>

              </p>

            </div>


            <!-- JENIS KELAMIN -->

            <div>

              <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">
                Jenis Kelamin
              </p>

              <p class="text-sm font-semibold text-gray-900">

                <?php

                if ($pasien['jenis_kelamin'] === 'L') {
                  echo 'Laki-laki';
                } elseif ($pasien['jenis_kelamin'] === 'P') {
                  echo 'Perempuan';
                } else {
                  echo '-';
                }

                ?>

              </p>

            </div>


            <!-- STATUS PERKAWINAN -->

            <div>

              <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">
                Status Perkawinan
              </p>

              <p class="text-sm font-semibold text-gray-900">
                <?= !empty($pasien['status_perkawinan'])
                  ? htmlspecialchars($pasien['status_perkawinan'])
                  : '-' ?>
              </p>

            </div>


            <!-- PEKERJAAN -->

            <div>

              <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">
                Pekerjaan
              </p>

              <p class="text-sm font-semibold text-gray-900">
                <?= !empty($pasien['pekerjaan'])
                  ? htmlspecialchars($pasien['pekerjaan'])
                  : '-' ?>
              </p>

            </div>


            <!-- NO HP -->

            <div>

              <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">
                Nomor HP
              </p>

              <p class="text-sm font-semibold text-gray-900">
                <?= !empty($pasien['no_hp'])
                  ? htmlspecialchars($pasien['no_hp'])
                  : '-' ?>
              </p>

            </div>


            <!-- NAMA IBU -->

            <div class="md:col-span-2 lg:col-span-3">

              <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">
                Nama Ibu Kandung
              </p>

              <p class="text-sm font-semibold text-gray-900">
                <?= !empty($pasien['nama_ibu'])
                  ? htmlspecialchars($pasien['nama_ibu'])
                  : '-' ?>
              </p>

            </div>


            <!-- ALAMAT -->

            <div class="md:col-span-2 lg:col-span-3">

              <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">
                Alamat
              </p>

              <p class="text-sm font-semibold text-gray-900 leading-relaxed">
                <?= !empty($pasien['alamat'])
                  ? nl2br(htmlspecialchars($pasien['alamat']))
                  : '-' ?>
              </p>

            </div>

          </div>

        </div>


        <!-- ================================================= -->
        <!-- RIWAYAT KUNJUNGAN -->
        <!-- ================================================= -->

        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

          <div class="px-6 py-5 border-b border-gray-200">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

              <div>

                <h2 class="font-semibold text-gray-900">
                  Riwayat Kunjungan
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                  Daftar kunjungan pasien ke klinik.
                </p>

              </div>

              <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold">
                <?= number_format($totalKunjungan) ?> Kunjungan
              </span>

            </div>

          </div>


          <div class="overflow-x-auto">

            <table class="w-full text-sm">

              <thead class="bg-gray-50 border-b border-gray-200">

                <tr>

                  <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Tanggal
                  </th>

                  <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Poli
                  </th>

                  <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Dokter
                  </th>

                  <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Jenis
                  </th>

                  <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Keluhan
                  </th>

                  <th class="px-5 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Status
                  </th>

                  <th class="px-5 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Aksi
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-100">

                <?php if ($riwayat->num_rows > 0): ?>

                  <?php while ($kunjungan = $riwayat->fetch_assoc()): ?>

                    <tr class="hover:bg-gray-50 transition">

                      <!-- TANGGAL -->

                      <td class="px-5 py-4 whitespace-nowrap">

                        <p class="font-medium text-gray-900">

                          <?= date(
                            'd/m/Y',
                            strtotime(
                              $kunjungan['tanggal_kunjungan']
                            )
                          ) ?>

                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                          Antrian:
                          <?= htmlspecialchars(
                            $kunjungan['no_antrian']
                          ) ?>
                        </p>

                      </td>


                      <!-- POLI -->

                      <td class="px-5 py-4">

                        <p class="font-medium text-gray-900">
                          <?= !empty($kunjungan['nama_poli'])
                            ? htmlspecialchars($kunjungan['nama_poli'])
                            : '-' ?>
                        </p>

                      </td>


                      <!-- DOKTER -->

                      <td class="px-5 py-4 text-gray-600">

                        <?= !empty($kunjungan['nama_dokter'])
                          ? htmlspecialchars($kunjungan['nama_dokter'])
                          : '-' ?>

                      </td>


                      <!-- JENIS -->

                      <td class="px-5 py-4 text-gray-600">

                        <?= !empty($kunjungan['jenis_kunjungan'])
                          ? htmlspecialchars($kunjungan['jenis_kunjungan'])
                          : '-' ?>

                      </td>


                      <!-- KELUHAN -->

                      <td class="px-5 py-4 max-w-xs">

                        <p
                          class="text-gray-600 truncate"
                          title="<?= htmlspecialchars($kunjungan['keluhan_awal'] ?? '') ?>">

                          <?= !empty($kunjungan['keluhan_awal'])
                            ? htmlspecialchars($kunjungan['keluhan_awal'])
                            : '-' ?>

                        </p>

                      </td>


                      <!-- STATUS -->

                      <td class="px-5 py-4 text-center">

                        <?php

                        $status = $kunjungan['status'];

                        $statusClass = 'bg-gray-100 text-gray-600';

                        if ($status === 'Menunggu') {
                          $statusClass = 'bg-gray-100 text-gray-700';
                        } elseif ($status === 'Dipanggil') {
                          $statusClass = 'bg-black text-white';
                        } elseif ($status === 'Diperiksa') {
                          $statusClass = 'bg-gray-200 text-gray-800';
                        } elseif ($status === 'Selesai') {
                          $statusClass = 'bg-black text-white';
                        } elseif ($status === 'Batal') {
                          $statusClass = 'bg-gray-100 text-gray-400 line-through';
                        }

                        ?>

                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold <?= $statusClass ?>">
                          <?= htmlspecialchars($status) ?>
                        </span>

                      </td>


                      <!-- AKSI -->

                      <td class="px-5 py-4 text-right">

                        <a
                          href="../pendaftaran/detail.php?id=<?= $kunjungan['id_kunjungan'] ?>"
                          class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 text-gray-600 hover:bg-black hover:text-white hover:border-black transition"
                          title="Detail Kunjungan">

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
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />

                          </svg>

                        </a>

                      </td>

                    </tr>

                  <?php endwhile; ?>

                <?php else: ?>

                  <tr>

                    <td
                      colspan="7"
                      class="px-5 py-16 text-center">

                      <div class="flex flex-col items-center">

                        <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">

                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-7 h-7 text-gray-400"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2">
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                          </svg>

                        </div>

                        <h3 class="text-sm font-semibold text-gray-900">
                          Belum ada riwayat kunjungan
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                          Pasien ini belum memiliki data kunjungan.
                        </p>

                      </div>

                    </td>

                  </tr>

                <?php endif; ?>

              </tbody>

            </table>

          </div>

        </div>

      </div>


      <?php require_once '../../includes/footer.php'; ?>

    </main>

  </div>

</div>

<?php

$stmtRiwayat->close();

?>