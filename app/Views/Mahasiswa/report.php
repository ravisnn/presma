<?php
$pageTitle = 'Presma UBSI - Kritik dan Saran';
$activeSide = 'report';
$pageSub = 'Kirim masukan untuk presma';
$user = isset($user) && is_array($user) ? $user : [];
?>
<?php include(APPPATH . 'Views/Layouts/head.php'); ?>

<body>
    <?php include(APPPATH . 'Views/Layouts/sidebar_mahasiswa.php'); ?>

    <div class="pm-app">
        <?php include(APPPATH . 'Views/Layouts/topbar.php'); ?>

        <section class="pm-card" aria-labelledby="report-heading">
            <div class="pm-card__head">
                <div>
                    <p class="pm-eyebrow">Masukan</p>
                    <h2 id="report-heading" class="pm-card__title">Kritik dan Saran</h2>
                    <p class="pm-card__sub">Sampaikan kendala, kritik, atau saran Anda terkait layanan presma.</p>
                </div>
            </div>

            <form action="<?php echo site_url('report_submit'); ?>" method="POST" class="pm-form-grid" aria-label="Form kritik dan saran">
                <?= csrf_field() ?>

                <div class="pm-field">
                    <label class="pm-label" for="email">Email</label>
                    <input class="pm-input" type="email" id="email" name="email" value="<?= esc($user['email'] ?? '') ?>" readonly>
                </div>

                <div class="pm-field">
                    <label class="pm-label" for="jenis">Jenis Laporan</label>
                    <select class="pm-input" id="jenis" name="jenis" required>
                        <option value="Kendala" <?= old('jenis') === 'Kendala' ? 'selected' : '' ?>>Kendala</option>
                        <option value="Kritik" <?= old('jenis') === 'Kritik' ? 'selected' : '' ?>>Kritik</option>
                        <option value="Saran" <?= old('jenis') === 'Saran' ? 'selected' : '' ?>>Saran</option>
                    </select>
                </div>

                <div class="pm-field" style="grid-column:1/-1">
                    <label class="pm-label" for="pesan">Pesan</label>
                    <textarea class="pm-input" id="pesan" name="pesan" rows="5"
                        placeholder="Tuliskan masukan Anda di sini..." required><?= esc(old('pesan', '')) ?></textarea>
                    <?php if (isset(session('errors')['pesan'])): ?>
                        <span class="pm-error"><?= session('errors')['pesan'] ?></span>
                    <?php endif; ?>
                </div>

                <div style="grid-column:1/-1">
                    <button type="submit" class="pm-btn pm-btn--primary">
                        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Kirim
                    </button>
                </div>
            </form>
        </section>
    </div>

    <!-- Flowbite JS-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>

    <!-- Sweetalert JS-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= session()->getFlashdata('success'); ?>',
            });
        <?php elseif (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= session()->getFlashdata('error'); ?>',
            });
        <?php endif; ?>
    </script>

</body>

</html>