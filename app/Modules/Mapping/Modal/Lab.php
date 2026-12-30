<div class="modal fade app-modal app-module-modal" id="lab-modal" tabindex="-1" aria-labelledby="lab-form-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form id="lab-form" class="modal-content" data-master="<?= esc(site_url('mapping/lab/master'), 'attr') ?>" data-save="<?= esc(site_url('mapping/lab/save'), 'attr') ?>">
            <div class="modal-header">
                <div>
                    <h2 id="lab-form-title" class="modal-title">Tambah mapping laboratorium</h2>
                    <p class="text-muted mb-0 mt-2">Pilih LOINC dan SNOMED dari master berdasarkan kode atau nama.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <?= csrf_field() ?>
                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label" for="lab-LAYAN_ID">Layanan laboratorium</label>
                        <select class="form-select form-select-sm form-select-solid lab-master" id="lab-LAYAN_ID" name="LAYAN_ID" data-master="layanan" required>
                            <option value="">Pilih kode atau nama layanan</option>
                        </select>
                    </div>
                    <?php foreach (['TEST_ID' => 'Kode tes lokal (opsional)'] as $field => $label): ?>
                        <div class="col-12 col-sm-6">
                            <label class="form-label" for="lab-<?= esc($field, 'attr') ?>"><?= esc($label) ?></label>
                            <input class="form-control form-control-sm form-control-solid" id="lab-<?= esc($field, 'attr') ?>" name="<?= esc($field, 'attr') ?>" maxlength="15" <?= $field === 'LAYAN_ID' ? 'required' : '' ?>>
                        </div>
                    <?php endforeach; ?>
                    <?php foreach (['LOINC_ID' => 'Pemeriksaan LOINC', 'TYPE_ID' => 'Jenis spesimen (SNOMED)', 'COLLECTION_ID' => 'Metode pengambilan (SNOMED)'] as $field => $label): ?>
                        <div class="col-12">
                            <label class="form-label" for="lab-<?= esc($field, 'attr') ?>"><?= esc($label) ?></label>
                            <select class="form-select form-select-sm form-select-solid lab-master" id="lab-<?= esc($field, 'attr') ?>" name="<?= esc($field, 'attr') ?>" data-master="<?= $field === 'LOINC_ID' ? 'loinc' : 'snomed' ?>" required>
                                <option value="">Pilih dari master</option>
                            </select>
                        </div>
                    <?php endforeach; ?>
                    <div class="col-12">
                        <label class="form-label" for="lab-AKTIF">Status</label>
                        <select class="form-select form-select-sm form-select-solid" name="AKTIF" id="lab-AKTIF"><option value="1">Aktif</option><option value="0">Nonaktif</option></select>
                    </div>
                </div>
                <p id="lab-feedback" class="mt-4 mb-0" role="status"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">Simpan perubahan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade app-modal app-module-modal" id="lab-master-modal" tabindex="-1" aria-labelledby="lab-master-title" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable">
        <form id="lab-master-form" class="modal-content" data-save="<?= esc(site_url('mapping/lab/master/snomed/create'), 'attr') ?>">
            <div class="modal-header">
                <div><h2 class="modal-title" id="lab-master-title">Tambah master SNOMED</h2><p class="app-modal-description">Masukkan kode dan nama konsep sesuai referensi resmi SNOMED CT.</p></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <?= csrf_field() ?>
                <div class="row g-4">
                    <div class="col-12"><label class="form-label" for="lab-master-code">Kode SNOMED</label><input id="lab-master-code" name="code" class="form-control form-control-sm form-control-solid" inputmode="numeric" pattern="[0-9]{6,18}" maxlength="18" required></div>
                    <div class="col-12"><label class="form-label" for="lab-master-display">Nama resmi konsep</label><textarea id="lab-master-display" name="display" class="form-control form-control-sm form-control-solid" rows="3" maxlength="4000" required></textarea><p class="form-text">Kode dan nama tidak diverifikasi otomatis terhadap terminologi resmi. Pastikan konsep sesuai jenis spesimen atau metode pengambilan.</p></div>
                </div>
                <p id="lab-master-feedback" class="mt-4 mb-0" role="status"></p>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-sm btn-primary">Simpan master</button></div>
        </form>
    </div>
</div>
<template id="lab-master-empty"><div><p class="mb-2">Master tidak ditemukan. Ingin menambahkan master SNOMED?</p><button type="button" class="btn btn-sm btn-light-primary" data-add-snomed>Tambah master SNOMED</button></div></template>
