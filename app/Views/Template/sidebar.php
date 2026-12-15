<?php
$activeSide = $activeSide ?? '';
$pageSub = $pageSub ?? '';
?>
<!-- Sidebar -->
<div class="pm-side-backdrop" id="pmSideBackdrop"></div>

<aside class="pm-side" id="pmSidebar" aria-label="Menu utama">
    <div class="pm-side__head">
        <img src="<?= base_url('assets/Img/BSI.png') ?>" alt="Logo UBSI">
        <span>
            Presma UBSI
            <small>Panel Admin</small>
        </span>
    </div>

    <nav class="pm-side__nav">
        <a href="<?= site_url('dashboard_admin') ?>"
            class="pm-side__link <?= $activeSide === 'dashboard' ? 'is-active' : '' ?>">
            <i class="fas fa-gauge-high" aria-hidden="true"></i> Dashboard
        </a>

        <div class="pm-side__label">Data Prestasi</div>
        <button type="button" class="pm-side__link" data-collapse="sideGroupPrestasi"
            aria-expanded="true" aria-controls="sideGroupPrestasi">
            <i class="fas fa-database" aria-hidden="true"></i> Kelola Data
            <i class="fas fa-chevron-down pm-side__chev" aria-hidden="true"></i>
        </button>
        <div class="pm-side__sub is-open" id="sideGroupPrestasi">
            <a href="<?= site_url('form_admin') ?>"
                class="<?= $activeSide === 'form_admin' ? 'is-active' : '' ?>">
                <i class="fas fa-file-lines" aria-hidden="true"></i> Form Admin
            </a>
            <a href="<?= site_url('form') ?>"
                class="<?= $activeSide === 'form' ? 'is-active' : '' ?>">
                <i class="fas fa-file-pen" aria-hidden="true"></i> Form Prestasi
            </a>
            <a href="<?= site_url('table_admin') ?>"
                class="<?= $activeSide === 'table_admin' ? 'is-active' : '' ?>">
                <i class="fas fa-table" aria-hidden="true"></i> Tabel Admin
            </a>
            <a href="<?= site_url('table') ?>"
                class="<?= $activeSide === 'table' ? 'is-active' : '' ?>">
                <i class="fas fa-table-list" aria-hidden="true"></i> Tabel Prestasi
            </a>
        </div>
    </nav>

    <div class="pm-side__foot">
        <a href="<?= site_url('logout') ?>" class="pm-side__link">
            <i class="fas fa-right-from-bracket" aria-hidden="true"></i> Log Out
        </a>
    </div>
</aside>
<!-- End Sidebar -->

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
