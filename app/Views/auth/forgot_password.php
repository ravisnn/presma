<?php $pageTitle = 'Presma UBSI - Lupa Password'; ?>
<?php include(APPPATH . 'Views/layouts/head.php'); ?>

<body>
    <div class="pm-auth">
        <!-- Brand panel -->
        <aside class="pm-auth__panel">
            <div class="pm-auth__brand">
                <img src="<?= base_url('assets/Img/BSI.png') ?>" alt="Logo UBSI">
                <span>Presma UBSI</span>
            </div>
            <div class="pm-auth__copy">
                <h2>Pulihkan akses akun</h2>
                <p>
                    Masukkan email terdaftar. Kami akan mengirimkan tautan
                    untuk mengatur ulang password akunmu.
                </p>
            </div>
            <div class="pm-auth__meta">&copy; <?= date('Y') ?> Presma UBSI — Bina Sarana Informatika</div>
        </aside>

        <!-- Form side -->
        <main class="pm-auth__form-side">
            <div class="pm-auth__card">
                <h1 class="text-center">Lupa Password</h1>
                <p class="text-center">Kami akan mengirim tautan reset ke email Anda.</p>

                <?php if (session('error')): ?>
                    <div class="pm-alert pm-alert--error" role="alert">
                        <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
                        <span><?= session('error') ?></span>
                    </div>
                <?php endif; ?>
                <?php if (session('message')): ?>
                    <div class="pm-alert pm-alert--success" role="status">
                        <i class="fas fa-circle-check" aria-hidden="true"></i>
                        <span><?= session('message') ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('forgot_password/sendResetLink') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="pm-field">
                        <label class="pm-label" for="email">Email</label>
                        <input class="pm-input" type="email" name="email" id="email"
                            placeholder="nama@email.com" autocomplete="email" required>
                    </div>

                    <button type="submit" class="pm-btn pm-btn--primary pm-btn--block">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i> Kirim Tautan Reset
                    </button>
                </form>

                <p class="pm-auth__foot">
                    <a href="<?= site_url('login') ?>"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke login</a>
                </p>
            </div>
        </main>
    </div>
</body>

</html>
