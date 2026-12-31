<?php
$pageTitle = 'Presma UBSI - Cek Prestasi';
$activeSide = 'cek_prestasi';
$pageSub = 'Profil & daftar prestasi Anda';
$user = array_merge([
    'id' => '',
    'nama' => '',
    'nim' => '',
    'prodi' => '',
    'kampus' => '',
    'email' => '',
    'telp' => '',
    'role' => '',
    'sertifikat' => '',
], $user ?? []);
$prestasi = $prestasi ?? [];
$prestasiCountValue = $prestasiCount ?? 0;
$prestasiCount = is_array($prestasiCountValue)
    ? count($prestasiCountValue)
    : (int) $prestasiCountValue;
$sertifikatCountValue = $sertifikatCount ?? ($user['sertifikat'] ?? 0);
$sertifikatCount = is_array($sertifikatCountValue)
    ? count($sertifikatCountValue)
    : (int) $sertifikatCountValue;
?>
<?php include(APPPATH . 'Views/Layouts/head.php'); ?>

<body>
    <?php include(APPPATH . 'Views/Layouts/sidebar_mahasiswa.php'); ?>

    <div class="pm-app pm-app--cek-prestasi">
        <?php include(APPPATH . 'Views/Layouts/topbar.php'); ?>

        <!-- Profile card -->
        <section class="pm-card" aria-labelledby="profil-heading">
            <div class="pm-card__head">
                <div>
                    <p class="pm-eyebrow">Data Mahasiswa</p>
                    <h2 id="profil-heading" class="pm-card__title">Profil Saya</h2>
                </div>
            </div>

            <form class="pm-form-grid pm-form-grid--2" aria-label="Data profil mahasiswa">
                <div class="pm-field">
                    <label class="pm-label" for="nama">Nama</label>
                    <input class="pm-input" type="text" id="nama" name="nama" value="<?= esc($user['nama']); ?>" readonly>
                </div>
                <div class="pm-field">
                    <label class="pm-label" for="nim">NIM</label>
                    <input class="pm-input" type="text" id="nim" name="nim" value="<?= esc($user['nim']); ?>" readonly>
                </div>
                <div class="pm-field">
                    <label class="pm-label" for="prodi">Program Studi</label>
                    <input class="pm-input" type="text" id="prodi" name="prodi" value="<?= esc($user['prodi']); ?>" readonly>
                </div>
                <div class="pm-field">
                    <label class="pm-label" for="kampus">Kampus</label>
                    <input class="pm-input" type="text" id="kampus" name="kampus" value="<?= esc($user['kampus']); ?>" readonly>
                </div>
                <div class="pm-field">
                    <label class="pm-label" for="email">Email</label>
                    <input class="pm-input" type="email" id="email" name="email" value="<?= esc($user['email']); ?>" readonly>
                </div>
                <div class="pm-field">
                    <label class="pm-label" for="telp">Nomor Telepon</label>
                    <input class="pm-input" type="text" id="telp" name="telp" value="<?= esc($user['telp']); ?>" readonly>
                </div>
                <div class="pm-field" hidden>
                    <label class="pm-label" for="role">Role</label>
                    <input class="pm-input" type="text" id="role" name="role" value="<?= esc($user['role']); ?>" readonly>
                </div>
                <div class="pm-field">
                    <label class="pm-label" for="prestasiCount">Jumlah Prestasi</label>
                    <input class="pm-input" type="text" id="prestasiCount" name="prestasiCount" value="<?= esc((string) $prestasiCount); ?>" readonly>
                </div>
                <div class="pm-field">
                    <label class="pm-label" for="sertifikatCount">Jumlah Sertifikat</label>
                    <input class="pm-input" type="text" id="sertifikatCount" name="sertifikatCount" value="<?= esc((string) $sertifikatCount); ?>" readonly>
                </div>
            </form>

            <div class="pm-card-actions">
                <button data-modal-target="crud-modal" data-modal-toggle="crud-modal" class="pm-btn pm-btn--primary pm-btn--profile-action" type="button">
                    <i class="fas fa-pen" aria-hidden="true"></i> Edit Profil
                </button>
                <button data-modal-target="pdf-modal" data-modal-toggle="pdf-modal" class="pm-btn pm-btn--outline pm-btn--certificate-download" type="button">
                    <i class="fas fa-file-arrow-down" aria-hidden="true"></i> Download Sertifikat
                </button>
            </div>
        </section>

        <!-- Tabel Prestasi Mahasiswa -->
        <section class="pm-card" aria-labelledby="prestasi-heading">
            <div class="pm-card__head">
                <div>
                    <p class="pm-eyebrow">Riwayat</p>
                    <h3 id="prestasi-heading" class="pm-card__title">Daftar Prestasi</h3>
                </div>
            </div>

            <form method="get" action="<?= base_url('cek_prestasi') ?>" class="pm-search pm-search--compact" role="search">
                <label class="pm-sr-only" for="keyword">Cari prestasi</label>
                <input class="pm-input" type="search" name="keyword" id="keyword"
                    value="<?= esc($keyword ?? '') ?>" placeholder="Cari prestasi, kegiatan, tahun...">
                <button type="submit" class="pm-btn pm-btn--primary pm-btn--search-submit">
                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i> Cari
                </button>
            </form>

            <?php if (empty($prestasi)): ?>
                <div class="pm-empty">
                    <i class="fas fa-trophy" aria-hidden="true"></i>
                    <p class="pm-empty__title">Belum ada prestasi</p>
                    <p class="pm-empty__text">Prestasi yang Anda input akan tampil di sini.</p>
                </div>
            <?php else: ?>
                <div class="pm-table-wrap">
                    <table class="pm-table">
                        <caption class="pm-sr-only">Daftar prestasi mahasiswa</caption>
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Prestasi</th>
                                <th scope="col">Kegiatan</th>
                                <th scope="col">Tahun</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Tingkat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($prestasi as $key => $data): ?>
                                <tr>
                                    <td><strong><?= $key + 1; ?></strong></td>
                                    <td><?= esc($data['prestasi']); ?></td>
                                    <td><?= esc($data['kegiatan']); ?></td>
                                    <td><?= esc($data['tahun']); ?></td>
                                    <td><span class="pm-badge pm-badge--blue"><?= esc($data['kategori']); ?></span></td>
                                    <td><span class="pm-badge pm-badge--amber"><?= esc($data['tingkat']); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Links -->
                <?php if (isset($pager)): ?>
                    <div class="pm-card-pagination">
                        <?= $pager->links('prestasi', 'pagination') ?>
                    </div>
                <?php endif; ?>
                <!-- End Pagination Links -->
            <?php endif; ?>
        </section>
    </div>

    <!-- Edit Modal -->
    <div id="crud-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded shadow">
                <div class="flex items-center justify-between px-5 py-3 min-h-12 border-b border-gray-100 rounded-t">
                    <h3 class="text-lg font-semibold leading-8 text-gray-900 mb-0">Edit Data Mahasiswa</h3>
                    <button type="button" aria-label="Tutup modal"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 shrink-0 inline-flex justify-center items-center"
                        data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form action="<?= site_url('update_mahasiswa') ?>" method="POST" class="p-4 md:p-5">
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                        <div class="col-span-2" hidden>
                            <label for="edit-nama" class="pm-label">Nama</label>
                            <input type="text" name="nama" id="edit-nama" value="<?= esc($user['nama']) ?>" class="pm-input">
                        </div>
                        <div class="col-span-2">
                            <label for="edit-email" class="pm-label">Email</label>
                            <input type="email" name="email" id="edit-email" value="<?= esc($user['email']) ?>" class="pm-input">
                            <?php if (isset(session('errors')['email'])): ?>
                                <span class="pm-error"><?= session('errors')['email'] ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="col-span-2">
                            <label for="edit-telp" class="pm-label">Nomor Telepon</label>
                            <input type="number" name="telp" id="edit-telp" value="<?= esc($user['telp']) ?>" class="pm-input">
                            <?php if (isset(session('errors')['telp'])): ?>
                                <span class="pm-error"><?= session('errors')['telp'] ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="col-span-2" hidden>
                            <label for="edit-role" class="pm-label">Role</label>
                            <select name="role" id="edit-role" class="pm-input">
                                <option value="Admin" <?= $user['role'] == 'Admin' ? 'selected' : ''; ?>>Admin</option>
                                <option value="Mahasiswa" <?= $user['role'] == 'Mahasiswa' ? 'selected' : ''; ?>>Mahasiswa</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="pm-btn pm-btn--primary">Update Data Mahasiswa</button>
                </form>
            </div>
        </div>
    </div>
    <!-- End Edit Modal -->

    <!-- Bagian Sertifikat yang Disembunyikan dalam Form -->
    <div hidden>
        <label for="sertifikat" class="pm-label">Sertifikat</label>
        <div>
            <?php if (!empty($user['sertifikat'])): ?>
                <?php
                $sertifikatFiles = explode(',', $user['sertifikat']);
                foreach ($sertifikatFiles as $file):
                ?>
                    <a href="<?= base_url('assets/Sertifikat/' . trim($file)); ?>" download class="pm-btn pm-btn--outline">
                        Download <?= basename(trim($file)) ?>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="pm-error">Tidak ada sertifikat yang tersedia untuk diunduh.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal PDF untuk sertifikat -->
    <div id="pdf-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded shadow">
                <div class="flex items-center justify-between px-5 py-3 min-h-12 border-b border-gray-100 rounded-t">
                    <h3 class="text-lg font-semibold leading-8 text-gray-900 mb-0">Download Sertifikat PDF</h3>
                    <button type="button" aria-label="Tutup modal"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 shrink-0 inline-flex justify-center items-center"
                        data-modal-toggle="pdf-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <div class="p-4 md:p-5">
                    <p class="text-sm text-gray-600 mb-4">Klik tombol di bawah untuk mengunduh sertifikat PDF.</p>
                    <div class="pm-download-list">
                        <?php if (!empty($user['sertifikat'])):
                            $sertifikatFiles = explode(',', $user['sertifikat']); ?>
                            <?php foreach ($sertifikatFiles as $file): ?>
                                <a href="<?= base_url('assets/Sertifikat/' . trim($file)); ?>" download class="pm-btn pm-btn--primary">
                                    Download <?= basename(trim($file)) ?>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="pm-error">Tidak ada sertifikat yang tersedia untuk diunduh.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End PDF Modal -->

    <!-- Flowbite JS-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>

    <!-- Sweetalert JS-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= session()->getFlashdata('success') ?>',
                showConfirmButton: true,
                timer: 1500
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
    </script>
</body>

</html>