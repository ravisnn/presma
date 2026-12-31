<?php
$pageSub = $pageSub ?? '';
$userName = ($user['nama'] ?? '') ?: 'Pengguna';
$userRole = $user['role'] ?? '';
?>
<!-- Topbar -->
<header class="pm-topbar">
    <div class="pm-topbar__left">
        <button type="button" class="pm-side-toggle" id="pmSideToggle"
            aria-controls="pmSidebar" aria-expanded="false" aria-label="Buka menu samping">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </button>
        <button type="button" class="pm-side-collapse" id="pmSideCollapse"
            aria-controls="pmSidebar" aria-expanded="true" aria-label="Ciutkan sidebar">
            <i class="fas fa-angles-left" aria-hidden="true"></i>
        </button>
        <div class="pm-topbar__page">
            <h1 class="pm-topbar__title"><?= esc(preg_replace('/^Presma UBSI\s*[-–—]\s*/u', '', $pageTitle ?? 'Dashboard')) ?></h1>
            <?php if ($pageSub !== ''): ?>
                <p class="pm-topbar__sub"><?= esc($pageSub) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="pm-topbar__profile">
        <button type="button" class="pm-avatar" id="pmAvatarBtn"
            aria-expanded="false" aria-controls="pmAvatarMenu">
            <span class="pm-avatar__name"><?= esc($userName) ?></span>
            <img src="<?= base_url('assets/Img/user.png') ?>" alt="">
            <i class="fas fa-chevron-down" style="font-size:.65rem;color:#64748B;margin-right:.55rem" aria-hidden="true"></i>
        </button>

        <div class="pm-dropdown" id="pmAvatarMenu" role="menu">
            <div class="pm-dropdown__head">
                <strong><?= esc($userName) ?></strong>
                <span><?= esc($userRole) ?></span>
            </div>
            <a href="<?= site_url('logout') ?>" role="menuitem" class="is-danger">
                <i class="fas fa-right-from-bracket" aria-hidden="true"></i> Sign out
            </a>
        </div>
    </div>
</header>
<!-- End Topbar -->

<script>
    (function() {
        var side = document.getElementById('pmSidebar');
        var toggle = document.getElementById('pmSideToggle');
        var collapse = document.getElementById('pmSideCollapse');
        var backdrop = document.getElementById('pmSideBackdrop');

        function setMobileOpen(open) {
            if (!side) return;
            side.classList.toggle('is-open', open);
            if (backdrop) backdrop.classList.toggle('is-open', open);
            if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        if (toggle) {
            toggle.addEventListener('click', function() {
                setMobileOpen(!side.classList.contains('is-open'));
            });
        }
        if (backdrop) {
            backdrop.addEventListener('click', function() {
                setMobileOpen(false);
            });
        }

        function setCollapsed(collapsed) {
            document.body.classList.toggle('pm-sidebar-collapsed', collapsed);
            if (collapse) {
                collapse.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                collapse.setAttribute('aria-label', collapsed ? 'Buka sidebar' : 'Ciutkan sidebar');
                var icon = collapse.querySelector('i');
                if (icon) icon.className = collapsed ? 'fas fa-angles-right' : 'fas fa-angles-left';
            }
            try {
                window.localStorage.setItem('pmSidebarCollapsed', collapsed ? '1' : '0');
            } catch (error) {}
        }

        if (collapse) {
            var savedCollapsed = false;
            try {
                savedCollapsed = window.localStorage.getItem('pmSidebarCollapsed') === '1';
            } catch (error) {}
            setCollapsed(savedCollapsed);
            collapse.addEventListener('click', function() {
                setCollapsed(!document.body.classList.contains('pm-sidebar-collapsed'));
            });
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 640) setMobileOpen(false);
        });

        var btn = document.getElementById('pmAvatarBtn');
        var menu = document.getElementById('pmAvatarMenu');
        if (!btn || !menu) return;

        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            var open = menu.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', function(e) {
            if (!menu.contains(e.target) && e.target !== btn) {
                menu.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                menu.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>