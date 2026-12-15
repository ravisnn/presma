<!-- Footer -->
<footer class="pm-footer" id="kontak">
    <div class="pm-container">
        <div class="pm-footer__grid">
            <section class="pm-footer__about" aria-labelledby="footer-brand">
                <a class="pm-footer__brand" href="<?= site_url('index') ?>">
                    <img src="<?= base_url('assets/Img/BSI.png') ?>" alt="" width="48" height="48">
                    <span>
                        <h3 id="footer-brand">Presma UBSI</h3>
                        <small>Portal Prestasi Mahasiswa</small>
                    </span>
                </a>
                <p>
                    Ruang untuk menelusuri dan mendokumentasikan capaian mahasiswa
                    Universitas Bina Sarana Informatika.
                </p>
            </section>

            <nav aria-label="Tautan footer">
                <h4>Akses</h4>
                <ul class="pm-footer__list">
                    <li><a href="<?= site_url('index') ?>">Beranda</a></li>
                    <li><a href="<?= site_url('prestasi') ?>">Data Prestasi</a></li>
                    <?php if (session()->get('logged_in') === true): ?>
                        <li><a href="<?= session()->get('role') === 'Admin' ? site_url('dashboard_admin') : site_url('dashboard_mahasiswa') ?>">Dashboard</a></li>
                        <li><a href="<?= site_url('logout') ?>">Keluar</a></li>
                    <?php else: ?>
                        <li><a href="<?= site_url('login') ?>">Masuk</a></li>
                    <?php endif; ?>
                </ul>
            </nav>

            <section aria-labelledby="footer-contact-title">
                <h4 id="footer-contact-title">Informasi Kampus</h4>
                <ul class="pm-footer__list pm-footer__contact">
                    <li>
                        <i class="fas fa-location-dot" aria-hidden="true"></i>
                        <span><strong>Alamat</strong>Jl. Kramat Raya No. 98, RT.2/RW.9, Kwitang, Kec. Senen, Kota Jakarta Pusat, DKI Jakarta 10450</span>
                    </li>
                    <li>
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                        <span><strong>WhatsApp</strong><a href="https://wa.me/628119940851">+62 811-9940-851</a></span>
                    </li>
                    <li>
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        <span><strong>Email</strong><a href="mailto:info@bsi.ac.id">info@bsi.ac.id</a></span>
                    </li>
                </ul>
            </section>
        </div>

        <div class="pm-footer__bottom">
            <span>&copy; <?= date('Y') ?> Presma UBSI. Hak Cipta Dilindungi.</span>
            <span>Universitas Bina Sarana Informatika</span>
        </div>
    </div>
</footer>
<!-- End Footer -->
