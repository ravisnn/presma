<?php
$pageTitle = 'Presma UBSI - Reset Password';
$token = isset($token) && is_string($token) ? $token : '';
?>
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
                <h2>Atur ulang password</h2>
                <p>
                    Buat password baru yang kuat untuk mengamankan akun
                    prestasimu di Presma UBSI.
                </p>
            </div>
            <div class="pm-auth__meta">&copy; <?= date('Y') ?> Presma UBSI — Bina Sarana Informatika</div>
        </aside>

        <!-- Form side -->
        <main class="pm-auth__form-side">
            <div class="pm-auth__card">
                <h1 class="text-center">Reset Password</h1>
                <p class="text-center">Masukkan password baru Anda di bawah ini.</p>

                <?php if (session('error')): ?>
                    <div class="pm-alert pm-alert--error" role="alert">
                        <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
                        <span><?= session('error') ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('forgot_password/updatePassword') ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="token" value="<?= esc($token) ?>">

                    <div class="pm-field">
                        <label class="pm-label" for="password">Password Baru</label>
                        <div style="position:relative">
                            <input class="pm-input" type="password" name="password" id="password"
                                placeholder="Masukkan password baru" autocomplete="new-password"
                                minlength="8" required style="padding-right:2.75rem">
                            <button type="button" id="togglePassword" aria-label="Tampilkan password"
                                style="position:absolute;top:0;right:0;height:100%;padding:0 .9rem;background:none;border:0;color:#64748B;cursor:pointer">
                                <i class="fas fa-eye-slash" id="eyeIcon" aria-hidden="true"></i>
                            </button>
                        </div>
                        <?php if (isset(session('errors')['password'])): ?>
                            <span class="pm-error"><?= session('errors')['password'] ?></span>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="pm-btn pm-btn--primary pm-btn--block">
                        <i class="fas fa-key" aria-hidden="true"></i> Perbarui Password
                    </button>
                </form>

                <p class="pm-auth__foot">
                    <a href="<?= site_url('login') ?>"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke login</a>
                </p>
            </div>
        </main>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('togglePassword');
            var field = document.getElementById('password');
            var icon = document.getElementById('eyeIcon');
            if (!btn || !field || !icon) return;
            btn.addEventListener('click', function () {
                var show = field.type === 'password';
                field.type = show ? 'text' : 'password';
                icon.className = show ? 'fas fa-eye' : 'fas fa-eye-slash';
                btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                btn.setAttribute('title', show ? 'Sembunyikan password' : 'Tampilkan password');
            });
        })();
    </script>
</body>

</html>
