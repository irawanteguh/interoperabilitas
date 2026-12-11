<?php
/** @var array<array-key, array{id: string, name: string, route: string, type: string, url: string, parentId: string, order: int}> $items */
/** @var string $search */
/** @var bool $loadFailed */
$types = ['C' => 'Kategori', 'Y' => 'Submenu', 'N' => 'Tautan'];
?>
<main class="developer-modules py-5">
    <header class="app-geometric-banner app-module-banner d-flex align-items-center p-6 mb-6">
        <div class="app-banner-heading">
            <h1>Master Modules</h1>
            <p>Katalog modul SATUSEHAT yang digunakan oleh navigasi aplikasi.</p>
        </div>
    </header>
    <section class="card border app-table-card" aria-labelledby="modules-title">
        <div class="card-header app-table-heading">
            <div>
                <h2 id="modules-title" class="h4 app-table-title">Struktur modul</h2>
                <p class="app-table-description">Lihat hierarki, urutan, dan rute modul aktif.</p>
            </div>
            <form method="get" action="<?= esc(site_url('developer/modules'), 'attr') ?>" class="app-table-search" role="search" aria-label="Pencarian modul">
                <div class="app-table-search-field">
                    <label for="modules-search" class="visually-hidden">Cari modul</label>
                    <input id="modules-search" class="form-control" type="search" name="q" maxlength="100" value="<?= esc($search, 'attr') ?>" placeholder="Nama, ID, atau rute">
                </div>
                <button class="btn btn-primary" type="submit">Cari</button>
                <?php if ($search !== '') { ?>
                    <a class="btn btn-light" href="<?= esc(site_url('developer/modules'), 'attr') ?>">Reset</a>
                <?php } ?>
            </form>
        </div>
        <div class="card-body">
            <?php if ($loadFailed) { ?>
                <p class="modules-error mb-0" role="alert">Katalog modul sedang tidak tersedia. Silakan coba lagi.</p>
            <?php } elseif ($items === []) { ?>
                <p class="modules-empty mb-0"><?= $search === '' ? 'Belum ada modul aktif.' : 'Tidak ada modul yang cocok dengan pencarian.' ?></p>
            <?php } else { ?>
                <p class="text-muted"><?= count($items) ?> modul aktif</p>
                <?php
                $children = [];
                foreach ($items as $item) {
                    $parentId = isset($items[$item['parentId']]) ? $item['parentId'] : '';
                    $children[$parentId][] = $item['id'];
                }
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
                                <div class="modules-row">
                                    <span class="modules-icon"><i class="bi <?= $item['type'] === 'N' ? 'bi-file-earmark' : 'bi-folder2-open' ?>" aria-hidden="true"></i></span>
                                    <span class="modules-order" aria-label="Urutan <?= $item['order'] ?>"><?= $item['order'] ?></span>
                                    <div class="modules-label">
                                        <strong><?= esc($item['name'] !== '' ? $item['name'] : $item['id']) ?></strong>
                                        <small><?= esc($item['id']) ?> · <?= esc($types[$item['type']] ?? 'Modul') ?></small>
                                        <?php if ($item['url'] !== '') { ?>
                                            <a class="modules-link" href="<?= esc($item['url'], 'attr') ?>"><?= esc($item['route']) ?></a>
                                        <?php } elseif ($item['route'] !== '') { ?>
                                            <small><?= esc($item['route']) ?></small>
                                        <?php } ?>
                                    </div>
                                    <span class="modules-status">Aktif</span>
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
            <?php } ?>
        </div>
    </section>
</main>
