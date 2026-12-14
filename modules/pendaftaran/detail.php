<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireRole('pendaftaran');

$pageTitle = 'Detail Pendaftaran';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
  header('Location: index.php');
  exit;
}


/*
|--------------------------------------------------------------------------
| Ambil Detail Kunjungan
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        k.id_kunjungan,
        k.id_pasien,
        k.id_poli,
        k.id_dokter,
        k.tanggal_kunjungan,
        k.no_antrian,
        k.jenis_kunjungan,
        k.keluhan_awal,
        k.status,
        k.created_at,

        p.no_rm,
        p.nik,
        p.nama_pasien,
        p.tempat_lahir,
        p.tanggal_lahir,
        p.jenis_kelamin,
        p.alamat,
        p.no_hp,
        p.pekerjaan,
        p.status_perkawinan,
        p.nama_ibu,

        po.nama_poli,

        d.nama_dokter,
        d.no_sip

    FROM kunjungan k

    INNER JOIN pasien p
        ON k.id_pasien = p.id_pasien

    INNER JOIN poli po
        ON k.id_poli = po.id_poli

    LEFT JOIN dokter d
        ON k.id_dokter = d.id_dokter

    WHERE k.id_kunjungan = ?

    LIMIT 1
");

$stmt->bind_param('i', $id);
$stmt->execute();

$result = $stmt->get_result();

$kunjungan = $result->fetch_assoc();


if (!$kunjungan) {
  header('Location: index.php');
  exit;
}


/*
|--------------------------------------------------------------------------
| Status
|--------------------------------------------------------------------------
*/

$status = $kunjungan['status'];

$statusClass = 'bg-gray-100 text-gray-700';

if ($status === 'Menunggu') {

  $statusClass = 'bg-gray-100 text-gray-800';
} elseif ($status === 'Dipanggil') {

  $statusClass = 'bg-black text-white';
} elseif ($status === 'Diperiksa') {

  $statusClass = 'bg-gray-800 text-white';
} elseif ($status === 'Selesai') {

  $statusClass = 'bg-gray-200 text-gray-800';
} elseif ($status === 'Batal') {

  $statusClass = 'bg-gray-100 text-gray-400';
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

          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mt-3">

            <div>

              <h1 class="text-2xl font-bold">
                Detail Pendaftaran
              </h1>

              <p class="text-sm text-gray-500 mt-1">
                Informasi lengkap kunjungan pasien.
              </p>

            </div>


            <div>

              <span class="inline-flex px-4 py-2 rounded-full text-sm font-medium <?= $statusClass ?>">
                <?= htmlspecialchars($status) ?>
              </span>

            </div>

          </div>

        </div>


        <!-- Data Kunjungan -->
        <div class="border border-gray-200 rounded-2xl overflow-hidden mb-6">

          <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="font-semibold text-lg">
              Informasi Kunjungan
            </h2>

          </div>


          <div class="p-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

              <!-- No Antrian -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  No. Antrian
                </p>

                <p class="text-xl font-bold mt-1">
                  <?= htmlspecialchars($kunjungan['no_antrian']) ?>
                </p>

              </div>


              <!-- No RM -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  No. Rekam Medis
                </p>

                <p class="font-semibold mt-1">
                  <?= htmlspecialchars($kunjungan['no_rm']) ?>
                </p>

              </div>


              <!-- Poli -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Poli
                </p>

                <p class="font-semibold mt-1">
                  <?= htmlspecialchars($kunjungan['nama_poli']) ?>
                </p>

              </div>


              <!-- Dokter -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Dokter
                </p>

                <p class="font-semibold mt-1">

                  <?= !empty($kunjungan['nama_dokter'])
                    ? htmlspecialchars($kunjungan['nama_dokter'])
                    : '-'
                  ?>

                </p>

              </div>


              <!-- Tanggal -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Tanggal Kunjungan
                </p>

                <p class="font-medium mt-1">

                  <?= date(
                    'd-m-Y H:i',
                    strtotime($kunjungan['tanggal_kunjungan'])
                  ) ?>

                </p>

              </div>


              <!-- Jenis -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Jenis Kunjungan
                </p>

                <p class="font-medium mt-1">
                  <?= htmlspecialchars($kunjungan['jenis_kunjungan']) ?>
                </p>

              </div>


              <!-- No SIP -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  No. SIP Dokter
                </p>

                <p class="font-medium mt-1">

                  <?= !empty($kunjungan['no_sip'])
                    ? htmlspecialchars($kunjungan['no_sip'])
                    : '-'
                  ?>

                </p>

              </div>


              <!-- Dibuat -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Dibuat
                </p>

                <p class="font-medium mt-1">

                  <?= date(
                    'd-m-Y H:i',
                    strtotime($kunjungan['created_at'])
                  ) ?>

                </p>

              </div>

            </div>


            <!-- Keluhan -->
            <div class="mt-6 pt-6 border-t border-gray-200">

              <p class="text-xs text-gray-400 uppercase tracking-wide">
                Keluhan Awal
              </p>

              <p class="mt-2 text-sm leading-relaxed">

                <?= !empty($kunjungan['keluhan_awal'])
                  ? nl2br(htmlspecialchars($kunjungan['keluhan_awal']))
                  : '-'
                ?>

              </p>

            </div>

          </div>

        </div>


        <!-- Data Pasien -->
        <div class="border border-gray-200 rounded-2xl overflow-hidden mb-6">

          <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="font-semibold text-lg">
              Data Pasien
            </h2>

          </div>


          <div class="p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

              <!-- Nama -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Nama Pasien
                </p>

                <p class="font-semibold mt-1">
                  <?= htmlspecialchars($kunjungan['nama_pasien']) ?>
                </p>

              </div>


              <!-- NIK -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  NIK
                </p>

                <p class="font-medium mt-1">

                  <?= !empty($kunjungan['nik'])
                    ? htmlspecialchars($kunjungan['nik'])
                    : '-'
                  ?>

                </p>

              </div>


              <!-- Tempat/Tanggal Lahir -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Tempat, Tanggal Lahir
                </p>

                <p class="font-medium mt-1">

                  <?= htmlspecialchars(
                    $kunjungan['tempat_lahir'] ?? '-'
                  ) ?>

                  ,

                  <?= !empty($kunjungan['tanggal_lahir'])
                    ? date(
                      'd-m-Y',
                      strtotime($kunjungan['tanggal_lahir'])
                    )
                    : '-'
                  ?>

                </p>

              </div>


              <!-- Jenis Kelamin -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Jenis Kelamin
                </p>

                <p class="font-medium mt-1">

                  <?= htmlspecialchars(
                    $kunjungan['jenis_kelamin'] ?? '-'
                  ) ?>

                </p>

              </div>


              <!-- No HP -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  No. HP
                </p>

                <p class="font-medium mt-1">

                  <?= !empty($kunjungan['no_hp'])
                    ? htmlspecialchars($kunjungan['no_hp'])
                    : '-'
                  ?>

                </p>

              </div>


              <!-- Pekerjaan -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Pekerjaan
                </p>

                <p class="font-medium mt-1">

                  <?= !empty($kunjungan['pekerjaan'])
                    ? htmlspecialchars($kunjungan['pekerjaan'])
                    : '-'
                  ?>

                </p>

              </div>


              <!-- Status Perkawinan -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Status Perkawinan
                </p>

                <p class="font-medium mt-1">

                  <?= !empty($kunjungan['status_perkawinan'])
                    ? htmlspecialchars($kunjungan['status_perkawinan'])
                    : '-'
                  ?>

                </p>

              </div>


              <!-- Nama Ibu -->
              <div>

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Nama Ibu
                </p>

                <p class="font-medium mt-1">

                  <?= !empty($kunjungan['nama_ibu'])
                    ? htmlspecialchars($kunjungan['nama_ibu'])
                    : '-'
                  ?>

                </p>

              </div>


              <!-- Alamat -->
              <div class="md:col-span-2">

                <p class="text-xs text-gray-400 uppercase tracking-wide">
                  Alamat
                </p>

                <p class="font-medium mt-1">

                  <?= !empty($kunjungan['alamat'])
                    ? nl2br(htmlspecialchars($kunjungan['alamat']))
                    : '-'
                  ?>

                </p>

              </div>

            </div>

          </div>

        </div>


        <!-- Tombol -->
        <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3">

          <a
            href="index.php"
            class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-center hover:bg-gray-100 transition">
            Kembali
          </a>


          <?php if ($kunjungan['status'] === 'Menunggu'): ?>

            <a
              href="batal.php?id=<?= $kunjungan['id_kunjungan'] ?>"
              onclick="return confirm('Apakah Anda yakin ingin membatalkan pendaftaran ini?')"
              class="px-5 py-2.5 bg-black text-white rounded-lg text-sm font-medium text-center hover:bg-gray-800 transition">
              Batalkan Pendaftaran
            </a>

          <?php endif; ?>

        </div>

      </div>


      <?php require_once '../../includes/footer.php'; ?>

    </main>

  </div>

</body>

</html>