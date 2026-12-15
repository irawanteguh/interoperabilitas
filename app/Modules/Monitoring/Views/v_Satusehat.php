<?php
/** @var string $environment */
/** @var array<string, string> $tables */
/** @var \Closure(string): string $assetUrl */
$chartTables = [];
foreach ($tables as $resource => $table) {
    if ($resource === 'Encounter') {
        $chartTables['EncounterIGD'] = $table;
        $chartTables['EncounterRJ'] = $table;
        $chartTables['EncounterRI'] = $table;
    } else {
        $chartTables[$resource] = $table;
    }
}
$slides = array_chunk($chartTables, 6, true);
$resourceNames = ['PatientMapping' => 'Pemetaan Pasien', 'PractitionerMapping' => 'Pemetaan Praktisi'];
$resourceNames += ['EncounterIGD' => 'Encounter IGD', 'EncounterRJ' => 'Encounter Rawat Jalan', 'EncounterRI' => 'Encounter Rawat Inap'];
?>
<main class="satusehat-monitor container-fluid px-0 px-md-6 px-xl-8 py-0" lang="id">
    <header class="satusehat-banner app-banner mb-0 flex-shrink-0" aria-labelledby="monitoring-satusehat-title">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-4">
            <div class="app-banner-heading">
                <h1 id="monitoring-satusehat-title" class="app-banner-title">Monitoring SATUSEHAT</h1>
                <p class="app-banner-description">Aktivitas integrasi · <strong><?= esc($environment) ?></strong></p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="satusehat-countdown d-none" data-refresh-countdown>
                    <span>Pembaruan berikutnya</span>
                    <span class="satusehat-countdown-value" role="timer" aria-label="Waktu menuju pembaruan berikutnya" data-refresh-time></span>
                </div>
                <button type="button" class="satusehat-fullscreen btn btn-sm fw-semibold d-none" data-fullscreen>
                    <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                    <span>Layar penuh</span>
                </button>
            </div>
        </div>
        <p class="mt-0 mb-0" role="status" data-fullscreen-status hidden></p>
    </header>
    <noscript><p>Aktifkan JavaScript untuk menampilkan grafik.</p></noscript>
    <div class="satusehat-resources-heading">
        <div>
            <h2>Rekap resource</h2>
            <p>Resource aktif per tabel · grafik diperbarui setiap menit</p>
        </div>
    <?php if (count($slides) > 1) { ?>
        <nav class="d-flex flex-wrap align-items-center justify-content-end gap-2" aria-label="Navigasi slide grafik" data-slide-navigation hidden>
            <button type="button" class="satusehat-slide-button btn btn-sm" data-slide-toggle aria-controls="satusehat-slides">Jeda slideshow</button>
            <button type="button" class="satusehat-slide-button btn btn-sm" data-slide-step="-1" aria-controls="satusehat-slides" disabled>Sebelumnya</button>
            <span class="satusehat-slide-position px-2" data-slide-position role="status">1 / <?= count($slides) + 1 ?></span>
            <button type="button" class="satusehat-slide-button btn btn-sm" data-slide-step="1" aria-controls="satusehat-slides">Berikutnya</button>
        </nav>
    <?php } ?>
    </div>
    <div class="satusehat-slides" id="satusehat-slides">
        <?php foreach ($slides as $index => $slide) { ?>
            <section aria-label="Slide grafik <?= $index + 1 ?>" data-slide<?= $index === 0 ? '' : ' hidden' ?>>
                <div class="satusehat-slide-grid">
                    <?php foreach ($slide as $resource => $table): ?>
                        <section class="satusehat-card card overflow-hidden" aria-labelledby="title-<?= esc($resource, 'attr') ?>"
                            data-resource="<?= esc($resource, 'attr') ?>" data-source-resource="<?= esc(strncmp($resource, 'Encounter', 9) === 0 ? 'Encounter' : $resource, 'attr') ?>">
                            <div class="satusehat-card-heading d-flex flex-wrap align-items-center justify-content-between gap-0">
                                <div class="satusehat-resource">
                                    <div class="d-flex align-items-center gap-2">
                                        <h0 class="satusehat-card-title" id="title-<?= esc($resource, 'attr') ?>"><?= esc($resourceNames[$resource] ?? $resource) ?></h0>
                                        <span class="satusehat-live d-none" aria-hidden="true" data-live></span>
                                    </div>
                                    <div class="satusehat-table-name"><?= esc($table) ?></div>
                                </div>
                                <span class="satusehat-total d-none" data-total-value></span>
                            </div>
                            <div class="card-body satusehat-card-body">
                                <p class="satusehat-status mb-2" role="status" data-status hidden></p>
                                <div class="satusehat-chart" data-chart></div>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php } ?>
        <section class="satusehat-traffic-slide" aria-label="Aktivitas dan hit resource" data-slide hidden>
    <section class="satusehat-activity" aria-labelledby="satusehat-activity-title" data-activity>
        <div class="satusehat-activity-header">
            <div>
                <h2 id="satusehat-activity-title">Aktivitas per menit</h2>
                <p>30 menit terakhir · WIB</p>
            </div>
            <span class="satusehat-rate-status" data-rate-status role="status">Memuat trafik</span>
        </div>
        <dl class="satusehat-metrics">
            <div><dt>Hit FHIR · 60 detik terakhir</dt><dd data-hits>—</dd></div>
            <div><dt>Puncak hit per menit</dt><dd data-peak>—</dd></div>
            <div><dt>HTTP 429 · FHIR / OAuth</dt><dd data-rate-count>—</dd></div>
            <div><dt>Baris log · menit terbaru</dt><dd data-records>—</dd></div>
        </dl>
        <div class="satusehat-activity-legend">
            <span class="satusehat-key is-hits">Hit FHIR</span>
            <span class="satusehat-key is-records">Baris log Oracle</span>
            <span class="satusehat-key is-limit">Ambang pantau 200 hit/menit</span>
        </div>
        <div class="satusehat-activity-plot" data-activity-plot role="list" aria-label="Hit FHIR dan jumlah log per menit"></div>
        <p class="satusehat-activity-note" data-activity-note role="status">Memuat riwayat aktivitas.</p>
    </section>
            <section class="satusehat-card card satusehat-hit-slide" aria-labelledby="hit-ranking-title">
                <div class="satusehat-card-heading">
                    <h3 class="satusehat-card-title" id="hit-ranking-title">Hit per resource per menit</h3>
                    <p class="mb-0 mt-2" data-hit-ranking-time>Menunggu data menit berjalan</p>
                </div>
                <div class="card-body satusehat-hit-ranking">
                    <div data-hit-ranking role="list" aria-label="Jumlah hit per resource"></div>
                    <p data-hit-ranking-status role="status"></p>
                </div>
            </section>
        </section>
    </div>
</main>
<script defer src="<?= esc($assetUrl('assets/plugins/amcharts_5.21.2/xy.js'), 'attr') ?>"></script>
<script defer src="<?= esc($assetUrl('assets/js/monitoring/dashboard.js'), 'attr') ?>"></script>
