<?php
$pageTitle = 'Presma UBSI - Dashboard Mahasiswa';
$activeSide = 'dashboard';
$user = isset($user) && is_array($user) ? $user : [];
$prestasiCountValue = $prestasiCount ?? 0;
$prestasiCount = is_array($prestasiCountValue)
    ? count($prestasiCountValue)
    : (is_numeric($prestasiCountValue) ? (int) $prestasiCountValue : 0);
$sertifikatCountValue = $sertifikatCount ?? 0;
$sertifikatCount = is_array($sertifikatCountValue)
    ? count($sertifikatCountValue)
    : (is_numeric($sertifikatCountValue) ? (int) $sertifikatCountValue : 0);
?>
<?php include(APPPATH . 'Views/layouts/head.php'); ?>

<body>
    <?php include(APPPATH . 'Views/layouts/sidebar_mahasiswa.php'); ?>

    <div class="pm-app">
        <?php include(APPPATH . 'Views/layouts/topbar.php'); ?>

        <!-- Welcome -->
        <section class="pm-welcome pm-reveal">
            <h2>Selamat datang, <?= esc(($user['nama'] ?? '') ?: 'Mahasiswa') ?>!</h2>
            <p>Pantau prestasi dan sertifikat yang kamu miliki di Presma UBSI.</p>
        </section>

        <!-- Stats -->
        <section class="pm-grid pm-grid--2 pm-mb-6" aria-label="Ringkasan data">
            <div class="pm-stat-card pm-reveal">
                <div class="pm-stat-card__icon">
                    <i class="fas fa-trophy" aria-hidden="true"></i>
                </div>
                <div class="pm-stat-card__body">
                    <h3>Jumlah Prestasi</h3>
                    <strong><?= esc((string) $prestasiCount) ?></strong>
                    <span>Prestasi yang kamu miliki</span>
                </div>
            </div>

            <div class="pm-stat-card pm-reveal" style="--pm-delay:100ms">
                <div class="pm-stat-card__icon pm-stat-card__icon--green">
                    <i class="fas fa-certificate" aria-hidden="true"></i>
                </div>
                <div class="pm-stat-card__body">
                    <h3>Jumlah Sertifikat</h3>
                    <strong><?= esc((string) $sertifikatCount) ?></strong>
                    <span>Sertifikat yang tersedia</span>
                </div>
            </div>
        </section>

        <!-- Quick actions -->
        <section class="pm-card pm-card--pad pm-reveal" aria-label="Aksi cepat">
            <h2 class="pm-quick-title">Aksi Cepat</h2>
            <div class="pm-actions">
                <a href="<?= site_url('cek_prestasi') ?>" class="pm-btn pm-btn--primary">
                    <i class="fas fa-magnifying-glass-chart" aria-hidden="true"></i> Cek Prestasi
                </a>
                <a href="<?= site_url('report') ?>" class="pm-btn pm-btn--outline">
                    <i class="fas fa-comment-dots" aria-hidden="true"></i> Kritik dan Saran
                </a>
            </div>
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.pm-reveal').forEach(function (el) {
            el.classList.add('is-visible');
        });

        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= session()->getFlashdata('success') ?>',
                showConfirmButton: true,
                timer: 1500
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= session()->getFlashdata('error') ?>',
            });
        <?php endif; ?>
    </script>
</body>

</html>
