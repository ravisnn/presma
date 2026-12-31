<?php
$pageTitle = 'Presma UBSI - Kontak';
$activeNav = 'kontak';
?>
<?php include(APPPATH . 'Views/Layouts/head.php'); ?>

<body class="pm-page contact-page">
    <?php include(APPPATH . 'Views/Layouts/navbar.php'); ?>

    <main class="contact-main">
        <header class="contact-heading pm-reveal">
            <h1>Hubungi kami</h1>
            <span>Informasi dan bantuan terkait portal prestasi mahasiswa.</span>
        </header>

        <section class="contact-layout" aria-label="Informasi kontak UBSI">
            <div class="contact-address pm-reveal" style="--pm-delay:100ms">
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

            <div class="contact-details pm-reveal" style="--pm-delay:200ms">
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

    <?php include(APPPATH . 'Views/Layouts/footer.php'); ?>

    <script>
        (function() {
            var reveals = document.querySelectorAll('.pm-reveal');
            var observerType = window['IntersectionObserver'];
            if (!observerType ||
                window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                reveals.forEach(function(el) {
                    el.classList.add('is-visible');
                });
                return;
            }
            var io = new observerType(function(entries) {
                entries.forEach(function(e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('is-visible');
                        io.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0.1
            });
            reveals.forEach(function(el) {
                io.observe(el);
            });
        })();
    </script>
</body>

</html>