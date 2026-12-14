<main class="py-4">
    <section class="app-banner" aria-labelledby="location-title">
        <h1 class="app-banner-title" id="location-title">Mapping Location</h1>
        <p class="app-banner-description">Pemetaan lokasi layanan lokal dengan Location SATUSEHAT.</p>
    </section>
    <section class="app-filter-card mb-4" aria-labelledby="location-filter-title">
        <div class="app-filter-heading">
            <h2 id="location-filter-title"><i class="bi bi-funnel" aria-hidden="true"></i> Filter data</h2>
            <p>Pilih status untuk menyaring daftar lokasi.</p>
        </div>
        <div class="app-filter-fields">
            <div class="app-filter-options" id="location-status-filter" role="group" aria-label="Status lokasi">
                <button type="button" data-location-status="" aria-pressed="true" aria-controls="location-table">Semua</button>
                <button type="button" data-location-status="active" aria-pressed="false" aria-controls="location-table">Aktif</button>
                <button type="button" data-location-status="inactive" aria-pressed="false" aria-controls="location-table">Nonaktif</button>
            </div>
        </div>
    </section>
    <section class="app-data-card" aria-labelledby="location-table-title">
        <div class="app-data-card-header">
            <div><h2 id="location-table-title">Daftar lokasi</h2><p>Hierarki lokasi berdasarkan partOf beserta ID Location dan status SATUSEHAT.</p></div>
            <div class="app-data-card-search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <label for="location-search" class="visually-hidden">Cari lokasi</label>
                <input id="location-search" type="search" placeholder="Cari lokasi atau ID..." aria-controls="location-table">
            </div>
        </div>
        <div class="app-data-card-body" id="resultdatalocation" data-source="<?= esc(site_url('mapping/location/get-data'), 'attr') ?>" aria-live="polite">
            <p id="location-message" role="status">Memuat data lokasi…</p>
            <table id="location-table" class="table app-data-table align-middle" hidden>
                <thead><tr><th class="ps-3">#</th><th>Lokasi / sublokasi</th><th>ID Location</th><th>Jenis</th><th>Status</th><th class="text-end pe-3">Actions</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
    <template id="location-actions">
        <div class="dropdown">
            <button type="button" class="btn btn-sm btn-light-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Actions lokasi">Actions</button>
            <ul class="dropdown-menu dropdown-menu-end app-actions-menu p-2">
                <li><button type="button" class="dropdown-item d-flex align-items-center gap-3 rounded" data-location-update><i class="bi bi-pencil" aria-hidden="true"></i>Update</button></li>
                <li><button type="button" class="dropdown-item d-flex align-items-center gap-3 rounded" data-location-detail><i class="bi bi-eye" aria-hidden="true"></i><span>Detail</span></button></li>
            </ul>
        </div>
    </template>
</main>
