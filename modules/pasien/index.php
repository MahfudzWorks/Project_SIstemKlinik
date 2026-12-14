<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Data Pasien';
$basePath = '../../';


// ============================================================
// PENCARIAN
// ============================================================

$search = trim($_GET['search'] ?? '');


// ============================================================
// QUERY DATA PASIEN
// ============================================================

$sql = "
    SELECT
        p.id_pasien,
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
        p.created_at,

        (
            SELECT COUNT(*)
            FROM kunjungan k
            WHERE k.id_pasien = p.id_pasien
        ) AS total_kunjungan

    FROM pasien p
";

$params = [];
$types = '';

if ($search !== '') {

  $sql .= "
        WHERE
            p.no_rm LIKE ?
            OR p.nik LIKE ?
            OR p.nama_pasien LIKE ?
            OR p.no_hp LIKE ?
    ";

  $keyword = '%' . $search . '%';

  $params = [
    $keyword,
    $keyword,
    $keyword,
    $keyword
  ];

  $types = 'ssss';
}

$sql .= " ORDER BY p.created_at DESC, p.nama_pasien ASC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
  die('Query gagal: ' . $conn->error);
}

if (!empty($params)) {
  $stmt->bind_param($types, ...$params);
}

$stmt->execute();

$result = $stmt->get_result();


// ============================================================
// STATISTIK
// ============================================================

$totalPasien = 0;

$countQuery = $conn->query("
    SELECT COUNT(*) AS total
    FROM pasien
");

if ($countQuery) {
  $countData = $countQuery->fetch_assoc();
  $totalPasien = (int) $countData['total'];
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
            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-2">
              Master Data
            </p>

            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">
              Data Pasien
            </h1>

            <p class="text-sm text-gray-500 mt-2">
              Kelola data identitas pasien yang terdaftar di klinik.
            </p>
          </div>

          <div>
            <a
              href="tambah.php"
              class="inline-flex items-center gap-2 px-5 py-3 bg-black text-white text-sm font-semibold rounded-xl hover:bg-gray-800 transition">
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
                  d="M12 4v16m8-8H4" />
              </svg>

              Tambah Pasien
            </a>
          </div>

        </div>


        <!-- NOTIFIKASI -->
        <?php if (isset($_GET['success'])): ?>

          <div class="mb-6 rounded-xl border border-gray-200 bg-white px-5 py-4">
            <div class="flex items-start gap-3">

              <div class="flex-shrink-0 w-8 h-8 rounded-full bg-black text-white flex items-center justify-center">
                ✓
              </div>

              <div>
                <p class="text-sm font-semibold text-gray-900">
                  Berhasil
                </p>

                <p class="text-sm text-gray-500 mt-1">
                  <?= htmlspecialchars($_GET['success']) ?>
                </p>
              </div>

            </div>
          </div>

        <?php endif; ?>


        <?php if (isset($_GET['error'])): ?>

          <div class="mb-6 rounded-xl border border-gray-300 bg-white px-5 py-4">
            <div class="flex items-start gap-3">

              <div class="flex-shrink-0 w-8 h-8 rounded-full border border-black text-black flex items-center justify-center">
                !
              </div>

              <div>
                <p class="text-sm font-semibold text-gray-900">
                  Terjadi Kesalahan
                </p>

                <p class="text-sm text-gray-500 mt-1">
                  <?= htmlspecialchars($_GET['error']) ?>
                </p>
              </div>

            </div>
          </div>

        <?php endif; ?>


        <!-- STATISTIK -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

          <div class="bg-white border border-gray-200 rounded-2xl p-5">

            <div class="flex items-center justify-between">

              <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">
                  Total Pasien
                </p>

                <p class="text-3xl font-bold text-gray-900 mt-2">
                  <?= number_format($totalPasien) ?>
                </p>
              </div>

              <div class="w-11 h-11 rounded-xl bg-black text-white flex items-center justify-center">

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
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>

              </div>

            </div>

          </div>

        </div>


        <!-- TABEL DATA -->
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

          <!-- TOOLBAR -->
          <div class="p-5 border-b border-gray-200">

            <form method="GET" class="flex flex-col md:flex-row gap-3">

              <div class="relative flex-1">

                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">

                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4 text-gray-400"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z" />
                  </svg>

                </div>

                <input
                  type="text"
                  name="search"
                  value="<?= htmlspecialchars($search) ?>"
                  placeholder="Cari No. RM, NIK, nama pasien, atau no. HP..."
                  class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">

              </div>

              <button
                type="submit"
                class="px-5 py-3 bg-black text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition">
                Cari
              </button>

              <?php if ($search !== ''): ?>

                <a
                  href="index.php"
                  class="px-5 py-3 border border-gray-200 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition text-center">
                  Reset
                </a>

              <?php endif; ?>

            </form>

          </div>


          <!-- TABLE RESPONSIVE -->
          <div class="overflow-x-auto">

            <table class="w-full text-sm">

              <thead class="bg-gray-50 border-b border-gray-200">

                <tr>

                  <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    No.
                  </th>

                  <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Pasien
                  </th>

                  <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    NIK
                  </th>

                  <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Jenis Kelamin
                  </th>

                  <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Tanggal Lahir
                  </th>

                  <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    No. HP
                  </th>

                  <th class="px-5 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Kunjungan
                  </th>

                  <th class="px-5 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Aksi
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-100">

                <?php if ($result->num_rows > 0): ?>

                  <?php $no = 1; ?>

                  <?php while ($row = $result->fetch_assoc()): ?>

                    <tr class="hover:bg-gray-50 transition">

                      <!-- NOMOR -->
                      <td class="px-5 py-4 text-gray-400">
                        <?= $no++ ?>
                      </td>


                      <!-- PASIEN -->
                      <td class="px-5 py-4">

                        <div class="flex items-center gap-3">

                          <div class="w-10 h-10 rounded-xl bg-black text-white flex items-center justify-center font-bold">
                            <?= strtoupper(substr($row['nama_pasien'], 0, 1)) ?>
                          </div>

                          <div>

                            <p class="font-semibold text-gray-900">
                              <?= htmlspecialchars($row['nama_pasien']) ?>
                            </p>

                            <p class="text-xs text-gray-400 mt-1">
                              RM: <?= htmlspecialchars($row['no_rm']) ?>
                            </p>

                          </div>

                        </div>

                      </td>


                      <!-- NIK -->
                      <td class="px-5 py-4 text-gray-600">
                        <?= $row['nik']
                          ? htmlspecialchars($row['nik'])
                          : '-' ?>
                      </td>


                      <!-- JENIS KELAMIN -->
                      <td class="px-5 py-4">

                        <?php if ($row['jenis_kelamin'] === 'L'): ?>

                          <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium">
                            Laki-laki
                          </span>

                        <?php elseif ($row['jenis_kelamin'] === 'P'): ?>

                          <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium">
                            Perempuan
                          </span>

                        <?php else: ?>

                          <span class="text-gray-400">
                            -
                          </span>

                        <?php endif; ?>

                      </td>


                      <!-- TANGGAL LAHIR -->
                      <td class="px-5 py-4 text-gray-600 whitespace-nowrap">

                        <?php

                        if (!empty($row['tanggal_lahir'])) {

                          echo date(
                            'd/m/Y',
                            strtotime($row['tanggal_lahir'])
                          );
                        } else {

                          echo '-';
                        }

                        ?>

                      </td>


                      <!-- NO HP -->
                      <td class="px-5 py-4 text-gray-600">
                        <?= $row['no_hp']
                          ? htmlspecialchars($row['no_hp'])
                          : '-' ?>
                      </td>


                      <!-- KUNJUNGAN -->
                      <td class="px-5 py-4 text-center">

                        <span class="inline-flex items-center justify-center min-w-8 h-8 px-2 rounded-lg bg-gray-100 text-gray-700 font-semibold text-xs">
                          <?= number_format((int) $row['total_kunjungan']) ?>
                        </span>

                      </td>


                      <!-- AKSI -->
                      <td class="px-5 py-4">

                        <div class="flex items-center justify-end gap-2">

                          <a
                            href="detail.php?id=<?= $row['id_pasien'] ?>"
                            title="Detail"
                            class="w-9 h-9 rounded-lg border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-black hover:text-white hover:border-black transition">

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


                          <a
                            href="edit.php?id=<?= $row['id_pasien'] ?>"
                            title="Edit"
                            class="w-9 h-9 rounded-lg border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-black hover:text-white hover:border-black transition">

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
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />

                              <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>

                          </a>


                          <?php if ((int) $row['total_kunjungan'] === 0): ?>

                            <a
                              href="hapus.php?id=<?= $row['id_pasien'] ?>"
                              title="Hapus"
                              onclick="return confirm('Yakin ingin menghapus pasien ini?');"
                              class="w-9 h-9 rounded-lg border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-black hover:text-white hover:border-black transition">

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
                                  d="M6 7h12M9 7V4h6v3m2 0v13a2 2 0 01-2 2H9a2 2 0 01-2-2V7h10z" />

                              </svg>

                            </a>

                          <?php endif; ?>

                        </div>

                      </td>

                    </tr>

                  <?php endwhile; ?>

                <?php else: ?>

                  <tr>

                    <td colspan="8" class="px-5 py-16 text-center">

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
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                          </svg>

                        </div>

                        <h3 class="text-sm font-semibold text-gray-900">
                          <?= $search !== ''
                            ? 'Pasien tidak ditemukan'
                            : 'Belum ada data pasien' ?>
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                          <?= $search !== ''
                            ? 'Coba gunakan kata kunci pencarian yang berbeda.'
                            : 'Silakan tambahkan data pasien terlebih dahulu.' ?>
                        </p>

                        <?php if ($search === ''): ?>

                          <a
                            href="tambah.php"
                            class="mt-5 inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition">
                            <span>+</span>
                            Tambah Pasien
                          </a>

                        <?php endif; ?>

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