<?php $pageTitle = 'Presma UBSI - Form Admin'; $activeSide = 'form_admin'; $pageSub = 'Input akun pengguna baru'; ?>
<?php include(APPPATH . 'Views/Layouts/head.php'); ?>

<body>
    <?php include(APPPATH . 'Views/Layouts/sidebar_admin.php'); ?>

    <div class="pm-app">
        <?php include(APPPATH . 'Views/Layouts/topbar.php'); ?>

        <div class="pm-card pm-card--pad pm-reveal">
            <form action="<?= base_url('form_submit_admin') ?>" method="post" enctype="multipart/form-data">
                <div class="pm-form-grid pm-form-grid--2">
                    <div class="pm-field">
                        <label class="pm-label" for="username">Username <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                        <input class="pm-input" type="text" name="username" id="username"
                            value="<?= old('username') ?>" autocomplete="username"
                            placeholder="Username akun">
                        <?php if (isset(session('errors')['username'])): ?>
                            <span class="pm-error"><?= session('errors')['username'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pm-field">
                        <label class="pm-label" for="password">Password <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                        <div style="position:relative">
                            <input class="pm-input" type="password" name="password" id="password"
                                value="<?= old('password') ?>" autocomplete="new-password"
                                placeholder="Password akun" style="padding-right:2.75rem"
                                aria-describedby="password-error">
                            <button type="button" onclick="togglePassword()" aria-label="Tampilkan password"
                                style="position:absolute;top:0;right:0;height:100%;padding:0 .9rem;background:none;border:0;color:#64748B;cursor:pointer">
                                <i class="fas fa-eye-slash" id="eyeIcon" aria-hidden="true"></i>
                            </button>
                        </div>
                        <?php if (isset(session('errors')['password'])): ?>
                            <span id="password-error" class="pm-error"><?= session('errors')['password'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pm-field">
                        <label class="pm-label" for="nama">Nama <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                        <input class="pm-input" type="text" name="nama" id="nama"
                            value="<?= old('nama') ?>" placeholder="Nama lengkap">
                        <?php if (isset(session('errors')['nama'])): ?>
                            <span class="pm-error"><?= session('errors')['nama'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pm-field">
                        <label class="pm-label" for="email">Email <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                        <input class="pm-input" type="text" name="email" id="email"
                            value="<?= old('email') ?>" placeholder="nama@email.com">
                        <?php if (isset(session('errors')['email'])): ?>
                            <span class="pm-error"><?= session('errors')['email'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pm-field">
                        <label class="pm-label" for="role">Role <span class="pm-required" aria-label="Wajib diisi">*</span></label>
                        <select class="pm-select pm-input" name="role" id="role">
                            <option value="" disabled selected>Pilih Role</option>
                            <option value="Admin" <?= old('role') == 'Admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="Mahasiswa" <?= old('role') == 'Mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
                        </select>
                        <?php if (isset(session('errors')['role'])): ?>
                            <span class="pm-error"><?= session('errors')['role'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pm-field">
                        <label class="pm-label" for="nim">NIM <span class="pm-optional">(Opsional)</span></label>
                        <input class="pm-input" type="number" name="nim" id="nim"
                            value="<?= old('nim') ?>" placeholder="Nomor induk mahasiswa">
                        <?php if (isset(session('errors')['nim'])): ?>
                            <span class="pm-error"><?= session('errors')['nim'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pm-field">
                        <label class="pm-label" for="telp">Nomor Telepon <span class="pm-optional">(Opsional)</span></label>
                        <input class="pm-input" type="number" name="telp" id="telp"
                            value="<?= old('telp') ?>" placeholder="08xxxxxxxxxx">
                        <?php if (isset(session('errors')['telp'])): ?>
                            <span class="pm-error"><?= session('errors')['telp'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pm-field">
                        <label class="pm-label" for="prodi">Program Studi <span class="pm-optional">(Opsional)</span></label>
                        <select class="pm-select pm-input" name="prodi" id="prodi">
                            <option value="" disabled selected>Pilih program studi</option>

                            <!-- Fakultas Teknik & Informatika -->
                            <option value="Sistem Informasi (S1) - Teknik & Informatika" <?= (old('prodi') == 'Sistem Informasi (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Sistem Informasi (S1) -
                                Teknik & Informatika</option>
                            <option value="Teknologi Informasi (S1) - Teknik & Informatika"
                                <?= (old('prodi') == 'Teknologi Informasi (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Teknologi Informasi (S1) - Teknik & Informatika</option>
                            <option value="Software Engineering (S1) - Teknik & Informatika"
                                <?= (old('prodi') == 'Software Engineering (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Software Engineering (S1) - Teknik & Informatika</option>
                            <option value="Informatika (S1) - Teknik & Informatika" <?= (old('prodi') == 'Informatika (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Informatika (S1) - Teknik &
                                Informatika</option>
                            <option value="Teknik Industri (S1) - Teknik & Informatika" <?= (old('prodi') == 'Teknik Industri (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Teknik Industri (S1) -
                                Teknik & Informatika</option>
                            <option value="Teknik Elektro (S1) - Teknik & Informatika" <?= (old('prodi') == 'Teknik Elektro (S1) - Teknik & Informatika') ? 'selected' : '' ?>>Teknik Elektro (S1) -
                                Teknik & Informatika</option>
                            <option value="Sistem Informasi (D3) - Teknik & Informatika" <?= (old('prodi') == 'Sistem Informasi (D3) - Teknik & Informatika') ? 'selected' : '' ?>>Sistem Informasi (D3) -
                                Teknik & Informatika</option>
                            <option value="Sistem Informasi Akuntansi (D3) - Teknik & Informatika"
                                <?= (old('prodi') == 'Sistem Informasi Akuntansi (D3) - Teknik & Informatika') ? 'selected' : '' ?>>Sistem Informasi Akuntansi (D3) - Teknik & Informatika</option>
                            <option value="Teknologi Komputer (D3) - Teknik & Informatika"
                                <?= (old('prodi') == 'Teknologi Komputer (D3) - Teknik & Informatika') ? 'selected' : '' ?>>Teknologi Komputer (D3) - Teknik & Informatika</option>

                            <!-- Fakultas Komunikasi & Bahasa -->
                            <option value="Ilmu Komunikasi (S1) - Komunikasi & Bahasa" <?= (old('prodi') == 'Ilmu Komunikasi (S1) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Ilmu Komunikasi (S1) -
                                Komunikasi & Bahasa</option>
                            <option value="Sastra Inggris (S1) - Komunikasi & Bahasa" <?= (old('prodi') == 'Sastra Inggris (S1) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Sastra Inggris (S1) -
                                Komunikasi & Bahasa</option>
                            <option value="Public Relations (D3) - Komunikasi & Bahasa" <?= (old('prodi') == 'Public Relations (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Public Relations (D3) -
                                Komunikasi & Bahasa</option>
                            <option value="Broadcasting (D3) - Komunikasi & Bahasa" <?= (old('prodi') == 'Broadcasting (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Broadcasting (D3) - Komunikasi &
                                Bahasa</option>
                            <option value="Advertising (D3) - Komunikasi & Bahasa" <?= (old('prodi') == 'Advertising (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Advertising (D3) - Komunikasi &
                                Bahasa</option>
                            <option value="Bahasa Inggris (D3) - Komunikasi & Bahasa" <?= (old('prodi') == 'Bahasa Inggris (D3) - Komunikasi & Bahasa') ? 'selected' : '' ?>>Bahasa Inggris (D3) -
                                Komunikasi & Bahasa</option>

                            <!-- Fakultas Ekonomi & Bisnis -->
                            <option value="Manajemen (S1) - Ekonomi & Bisnis" <?= (old('prodi') == 'Manajemen (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Manajemen (S1) - Ekonomi & Bisnis</option>
                            <option value="Akuntansi (S1) - Ekonomi & Bisnis" <?= (old('prodi') == 'Akuntansi (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Akuntansi (S1) - Ekonomi & Bisnis</option>
                            <option value="Pariwisata (S1) - Ekonomi & Bisnis" <?= (old('prodi') == 'Pariwisata (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Pariwisata (S1) - Ekonomi & Bisnis</option>
                            <option value="Hukum Bisnis (S1) - Ekonomi & Bisnis" <?= (old('prodi') == 'Hukum Bisnis (S1) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Hukum Bisnis (S1) - Ekonomi & Bisnis
                            </option>
                            <option value="Administrasi Perkantoran (D3) - Ekonomi & Bisnis"
                                <?= (old('prodi') == 'Administrasi Perkantoran (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Administrasi Perkantoran (D3) - Ekonomi & Bisnis</option>
                            <option value="Akuntansi (D3) - Ekonomi & Bisnis" <?= (old('prodi') == 'Akuntansi (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Akuntansi (D3) - Ekonomi & Bisnis</option>
                            <option value="Administrasi Bisnis (D3) - Ekonomi & Bisnis"
                                <?= (old('prodi') == 'Administrasi Bisnis (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Administrasi Bisnis (D3) - Ekonomi & Bisnis</option>
                            <option value="Manajemen Pajak (D3) - Ekonomi & Bisnis" <?= (old('prodi') == 'Manajemen Pajak (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Manajemen Pajak (D3) - Ekonomi
                                & Bisnis</option>
                            <option value="Perhotelan (D3) - Ekonomi & Bisnis" <?= (old('prodi') == 'Perhotelan (D3) - Ekonomi & Bisnis') ? 'selected' : '' ?>>Perhotelan (D3) - Ekonomi & Bisnis</option>
                        </select>
                        <?php if (isset(session('errors')['prodi'])): ?>
                            <span class="pm-error"><?= session('errors')['prodi'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pm-field">
                        <label class="pm-label" for="kampus">Kampus <span class="pm-optional">(Opsional)</span></label>
                        <select class="pm-select pm-input" name="kampus" id="kampus">
                            <option value="" disabled selected>Pilih kampus</option>
                            <option value="UBSI KRAMAT 98" <?= (old('kampus') == 'UBSI KRAMAT 98') ? 'selected' : '' ?>>UBSI KRAMAT 98</option>
                            <option value="UBSI DEWI SARTIKA A" <?= (old('kampus') == 'UBSI DEWI SARTIKA A') ? 'selected' : '' ?>>UBSI DEWI SARTIKA A</option>
                            <option value="UBSI DEWI SARTIKA B" <?= (old('kampus') == 'UBSI DEWI SARTIKA B') ? 'selected' : '' ?>>UBSI DEWI SARTIKA B</option>
                            <option value="UBSI SALEMBA 22" <?= (old('kampus') == 'UBSI SALEMBA 22') ? 'selected' : '' ?>>UBSI SALEMBA 22</option>
                            <option value="UBSI SLIPI" <?= (old('kampus') == 'UBSI SLIPI') ? 'selected' : '' ?>>UBSI
                                SLIPI</option>
                            <option value="UBSI PEMUDA" <?= (old('kampus') == 'UBSI PEMUDA') ? 'selected' : '' ?>>UBSI
                                PEMUDA</option>
                            <option value="UBSI JATIWARINGIN" <?= (old('kampus') == 'UBSI JATIWARINGIN') ? 'selected' : '' ?>>UBSI JATIWARINGIN</option>
                            <option value="UBSI KALIMALANG" <?= (old('kampus') == 'UBSI KALIMALANG') ? 'selected' : '' ?>>UBSI KALIMALANG</option>
                            <option value="UBSI KALIABANG" <?= (old('kampus') == 'UBSI KALIABANG') ? 'selected' : '' ?>>UBSI KALIABANG</option>
                            <option value="UBSI CUT MUTIAH" <?= (old('kampus') == 'UBSI CUT MUTIAH') ? 'selected' : '' ?>>UBSI CUT MUTIAH</option>
                            <option value="UBSI MARGONDA" <?= (old('kampus') == 'UBSI MARGONDA') ? 'selected' : '' ?>>
                                UBSI MARGONDA</option>
                            <option value="UBSI CENGKARENG" <?= (old('kampus') == 'UBSI CENGKARENG') ? 'selected' : '' ?>>UBSI CENGKARENG</option>
                            <option value="UBSI TANGERANG" <?= (old('kampus') == 'UBSI TANGERANG') ? 'selected' : '' ?>>UBSI TANGERANG</option>
                            <option value="UBSI CILEDUG" <?= (old('kampus') == 'UBSI CILEDUG') ? 'selected' : '' ?>>
                                UBSI CILEDUG</option>
                            <option value="UBSI FATMAWATI" <?= (old('kampus') == 'UBSI FATMAWATI') ? 'selected' : '' ?>>UBSI FATMAWATI</option>
                            <option value="UBSI CIPUTAT" <?= (old('kampus') == 'UBSI CIPUTAT') ? 'selected' : '' ?>>
                                UBSI CIPUTAT</option>
                            <option value="UBSI KARAWANG" <?= (old('kampus') == 'UBSI KARAWANG') ? 'selected' : '' ?>>
                                UBSI KARAWANG</option>
                            <option value="UBSI CIKARANG" <?= (old('kampus') == 'UBSI CIKARANG') ? 'selected' : '' ?>>
                                UBSI CIKARANG</option>
                            <option value="UBSI CIBITUNG" <?= (old('kampus') == 'UBSI CIBITUNG') ? 'selected' : '' ?>>
                                UBSI CIBITUNG</option>
                            <option value="UBSI CILEBUT" <?= (old('kampus') == 'UBSI CILEBUT') ? 'selected' : '' ?>>
                                UBSI CILEBUT</option>
                            <option value="UBSI CIKAMPEK" <?= (old('kampus') == 'UBSI CIKAMPEK') ? 'selected' : '' ?>>
                                UBSI CIKAMPEK</option>
                        </select>
                        <?php if (isset(session('errors')['kampus'])): ?>
                            <span class="pm-error"><?= session('errors')['kampus'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pm-field">
                        <label class="pm-label" for="sertifikat">Sertifikat <span class="pm-optional">(Opsional)</span></label>
                        <input class="pm-input" type="file" name="sertifikat[]" id="sertifikat" multiple accept="application/pdf,image/*">
                        <span class="pm-form-hint">Boleh pilih lebih dari satu file.</span>
                        <?php if (isset(session('errors')['sertifikat'])): ?>
                            <span class="pm-error"><?= session('errors')['sertifikat'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pm-field" style="grid-column:1/-1;display:flex;gap:.75rem;flex-wrap:wrap;margin-top:.5rem">
                        <button id="submitBtn" type="submit" class="pm-btn pm-btn--primary">
                            <i class="fas fa-user-plus" aria-hidden="true"></i> Tambah Data
                        </button>
                        <button id="cancelBtn" type="button" class="pm-btn pm-btn--danger">
                            <i class="fas fa-xmark" aria-hidden="true"></i> Batal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.pm-reveal').forEach(function (el) {
            el.classList.add('is-visible');
        });

        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                title: 'Berhasil!',
                text: '<?= session()->getFlashdata('success') ?>',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        <?php endif; ?>

        function clearInputs() {
            document.getElementById("username").value = "";
            document.getElementById("password").value = "";
            document.getElementById("nama").value = "";
            document.getElementById("email").value = "";
            document.getElementById("role").value = "";
            document.getElementById("nim").value = "";
            document.getElementById("telp").value = "";
            document.getElementById("prodi").value = "";
            document.getElementById("kampus").value = "";
            document.getElementById("sertifikat").value = "";
        }

        document.getElementById("cancelBtn").addEventListener("click", clearInputs);

        function togglePassword() {
            var passwordField = document.getElementById('password');
            var eyeIcon = document.getElementById('eyeIcon');
            var show = passwordField.type === 'password';
            passwordField.type = show ? 'text' : 'password';
            eyeIcon.className = show ? 'fas fa-eye' : 'fas fa-eye-slash';
        }
    </script>
</body>

</html>
