<?php
$links = [];
foreach (service('routes')->getRoutes('GET', false) as $route => $target) {
    if (preg_match('~^[a-z0-9_-]+(?:/[a-z0-9_-]+)*$~D', $route)) {
        $links[$route] = site_url($route);
    }
}
?>
<main class="developer-modules py-4">
    <section class="app-banner" aria-labelledby="modules-banner-title">
        <h1 id="modules-banner-title" class="app-banner-title">Master Modules</h1>
        <p class="app-banner-description">Katalog modul SATUSEHAT yang digunakan oleh navigasi aplikasi.</p>
    </section>
    <section class="app-data-card" aria-labelledby="modules-title">
        <div class="app-data-card-header">
            <div>
                <h2 id="modules-title">Struktur modul</h2>
                <p>Lihat hierarki, urutan, status, dan rute modul.</p>
            </div>
            <form method="get" action="<?= esc(site_url('developer/modules'), 'attr') ?>" data-source="<?= esc(site_url('developer/modules/get-data'), 'attr') ?>" class="modules-search-form" role="search" aria-label="Pencarian modul">
                <div class="app-data-card-search">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <label for="modules-search" class="visually-hidden">Cari modul</label>
                    <input id="modules-search" type="search" aria-controls="resultdatamodules" name="q" maxlength="100" placeholder="Cari nama, ID, atau rute...">
                </div>
                <a data-modules-reset hidden class="btn btn-sm btn-light-primary" href="<?= esc(site_url('developer/modules'), 'attr') ?>">Reset</a>
            </form>
        </div>
        <template id="modules-list" data-links="<?= esc(json_encode($links, JSON_THROW_ON_ERROR), 'attr') ?>">
            <p class="text-muted" data-module-count></p>
            <ul class="modules-tree"></ul>
        </template>
        <template id="modules-item">
            <li>
                <div class="modules-row">
                    <span class="modules-icon"><i aria-hidden="true"></i></span>
                    <div class="modules-label">
                        <strong></strong>
                        <a class="modules-link"></a>
                        <small></small>
                    </div>
                    <span class="modules-status"></span>
                    <div class="dropdown">
                        <button type="button" class="btn btn-sm btn-light-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Actions</button>
                        <ul class="dropdown-menu dropdown-menu-end app-actions-menu p-2">
                            <li><button type="button" class="dropdown-item d-flex align-items-center gap-3 rounded" data-module-edit><i class="bi bi-pencil" aria-hidden="true"></i><span>Edit</span></button></li>
                            <li><button type="button" class="dropdown-item d-flex align-items-center gap-3 rounded" disabled title="Penambahan submodul belum tersedia"><i class="bi bi-plus-lg" aria-hidden="true"></i><span>Tambah Submodul</span></button></li>
                        </ul>
                    </div>
                </div>
            </li>
        </template>
        <template id="modules-empty">
            <div class="app-data-empty" role="status">
                <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                <strong>Belum ada data tersedia</strong>
                <span>Ubah periode atau filter untuk melihat data yang tersedia.</span>
            </div>
        </template>
        <div id="modules-no-match" hidden>
            <div class="app-data-empty" role="status">
                <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                <strong>Tidak ada data yang sesuai</strong>
                <span>Ubah kata pencarian untuk melihat data yang tersedia.</span>
            </div>
        </div>
        <div class="app-data-card-body" id="resultdatamodules" aria-live="polite">
            <p role="status">Memuat katalog modul…</p>
        </div>
    </section>
</main>

