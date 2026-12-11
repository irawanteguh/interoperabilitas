<?php
/** @var array<string, string> $menuItems Label menu berdasarkan rute. */
/** @var string $accountName Nama pengguna dari sesi. */
/** @var string|null $menunavbar HTML navigasi dari BaseController. */
$menuItems = $menuItems ?? [];
$accountName = $accountName ?? '';
?>
<header id="kt_header" class="header align-items-stretch">
    <div class="container-fluid d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3 d-lg-none">
            <button id="kt_aside_mobile_toggle" class="btn btn-icon btn-light" type="button" aria-controls="kt_aside" aria-label="Buka menu">
                <i class="bi bi-list fs-2" aria-hidden="true"></i>
            </button>
            <a class="app-navigation-brand fw-bold" href="<?= esc(base_url(), 'attr') ?>">Interoperabilitas</a>
        </div>
        <nav class="menu menu-row menu-rounded app-navigation align-items-center gap-1 d-none d-lg-flex" data-kt-menu="true" aria-label="Navigasi header">
            <?= $menunavbar ?? '' ?>
        </nav>
        <?php if ($accountName !== '') { ?>
            <?php require __DIR__ . '/user.php'; ?>
        <?php } elseif (isset($menuItems['auth/login'])) { ?>
            <a class="app-navigation-brand fw-semibold" href="<?= esc(site_url('auth/login'), 'attr') ?>">Masuk</a>
        <?php } ?>
    </div>
</header>

