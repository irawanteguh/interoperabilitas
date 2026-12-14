<div class="modal fade app-modal app-module-modal" id="module-edit-modal" tabindex="-1" aria-labelledby="module-edit-title" aria-describedby="module-edit-description" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content" id="module-edit-form" action="<?= esc(site_url('developer/modules/update'), 'attr') ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <div>
                    <h2 class="modal-title" id="module-edit-title">Edit modul</h2>
                    <p class="app-modal-description" id="module-edit-description">Atur identitas, hierarki, dan navigasi modul.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-12 col-sm-6">
                        <label class="form-label" for="edit-modules_id">ID modul</label>
                        <input class="form-control form-control-sm form-control-solid" id="edit-modules_id" name="modules_id" readonly required aria-describedby="module-id-help">
                        <small id="module-id-help" class="app-modal-help text-muted">Identitas modul tidak dapat diubah.</small>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="edit-modules_name">Nama modul</label>
                        <input class="form-control form-control-sm form-control-solid" id="edit-modules_name" name="modules_name" maxlength="100" required>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label" for="edit-modules_header_id">Modules Header</label>
                        <select class="form-select form-select-sm form-select-solid" id="edit-modules_header_id" name="modules_header_id"><option value="">Tanpa induk</option></select>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label" for="edit-parent">Jenis menu</label>
                        <select class="form-select form-select-sm form-select-solid" name="parent" id="edit-parent"><option value="C">C — Kategori</option><option value="Y">Y — Submenu</option><option value="N">N — Tautan</option></select>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label" for="edit-package">Package</label>
                        <input class="form-control form-control-sm form-control-solid" id="edit-package" name="package" maxlength="100">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label" for="edit-def_controller">Controller</label>
                        <input class="form-control form-control-sm form-control-solid" id="edit-def_controller" name="def_controller" maxlength="100">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="edit-icon">Kelas ikon</label>
                        <input class="form-control form-control-sm form-control-solid" id="edit-icon" name="icon" maxlength="200">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label" for="edit-urut">Urutan</label>
                        <input class="form-control form-control-sm form-control-solid" id="edit-urut" name="urut" type="number" min="0" required>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label" for="edit-aktif">Status</label>
                        <select class="form-select form-select-sm form-select-solid" name="aktif" id="edit-aktif"><option value="1">Aktif</option><option value="0">Nonaktif</option></select>
                    </div>
                </div>
                <p class="app-modal-error" role="alert" aria-live="polite" id="module-edit-error"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light-primary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">Simpan perubahan</button>
            </div>
        </form>
    </div>
</div>
