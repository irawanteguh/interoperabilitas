<main class="py-4">
    <section class="app-banner" aria-labelledby="dashboard-title">
        <h1 id="dashboard-title" class="app-banner-title">Dashboard Encounter SATUSEHAT</h1>
        <p class="app-banner-description">Kunjungan IGD, rawat jalan, dan rawat inap yang tercatat di production.</p>
    </section>
    <section class="app-data-card" aria-labelledby="encounter-title">
        <div class="app-data-card-header"><div>
            <h2 id="encounter-title">Encounter per bulan</h2>
            <p>Jumlah episode unik berdasarkan tanggal masuk untuk lokasi 001.</p>
        </div></div>
        <p id="encounter-message" role="status">Memuat data encounter…</p>
        <div id="encounter-chart" data-source="<?= esc(site_url('dashboard/dashboard/get-data'), 'attr') ?>"></div>
    </section>
    <section class="card app-card mt-4" aria-labelledby="patient-mapping-title">
        <div class="card-header app-card-header">
            <div>
                <h2 id="patient-mapping-title" class="app-card-title">Progres mapping pasien</h2>
                <p class="app-card-description">Seluruh pasien aktif lokasi 001 berdasarkan status ID SATUSEHAT.</p>
            </div>
        </div>
        <div class="card-body app-card-body">
            <p id="patient-mapping-message" role="status">Memuat progres mapping pasien…</p>
            <div id="patient-mapping-chart" data-source="<?= esc(site_url('dashboard/dashboard/patient-mapping'), 'attr') ?>"></div>
        </div>
    </section>
</main>
