<?php
$activeNav = $activeNav ?? '';
$navLinks = [
    'home'     => ['label' => 'Home', 'url' => site_url('index')],
    'prestasi' => ['label' => 'Prestasi', 'url' => site_url('prestasi')],
    'kontak'   => ['label' => 'Kontak', 'url' => site_url('contact')],
];
$isLoggedIn = session()->get('logged_in') === true;
$dashboardUrl = session()->get('role') === 'Admin'
    ? site_url('dashboard_admin')
    : site_url('dashboard_mahasiswa');
?>
<!-- Navbar -->
<nav class="pm-nav" id="pmNav" data-default-active="<?= esc($activeNav) ?>">
    <div class="pm-nav__inner">
        <a href="<?php echo site_url('index') ?>" class="pm-nav__brand">
            <img src="<?php echo base_url(); ?>assets/Img/BSI.png" alt="Logo UBSI">
            <span>
                Presma UBSI
                <small>Prestasi Mahasiswa</small>
            </span>
        </a>

        <div class="pm-nav__menu">
            <?php foreach ($navLinks as $key => $link): ?>
                <a href="<?= $link['url'] ?>"
                    class="nav-link pm-nav__link <?= $activeNav === $key ? 'active is-active' : '' ?>"
                    data-nav-key="<?= esc($key) ?>"
                    <?= $activeNav === $key ? 'aria-current="page"' : '' ?>>
                    <?= $link['label'] ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="pm-nav__actions">
            <?php if ($isLoggedIn): ?>
                <a href="<?= $dashboardUrl ?>" class="pm-btn pm-btn--primary pm-btn--sm">
                    <i class="fas fa-gauge-high" aria-hidden="true"></i> Dashboard
                </a>
            <?php else: ?>
                <a href="<?= site_url('login') ?>" class="pm-btn pm-btn--primary pm-btn--sm">
                    <i class="fas fa-right-to-bracket" aria-hidden="true"></i> Login
                </a>
            <?php endif; ?>
            <button type="button" class="pm-nav__toggle" id="pmNavToggle"
                aria-expanded="false" aria-controls="pmNavDrawer" aria-label="Buka menu navigasi">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <div class="pm-nav__drawer" id="pmNavDrawer">
        <?php if ($isLoggedIn): ?>
            <a href="<?= $dashboardUrl ?>">Dashboard</a>
            <a href="<?= site_url('logout') ?>">Logout</a>
        <?php endif; ?>
        <?php foreach ($navLinks as $key => $link): ?>
            <a href="<?= $link['url'] ?>" class="nav-link <?= $activeNav === $key ? 'active is-active' : '' ?>"
                data-nav-key="<?= esc($key) ?>"
                <?= $activeNav === $key ? 'aria-current="page"' : '' ?>>
                <?= $link['label'] ?>
            </a>
        <?php endforeach; ?>
    </div>
</nav>
<!-- End Navbar -->

<script>
    (function () {
        var nav = document.getElementById('pmNav');
        var toggle = document.getElementById('pmNavToggle');
        var drawer = document.getElementById('pmNavDrawer');

        if (nav) {
            var syncActiveLink = function () {
                var activeKey = nav.getAttribute('data-default-active');

                nav.querySelectorAll('[data-nav-key]').forEach(function (link) {
                    var active = link.getAttribute('data-nav-key') === activeKey;
                    link.classList.toggle('active', active);
                    link.classList.toggle('is-active', active);

                    if (active) {
                        link.setAttribute('aria-current', 'page');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });
            };

            syncActiveLink();
            window.addEventListener('hashchange', syncActiveLink);
        }

        if (toggle && drawer) {
            toggle.addEventListener('click', function () {
                var open = drawer.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }

        var onScroll = function () {
            if (!nav) return;
            nav.classList.toggle('is-scrolled', window.scrollY > 8);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    })();
</script>
