<div class="modal fade app-modal app-module-modal" id="location-detail-modal" tabindex="-1" aria-labelledby="location-detail-title" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="location-detail-title" class="modal-title">Detail lokasi</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body"><div class="row g-4" id="location-detail-body"></div></div>
            <div class="modal-footer"><button type="button" class="btn btn-sm btn-light-primary" data-bs-dismiss="modal">Tutup</button></div>
        </div>
    </div>
</div>

    <div id="location-update" class="modal fade app-modal app-module-modal" tabindex="-1" aria-labelledby="location-update-title" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"><form id="location-update-form" method="post" action="<?= esc(site_url('mapping/location/update'), 'attr') ?>" data-source="<?= esc(site_url('mapping/location/resource'), 'attr') ?>" class="modal-content">
            <div class="modal-header"><h2 id="location-update-title" class="modal-title fs-4">Update Location</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">
                <?= csrf_field() ?>
                <input type="hidden" name="id">
                <input type="hidden" name="version">
                <p id="location-form-environment" class="text-muted"></p>
                <div id="location-room-field" class="row g-4 mb-5" hidden>
                    <div class="col-12">
                        <label for="location-room" class="form-label required">Room rawat inap</label>
                        <select id="location-room" name="room_id" class="form-select form-select-solid form-select-sm" disabled data-source="<?= esc(site_url('mapping/location/rooms'), 'attr') ?>" data-create-url="<?= esc(site_url('mapping/location/room/create'), 'attr') ?>">
                            <option value="">Pilih room rawat inap</option>
                        </select>
                        <p class="form-text">Hanya kamar lokasi 001 yang belum terdaftar pada mapping Location.</p>
                    </div>
                </div>
                <div id="loc-error" class="app-modal-error" role="alert"></div>
                <div class="mb-5"><label for="location-code" class="form-label required">Kode internal</label><input id="location-code" name="code" class="form-control form-control-solid form-control-sm" maxlength="15" required></div>
                <div class="mb-5"><label for="location-name" class="form-label required">Nama Location</label><input id="location-name" name="name" class="form-control form-control-solid form-control-sm" maxlength="200" required></div>
                <div class="mb-5"><label for="location-description" class="form-label">Deskripsi</label><textarea id="location-description" name="description" class="form-control form-control-solid form-control-sm" maxlength="500" rows="2"></textarea></div>
                <div class="mb-5"><label for="location-part-of" class="form-label required">Managing organization</label><select id="location-part-of" name="part_of" class="form-select form-select-solid form-select-sm" required><option value="">Pilih organisasi pengelola</option></select></div>
                <div class="mb-5"><label for="location-parent-location" class="form-label">Induk lokasi</label><select id="location-parent-location" name="parent_location" class="form-select form-select-solid form-select-sm"><option value="">Tanpa induk lokasi</option></select><p class="form-text">Opsional, sesuai partOf lokasi sebenarnya.</p></div>
                <div class="row g-4">
                    <div class="col-12 col-sm-4"><label for="location-type" class="form-label required">Tipe fisik lokasi</label><select id="location-type" name="type" class="form-select form-select-solid form-select-sm" required><option value="">Pilih jenis</option><?php foreach (['si'=>'Site','bu'=>'Building','lvl'=>'Level','ro'=>'Room','bd'=>'Bed','wa'=>'Ward','wi'=>'Wing','co'=>'Corridor','ve'=>'Vehicle','ho'=>'House','ca'=>'Cabinet','rd'=>'Road','area'=>'Area','jdn'=>'Jurisdiction'] as $code => $label): ?><option value="<?= $code ?>"><?= $label ?></option><?php endforeach ?></select></div>
                    <div class="col-12 col-sm-4"><label for="location-mode" class="form-label required">Mode</label><select id="location-mode" name="mode" class="form-select form-select-solid form-select-sm"><option value="instance">Instance</option><option value="kind">Kind</option></select></div>
                    <div class="col-12 col-sm-4"><label for="location-status" class="form-label required">Status</label><select id="location-status" name="status" class="form-select form-select-solid form-select-sm"><option value="active">Aktif</option><option value="inactive">Nonaktif</option><option value="suspended">Ditangguhkan</option></select></div>
                </div>
                <div class="separator my-6"></div><h3 class="fs-5">Kontak</h3><div class="row g-5">
                <?php foreach (['phone' => ['Telepon', 'text'], 'fax' => ['Fax', 'text'], 'email' => ['Email', 'email'], 'url' => ['Website', 'text']] as $key => [$label, $type]): ?>
                    <div class="col-md-6"><label for="location-<?= $key ?>" class="form-label"><?= esc($label) ?></label><input id="location-<?= $key ?>" name="<?= $key ?>" type="<?= $type ?>" class="form-control form-control-solid form-control-sm" maxlength="200"></div>
                <?php endforeach ?></div>
                <div class="separator my-6"></div><h3 class="fs-5">Alamat kerja</h3><div class="row g-5">
                    <div class="col-12"><label for="location-address" class="form-label">Alamat</label><textarea id="location-address" name="address" class="form-control form-control-solid form-control-sm" maxlength="500" rows="2"></textarea></div>
                <?php foreach (['city' => ['Kota / kabupaten', 200], 'postal_code' => ['Kode pos', 10], 'province' => ['Kode provinsi', 2], 'city_code' => ['Kode kota / kabupaten', 4], 'district' => ['Kode kecamatan', 6], 'village' => ['Kode kelurahan / desa', 10], 'rt' => ['RT', 3], 'rw' => ['RW', 3]] as $key => [$label, $max]): ?>
                    <div class="col-md-6"><label for="location-<?= $key ?>" class="form-label"><?= esc($label) ?></label><input id="location-<?= $key ?>" name="<?= $key ?>" class="form-control form-control-solid form-control-sm" maxlength="<?= $max ?>"></div>
                <?php endforeach ?></div>
                <div class="separator my-6"></div>
                <h3 class="fs-5">Posisi geografis</h3>
                <p class="text-muted">Koordinat default lokasi terisi otomatis dan tidak dapat diubah.</p>
                <div class="row g-4">
                    <?php foreach (['longitude' => ['Longitude', '106.83239885393944'], 'latitude' => ['Latitude', '-6.23115426275766'], 'altitude' => ['Altitude', '0']] as $key => [$label, $value]): ?>
                        <div class="col-12 col-sm-4">
                            <label for="location-<?= esc($key, 'attr') ?>" class="form-label"><?= esc($label) ?></label>
                            <input id="location-<?= esc($key, 'attr') ?>" name="<?= esc($key, 'attr') ?>" type="number" step="any" value="<?= esc($value, 'attr') ?>" readonly class="form-control form-control-solid form-control-sm">
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan ke SATUSEHAT</button></div>
        </form></div>
    </div>
