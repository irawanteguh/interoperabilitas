<?php
/** @var string $title */
$title = 'Mapping Laboratorium';
?>
<main class="py-4">
<h1 class="fs-3 mb-4"><?= esc($title) ?></h1>
<section class="app-data-card" aria-labelledby="lab-list-title"><div class="app-data-card-header"><div><h2 id="lab-list-title">Daftar mapping laboratorium</h2><p>Pemetaan layanan, jenis spesimen dan metode pengambilan.</p></div><div class="app-data-card-search"><label class="visually-hidden" for="lab-search">Cari mapping</label><input type="search" id="lab-search" placeholder="Cari layanan atau kode…" aria-controls="lab-rows"></div></div>
<div class="app-data-card-body table-responsive" id="lab-data" data-source="<?= esc(site_url('mapping/lab/get-data'), 'attr') ?>" aria-live="polite"><p id="lab-message" role="status"></p><table class="table app-data-table align-middle"><thead><tr><th class="ps-3">Layanan</th><th>Kode tes</th><th>Nama pemeriksaan LOINC</th><th>Jenis spesimen</th><th>Metode pengambilan</th><th>Status</th><th class="text-end pe-3">Aksi</th></tr></thead><tbody id="lab-rows"></tbody></table></div></section>
<template id="lab-row"><tr><td class="ps-3" data-field="LAYAN_ID"></td><td data-field="TEST_ID"></td><td data-field="LOINC_ID"></td><td data-field="TYPE_ID"></td><td data-field="COLLECTION_ID"></td><td data-field="AKTIF"></td><td class="text-end pe-3"><button type="button" class="btn btn-sm btn-light-primary" data-edit>Edit</button></td></tr></template>
</main>



