<?php
$pageTitle = 'Presma UBSI - Kontak';
$activeNav = 'kontak';
?>
<?php include(APPPATH . 'Views/layouts/head.php'); ?>

<body class="pm-page contact-page">
    <?php include(APPPATH . 'Views/layouts/navbar.php'); ?>

    <main class="contact-main">
        <header class="contact-heading">
            <h1>Hubungi kami</h1>
            <span>Informasi dan bantuan terkait portal prestasi mahasiswa.</span>
        </header>

        <section class="contact-layout" aria-label="Informasi kontak UBSI">
            <div class="contact-address">
                <span class="contact-label">Alamat kampus</span>
                <h2>Kampus Kwitang</h2>
                <address>
                    Jl. Kramat Raya No. 98, RT.2/RW.9, Kwitang,
                    Kec. Senen, Kota Jakarta Pusat, DKI Jakarta 10450
                </address>
                <a class="contact-map-link" href="https://maps.google.com/?q=Universitas+Bina+Sarana+Informatika+Kramat+Raya+98" target="_blank" rel="noopener">
                    <i class="fas fa-location-arrow" aria-hidden="true"></i>
                    Buka di Google Maps
                </a>
            </div>

            <div class="contact-details">
                <a class="contact-row" href="https://wa.me/628119940851" target="_blank" rel="noopener">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    <span>
                        <small>WhatsApp</small>
                        <strong>+62 811-9940-851</strong>
                    </span>
                    <i class="fas fa-arrow-right contact-row-arrow" aria-hidden="true"></i>
                </a>

                <a class="contact-row" href="mailto:info@bsi.ac.id">
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                    <span>
                        <small>Email</small>
                        <strong>info@bsi.ac.id</strong>
                    </span>
                    <i class="fas fa-arrow-right contact-row-arrow" aria-hidden="true"></i>
                </a>

                <a class="contact-row" href="<?= site_url('prestasi') ?>">
                    <i class="fas fa-trophy" aria-hidden="true"></i>
                    <span>
                        <small>Portal</small>
                        <strong>Lihat data prestasi</strong>
                    </span>
                    <i class="fas fa-arrow-right contact-row-arrow" aria-hidden="true"></i>
                </a>
            </div>
        </section>
    </main>

    <?php include(APPPATH . 'Views/layouts/footer.php'); ?>
</body>

</html>
