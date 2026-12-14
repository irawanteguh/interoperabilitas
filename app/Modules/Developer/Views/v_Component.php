<main class="py-4">
    <section class="app-banner" aria-labelledby="component-banner-title">
        <h1 id="component-banner-title" class="app-banner-title">Komponen Interoperabilitas SATUSEHAT</h1>
        <p class="app-banner-description">Contoh tampilan dan interaksi komponen dengan warna template yang konsisten.</p>
    </section>
    <section class="app-data-card" aria-labelledby="example-card-title">
        <div class="app-data-card-header">
            <div>
                <h2 id="example-card-title" >Contoh card</h2>
                <p >Daftar layanan contoh. Cari layanan berdasarkan nama atau deskripsinya.</p>
            </div>
            <div class="app-data-card-search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <label class="visually-hidden" for="example-card-search">Cari layanan contoh</label>
                <input id="example-card-search" type="search" placeholder="Cari layanan..." aria-controls="example-card-content">
            </div>
        </div>
        <div class="app-data-card-body">
            <ul id="example-card-content" class="app-card-items">
                <li><strong>Rawat jalan</strong><p>Pelayanan pasien tanpa menginap.</p></li>
                <li><strong>Rawat inap</strong><p>Pelayanan pasien dengan perawatan menginap.</p></li>
                <li><strong>IGD</strong><p>Pelayanan kondisi gawat darurat.</p></li>
            </ul>
            <p id="example-card-result" role="status">3 layanan contoh.</p>
        </div>
    </section>
    <section class="app-filter-card mt-4" aria-labelledby="example-filter-title">
        <header class="app-filter-heading">
            <h2 id="example-filter-title"><i class="bi bi-funnel" aria-hidden="true"></i> Filter data</h2>
            <p>Pilih layanan, rentang tanggal, dan status untuk menentukan cakupan data.</p>
        </header>
        <form id="example-filter-form" class="app-filter-fields">
            <div>
                <label for="example-filter-service">Jenis layanan</label>
                <select id="example-filter-service"><option value="">Semua layanan</option><option value="rj">Rawat jalan</option><option value="ri">Rawat inap</option><option value="igd">IGD</option></select>
            </div>
            <div>
                <label for="example-filter-start">Dari tanggal</label>
                <input id="example-filter-start" type="text" autocomplete="off" aria-label="Dari tanggal">
            </div>
            <div>
                <label for="example-filter-end">Sampai tanggal</label>
                <input id="example-filter-end" type="text" autocomplete="off" aria-label="Sampai tanggal">
            </div>
            <div class="app-filter-options" role="group" aria-label="Filter status data" data-status-filter>
                <button type="button" aria-pressed="true" aria-controls="example-filter-status">Semua</button>
                <button type="button" aria-pressed="false" aria-controls="example-filter-status">Aktif</button>
                <button type="button" aria-pressed="false" aria-controls="example-filter-status">Nonaktif</button>
            </div>
            <div class="app-filter-actions">
                <button type="submit" class="app-filter-apply">Terapkan</button>
                <button type="reset" class="app-filter-reset">Atur ulang</button>
            </div>
        </form>
        <div class="app-filter-scope" id="example-filter-status" role="status">Rentang tanggal mencakup seluruh bulan yang bersinggungan.</div>
    </section>
    <section class="app-data-card mt-4" aria-labelledby="claim-example-title">
        <header class="app-data-card-header">
            <div>
                <h2 id="claim-example-title">Daftar E-Klaim</h2>
                <p>Ringkasan pasien dan tarif. Buka detail untuk melihat rincian episode.</p>
            </div>
            <div class="app-data-card-search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <label class="visually-hidden" for="claim-example-search">Cari pasien, SEP, atau diagnosis</label>
                <input id="claim-example-search" type="search" placeholder="Cari pasien, SEP, atau diagnosis..." aria-controls="claim-example-table">
            </div>
        </header>
        <div class="app-data-card-body">
            <table id="claim-example-table" class="table app-data-table" data-datatable="manual">
                <caption class="visually-hidden">Contoh daftar E-Klaim tanpa data pasien</caption>
                <thead><tr><th scope="col" class="ps-3">No.</th><th scope="col">Pasien</th><th scope="col">Nomor RM</th><th scope="col">No. SEP</th><th scope="col">Tgl masuk</th><th scope="col">Tgl pulang</th><th scope="col">DPJP</th><th scope="col">Layanan</th><th scope="col">Tarif RS</th><th scope="col">INA-CBG</th><th scope="col">iDRG</th><th scope="col" class="text-end pe-3">Detail</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
</main>
