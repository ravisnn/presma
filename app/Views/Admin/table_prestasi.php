<?php
$pageTitle = 'Presma UBSI - Tabel Prestasi';
$activeSide = 'table';
$pageSub = 'Kelola data prestasi mahasiswa';
$user = isset($user) && is_array($user) ? $user : [];
$prestasi = isset($prestasi) && is_array($prestasi) ? $prestasi : [];
$keyword = isset($keyword) && is_string($keyword) ? $keyword : '';
$currentPage = isset($currentPage) && is_numeric($currentPage) ? (int) $currentPage : 1;
$perPage = isset($perPage) && is_numeric($perPage) ? (int) $perPage : 5;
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
                <a href="<?php echo site_url('form') ?>" class="pm-btn pm-btn--primary">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i> Input Data
                </a>
            </div>

            <form method="get" action="<?= base_url('/table') ?>" class="pm-search pm-table-search" role="search">
                <label class="pm-sr-only" for="keyword">Cari data</label>
                <input class="pm-input" type="search" name="keyword" id="keyword"
                    value="<?= esc($keyword) ?>" placeholder="Cari nama, NIM, prestasi...">
                <button type="submit" class="pm-btn pm-btn--primary">
                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i> Cari
                </button>
            </form>
        </div>

        <!-- Table Section -->
        <div class="pm-table-wrap">
            <table class="pm-table">
                <caption class="pm-sr-only">Data prestasi mahasiswa</caption>
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama</th>
                        <th scope="col">NIM</th>
                        <th scope="col">Program Studi</th>
                        <th scope="col">Kampus</th>
                        <th scope="col">Prestasi</th>
                        <th scope="col">Kegiatan</th>
                        <th scope="col">Tahun</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Tingkat</th>
                        <th scope="col">Judul Artikel</th>
                        <th scope="col">Isi Artikel</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $i = ($currentPage - 1) * $perPage + 1;
                    foreach ($prestasi as $row): ?>
                        <tr>
                            <td><strong><?= $i++ ?></strong></td>
                            <td><?= esc($row['nama']) ?></td>
                            <td><?= esc($row['nim']) ?></td>
                            <td><?= esc($row['prodi']) ?></td>
                            <td><?= esc($row['kampus']) ?></td>
                            <td><?= esc($row['prestasi']) ?></td>
                            <td><?= esc($row['kegiatan']) ?></td>
                            <td><?= esc($row['tahun']) ?></td>
                            <td><span class="pm-badge pm-badge--navy"><?= esc($row['kategori']) ?></span></td>
                            <td><span class="pm-badge pm-badge--blue"><?= esc($row['tingkat']) ?></span></td>
                            <td class="pm-table__article">
                                <span class="pm-table__ellipsis" title="<?= esc($row['judul']) ?>"><?= esc($row['judul']) ?></span>
                            </td>
                            <td class="pm-table__article">
                                <span class="pm-table__ellipsis" title="<?= esc($row['isi']) ?>"><?= esc($row['isi']) ?></span>
                            </td>
                            <td>
                                <?php if ($row['gambar']): ?>
                                    <img src="<?= base_url('/assets/Img/' . $row['gambar']) ?>"
                                        alt="Gambar prestasi" class="w-12 h-12 object-cover" style="border-radius:8px">
                                <?php else: ?>
                                    <span class="pm-badge pm-badge--slate">Tidak ada gambar</span>
                                <?php endif; ?>
                            </td>
                            <td style="white-space:nowrap">
                                <!-- Edit Modal toggle -->
                                <button data-modal-target="crud-modal<?= $row['id'] ?>"
                                    data-modal-toggle="crud-modal<?= $row['id'] ?>"
                                    class="pm-btn pm-btn--outline edit-btn" type="button">
                                    <i class="fas fa-pencil-alt" aria-hidden="true"></i> Edit
                                </button>
                                <!-- End Edit Modal toggle -->


                                <!-- Edit Modal -->
                                <div id="crud-modal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true"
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
                                                    data-modal-toggle="crud-modal<?= $row['id'] ?>">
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
                                            <form action="<?= site_url('update_prestasi') ?>" method="POST"
                                                enctype="multipart/form-data" class="p-4 md:p-5">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <input type="hidden" name="page_prestasi" value="<?= $currentPage ?>">
                                                <div class="grid gap-4 mb-4 grid-cols-2">
                                                    <!-- Populate input fields with data -->
                                                    <div class="col-span-2">
                                                        <label for="nama<?= $row['id'] ?>"
                                                            class="pm-label">Nama <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <input type="text" name="nama" id="nama<?= $row['id'] ?>" value="<?= $row['nama'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['nama'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['nama'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="nim<?= $row['id'] ?>"
                                                            class="pm-label">NIM <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <input type="number" name="nim" id="nim<?= $row['id'] ?>" value="<?= $row['nim'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['nim'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['nim'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-1">
                                                        <label for="prodi<?= $row['id'] ?>"
                                                            class="pm-label">Program Studi <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <select name="prodi" id="prodi<?= $row['id'] ?>"
                                                            class="pm-input">
                                                            <option value="Sistem Informasi (S1) - Teknik & Informatika"
                                                                <?= ($row['prodi'] == 'Sistem Informasi (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Sistem Informasi (S1) -
                                                                Teknik & Informatika</option>
                                                            <option value="Teknologi Informasi (S1) - Teknik & Informatika"
                                                                <?= ($row['prodi'] == 'Teknologi Informasi (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Teknologi Informasi (S1)
                                                                - Teknik & Informatika</option>
                                                            <option value="Software Engineering (S1) - Teknik & Informatika"
                                                                <?= ($row['prodi'] == 'Software Engineering (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Software Engineering (S1)
                                                                - Teknik & Informatika</option>
                                                            <option value="Informatika (S1) - Teknik & Informatika"
                                                                <?= ($row['prodi'] == 'Informatika (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Informatika (S1) - Teknik
                                                                & Informatika</option>
                                                            <option value="Teknik Industri (S1) - Teknik & Informatika"
                                                                <?= ($row['prodi'] == 'Teknik Industri (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Teknik Industri (S1) -
                                                                Teknik & Informatika</option>
                                                            <option value="Teknik Elektro (S1) - Teknik & Informatika"
                                                                <?= ($row['prodi'] == 'Teknik Elektro (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Teknik Elektro (S1) -
                                                                Teknik & Informatika</option>
                                                            <option value="Sistem Informasi (D3) - Teknik & Informatika"
                                                                <?= ($row['prodi'] == 'Sistem Informasi (D3) - Teknik & Informatika') ? 'selected' : '' ?>>Sistem Informasi (D3) -
                                                                Teknik & Informatika</option>
                                                            <option
                                                                value="Sistem Informasi Akuntansi (D3) - Teknik & Informatika"
                                                                <?= ($row['prodi'] == 'Sistem Informasi Akuntansi (D3) - Teknik & Informatika') ? 'selected' : '' ?>>Sistem Informasi
                                                                Akuntansi (D3) - Teknik & Informatika</option>
                                                            <option value="Teknologi Komputer (D3) - Teknik & Informatika"
                                                                <?= ($row['prodi'] == 'Teknologi Komputer (D3) - Teknik & Informatika') ? 'selected' : '' ?>>Teknologi Komputer (D3) -
                                                                Teknik & Informatika</option>
                                                            <option value="Ilmu Komunikasi (S1) - Komunikasi & Bahasa"
                                                                <?= ($row['prodi'] == 'Ilmu Komunikasi (S1) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Ilmu Komunikasi (S1) -
                                                                Komunikasi & Bahasa</option>
                                                            <option value="Sastra Inggris (S1) - Komunikasi & Bahasa"
                                                                <?= ($row['prodi'] == 'Sastra Inggris (S1) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Sastra Inggris (S1) -
                                                                Komunikasi & Bahasa</option>
                                                            <option value="Public Relations (D3) - Komunikasi & Bahasa"
                                                                <?= ($row['prodi'] == 'Public Relations (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Public Relations (D3) -
                                                                Komunikasi & Bahasa</option>
                                                            <option value="Broadcasting (D3) - Komunikasi & Bahasa"
                                                                <?= ($row['prodi'] == 'Broadcasting (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Broadcasting (D3) - Komunikasi
                                                                & Bahasa</option>
                                                            <option value="Advertising (D3) - Komunikasi & Bahasa"
                                                                <?= ($row['prodi'] == 'Advertising (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Advertising (D3) - Komunikasi & Bahasa
                                                            </option>
                                                            <option value="Bahasa Inggris (D3) - Komunikasi & Bahasa"
                                                                <?= ($row['prodi'] == 'Bahasa Inggris (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Bahasa Inggris (D3) -
                                                                Komunikasi & Bahasa</option>
                                                            <option value="Manajemen (S1) - Ekonomi & Bisnis"
                                                                <?= ($row['prodi'] == 'Manajemen (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Manajemen (S1) - Ekonomi & Bisnis
                                                            </option>
                                                            <option value="Akuntansi (S1) - Ekonomi & Bisnis"
                                                                <?= ($row['prodi'] == 'Akuntansi (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Akuntansi (S1) - Ekonomi & Bisnis
                                                            </option>
                                                            <option value="Pariwisata (S1) - Ekonomi & Bisnis"
                                                                <?= ($row['prodi'] == 'Pariwisata (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Pariwisata (S1) - Ekonomi & Bisnis
                                                            </option>
                                                            <option value="Hukum Bisnis (S1) - Ekonomi & Bisnis"
                                                                <?= ($row['prodi'] == 'Hukum Bisnis (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Hukum Bisnis (S1) - Ekonomi & Bisnis
                                                            </option>
                                                            <option value="Administrasi Perkantoran (D3) - Ekonomi & Bisnis"
                                                                <?= ($row['prodi'] == 'Administrasi Perkantoran (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Administrasi Perkantoran
                                                                (D3) - Ekonomi & Bisnis</option>
                                                            <option value="Akuntansi (D3) - Ekonomi & Bisnis"
                                                                <?= ($row['prodi'] == 'Akuntansi (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Akuntansi (D3) - Ekonomi & Bisnis
                                                            </option>
                                                            <option value="Administrasi Bisnis (D3) - Ekonomi & Bisnis"
                                                                <?= ($row['prodi'] == 'Administrasi Bisnis (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Administrasi Bisnis (D3) -
                                                                Ekonomi & Bisnis</option>
                                                            <option value="Manajemen Pajak (D3) - Ekonomi & Bisnis"
                                                                <?= ($row['prodi'] == 'Manajemen Pajak (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Manajemen Pajak (D3) - Ekonomi
                                                                & Bisnis</option>
                                                            <option value="Perhotelan (D3) - Ekonomi & Bisnis"
                                                                <?= ($row['prodi'] == 'Perhotelan (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Perhotelan (D3) - Ekonomi & Bisnis
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="col-span-1">
                                                        <label for="kampus<?= $row['id'] ?>"
                                                            class="pm-label">Kampus <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <select name="kampus" id="kampus<?= $row['id'] ?>"
                                                            class="pm-input">
                                                            <option value="UBSI KRAMAT 98" <?= ($row['kampus'] == 'UBSI KRAMAT 98') ? 'selected' : '' ?>>UBSI KRAMAT 98</option>
                                                            <option value="UBSI DEWI SARTIKA A" <?= ($row['kampus'] == 'UBSI DEWI SARTIKA A') ? 'selected' : '' ?>>UBSI DEWI SARTIKA A
                                                            </option>
                                                            <option value="UBSI DEWI SARTIKA B" <?= ($row['kampus'] == 'UBSI DEWI SARTIKA B') ? 'selected' : '' ?>>UBSI DEWI SARTIKA B
                                                            </option>
                                                            <option value="UBSI SALEMBA 22" <?= ($row['kampus'] == 'UBSI SALEMBA 22') ? 'selected' : '' ?>>UBSI SALEMBA 22</option>
                                                            <option value="UBSI SLIPI" <?= ($row['kampus'] == 'UBSI SLIPI') ? 'selected' : '' ?>>UBSI SLIPI</option>
                                                            <option value="UBSI PEMUDA" <?= ($row['kampus'] == 'UBSI PEMUDA') ? 'selected' : '' ?>>UBSI PEMUDA</option>
                                                            <option value="UBSI JATIWARINGIN" <?= ($row['kampus'] == 'UBSI JATIWARINGIN') ? 'selected' : '' ?>>UBSI JATIWARINGIN
                                                            </option>
                                                            <option value="UBSI KALIMALANG" <?= ($row['kampus'] == 'UBSI KALIMALANG') ? 'selected' : '' ?>>UBSI KALIMALANG</option>
                                                            <option value="UBSI KALIABANG" <?= ($row['kampus'] == 'UBSI KALIABANG') ? 'selected' : '' ?>>UBSI KALIABANG</option>
                                                            <option value="UBSI CUT MUTIAH" <?= ($row['kampus'] == 'UBSI CUT MUTIAH') ? 'selected' : '' ?>>UBSI CUT MUTIAH</option>
                                                            <option value="UBSI MARGONDA" <?= ($row['kampus'] == 'UBSI MARGONDA') ? 'selected' : '' ?>>UBSI MARGONDA</option>
                                                            <option value="UBSI CENGKARENG" <?= ($row['kampus'] == 'UBSI CENGKARENG') ? 'selected' : '' ?>>UBSI CENGKARENG</option>
                                                            <option value="UBSI TANGERANG" <?= ($row['kampus'] == 'UBSI TANGERANG') ? 'selected' : '' ?>>UBSI TANGERANG</option>
                                                            <option value="UBSI CILEDUG" <?= ($row['kampus'] == 'UBSI CILEDUG') ? 'selected' : '' ?>>UBSI CILEDUG</option>
                                                            <option value="UBSI FATMAWATI" <?= ($row['kampus'] == 'UBSI FATMAWATI') ? 'selected' : '' ?>>UBSI FATMAWATI</option>
                                                            <option value="UBSI CIPUTAT" <?= ($row['kampus'] == 'UBSI CIPUTAT') ? 'selected' : '' ?>>UBSI CIPUTAT</option>
                                                            <option value="UBSI KARAWANG" <?= ($row['kampus'] == 'UBSI KARAWANG') ? 'selected' : '' ?>>UBSI KARAWANG</option>
                                                            <option value="UBSI CIKARANG" <?= ($row['kampus'] == 'UBSI CIKARANG') ? 'selected' : '' ?>>UBSI CIKARANG</option>
                                                            <option value="UBSI CIBITUNG" <?= ($row['kampus'] == 'UBSI CIBITUNG') ? 'selected' : '' ?>>UBSI CIBITUNG</option>
                                                            <option value="UBSI CILEBUT" <?= ($row['kampus'] == 'UBSI CILEBUT') ? 'selected' : '' ?>>UBSI CILEBUT</option>
                                                            <option value="UBSI CIKAMPEK" <?= ($row['kampus'] == 'UBSI CIKAMPEK') ? 'selected' : '' ?>>UBSI CIKAMPEK</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="prestasi<?= $row['id'] ?>"
                                                            class="pm-label">Prestasi <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <input type="text" name="prestasi" id="prestasi<?= $row['id'] ?>"
                                                            value="<?= $row['prestasi'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['prestasi'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['prestasi'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="kegiatan<?= $row['id'] ?>"
                                                            class="pm-label">Kegiatan <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <input type="text" name="kegiatan" id="kegiatan<?= $row['id'] ?>"
                                                            value="<?= $row['kegiatan'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['kegiatan'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['kegiatan'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="tahun<?= $row['id'] ?>"
                                                            class="pm-label">Tahun <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <input type="number" name="tahun" id="tahun<?= $row['id'] ?>"
                                                            value="<?= $row['tahun'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['tahun'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['tahun'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-1">
                                                        <label for="kategori<?= $row['id'] ?>"
                                                            class="pm-label">Kategori <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <select name="kategori" id="kategori<?= $row['id'] ?>"
                                                            class="pm-input">
                                                            <option value="Olahraga" <?= ($row['kategori'] == 'Olahraga') ? 'selected' : '' ?>>Olahraga</option>
                                                            <option value="Akademik" <?= ($row['kategori'] == 'Akademik') ? 'selected' : '' ?>>Akademik</option>
                                                            <option value="Seni" <?= ($row['kategori'] == 'Seni') ? 'selected' : '' ?>>Seni</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-span-1">
                                                        <label for="tingkat<?= $row['id'] ?>"
                                                            class="pm-label">Tingkat <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <select name="tingkat" id="tingkat<?= $row['id'] ?>"
                                                            class="pm-input">
                                                            <option value="Lokal" <?= ($row['tingkat'] == 'Lokal') ? 'selected' : '' ?>>Lokal</option>
                                                            <option value="Nasional" <?= ($row['tingkat'] == 'Nasional') ? 'selected' : '' ?>>Nasional</option>
                                                            <option value="Internasional"
                                                                <?= ($row['tingkat'] == 'Internasional') ? 'selected' : '' ?>>
                                                                Internasional</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="judul<?= $row['id'] ?>"
                                                            class="pm-label">Judul <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <input type="text" name="judul" id="judul<?= $row['id'] ?>"
                                                            value="<?= $row['judul'] ?>"
                                                            class="pm-input">
                                                        <?php if (isset(session('errors')['judul'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['judul'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="isi<?= $row['id'] ?>"
                                                            class="pm-label">Isi <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                                                        <textarea name="isi" id="isi<?= $row['id'] ?>"
                                                            class="pm-input"><?= $row['isi'] ?></textarea>
                                                        <?php if (isset(session('errors')['isi'])): ?>
                                                            <span
                                                                class="pm-error"><?= session('errors')['isi'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="gambar<?= $row['id'] ?>"
                                                            class="pm-label">Gambar <span class="pm-optional">(Opsional)</span></label>
                                                        <img src="<?= base_url('/assets/Img/' . $row['gambar']) ?>"
                                                            class="h-24 w-auto mb-2">
                                                        <input type="file" name="gambar" id="gambar<?= $row['id'] ?>"
                                                            class="pm-input">
                                                        <input type="hidden" name="old_gambar"
                                                            value="<?= $row['gambar'] ?>">
                                                    </div>
                                                    <!-- Add other input fields -->
                                                    <!-- ... -->
                                                </div>
                                                <button type="submit"
                                                    class="pm-btn pm-btn--primary pm-update-btn">
                                                    <i class="fas fa-floppy-disk" aria-hidden="true"></i> Update Data
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Edit Modal -->

                                <!-- Delete Button -->
                                <button class="pm-btn pm-btn--danger" type="button"
                                    onclick="confirmDelete(<?php echo $row['id']; ?>)">
                                    <i class="fas fa-trash-alt" aria-hidden="true"></i> Hapus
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
                                                <form id="deleteForm" action="<?php echo base_url('delete_prestasi'); ?>"
                                                    method="post" onsubmit="return handleDelete(<?php echo $row['id']; ?>)">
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
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <!-- End Table Section -->

        <!-- Pagination Links -->
        <div style="margin-top:1.5rem">
            <?php if ($pager): ?>
                <?= $pager->links('prestasi', 'pagination') ?>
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
            fetch('<?php echo base_url("delete_prestasi"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id=' + encodeURIComponent(id)
            }).then(response => {
                if (response.ok) {
                    Swal.fire(
                        'Deleted!',
                        'Data prestasi berhasil dihapus',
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