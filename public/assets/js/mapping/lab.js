'use strict';
jQuery(function initLab($) {
    const form = $('#lab-form');
    const modalElement = document.getElementById('lab-modal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
    let saving = false;
    let modalTrigger = null;
    const masterForm = $('#lab-master-form');
    const masterElement = document.getElementById('lab-master-modal');
    const masterModal = bootstrap.Modal.getOrCreateInstance(masterElement);
    let masterTarget = null;
    let searchTerm = '';
    let masterSaving = false;
    function syncCsrf(token) {
        if (typeof token !== 'string' || !token) return;
        $('input[type=hidden]', form.add(masterForm)).each(function updateCsrf() {
            this.value = token;
            this.defaultValue = token;
        });
    }
    function resetKeepingCsrf(target) {
        const token = target.find('input[type=hidden]').val();
        target[0].reset();
        syncCsrf(token);
    }
    $(modalElement).on('click', '[data-add-snomed]', function addMissingMaster(event) {
        event.preventDefault();
        event.stopPropagation();
        if (! masterTarget || saving) return;
        masterTarget.select2('close');
        resetKeepingCsrf(masterForm);
        $('#lab-master-feedback').text('');
        $('#lab-master-code').val(/^[0-9]{6,18}$/.test(searchTerm) ? searchTerm : '');
        $(modalElement).one('hidden.bs.modal', function openMasterModal() { masterModal.show(); });
        modal.hide();
    });
    $(masterElement).on('shown.bs.modal', function focusMaster() { $('#lab-master-display').trigger('focus'); });
    $(masterElement).on('hide.bs.modal', function preventMasterClose(event) { if (masterSaving) event.preventDefault(); });
    $(masterElement).on('hidden.bs.modal', function returnMapping() { modal.show(); });
    masterForm.on('submit', function saveMissingMaster(event) {
        event.preventDefault();
        if (masterSaving) return;
        const data = masterForm.serialize();
        $.ajax({
            url: masterForm.attr('data-save'), type: 'POST', dataType: 'json', data: data, timeout: 30000,
            beforeSend: function beforeMasterSave() { masterSaving = true; masterForm.attr('aria-busy', 'true').find('button, input, textarea').prop('disabled', true); },
            success: function masterSaved(response) {
                syncCsrf(response.csrf);
                if (response.responCode !== '00' || !Array.isArray(response.responResult) || !response.responResult.length) { $('#lab-master-feedback').text(response.responDesc || 'Respons master tidak valid.'); return; }
                const item = response.responResult[0];
                masterTarget.append(new Option(item.CODE + ' · ' + item.NAME, item.ID, true, true)).trigger('change');
                masterSaving = false;
                masterModal.hide();
            },
            error: function masterFailed(xhr) {
                syncCsrf(xhr.responseJSON?.csrf);
                $('#lab-master-feedback').text(xhr.status === 403 ? 'Token keamanan kedaluwarsa. Muat ulang halaman sebelum menyimpan kembali.' : (xhr.responseJSON?.responDesc || 'Penyimpanan belum terkonfirmasi. Cari kode sebelum mencoba kembali.'));
            },
            complete: function masterFinished() { masterSaving = false; masterForm.attr('aria-busy', 'false').find('button, input, textarea').prop('disabled', false); }
        });
    });
    function resetLabForm() {
        resetKeepingCsrf(form);
        $('#lab-LAYAN_ID').prop('readOnly', false);
        $('#lab-feedback').text('');
        form.find('select.lab-master').empty().append(new Option('Pilih dari master', '', true, true)).trigger('change');
    }
    $('#lab-add').on('click', function addLab() {
        modalTrigger = this;
        resetLabForm();
        $('#lab-form-title').text('Tambah mapping laboratorium');
        modal.show();
    });
    $(modalElement).on('shown.bs.modal', function focusLab() { $('#lab-LAYAN_ID').trigger('focus'); });
    $(modalElement).on('hide.bs.modal', function preventClose(event) { if (saving) event.preventDefault(); });
    $(modalElement).on('hidden.bs.modal', function restoreFocus() { if (modalTrigger?.isConnected) modalTrigger.focus(); });
    const container = $('#lab-data');
    const rows = document.getElementById('lab-rows');
    let records = [];
    function masterLabel(item, field) {
        if (field === 'LAYAN_ID') return [item.LAYAN_ID, item.NAMA_LAYANAN || 'Nama layanan tidak tersedia'].join(' · ');
        if (field === 'LOINC_ID') return [item.LOINC_CODE || item.LOINC_ID, item.LOINC_NAME || 'Nama master tidak tersedia'].join(' · ');
        return [item[field], item[field === 'TYPE_ID' ? 'TYPE_NAME' : 'COLLECTION_NAME'] || 'Nama master tidak tersedia'].join(' · ');
    }
    form.find('select.lab-master').each(function initMaster() {
        const select = $(this);
        select.select2({
            width: '100%',
            dropdownParent: $(modalElement),
            dropdownCssClass: 'app-filter-select-dropdown',
            placeholder: 'Cari kode atau nama master',
            language: {
                searching: function searching() { return 'Mencari master…'; },
                noResults: function noResults() {
                    if (select.attr('data-master') !== 'snomed' || !searchTerm.trim()) return 'Master tidak ditemukan';
                    return $(document.getElementById('lab-master-empty').content.cloneNode(true));
                },
                errorLoading: function errorLoading() { return 'Gagal memuat master. Coba kembali.'; }
            },
            ajax: {
                url: form.attr('data-master'),
                type: 'GET',
                dataType: 'json',
                delay: 300,
                timeout: 30000,
                data: function searchData(params) {
                    searchTerm = params.term || '';
                    return {master: select.attr('data-master'), q: searchTerm};
                },
                processResults: function masterResults(response) {
                    syncCsrf(response.csrf);
                    return {results: (Array.isArray(response.responResult) ? response.responResult : []).map(function option(item) {
                        return {id: String(item.ID), text: item.CODE + ' · ' + (item.NAME || 'Nama tidak tersedia')};
                    })};
                }
            }
        });
        select.on('select2:open', function activeMaster() { masterTarget = select; searchTerm = ''; });
    });
    function renderLab() {
        const query = $('#lab-search').val().trim().toLowerCase();
        rows.replaceChildren();
        const fragment = document.createDocumentFragment();
        records.filter(function matches(item) { return Object.values(item).join(' ').toLowerCase().includes(query); }).forEach(function render(item) {
            const row = document.getElementById('lab-row').content.cloneNode(true);
            row.querySelectorAll('[data-field]').forEach(function fill(cell) {
                const field = cell.dataset.field;
                cell.textContent = field === 'AKTIF' ? (item.AKTIF === '1' ? 'Aktif' : 'Nonaktif') : (item[field] || '—');
                if (field === 'LAYAN_ID') cell.textContent += ' · ' + (item.NAMA_LAYANAN || 'Nama tidak tersedia');
                if (['LOINC_ID', 'TYPE_ID', 'COLLECTION_ID'].includes(field)) cell.textContent = masterLabel(item, field);
            });
            row.querySelector('[data-edit]').addEventListener('click', function editLab() {
                modalTrigger = this;
                resetLabForm();
                $('#lab-form-title').text('Edit mapping laboratorium');
                Object.keys(item).forEach(function fillField(key) {
                    const input = form.find('[name="' + key + '"]');
                    if (input.hasClass('lab-master')) {
                        input.empty().append(new Option(masterLabel(item, key), item[key] || '', true, true)).trigger('change');
                    } else if (input.length) {
                        input.val(item[key]);
                    }
                });
                $('#lab-LAYAN_ID').prop('readOnly', false);
                modal.show();
            });
            fragment.append(row);
        });
        rows.append(fragment);
        $('#lab-message').text(rows.children.length ? '' : 'Tidak ada mapping yang sesuai.');
    }
    function loadLab() {
        $.ajax({url: container.attr('data-source'), type: 'GET', dataType: 'json', timeout: 30000,
            beforeSend: function beforeLoad() { container.attr('aria-busy', 'true'); rows.replaceChildren(); showDataLoading('Menyiapkan data', 'Memuat mapping laboratorium.'); },
            success: function loaded(response) {
                syncCsrf(response.csrf);
                if (!['00', '01'].includes(response.responCode) || !Array.isArray(response.responResult)) { $('#lab-message').text('Respons mapping tidak valid.'); return; }
                records = response.responResult; renderLab();
            },
            error: function failed(xhr) { records = []; $('#lab-message').text(xhr.status === 401 ? 'Sesi berakhir. Silakan masuk kembali.' : 'Gagal memuat mapping. Muat ulang halaman.'); },
            complete: function finished() { container.attr('aria-busy', 'false'); Swal.close(); }
        });
    }
    $('#lab-search').on('input', renderLab);
    form.on('submit', function saveLab(event) {
        event.preventDefault();
        if (saving) return;
        const data = form.serialize();
        $.ajax({url: form.attr('data-save'), type: 'POST', dataType: 'json', data: data, timeout: 30000,
            beforeSend: function beforeSave() { saving = true; form.attr('aria-busy', 'true').find('button, input, select').prop('disabled', true); },
            success: function saved(response) {
                syncCsrf(response.csrf);
                $('#lab-feedback').text(response.responDesc);
                if (response.responCode === '00') {
                    saving = false;
                    modal.hide();
                    loadLab();
                }
            },
            error: function failed(xhr) { syncCsrf(xhr.responseJSON?.csrf); $('#lab-feedback').text(xhr.status === 403 ? 'Token keamanan kedaluwarsa. Muat ulang halaman sebelum menyimpan kembali.' : (xhr.responseJSON?.responDesc || 'Penyimpanan belum terkonfirmasi. Muat ulang halaman sebelum mencoba kembali.')); },
            complete: function finished() { saving = false; form.attr('aria-busy', 'false').find('button, input, select').prop('disabled', false); }
        });
    });
    loadLab();
});

