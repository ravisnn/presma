<?php $pageTitle = 'Presma UBSI - ' . ($prestasi['judul'] ?? 'Artikel'); $activeNav = 'prestasi'; ?>
<?php include(APPPATH . 'Views/layouts/head.php'); ?>

<body class="pm-page">

    <?php include(APPPATH . 'Views/layouts/navbar.php'); ?>

    <main class="pm-container pm-blog-main">
        <a href="<?= site_url('prestasi') ?>" class="pm-back">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke data prestasi
        </a>

        <article class="pm-blog-article pm-reveal">
            <div class="pm-meta">
                <span class="pm-badge pm-badge--navy"><?= esc($prestasi['kategori'] ?? '-') ?></span>
                <span class="pm-badge pm-badge--blue"><?= esc($prestasi['tingkat'] ?? '-') ?></span>
                <?php if (!empty($prestasi['tahun'])): ?>
                    <span class="pm-badge pm-badge--slate">
                        <i class="fas fa-calendar" aria-hidden="true"></i> <?= esc($prestasi['tahun']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <h1 class="pm-title-lg"><?= esc($prestasi['judul'] ?? 'Artikel Prestasi') ?></h1>

            <div class="pm-blog-author">
                <i class="fas fa-user-circle fa-lg" aria-hidden="true"></i>
                <div class="pm-blog-author__body">
                    <strong><?= esc($prestasi['nama'] ?? '-') ?></strong>
                    <?php if (!empty($prestasi['prodi']) || !empty($prestasi['kampus'])): ?>
                        <span>
                            <?php if (!empty($prestasi['prodi'])): ?>
                                <?= esc($prestasi['prodi']) ?>
                            <?php endif; ?>
                            <?php if (!empty($prestasi['kampus'])): ?>
                                <span class="pm-blog-author__divider" aria-hidden="true"></span>
                                <?= esc($prestasi['kampus']) ?>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!empty($prestasi['gambar'])): ?>
                <img class="pm-blog-image" src="<?= base_url('/assets/Img/' . $prestasi['gambar']) ?>"
                    alt="Dokumentasi prestasi <?= esc($prestasi['nama'] ?? '') ?>">
            <?php endif; ?>

            <?php if (!empty($prestasi['kegiatan']) || !empty($prestasi['prestasi'])): ?>
                <section class="pm-blog-summary" aria-label="Ringkasan kompetisi dan prestasi">
                    <?php if (!empty($prestasi['kegiatan'])): ?>
                        <div class="pm-blog-summary__card">
                            <span>Kompetisi</span>
                            <strong><?= esc($prestasi['kegiatan']) ?></strong>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($prestasi['prestasi'])): ?>
                        <div class="pm-blog-summary__card">
                            <span>Prestasi</span>
                            <strong><?= esc($prestasi['prestasi']) ?></strong>
                            <?php if (!empty($prestasi['tingkat'])): ?>
                                <small>Tingkat <?= esc($prestasi['tingkat']) ?></small>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

            <div class="pm-prose">
                <?= nl2br(esc($prestasi['isi'] ?? '')) ?>
            </div>
        </article>
    </main>

    <?php include(APPPATH . 'Views/layouts/footer.php'); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script>
        (function () {
            document.querySelectorAll('.pm-reveal').forEach(function (el) {
                el.classList.add('is-visible');
            });
        })();
    </script>
</body>

</html>
