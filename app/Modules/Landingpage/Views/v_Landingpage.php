<?php
/** @var string $assetRoot */
/** @var string $monitoringUrl */
/** @var string $loginUrl */
$resources = [
    'Identitas dan kunjungan' => ['Patient', 'Practitioner', 'Encounter', 'EpisodeOfCare', 'Condition'],
    'Pemeriksaan' => ['ServiceRequest', 'Specimen', 'ImagingStudy', 'Observation', 'DiagnosticReport', 'Procedure'],
    'Obat dan imunisasi' => ['Medication', 'MedicationRequest', 'MedicationDispense', 'Immunization', 'AllergyIntolerance'],
    'Perawatan dan dokumentasi' => ['CarePlan', 'NutritionOrder', 'Composition', 'ClinicalImpression', 'QuestionnaireResponse'],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Interoperabilitas SATUSEHAT | Integrasi Data Kesehatan</title>
    <meta name="description" content="Platform integrasi data rumah sakit dengan SATUSEHAT. Jelajahi pertukaran resource FHIR, alur pengiriman, dan monitoring integrasi.">
    <link rel="icon" type="image/png" href="<?= esc($assetRoot . 'rsudpm.png', 'attr') ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700">
    <link rel="stylesheet" href="<?= esc($assetRoot . 'assets/plugins/bootstrap-icons/bootstrap-icons.css', 'attr') ?>">
    <link rel="stylesheet" href="<?= esc($assetRoot . 'assets/css/landingpage/landingpage.css?v=' . filemtime(FCPATH . 'assets/css/landingpage/landingpage.css'), 'attr') ?>">
    <script defer src="<?= esc($assetRoot . 'assets/js/landingpage/landingpage.js', 'attr') ?>"></script>
</head>
<body class="landing">
    <a class="skip" href="#utama">Lewati ke konten</a>
    <header class="site-header">
        <div class="wrap header-inner">
            <a class="brand" href="#"><img src="<?= esc($assetRoot . 'rsudpm.png', 'attr') ?>" width="36" height="36" alt=""> Interoperabilitas</a>
            <button class="nav-toggle" type="button" hidden aria-controls="site-nav" aria-expanded="false">Menu</button>
            <nav id="site-nav" aria-label="Navigasi utama">
                <a href="#platform">Platform</a><a href="#integrasi">Integrasi</a><a href="#fhir">Resource FHIR</a><a href="#monitoring">Monitoring</a>
            </nav>
            <a class="button small" href="<?= esc($loginUrl, 'attr') ?>">Masuk <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
    </header>
    <main id="utama" tabindex="-1">
        <section class="hero" aria-labelledby="hero-title">
            <div class="wrap hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow"><span></span> Platform interoperabilitas kesehatan</p>
                    <h1 id="hero-title">Integrasi data kesehatan <em>ke SATUSEHAT.</em></h1>
                    <p>Hubungkan sistem informasi rumah sakit dengan SATUSEHAT. Petakan data layanan menjadi resource FHIR dan pantau hasil pengirimannya dari satu tempat.</p>
                    <div class="actions">
                        <a class="button" href="#platform">Jelajahi platform <i class="bi bi-arrow-down" aria-hidden="true"></i></a>
                        <a class="button outline" href="<?= esc($monitoringUrl, 'attr') ?>">Buka monitoring <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                </div>
                <figure class="network" aria-labelledby="network-title">
                    <figcaption>
                        <p class="eyebrow">Ekosistem kesehatan digital</p>
                        <h2 id="network-title">Manfaat SATUSEHAT bagi fasyankes</h2>
                        <p>Standar pertukaran data yang sama dapat digunakan oleh rumah sakit, puskesmas, dan klinik sesuai layanan dan kesiapan integrasinya.</p>
                    </figcaption>
                    <div class="network-map">
                        <svg viewBox="0 0 1000 440" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                            <g class="network-stars">
                                <?php for ($star = 0; $star < 108; $star++) { ?>
                                    <circle cx="<?= random_int(8, 992) ?>" cy="<?= random_int(8, 432) ?>" r="<?= random_int(7, 24) / 10 ?>" class="star star-<?= $star % 5 ?>"/>
                                <?php } ?>
                            </g>
                            <path class="network-line" d="M170 53Q170 160 320 160 M500 53Q500 160 320 160 M500 53Q500 160 680 160 M830 53Q830 160 680 160 M320 160Q320 275 500 275 M680 160Q680 275 500 275 M500 275V384"/>
                            <path class="network-pulse" d="M170 53Q170 160 320 160 M500 53Q500 160 320 160 M500 53Q500 160 680 160 M830 53Q830 160 680 160 M320 160Q320 275 500 275 M680 160Q680 275 500 275 M500 275V384"/>
                        </svg>
                        <div class="node left top"><i class="bi bi-hospital" aria-hidden="true"></i><strong>Rumah sakit</strong></div>
                        <div class="node center top"><i class="bi bi-building" aria-hidden="true"></i><strong>Puskesmas</strong></div>
                        <div class="node right top"><i class="bi bi-heart-pulse" aria-hidden="true"></i><strong>Klinik</strong></div>
                        <div class="node mapping loinc"><i class="bi bi-droplet" aria-hidden="true"></i><strong>LOINC</strong><small>Pemetaan pemeriksaan</small></div>
                        <div class="node mapping snomed"><i class="bi bi-journal-medical" aria-hidden="true"></i><strong>SNOMED CT</strong><small>Pemetaan istilah klinis</small></div>
                        <div class="node center fhir"><i class="bi bi-braces" aria-hidden="true"></i><strong>HL7 FHIR</strong><small>Penyusunan resource</small></div>
                        <div class="node hub"><i class="bi bi-diagram-3" aria-hidden="true"></i><strong>SATUSEHAT</strong><small>Pertukaran data kesehatan</small></div>
                    </div>
                </figure>
            </div>
        </section>
        <section class="wrap section" id="platform" aria-labelledby="platform-title" data-reveal>
            <div class="section-heading"><p class="eyebrow">Platform</p><h2 id="platform-title">Dari data layanan ke ekosistem kesehatan digital</h2></div>
            <div class="value-grid">
                <article><i class="bi bi-hospital" aria-hidden="true"></i><h3>Data rumah sakit</h3><p>Alur integrasi mencakup rawat jalan, IGD, rawat inap, dan layanan penunjang yang tersedia.</p></article>
                <article><i class="bi bi-braces" aria-hidden="true"></i><h3>Standar HL7 FHIR</h3><p>Data dipetakan ke resource dan referensi yang sesuai dengan alur masing-masing layanan.</p></article>
                <article><i class="bi bi-activity" aria-hidden="true"></i><h3>Jejak pengiriman</h3><p>Log resource dan aktivitas API membantu tim menelusuri hasil pengiriman.</p></article>
            </div>
        </section>
        <section class="tint" id="integrasi" aria-labelledby="integration-title">
            <div class="wrap section" data-reveal>
                <div class="section-heading"><p class="eyebrow">Integrasi SATUSEHAT</p><h2 id="integration-title">Bagaimana data dipertukarkan</h2></div>
                <ol class="pipeline">
                    <li><i class="bi bi-database" aria-hidden="true"></i><h3>Ambil data</h3><p>Pilih item layanan sesuai kriteria alurnya.</p></li>
                    <li><i class="bi bi-diagram-3" aria-hidden="true"></i><h3>Petakan resource</h3><p>Susun data FHIR dan rujukan antar-resource, seperti Encounter.</p></li>
                    <li><i class="bi bi-arrow-left-right" aria-hidden="true"></i><h3>Kirim melalui API</h3><p>Jalankan pengiriman per layanan dan periksa respons SATUSEHAT.</p></li>
                    <li><i class="bi bi-clipboard-check" aria-hidden="true"></i><h3>Catat hasil</h3><p>Telusuri log dan identitas resource yang tersedia.</p></li>
                </ol>
                <p class="integration-note"><i class="bi bi-shield-lock" aria-hidden="true"></i> Endpoint integrasi dilindungi filter token. Lingkungan development menggunakan fixture sandbox pada alur yang mendukungnya.</p>
            </div>
        </section>
        <section class="wrap section resource-section" id="fhir" aria-labelledby="resource-title" data-reveal>
            <div class="section-heading"><p class="eyebrow">HL7 FHIR</p><h2 id="resource-title">Resource yang didukung</h2><p>Jelajahi resource yang tersedia pada alur integrasi aplikasi.</p></div>
            <div class="resources">
                <?php foreach ($resources as $category => $entries): ?>
                    <details<?= $category === 'Identitas dan kunjungan' ? ' open' : '' ?>>
                        <summary><?= esc($category) ?></summary>
                        <ul><?php foreach ($entries as $resource): ?><li><?= esc($resource) ?></li><?php endforeach; ?></ul>
                    </details>
                <?php endforeach; ?>
            </div>
        </section>
        <section class="wrap monitoring" id="monitoring" aria-labelledby="monitoring-title">
            <div class="monitor-panel" data-reveal>
                <div><p class="eyebrow">Monitoring integrasi</p><h2 id="monitoring-title">Lihat apa yang terjadi setelah pengiriman</h2><p>Pantau rekap resource, aktivitas API, dan catatan pengiriman melalui dashboard SATUSEHAT.</p><a class="button" href="<?= esc($monitoringUrl, 'attr') ?>">Buka dashboard <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></div>
                <ul aria-label="Cakupan dashboard"><li><i class="bi bi-bar-chart" aria-hidden="true"></i> Rekap per resource</li><li><i class="bi bi-activity" aria-hidden="true"></i> Aktivitas API</li><li><i class="bi bi-list-check" aria-hidden="true"></i> Log pengiriman</li></ul>
            </div>
        </section>
        <section class="wrap final-cta"><h2>Akses Interoperabilitas SATUSEHAT</h2><a class="button" href="<?= esc($loginUrl, 'attr') ?>">Masuk ke aplikasi <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></section>
    </main>
    <footer class="site-footer">
        <div class="wrap">
            <div class="footer-identity">
                <img src="<?= esc($assetRoot . 'rsudpm.png', 'attr') ?>" alt="" width="36" height="36" loading="lazy">
                <div><strong>Interoperabilitas SATUSEHAT</strong><span>RSUD Pasar Minggu</span></div>
            </div>
            <a href="#">Kembali ke atas <i class="bi bi-arrow-up" aria-hidden="true"></i></a>
        </div>
    </footer>
</body>
</html>
