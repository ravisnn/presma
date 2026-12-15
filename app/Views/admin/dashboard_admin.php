<?php $pageTitle = 'Presma UBSI - Dashboard Admin'; $activeSide = 'dashboard'; ?>
<?php include(APPPATH . 'Views/layouts/head.php'); ?>

<body>
    <?php include(APPPATH . 'Views/layouts/sidebar_admin.php'); ?>

    <div class="pm-app">
        <?php include(APPPATH . 'Views/layouts/topbar.php'); ?>

        <!-- Welcome -->
        <section class="pm-welcome pm-reveal">
            <h2>Selamat datang, <?= esc(isset($user['nama']) ? $user['nama'] : (session()->get('nama') ?: 'Admin')) ?>!</h2>
            <p>Kelola data prestasi dan pengguna mahasiswa UBSI dari satu tempat.</p>
        </section>

        <!-- Stats -->
        <section class="pm-grid pm-grid--2 pm-mb-6" aria-label="Ringkasan data">
            <div class="pm-stat-card pm-reveal">
                <div class="pm-stat-card__icon">
                    <i class="fas fa-users" aria-hidden="true"></i>
                </div>
                <div class="pm-stat-card__body">
                    <h3>Jumlah Pengguna</h3>
                    <?php $userCount = isset($userCount) && is_numeric($userCount) ? (string) $userCount : '0'; ?>
                    <strong><?= esc($userCount) ?></strong>
                    <span>Pengguna terdaftar di sistem</span>
                </div>
            </div>

            <div class="pm-stat-card pm-reveal" style="--pm-delay:100ms">
                <div class="pm-stat-card__icon pm-stat-card__icon--amber">
                    <i class="fas fa-trophy" aria-hidden="true"></i>
                </div>
                <div class="pm-stat-card__body">
                    <h3>Jumlah Prestasi</h3>
                    <?php $prestasiCount = isset($prestasiCount) && is_numeric($prestasiCount) ? (string) $prestasiCount : '0'; ?>
                    <strong><?= esc($prestasiCount) ?></strong>
                    <span>Prestasi dikelola oleh admin</span>
                </div>
            </div>
        </section>

        <!-- Quick actions -->
        <section class="pm-card pm-card--pad pm-reveal" aria-label="Aksi cepat">
            <h2 class="pm-quick-title">Aksi Cepat</h2>
            <div class="pm-actions">
                <a href="<?= site_url('form_admin') ?>" class="pm-btn pm-btn--primary">
                    <i class="fas fa-file-pen" aria-hidden="true"></i> Input Data Admin
                </a>
                <a href="<?= site_url('form') ?>" class="pm-btn pm-btn--outline">
                    <i class="fas fa-plus" aria-hidden="true"></i> Input Prestasi
                </a>
                <a href="<?= site_url('table_admin') ?>" class="pm-btn pm-btn--outline">
                    <i class="fas fa-table" aria-hidden="true"></i> Lihat Tabel Admin
                </a>
                <a href="<?= site_url('table') ?>" class="pm-btn pm-btn--outline">
                    <i class="fas fa-table-list" aria-hidden="true"></i> Lihat Tabel Prestasi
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

        <?php if (session()->getFlashdata('errors')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                html: '<ul><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= $error ?></li><?php endforeach; ?></ul>',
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
