<?php
$pageTitle = 'Presma UBSI - Data Prestasi';
$activeNav = 'prestasi';
$keyword = isset($keyword) && is_string($keyword) ? $keyword : '';
$prestasi = isset($prestasi) && is_array($prestasi) ? $prestasi : [];
$currentPage = isset($currentPage) && is_numeric($currentPage) ? (int) $currentPage : 1;
$perPage = isset($perPage) && is_numeric($perPage) ? (int) $perPage : 5;
$pager = $pager ?? null;
?>
<?php include(APPPATH . 'Views/Layouts/head.php'); ?>

<body class="pm-page pm-page--prestasi">

    <?php include(APPPATH . 'Views/Layouts/navbar.php'); ?>

    <main class="pm-container">
        <!-- Page head -->
        <header class="pm-page-head pm-reveal">
            <h1 class="pm-title-lg">Data Prestasi Mahasiswa</h1>
            <p>Jelajahi capaian mahasiswa UBSI dari berbagai kategori, tingkat, dan tahun kegiatan.</p>
        </header>

        <!-- Search -->
        <form method="get" action="<?= base_url('/prestasi') ?>" class="pm-search pm-reveal" role="search">
            <label class="pm-sr-only" for="keyword">Cari prestasi</label>
            <input class="pm-input" type="search" name="keyword" id="keyword"
                value="<?= esc($keyword ?? '') ?>" placeholder="Cari nama, kegiatan, prodi, kategori...">
            <button type="submit" class="pm-btn pm-btn--primary">
                <i class="fas fa-magnifying-glass" aria-hidden="true"></i> Cari
            </button>
            <?php if (!empty($keyword)): ?>
                <a href="<?= base_url('/prestasi') ?>" class="pm-btn pm-btn--outline" aria-label="Reset pencarian">
                    <i class="fas fa-xmark" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
        </form>

        <!-- Table -->
        <div class="pm-table-wrap pm-reveal">
            <table class="pm-table">
                <caption class="pm-sr-only">Daftar data prestasi mahasiswa</caption>
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Prodi</th>
                        <th scope="col">Kampus</th>
                        <th scope="col">Prestasi</th>
                        <th scope="col">Kegiatan</th>
                        <th scope="col">Tahun</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Tingkat</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = ($currentPage - 1) * $perPage + 1;
                    $tingkatClass = function ($t) {
                        $t = strtolower((string) $t);
                        if (strpos($t, 'internasional') !== false) return 'pm-badge--green';
                        if (strpos($t, 'nasional') !== false) return 'pm-badge--amber';
                        return 'pm-badge--blue';
                    };
                    foreach ($prestasi as $row): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><strong><?= esc($row['nama']) ?></strong></td>
                            <td><?= esc($row['prodi']) ?></td>
                            <td><?= esc($row['kampus']) ?></td>
                            <td><?= esc($row['prestasi']) ?></td>
                            <td><?= esc($row['kegiatan']) ?></td>
                            <td><?= esc($row['tahun']) ?></td>
                            <td><span class="pm-badge pm-badge--navy"><?= esc($row['kategori']) ?></span></td>
                            <td><span class="pm-badge <?= $tingkatClass($row['tingkat']) ?>"><?= esc($row['tingkat']) ?></span></td>
                            <td>
                                <a href="<?= base_url('/blog/' . $row['id']) ?>"
                                    class="pm-btn pm-btn--outline pm-btn--sm" title="Lihat detail prestasi">
                                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                    <span class="pm-sr-only">Detail <?= esc($row['nama']) ?></span>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if (count($prestasi) === 0): ?>
                <div class="pm-table__empty">
                    <i class="fas fa-inbox" style="font-size:2rem;display:block;margin-bottom:.75rem;color:#94A3B8" aria-hidden="true"></i>
                    Tidak ada data prestasi yang cocok dengan pencarian Anda.
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <div style="margin-top:1.5rem">
            <?php if ($pager): ?>
                <?= $pager->links('prestasi', 'pagination') ?>
            <?php endif ?>
        </div>
    </main>

    <?php include(APPPATH . 'Views/Layouts/footer.php'); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script>
        (function() {
            var reveals = document.querySelectorAll('.pm-reveal');
            var observerType = window['IntersectionObserver'];
            if (!observerType ||
                window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                reveals.forEach(function(el) {
                    el.classList.add('is-visible');
                });
                return;
            }
            var io = new observerType(function(entries) {
                entries.forEach(function(e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('is-visible');
                        io.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0.1
            });
            reveals.forEach(function(el) {
                io.observe(el);
            });
        })();
    </script>
</body>

</html>