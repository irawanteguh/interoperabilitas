<?php
/** @var string $environment */
/** @var array<string, string> $tables */
/** @var \Closure(string): string $assetUrl */
$slides = array_chunk($tables, 6, true);
?>
<main class="satusehat-monitor container-fluid px-3 px-md-6 px-xl-8 py-3" lang="id">
    <header class="satusehat-banner app-geometric-banner app-module-banner text-white d-flex flex-column justify-content-center px-4 px-lg-6 py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-4">
            <div class="app-banner-heading">
                <h1 class="mb-2">Monitoring SATUSEHAT</h1>
                <p class="mb-0">Log aktif · <strong>Success</strong> untuk resource pengiriman · <strong>active</strong> dan <strong>finished</strong> untuk EpisodeOfCare · <strong><?= esc($environment) ?></strong> · Pembaruan setiap 1 menit · 15 menit terakhir</p>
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
        <p class="mt-3 mb-0" role="status" data-fullscreen-status hidden></p>
    </header>
    <noscript><p>Aktifkan JavaScript untuk menampilkan grafik.</p></noscript>
    <?php if (count($slides) > 1) { ?>
        <nav class="d-flex flex-wrap align-items-center justify-content-end gap-2" aria-label="Navigasi slide grafik" data-slide-navigation hidden>
            <button type="button" class="satusehat-slide-button btn btn-sm" data-slide-step="-1" aria-controls="satusehat-slides" disabled>Sebelumnya</button>
            <span class="satusehat-slide-position px-2" data-slide-position role="status">1 / <?= count($slides) ?></span>
            <button type="button" class="satusehat-slide-button btn btn-sm" data-slide-step="1" aria-controls="satusehat-slides">Berikutnya</button>
        </nav>
    <?php } ?>
    <div class="satusehat-slides" id="satusehat-slides">
        <?php foreach ($slides as $index => $slide) { ?>
            <section aria-label="Slide grafik <?= $index + 1 ?>" data-slide<?= $index === 0 ? '' : ' hidden' ?>>
                <div class="satusehat-slide-grid">
                    <?php foreach ($slide as $resource => $table): ?>
                        <section class="satusehat-card card overflow-hidden" aria-labelledby="title-<?= esc($resource, 'attr') ?>"
                            data-resource="<?= esc($resource, 'attr') ?>">
                            <div class="satusehat-card-heading d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div class="satusehat-resource">
                                    <div class="d-flex align-items-center gap-2">
                                        <h2 class="satusehat-card-title" id="title-<?= esc($resource, 'attr') ?>"><?= esc($resource === 'PatientMapping' ? 'Pemetaan Pasien SATUSEHAT' : $resource) ?></h2>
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
    </div>
</main>
<script defer src="<?= esc($assetUrl('assets/plugins/amcharts_5.21.2/xy.js'), 'attr') ?>"></script>
<script defer src="<?= esc($assetUrl('assets/js/monitoring/dashboard.js'), 'attr') ?>"></script>
