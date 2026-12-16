<?php $pageTitle = 'Presma UBSI - Prestasi Mahasiswa';
$activeNav = 'home'; ?>
<?php include(APPPATH . 'Views/Layouts/head.php'); ?>

<body class="pm-page pm-landing">

    <?php include(APPPATH . 'Views/Layouts/navbar.php'); ?>

    <!-- Hero -->
    <header class="pm-hero">
        <div class="pm-container pm-hero__grid">
            <div class="pm-reveal">
                <h1>Raih, Dokumentasikan, Rayakan Prestasimu</h1>
                <p class="pm-hero__lead">
                    Presma UBSI adalah pusat dokumentasi prestasi mahasiswa UBSI.
                    Catat setiap capaian, unggah sertifikat, dan tampilkan karya terbaikmu
                    dalam satu platform yang rapi dan terverifikasi.
                </p>
                <div class="pm-hero__ctas">
                    <a href="<?= site_url('prestasi') ?>" class="pm-btn pm-btn--primary">
                        <i class="fas fa-trophy" aria-hidden="true"></i> Lihat Data Prestasi
                    </a>
                    <?php if (session()->get('logged_in') === true): ?>
                        <a href="<?= session()->get('role') === 'Admin' ? site_url('dashboard_admin') : site_url('dashboard_mahasiswa') ?>" class="pm-btn pm-btn--ghost-light">
                            <i class="fas fa-gauge-high" aria-hidden="true"></i> Buka Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?= site_url('login') ?>" class="pm-btn pm-btn--ghost-light">
                            <i class="fas fa-right-to-bracket" aria-hidden="true"></i> Masuk Akun
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pm-hero__media pm-reveal" style="--pm-delay:100ms">
                <img src="<?= base_url('assets/Img/Prestasi Mahasiswa.jpg') ?>"
                    alt="Mahasiswa UBSI meraih prestasi">
            </div>
        </div>
    </header>

    <!-- Stats -->
    <section class="pm-stats">
        <div class="pm-container">
            <div class="pm-stats__grid pm-reveal">
                <div class="pm-stat">
                    <div class="pm-stat__num"><?= isset($prestasiCount) ? (int) $prestasiCount : 0 ?></div>
                    <div class="pm-stat__label">Total Prestasi</div>
                </div>
                <div class="pm-stat">
                    <div class="pm-stat__num"><?= isset($mahasiswaCount) ? (int) $mahasiswaCount : 0 ?></div>
                    <div class="pm-stat__label">Mahasiswa Berprestasi</div>
                </div>
                <div class="pm-stat">
                    <div class="pm-stat__num"><?= isset($kategoriCount) ? (int) $kategoriCount : 0 ?></div>
                    <div class="pm-stat__label">Kategori Prestasi</div>
                </div>
                <div class="pm-stat">
                    <div class="pm-stat__num"><?= isset($kampusCount) ? (int) $kampusCount : 0 ?></div>
                    <div class="pm-stat__label">Kampus Terlibat</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur -->
    <section class="pm-section">
        <div class="pm-container">
            <div class="pm-section-head pm-reveal">
                <h2 class="pm-title-lg">Semua prestasi dalam satu tempat</h2>
                <p>Platform terstruktur untuk mencatat, memverifikasi, dan menampilkan capaian mahasiswa.</p>
            </div>

            <div class="pm-zigzag">
                <article class="pm-zzrow pm-reveal">
                    <div class="pm-zzrow__text">
                        <h3><i class="fas fa-database" aria-hidden="true"></i>Dokumentasi Terpusat</h3>
                        <p>Nama, kegiatan, tahun, dan kategori prestasi tercatat dalam satu basis data, sehingga mudah ditemukan kembali.</p>
                    </div>
                </article>

                <article class="pm-zzrow pm-reveal" style="--pm-delay:100ms">
                    <div class="pm-zzrow__text">
                        <h3><i class="fas fa-certificate" aria-hidden="true"></i>Sertifikat Terverifikasi</h3>
                        <p>Unggah sertifikat pendukung agar setiap prestasi dapat diverifikasi keasliannya.</p>
                    </div>
                </article>

                <article class="pm-zzrow pm-reveal" style="--pm-delay:200ms">
                    <div class="pm-zzrow__text">
                        <h3><i class="fas fa-chart-line" aria-hidden="true"></i>Rekap Instan</h3>
                        <p>Dashboard admin dan mahasiswa menampilkan jumlah prestasi secara real-time.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="pm-section pm-section--white">
        <div class="pm-container">
            <div class="pm-section-head pm-reveal">
                <h2 class="pm-title-lg">Arah dan komitmen kami</h2>
            </div>

            <div class="pm-visi-misi">
                <div class="pm-card pm-card--pad pm-reveal">
                    <h3>Visi</h3>
                    <p class="pm-mb-0 pm-muted">
                        Menjadi lembaga pendidikan yang mempersiapkan mahasiswa menjadi pemimpin
                        masa depan yang berprestasi dan berkontribusi secara positif dalam masyarakat.
                    </p>
                </div>

                <div class="pm-card pm-card--pad pm-reveal" style="--pm-delay:100ms">
                    <h3>Misi</h3>
                    <ul class="pm-mb-0 pm-mission-list">
                        <li>Memberikan pendidikan berkualitas yang mempersiapkan mahasiswa menghadapi tantangan dunia nyata.</li>
                        <li>Mendorong inovasi dan penelitian yang berdampak bagi masyarakat.</li>
                        <li>Menyediakan lingkungan belajar yang inklusif dan mendukung.</li>
                        <li>Membina kepemimpinan, etika, dan tanggung jawab sosial mahasiswa.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Galeri -->
    <section class="pm-section">
        <div class="pm-container">
            <div class="pm-section-head pm-reveal">
                <h2 class="pm-title-lg">Momen prestasi mahasiswa</h2>
                <p>Sekilas dokumentasi kegiatan dan capaian mahasiswa UBSI.</p>
            </div>

            <div class="pm-gallery pm-reveal">
                <figure>
                    <img src="<?= base_url('assets/Img/Prestasi Mahasiswa 3.jpg') ?>" alt="Dokumentasi prestasi mahasiswa 1" loading="lazy">
                    <figcaption>Award Ceremony</figcaption>
                </figure>
                <figure>
                    <img src="<?= base_url('assets/Img/Prestasi Mahasiswa 5.jpg') ?>" alt="Dokumentasi prestasi mahasiswa 2" loading="lazy">
                    <figcaption>Kejuaraan Nasional</figcaption>
                </figure>
                <figure>
                    <img src="<?= base_url('assets/Img/Prestasi Mahasiswa 6.jpg') ?>" alt="Dokumentasi prestasi mahasiswa 3" loading="lazy">
                    <figcaption>Seminar &amp; Workshop</figcaption>
                </figure>
                <figure>
                    <img src="<?= base_url('assets/Img/Prestasi Mahasiswa 7.jpg') ?>" alt="Dokumentasi prestasi mahasiswa 4" loading="lazy">
                    <figcaption>Graduation Day</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- Quote -->
    <section class="pm-section pm-section--white">
        <div class="pm-container">
            <figure class="pm-quote pm-reveal">
                <blockquote>
                    "Prestasi bukan sekadar piala di lemari. Ia adalah bukti bahwa kerja keras, disiplin, dan keberanian untuk mencoba selalu membuahkan hasil.”
                </blockquote>
                <figcaption>
                    <strong>Presma UBSI</strong>
                    Semangat mahasiswa Universitas Bina Sarana Informatika
                </figcaption>
            </figure>
        </div>
    </section>

    <!-- CTA -->
    <section class="pm-section">
        <div class="pm-container">
            <div class="pm-cta pm-reveal">
                <h2 class="pm-title-lg">Siap mencatat prestasimu?</h2>
                <p>Masuk ke akunmu, unduh sertifikat, dan biarkan seluruh kampus melihat capaian terbaikmu.</p>
                <?php if (session()->get('logged_in') === true): ?>
                    <a href="<?= session()->get('role') === 'Admin' ? site_url('dashboard_admin') : site_url('dashboard_mahasiswa') ?>" class="pm-btn pm-btn--primary">
                        <i class="fas fa-gauge-high" aria-hidden="true"></i> Buka Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="pm-btn pm-btn--primary">
                        <i class="fas fa-rocket" aria-hidden="true"></i> Mulai Sekarang
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include(APPPATH . 'Views/Layouts/footer.php'); ?>

    <script>
        (function() {
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Reveal on scroll
            var reveals = document.querySelectorAll('.pm-reveal');
            if (reduce || !('IntersectionObserver' in window)) {
                reveals.forEach(function(el) {
                    el.classList.add('is-visible');
                });
            } else {
                var io = new window['IntersectionObserver'](function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.12,
                    rootMargin: '0px 0px -40px 0px'
                });
                reveals.forEach(function(el) {
                    io.observe(el);
                });
            }
        })();
    </script>
</body>

</html>