<?php
/** @var string $environment */
/** @var array<string, string> $tables */
/** @var \Closure(string): string $assetUrl */
?>
<main class="satusehat-monitor container-fluid min-vh-100 px-3 px-md-6 px-xl-8 py-4 py-md-6" lang="id">
    <header class="satusehat-banner app-geometric-banner app-module-banner text-white d-flex flex-column justify-content-center px-5 px-lg-8 py-3 mb-6">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-4">
            <div class="app-banner-heading">
                <h1 class="mb-2">Monitoring SATUSEHAT</h1>
                <p class="mb-0">Log resource aktif berstatus <strong>Success</strong> · <strong><?= esc($environment) ?></strong> · Pembaruan setiap 1 menit · 15 menit terakhir</p>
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
    <div class="row row-cols-1 row-cols-md-2 row-cols-xxl-3 g-4 g-xl-5">
        <?php foreach ($tables as $resource => $table): ?>
            <div class="col">
                <section class="satusehat-card card h-100 overflow-hidden" aria-labelledby="title-<?= esc($resource, 'attr') ?>"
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
            </div>
        <?php endforeach; ?>
    </div>
</main>
<script defer src="<?= esc($assetUrl('assets/plugins/amcharts_5.21.2/xy.js'), 'attr') ?>"></script>
<script defer src="<?= esc($assetUrl('assets/js/monitoring/dashboard.js'), 'attr') ?>"></script>
