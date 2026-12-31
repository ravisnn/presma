<?php
$pageTitle = 'Presma UBSI - Tabel Admin';
$activeSide = 'table_admin';
$pageSub = 'Kelola data akun pengguna';
$user = isset($user) && is_array($user) ? $user : [];
$admins = isset($admins) && is_array($admins) ? $admins : [];
$keyword = isset($keyword) && is_string($keyword) ? $keyword : '';
$currentPage = isset($currentPage) && is_numeric($currentPage) ? (int) $currentPage : 1;
$perPage = isset($perPage) && is_numeric($perPage) ? (int) $perPage : 3;
$pager = $pager ?? null;
?>
<?php include(APPPATH . 'Views/Layouts/head.php'); ?>

<body>
    <?php include(APPPATH . 'Views/Layouts/sidebar_admin.php'); ?>

    <div class="pm-app">
        <?php include(APPPATH . 'Views/Layouts/topbar.php'); ?>

        <!-- Toolbar -->
        <div class="pm-toolbar">
            <div>
                <a href="<?php echo site_url('form_admin') ?>" class="pm-btn pm-btn--primary">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i> Input Data
                </a>
            </div>

            <form method="get" action="<?= base_url('/table_admin') ?>" class="pm-search pm-table-search" role="search">
                <label class="pm-sr-only" for="keyword">Cari data</label>
                <input class="pm-input" type="search" name="keyword" id="keyword"
                    value="<?= esc($keyword) ?>" placeholder="Cari username, nama, NIM...">
                <button type="submit" class="pm-btn pm-btn--primary">
                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i> Cari
                </button>
            </form>
        </div>

        <!-- Table Section -->
        <div class="pm-table-wrap">
            <table class="pm-table">
                <caption class="pm-sr-only">Data akun pengguna</caption>
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Username</th>
                        <th scope="col">Password</th>
                        <th scope="col">Nama</th>
                        <th scope="col">NIM</th>
                        <th scope="col">Program Studi</th>
                        <th scope="col">Kampus</th>
                        <th scope="col">Email</th>
                        <th scope="col">Nomor Telepon</th>
                        <th scope="col">Role</th>
                        <th scope="col">Sertifikat</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $i = ($currentPage - 1) * $perPage + 1;
                    foreach ($admins as $admin): ?>
                        <tr>
                            <td><strong><?= $i++ ?></strong></td>
                            <td><?= esc($admin['username']) ?></td>
                            <td><?= esc($admin['password']) ?></td>
                            <td><?= esc($admin['nama']) ?></td>
                            <td><?= esc($admin['nim']) ?></td>
                            <td><?= esc($admin['prodi']) ?></td>
                            <td><?= esc($admin['kampus']) ?></td>
                            <td><?= esc($admin['email']) ?></td>
                            <td><?= esc($admin['telp']) ?></td>
                            <td>
                                <span class="pm-badge <?= $admin['role'] === 'Admin' ? 'pm-badge--amber' : 'pm-badge--blue' ?>">
                                    <?= esc($admin['role']) ?>
                                </span>
                            </td>
                            <td><?= esc($admin['sertifikat']) ?></td>
                            <td style="white-space:nowrap">
                                <!-- Edit Modal toggle -->
                                <button data-modal-target="crud-modal<?= $admin['id'] ?>"
                                    data-modal-toggle="crud-modal<?= $admin['id'] ?>"
                                    class="pm-btn pm-btn--outline edit-btn" type="button">
                                    <i class="fas fa-pencil-alt" aria-hidden="true"></i> Edit
                                </button>

                                <!-- Edit Modal -->
                                <div id="crud-modal<?= $admin['id'] ?>" tabindex="-1" aria-hidden="true"
                                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                    <div class="relative p-4 w-full max-w-md max-h-full">
                                        <!-- Modal content -->
                                        <div class="relative bg-white rounded shadow">
                                            <!-- Modal header -->
                                            <div
                                                class="flex items-center justify-between px-5 py-3 min-h-12 border-b border-gray-100 rounded-t">
                                                <h3 class="text-lg font-semibold leading-8 text-gray-900 mb-0">Edit Data</h3>
                                                <button type="button" aria-label="Tutup modal"
                                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 shrink-0 inline-flex justify-center items-center"
                                                    data-modal-toggle="crud-modal<?= $admin['id'] ?>">
                                                    <svg class="w-3 h-3" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                                    </svg>
                                                    <span class="sr-only">Close modal</span>
                                                </button>
                                            </div>
                                            <!-- Modal body -->
                                            <form action="<?= site_url('update_admin') ?>" method="POST"
                                                enctype="multipart/form-data" class="p-4 md:p-5">
                                                <input type="hidden" name="id" value="<?= $admin['id'] ?>">
                                                <input type="hidden" name="page_admin" value="<?= $currentPage ?>">
                                                <div class="grid gap-4 mb-4 grid-cols-2">
                                                    <!-- Populate input fields with data -->
                                                    <div class="col-span-2">
                                                        <label for="username"
                                                            class="pm-label">Username <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <input type="text" name="username" id="username"
                                                            value="<?= $admin['username'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['username'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['username'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="password"
                                                            class="pm-label">Password <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <input type="password" name="password" id="password"
                                                            value="<?= $admin['password'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['password'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['password'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="nama"
                                                            class="pm-label">Nama <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <input type="text" name="nama" id="nama"
                                                            value="<?= $admin['nama'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['nama'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['nama'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="nim"
                                                            class="pm-label">NIM <span class="pm-optional">(Opsional)</span></label>
                                                        <input type="number" name="nim" id="nim"
                                                            value="<?= $admin['nim'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['nim'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['nim'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="email"
                                                            class="pm-label">Email <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <input type="email" name="email" id="email"
                                                            value="<?= $admin['email'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['email'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['email'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="telp"
                                                            class="pm-label">Nomor Telepon <span class="pm-optional">(Opsional)</span></label>
                                                        <input type="number" name="telp" id="telp"
                                                            value="<?= $admin['telp'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['telp'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['telp'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="role" class="pm-label">Role <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <select name="role" id="role"
                                                            class="pm-input">
                                                            <option value="Admin" <?= old('role', $admin['role']) == 'Admin' ? 'selected' : '' ?>>Admin</option>
                                                            <option value="Mahasiswa" <?= old('role', $admin['role']) == 'Mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
                                                        </select>
                                                        <?php if (isset(session('errors')['role'])): ?>
                                                            <span class="pm-error"><?= session('errors')['role'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-1">
                                                        <label for="prodi" class="pm-label">Program Studi <span class="pm-optional">(Opsional)</span></label>
                                                        <select name="prodi" id="prodi"
                                                            class="pm-input">
                                                            <option value="Sistem Informasi (S1) - Teknik & Informatika"
                                                                <?= ($admin['prodi'] == 'Sistem Informasi (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Sistem Informasi (S1) - Teknik & Informatika</option>
                                                            <option value="Teknologi Informasi (S1) - Teknik & Informatika"
                                                                <?= ($admin['prodi'] == 'Teknologi Informasi (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Teknologi Informasi (S1) - Teknik & Informatika</option>
                                                            <option value="Software Engineering (S1) - Teknik & Informatika"
                                                                <?= ($admin['prodi'] == 'Software Engineering (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Software Engineering (S1) - Teknik & Informatika</option>
                                                            <option value="Informatika (S1) - Teknik & Informatika"
                                                                <?= ($admin['prodi'] == 'Informatika (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Informatika (S1) - Teknik & Informatika</option>
                                                            <option value="Teknik Industri (S1) - Teknik & Informatika"
                                                                <?= ($admin['prodi'] == 'Teknik Industri (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Teknik Industri (S1) - Teknik & Informatika</option>
                                                            <option value="Teknik Elektro (S1) - Teknik & Informatika"
                                                                <?= ($admin['prodi'] == 'Teknik Elektro (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Teknik Elektro (S1) - Teknik & Informatika</option>
                                                            <option value="Sistem Informasi (D3) - Teknik & Informatika"
                                                                <?= ($admin['prodi'] == 'Sistem Informasi (D3) - Teknik & Informatika') ? 'selected' : '' ?>>Sistem Informasi (D3) - Teknik & Informatika</option>
                                                            <option value="Sistem Informasi Akuntansi (D3) - Teknik & Informatika"
                                                                <?= ($admin['prodi'] == 'Sistem Informasi Akuntansi (D3) - Teknik & Informatika') ? 'selected' : '' ?>>Sistem Informasi Akuntansi (D3) - Teknik & Informatika</option>
                                                            <option value="Teknologi Komputer (D3) - Teknik & Informatika"
                                                                <?= ($admin['prodi'] == 'Teknologi Komputer (D3) - Teknik & Informatika') ? 'selected' : '' ?>>Teknologi Komputer (D3) - Teknik & Informatika</option>
                                                            <option value="Ilmu Komunikasi (S1) - Komunikasi & Bahasa"
                                                                <?= ($admin['prodi'] == 'Ilmu Komunikasi (S1) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Ilmu Komunikasi (S1) - Komunikasi & Bahasa</option>
                                                            <option value="Sastra Inggris (S1) - Komunikasi & Bahasa"
                                                                <?= ($admin['prodi'] == 'Sastra Inggris (S1) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Sastra Inggris (S1) - Komunikasi & Bahasa</option>
                                                            <option value="Public Relations (D3) - Komunikasi & Bahasa"
                                                                <?= ($admin['prodi'] == 'Public Relations (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Public Relations (D3) - Komunikasi & Bahasa</option>
                                                            <option value="Broadcasting (D3) - Komunikasi & Bahasa"
                                                                <?= ($admin['prodi'] == 'Broadcasting (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Broadcasting (D3) - Komunikasi & Bahasa</option>
                                                            <option value="Advertising (D3) - Komunikasi & Bahasa"
                                                                <?= ($admin['prodi'] == 'Advertising (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Advertising (D3) - Komunikasi & Bahasa</option>
                                                            <option value="Bahasa Inggris (D3) - Komunikasi & Bahasa"
                                                                <?= ($admin['prodi'] == 'Bahasa Inggris (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Bahasa Inggris (D3) - Komunikasi & Bahasa</option>
                                                            <option value="Manajemen (S1) - Ekonomi & Bisnis"
                                                                <?= ($admin['prodi'] == 'Manajemen (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Manajemen (S1) - Ekonomi & Bisnis</option>
                                                            <option value="Akuntansi (S1) - Ekonomi & Bisnis"
                                                                <?= ($admin['prodi'] == 'Akuntansi (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Akuntansi (S1) - Ekonomi & Bisnis</option>
                                                            <option value="Pariwisata (S1) - Ekonomi & Bisnis"
                                                                <?= ($admin['prodi'] == 'Pariwisata (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Pariwisata (S1) - Ekonomi & Bisnis</option>
                                                            <option value="Hukum Bisnis (S1) - Ekonomi & Bisnis"
                                                                <?= ($admin['prodi'] == 'Hukum Bisnis (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Hukum Bisnis (S1) - Ekonomi & Bisnis</option>
                                                            <option value="Administrasi Perkantoran (D3) - Ekonomi & Bisnis"
                                                                <?= ($admin['prodi'] == 'Administrasi Perkantoran (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Administrasi Perkantoran (D3) - Ekonomi & Bisnis</option>
                                                            <option value="Akuntansi (D3) - Ekonomi & Bisnis"
                                                                <?= ($admin['prodi'] == 'Akuntansi (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Akuntansi (D3) - Ekonomi & Bisnis</option>
                                                            <option value="Administrasi Bisnis (D3) - Ekonomi & Bisnis"
                                                                <?= ($admin['prodi'] == 'Administrasi Bisnis (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Administrasi Bisnis (D3) - Ekonomi & Bisnis</option>
                                                            <option value="Manajemen Pajak (D3) - Ekonomi & Bisnis"
                                                                <?= ($admin['prodi'] == 'Manajemen Pajak (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Manajemen Pajak (D3) - Ekonomi & Bisnis</option>
                                                            <option value="Perhotelan (D3) - Ekonomi & Bisnis"
                                                                <?= ($admin['prodi'] == 'Perhotelan (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Perhotelan (D3) - Ekonomi & Bisnis</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-span-1">
                                                        <label for="kampus"
                                                            class="pm-label">Kampus <span class="pm-optional">(Opsional)</span></label>
                                                        <select name="kampus" id="kampus"
                                                            class="pm-input">
                                                            <option value="UBSI KRAMAT 98" <?= ($admin['kampus'] == 'UBSI KRAMAT 98') ? 'selected' : '' ?>>UBSI KRAMAT 98</option>
                                                            <option value="UBSI DEWI SARTIKA A" <?= ($admin['kampus'] == 'UBSI DEWI SARTIKA A') ? 'selected' : '' ?>>UBSI DEWI SARTIKA A
                                                            </option>
                                                            <option value="UBSI DEWI SARTIKA B" <?= ($admin['kampus'] == 'UBSI DEWI SARTIKA B') ? 'selected' : '' ?>>UBSI DEWI SARTIKA B
                                                            </option>
                                                            <option value="UBSI SALEMBA 22" <?= ($admin['kampus'] == 'UBSI SALEMBA 22') ? 'selected' : '' ?>>UBSI SALEMBA 22</option>
                                                            <option value="UBSI SLIPI" <?= ($admin['kampus'] == 'UBSI SLIPI') ? 'selected' : '' ?>>UBSI SLIPI</option>
                                                            <option value="UBSI PEMUDA" <?= ($admin['kampus'] == 'UBSI PEMUDA') ? 'selected' : '' ?>>UBSI PEMUDA</option>
                                                            <option value="UBSI JATIWARINGIN" <?= ($admin['kampus'] == 'UBSI JATIWARINGIN') ? 'selected' : '' ?>>UBSI JATIWARINGIN
                                                            </option>
                                                            <option value="UBSI KALIMALANG" <?= ($admin['kampus'] == 'UBSI KALIMALANG') ? 'selected' : '' ?>>UBSI KALIMALANG</option>
                                                            <option value="UBSI KALIABANG" <?= ($admin['kampus'] == 'UBSI KALIABANG') ? 'selected' : '' ?>>UBSI KALIABANG</option>
                                                            <option value="UBSI CUT MUTIAH" <?= ($admin['kampus'] == 'UBSI CUT MUTIAH') ? 'selected' : '' ?>>UBSI CUT MUTIAH</option>
                                                            <option value="UBSI MARGONDA" <?= ($admin['kampus'] == 'UBSI MARGONDA') ? 'selected' : '' ?>>UBSI MARGONDA</option>
                                                            <option value="UBSI CENGKARENG" <?= ($admin['kampus'] == 'UBSI CENGKARENG') ? 'selected' : '' ?>>UBSI CENGKARENG</option>
                                                            <option value="UBSI TANGERANG" <?= ($admin['kampus'] == 'UBSI TANGERANG') ? 'selected' : '' ?>>UBSI TANGERANG</option>
                                                            <option value="UBSI CILEDUG" <?= ($admin['kampus'] == 'UBSI CILEDUG') ? 'selected' : '' ?>>UBSI CILEDUG</option>
                                                            <option value="UBSI FATMAWATI" <?= ($admin['kampus'] == 'UBSI FATMAWATI') ? 'selected' : '' ?>>UBSI FATMAWATI</option>
                                                            <option value="UBSI CIPUTAT" <?= ($admin['kampus'] == 'UBSI CIPUTAT') ? 'selected' : '' ?>>UBSI CIPUTAT</option>
                                                            <option value="UBSI KARAWANG" <?= ($admin['kampus'] == 'UBSI KARAWANG') ? 'selected' : '' ?>>UBSI KARAWANG</option>
                                                            <option value="UBSI CIKARANG" <?= ($admin['kampus'] == 'UBSI CIKARANG') ? 'selected' : '' ?>>UBSI CIKARANG</option>
                                                            <option value="UBSI CIBITUNG" <?= ($admin['kampus'] == 'UBSI CIBITUNG') ? 'selected' : '' ?>>UBSI CIBITUNG</option>
                                                            <option value="UBSI CILEBUT" <?= ($admin['kampus'] == 'UBSI CILEBUT') ? 'selected' : '' ?>>UBSI CILEBUT</option>
                                                            <option value="UBSI CIKAMPEK" <?= ($admin['kampus'] == 'UBSI CIKAMPEK') ? 'selected' : '' ?>>UBSI CIKAMPEK</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="sertifikat" class="pm-label">Sertifikat <span class="pm-optional">(Opsional)</span></label>
                                                        <input type="file" name="sertifikat[]" id="sertifikat" multiple
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['sertifikat'])): ?>
                                                            <span class="pm-error"><?= session('errors')['sertifikat'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <button type="submit"
                                                    class="pm-btn pm-btn--primary pm-update-btn">
                                                    <i class="fas fa-floppy-disk" aria-hidden="true"></i> Update Data
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Edit Moadal -->

                                <!-- Delete Modal -->
                                <button
                                    class="pm-btn pm-btn--danger"
                                    type="button" onclick="confirmDelete(<?php echo $admin['id']; ?>)">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>

                                <div id="popup-modal" tabindex="-1"
                                    class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                    <div class="relative w-full max-w-md max-h-full">
                                        <div class="relative bg-white rounded shadow">
                                            <div class="flex items-center justify-between px-5 py-3 min-h-12 border-b border-gray-100">
                                                <h3 class="text-lg font-semibold leading-8 text-gray-900 mb-0">Konfirmasi Hapus</h3>
                                                <button type="button" aria-label="Tutup modal"
                                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 shrink-0 inline-flex justify-center items-center"
                                                    data-modal-hide="popup-modal">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                            <div class="p-6 text-center">
                                                <h4 class="mb-5 text-lg font-normal text-gray-500">
                                                    Apa anda Yakin ingin menghapus data?</h4>
                                                <form id="deleteForm" action="<?php echo base_url('delete_admin'); ?>"
                                                    method="post"
                                                    onsubmit="return handleDelete(<?php echo $admin['id']; ?>)">
                                                    <input type="hidden" name="id" id="deleteId" value="">
                                                    <button type="submit"
                                                        class="pm-btn pm-btn--danger">
                                                        Hapus
                                                    </button>
                                                    <button data-modal-hide="popup-modal" type="button"
                                                        class="pm-btn pm-btn--ghost">
                                                        Batal
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Delete Modal -->
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <!-- End Table Section -->

        <!-- Pagination Links -->
        <div class="mt-4">
            <?php if ($pager): ?>
                <?= $pager->links('admin', 'pagination') ?>
            <?php endif ?>
        </div>
        <!-- End Pagination Links -->
    </div>

    <!-- JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>

    <!-- Sweetalert JS-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Delete JS -->
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apa Anda Yakin ingin menghapus data?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC3545',
                cancelButtonColor: '#6C757D',
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    handleDelete(id);
                }
            });
        }

        function handleDelete(id) {
            fetch('<?php echo base_url("delete_admin"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id=' + encodeURIComponent(id)
            }).then(response => {
                if (response.ok) {
                    Swal.fire(
                        'Deleted!',
                        'Data admin berhasil dihapus',
                        'success'
                    ).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire(
                        'Error!',
                        'Gagal menghapus data.',
                        'error'
                    );
                }
            });
        }
    </script>
    <!-- End Delete JS -->


    <!-- Update JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (session()->getFlashdata('success')): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: '<?= session()->getFlashdata('success') ?>',
                });
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    html: '<ul><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= $error ?></li><?php endforeach; ?></ul>',
                });
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '<?= session()->getFlashdata('error') ?>',
                });
            <?php endif; ?>
        });
    </script>
    <!-- End Update JS -->
</body>

</html>