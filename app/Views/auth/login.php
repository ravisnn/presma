<?php $pageTitle = 'Presma UBSI - Login'; ?>
<?php include(APPPATH . 'Views/layouts/head.php'); ?>

<body>
    <div class="pm-auth">
        <!-- Brand panel -->
        <aside class="pm-auth__panel">
            <div class="pm-auth__brand">
                <img src="<?= base_url('assets/Img/BSI.png') ?>" alt="Logo UBSI">
                <span>Presma UBSI</span>
            </div>
            <div class="pm-auth__copy text-center">
                <h2>Selamat datang</h2>
                <p>
                    Masuk untuk mencatat prestasi, mengunggah sertifikat, dan memantau
                    perkembangan capaianmu di Universitas Bina Sarana Informatika.
                </p>
            </div>
            <div class="pm-auth__meta">&copy; <?= date('Y') ?> Presma UBSI — Bina Sarana Informatika</div>
        </aside>

        <!-- Form side -->
        <main class="pm-auth__form-side">
            <div class="pm-auth__card">
                <h1 class="text-center">Masuk Akun</h1>
                <p class="text-center">Gunakan akun yang terdaftar untuk melanjutkan.</p>

                <?php if (session()->has('error')): ?>
                    <div class="pm-alert pm-alert--error" role="alert">
                        <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
                        <span><?= session('error') ?></span>
                    </div>
                <?php endif; ?>
                <?php if (session()->has('success')): ?>
                    <div class="pm-alert pm-alert--success" role="status">
                        <i class="fas fa-circle-check" aria-hidden="true"></i>
                        <span><?= session('success') ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('login_action') ?>" method="POST" novalidate>
                    <div class="pm-field">
                        <label class="pm-label" for="user">Username</label>
                        <input class="pm-input" type="text" name="user" id="user"
                            placeholder="Masukkan username" autocomplete="username"
                            value="<?= old('user') ?>">
                        <?php if (isset(session('errors')['user'])): ?>
                            <span class="pm-error"><?= session('errors')['user'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pm-field">
                        <label class="pm-label" for="password">Password</label>
                        <div class="pm-password-row">
                            <input class="pm-input" type="password" name="password" id="password"
                                placeholder="••••••••" autocomplete="current-password">
                            <button type="button" id="togglePassword" class="pm-password-toggle" aria-label="Tampilkan password" title="Tampilkan password" data-visible="false">
                                <i class="fas fa-eye-slash" id="eyeIcon" aria-hidden="true"></i>
                            </button>
                        </div>
                        <?php if (isset(session('errors')['password'])): ?>
                            <span class="pm-error"><?= session('errors')['password'] ?></span>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="pm-btn pm-btn--primary pm-btn--block pm-login-submit">
                        Masuk
                    </button>
                </form>

                <p class="pm-auth__foot pm-auth__foot--split">
                    <a href="<?= site_url('forgot_password') ?>"><i class="fas fa-key" aria-hidden="true"></i> Lupa Password</a>
                    <a href="<?= site_url('index') ?>"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke Beranda</a>
                </p>
            </div>
        </main>
    </div>

    <script>
        (function() {
            var btn = document.getElementById('togglePassword');
            var field = document.getElementById('password');
            var icon = document.getElementById('eyeIcon');
            if (!btn || !field || !icon) return;

            function syncPasswordToggle() {
                var visible = field.type === 'text';
                icon.className = visible ? 'fas fa-eye' : 'fas fa-eye-slash';
                var label = visible ? 'Sembunyikan password' : 'Tampilkan password';
                btn.dataset.visible = visible ? 'true' : 'false';
                btn.setAttribute('aria-label', label);
                btn.setAttribute('title', label);
            }

            btn.addEventListener('click', function() {
                field.type = field.type === 'password' ? 'text' : 'password';
                syncPasswordToggle();
            });

            syncPasswordToggle();
        })();
    </script>
</body>

</html>