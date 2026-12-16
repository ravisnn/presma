<?php $activeSide = $activeSide ?? ''; ?>
<!-- Sidebar Mahasiswa -->
<div class="pm-side-backdrop" id="pmSideBackdrop"></div>

<aside class="pm-side" id="pmSidebar" aria-label="Menu utama">
    <div class="pm-side__head">
        <img src="<?= base_url('assets/Img/BSI.png') ?>" alt="Logo UBSI">
        <span>
            Presma UBSI
            <small>Akun Mahasiswa</small>
        </span>
    </div>

    <nav class="pm-side__nav">
        <a href="<?= site_url('dashboard_mahasiswa') ?>"
            class="pm-side__link <?= $activeSide === 'dashboard' ? 'is-active' : '' ?>">
            <i class="fas fa-gauge-high" aria-hidden="true"></i> Dashboard
        </a>

        <div class="pm-side__label">Data Mahasiswa</div>
        <button type="button" class="pm-side__link" data-collapse="sideGroupMhs"
            aria-expanded="true" aria-controls="sideGroupMhs">
            <i class="fas fa-user-graduate" aria-hidden="true"></i> Menu Mahasiswa
            <i class="fas fa-chevron-down pm-side__chev" aria-hidden="true"></i>
        </button>
        <div class="pm-side__sub is-open" id="sideGroupMhs">
            <a href="<?= site_url('cek_prestasi') ?>"
                class="<?= $activeSide === 'cek_prestasi' ? 'is-active' : '' ?>">
                <i class="fas fa-magnifying-glass-chart" aria-hidden="true"></i> Cek Prestasi
            </a>
            <a href="<?= site_url('report') ?>"
                class="<?= $activeSide === 'report' ? 'is-active' : '' ?>">
                <i class="fas fa-comment-dots" aria-hidden="true"></i> Kritik dan Saran
            </a>
        </div>
    </nav>

    <div class="pm-side__foot">
        <a href="<?= site_url('logout') ?>" class="pm-side__link">
            <i class="fas fa-right-from-bracket" aria-hidden="true"></i> Log Out
        </a>
    </div>
</aside>
<!-- End Sidebar Mahasiswa -->

<script>
    (function () {
        document.querySelectorAll('[data-collapse]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(btn.getAttribute('data-collapse'));
                if (!target) return;
                var open = target.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        });
    })();
</script>
