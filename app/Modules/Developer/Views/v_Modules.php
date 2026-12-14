<?php
/** @var array<array-key, array{id: string, name: string, icon: string, route: string, type: string, url: string, parentId: string, active: bool}> $items */
/** @var array<string, list<string>> $children */
/** @var string $search */
/** @var bool $dataOnly Render isi katalog untuk AJAX. */
$dataOnly = $dataOnly ?? false;
$items = $items ?? [];
$children = $children ?? [];
$search = $search ?? '';
$types = ['C' => 'Kategori', 'Y' => 'Submenu', 'N' => 'Tautan'];
?>
<?php if ($dataOnly) { ?>

    <p class="text-muted"><?= count($items) ?> modul</p>
    <?php
    $visited = [];
    $render = static function (array $ids) use (&$render, &$visited, $children, $items, $types): void {
        ?>
        <ul class="modules-tree">
            <?php foreach ($ids as $id): ?>
                <?php
                if (isset($visited[$id])) {
                    continue;
                }
                $visited[$id] = true;
                $item = $items[$id];
                ?>
                <li>
                    <div class="modules-row<?= ! empty($children[$id]) ? ' modules-parent-row' : '' ?>">
                        <span class="modules-icon"><i class="<?= esc($item['icon'] !== '' ? $item['icon'] : ($item['type'] === 'N' ? 'bi bi-file-earmark' : 'bi bi-grid'), 'attr') ?>" aria-hidden="true"></i></span>
                        <div class="modules-label">
                            <strong><?= esc($item['name'] !== '' ? $item['name'] : $item['id']) ?></strong>
                            <?php if ($item['url'] !== '') { ?>
                                <a class="modules-link" href="<?= esc($item['url'], 'attr') ?>"><?= esc($item['route']) ?></a>
                            <?php } elseif ($item['route'] !== '') { ?>
                                <small><?= esc($item['route']) ?></small>
                            <?php } ?>
                        </div>
                        <span class="modules-status"><?= $item['active'] ? 'Aktif' : 'Nonaktif' ?></span>
                        <details class="modules-actions">
                            <summary aria-label="<?= esc('Aksi ' . ($item['name'] !== '' ? $item['name'] : $item['id']), 'attr') ?>">Aksi</summary>
                            <div class="modules-action-panel">
                                <p><?= esc($item['id']) ?> · <?= esc($types[$item['type']] ?? 'Modul') ?></p>
                                <?php if ($item['url'] !== '') { ?>
                                    <a class="modules-link" href="<?= esc($item['url'], 'attr') ?>">Buka halaman</a>
                                <?php } ?>
                            </div>
                        </details>
                    </div>
                    <?php
                    if (! empty($children[$id])) {
                        $render($children[$id]);
                    }
                    ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php
    };
    $render($children[''] ?? []);
    $remaining = array_diff_key($items, $visited);
    if ($remaining !== []) {
        $render(array_keys($remaining));
    }
    ?>
<?php } else { ?>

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
                    <input id="modules-search" type="search" aria-controls="resultdatamodules" name="q" maxlength="100" value="<?= esc($search, 'attr') ?>" placeholder="Cari nama, ID, atau rute...">
                </div>
                <a data-modules-reset <?= $search === '' ? 'hidden' : '' ?> class="btn btn-sm btn-light-primary" href="<?= esc(site_url('developer/modules'), 'attr') ?>">Reset</a>
            </form>
        </div>
        <template id="modules-empty">
            <div class="app-data-empty" role="status">
                <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                <strong>Belum ada data tersedia</strong>
                <span>Ubah periode atau filter untuk melihat data yang tersedia.</span>
            </div>
        </template>
        <template id="modules-no-match">
            <div class="app-data-empty" role="status">
                <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                <strong>Tidak ada data yang sesuai</strong>
                <span>Ubah kata pencarian untuk melihat data yang tersedia.</span>
            </div>
        </template>
        <div class="app-data-card-body" id="resultdatamodules" aria-live="polite">
            <p role="status">Memuat katalog modul…</p>
        </div>
    </section>
</main>

<?php } ?>
