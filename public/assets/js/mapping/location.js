$(function () {
    const result = $("#resultdatalocation");
    if (!result.length) {
        return;
    }
    const empty = (title, text) => '<div class="app-data-empty" role="status"><i class="bi bi-file-earmark-text" aria-hidden="true"></i><strong>' + title + '</strong><span>' + text + '</span></div>';
    const fields = ["SATUSEHAT_ID", "TYPE", "STATUS"];
    const locationTypes = new Map(Array.from(document.querySelectorAll("#location-type option"))
        .filter(option => option.value)
        .map(option => [option.value, option.textContent]));
    let table;
    let selectedStatus = "";
    function getDatalocation() {
        let loading;
        $.ajax({
            url: result.attr("data-source"),
            type: "GET",
            dataType: "json",
            beforeSend: function () {
                result.attr("aria-busy", "true");
                loading = showDataLoading("Menyiapkan data", "Memuat pemetaan lokasi SATUSEHAT.");
            },
            success: function (response) {
                if (!["00", "01"].includes(response.responCode) || !Array.isArray(response.responResult)) {
                    $("#location-message").text("Respons lokasi tidak valid.");
                    return;
                }
                const records = response.responResult.map(row => Object.fromEntries(Object.entries(row).map(([key, value]) => [key.toUpperCase(), value])));
                const byId = new Map();
                records.forEach(row => {
                    if (row.SATUSEHAT_ID) {
                        byId.set(String(row.SATUSEHAT_ID), row);
                    }
                    if (row.VALUE && !byId.has(String(row.VALUE))) {
                        byId.set(String(row.VALUE), row);
                    }
                });
                const children = new Map();
                records.forEach(row => {
                    const parentId = String(row.PARTOF || "").replace(/^Location\//, "");
                    const parent = byId.get(parentId);
                    if (parent && parent !== row) {
                        if (!children.has(parent)) {
                            children.set(parent, []);
                        }
                        children.get(parent).push(row);
                    }
                });
                const rows = [];
                const visited = new Set();
                function walk(row, depth, path) {
                    if (visited.has(row)) {
                        return;
                    }
                    visited.add(row);
                    rows.push({ ...row, depth, lineage: path.join(" / "), hasChildren: children.has(row) });
                    (children.get(row) || []).forEach(child => walk(child, depth + 1, [...path, row.NAME || row.VALUE]));
                }
                records.filter(row => !byId.has(String(row.PARTOF || "").replace(/^Location\//, ""))).forEach(row => walk(row, 0, []));
                records.forEach(row => walk(row, 0, []));
                $("#location-message").remove();
                $("#location-table").prop("hidden", false);
                table = $("#location-table").DataTable({
                    data: rows,
                    columns: [
                        { data: null, defaultContent: "", orderable: false, searchable: false },
                        {
                            data: "NAME",
                            defaultContent: "",
                            render: function (value, type, row) {
                                if (type !== "display") {
                                    return [value, row.DESCRIPTION].filter(Boolean).join(" ");
                                }
                                const group = document.createElement("div");
                                const name = document.createElement("div");
                                group.className = "d-flex align-items-start gap-2 ps-" + Math.min(row.depth * 3, 10);
                                const icon = document.createElement("i");
                                icon.className = "location-tree-icon bi " + (row.hasChildren ? "bi-diagram-3" : "bi-geo-alt");
                                icon.setAttribute("aria-hidden", "true");
                                const label = document.createElement("span");
                                label.textContent = value ?? "";
                                label.className = "fw-semibold";
                                const description = document.createElement("div");
                                description.className = "text-muted small";
                                description.textContent = [row.lineage, row.DESCRIPTION].filter(Boolean).join(" · ");
                                name.append(label, description);
                                group.append(icon, name);
                                return group.outerHTML;
                            },
                        },
                        ...fields.map(key => ({
                            data: key,
                            defaultContent: "",
                            render: function (value, type) {
                                if (key === "TYPE") {
                                    const label = locationTypes.get(value) || value || "—";
                                    return type === "display" ? $("<div>").text(label).html() : label;
                                }
                                if (key === "STATUS" && type === "display") {
                                    const badge = document.createElement("span");
                                    badge.className = "badge " + (value === "active" ? "app-status-info" : value === "inactive" ? "app-status-error" : "app-status-warning");
                                    badge.textContent = ({ active: "Aktif", inactive: "Nonaktif", suspended: "Ditangguhkan" })[value] || value || "—";
                                    return badge.outerHTML;
                                }
                                if (key === "STATUS" && type === "filter") {
                                    return value || "";
                                }
                                return type === "display" ? $("<div>").text(value ?? "").html() : value;
                            },
                        })),
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function (value, type) {
                                return type === "display" ? document.getElementById("location-actions").innerHTML : "";
                            },
                        },
                    ],
                    ordering: false,
                    drawCallback: function () {
                        const api = this.api();
                        const start = api.page.info().start;
                        api.column(0, { page: "current" }).nodes().each(function (cell, index) {
                            cell.textContent = start + index + 1;
                        });
                    },
                    autoWidth: false,
                    pageLength: 10,
                    pagingType: "simple_numbers",
                    dom: '<"app-data-scroll"t><"app-data-footer"<"app-data-meta"li>p>',
                    columnDefs: [{ targets: 0, className: "ps-3" }, { targets: -1, className: "text-end" }],
                    language: {
                        lengthMenu  : "_MENU_",
                        info        : "Menampilkan _START_–_END_ dari _TOTAL_ lokasi",
                        infoEmpty   : "Menampilkan 0 lokasi",
                        infoFiltered: "(dari _MAX_ lokasi)",
                        paginate    : { previous: "Sebelumnya", next: "Berikutnya" },
                        emptyTable  : empty("Belum ada data tersedia", "Ubah periode atau filter untuk melihat data yang tersedia."),
                        zeroRecords : empty("Tidak ada data yang sesuai", "Ubah kata pencarian untuk melihat data yang tersedia."),
                    },
                });
                table.search($("#location-search").val());
                table.column(4).search(selectedStatus ? "^" + selectedStatus + "$" : "", true, false).draw();
            },
            error: function (xhr) {
                $("#location-message").text(xhr.responseJSON?.responDesc || "Data lokasi gagal dimuat. Muat ulang halaman untuk mencoba kembali.");
            },
            complete: function () {
                result.removeAttr("aria-busy");
                if (Swal.getPopup() === loading) {
                    Swal.close();
                }
            },
        });
    }
    const modal = $("#location-update");
    const editor = $("#location-update-form");
    const updateUrl = editor.attr("action");
    const room = $("#location-room");
    editor.find("select").select2({ dropdownParent: modal, dropdownCssClass: "app-filter-select-dropdown", width: "100%" });
    let pending;
    let savingLocation = false;
    let locationRetryUntil = 0;
    let locationRetryTimer;
    function prepareLocationForm(isRoom) {
        if (pending) {
            pending.abort();
        }
        editor[0].reset();
        editor.attr("action", isRoom ? room.attr("data-create-url") : updateUrl);
        editor.attr("data-mode", isRoom ? "room" : "update");
        $("#location-update-title").text(isRoom ? "Tambah Location Room" : "Update Location");
        $("#location-room-field").prop("hidden", !isRoom);
        room.prop("disabled", !isRoom).prop("required", isRoom).empty().append(new Option("Pilih room rawat inap", ""));
        editor.find("[name=code], [name=name], [name=description]").prop("readOnly", isRoom);
        editor.find("[name=type]").prop("disabled", false);
        editor.find("select").trigger("change");
        editor.find(":submit").prop("disabled", true).text(isRoom ? "Tambah ke SATUSEHAT" : "Simpan ke SATUSEHAT");
        $("#location-form-environment").text("");
        $("#loc-error").text("");
    }

    function loadLocationRooms() {
        prepareLocationForm(true);
        bootstrap.Modal.getOrCreateInstance(modal[0]).show();
        let loading;
        pending = $.ajax({
            url: room.attr("data-source"), type: "GET", dataType: "json",
            beforeSend: function () {
                editor.attr("aria-busy", "true");
                $("#location-add-room").prop("disabled", true);
                loading = showDataLoading("Menyiapkan room", "Memuat kamar rawat inap yang belum terdaftar.");
            },
            success: function (response) {
                if (!["00", "01"].includes(response.responCode) || !Array.isArray(response.responResult) || !response.defaults) {
                    $("#loc-error").text("Respons master room tidak valid.");
                    return;
                }
                Object.entries(response.defaults).forEach(([key, value]) => {
                    const field = editor.find("[name='" + key + "']");
                    if (key === "part_of") {
                        field.empty().append(new Option(value, value));
                    }
                    field.val(value);
                });
                const parents = editor.find("[name=parent_location]").empty().append(new Option("Tanpa induk lokasi", ""));
                if (table) {
                    table.rows().data().toArray().filter(item => item.SATUSEHAT_ID).forEach(item => {
                        parents.append(new Option(item.NAME || item.VALUE, item.SATUSEHAT_ID));
                    });
                }
                response.responResult.forEach(row => {
                    const id = row.RUANGRWT_ID ?? row.ruangrwt_id;
                    if (id !== null && id !== undefined) {
                        room.append(new Option("KAMAR RAWAT INAP " + id, String(id)));
                    }
                });
                room.prop("disabled", false);
                editor.find("select").trigger("change");
                $("#location-form-environment").text("Environment: " + response.environment);
                if (room.find("option").length === 1) {
                    $("#loc-error").text("Tidak ada room rawat inap yang belum terdaftar.");
                }
            },
            error: function (xhr, status) {
                if (status !== "abort") {
                    $("#loc-error").text(xhr.responseJSON?.responDesc || "Master room gagal dimuat. Tutup dan buka kembali form untuk mencoba lagi.");
                }
            },
            complete: function () {
                editor.removeAttr("aria-busy");
                $("#location-add-room").prop("disabled", false);
                if (Swal.getPopup() === loading) {
                    Swal.close();
                }
            },
        });
    }
    $("#location-add-room").on("click", loadLocationRooms);
    room.on("change", function () {
        if (editor.attr("data-mode") !== "room") {
            return;
        }
        const code = this.value;
        const name = code ? "KAMAR RAWAT INAP " + code : "";
        editor.find("[name=code]").val(code);
        editor.find("[name=name], [name=description]").val(name);
        editor.find(":submit").prop("disabled", !code);
    });
    modal.on("hide.bs.modal", function (event) {
        if (savingLocation) {
            event.preventDefault();
            return;
        }
        if (pending) {
            pending.abort();
        }
    });
    result.on("click", "[data-location-update]", function () {
        const row = table.row($(this).closest("tr")).data();
        prepareLocationForm(false);
        $("#loc-error").text(row.SATUSEHAT_ID ? "Memuat Location…" : "ID Location belum tersedia.");
        bootstrap.Modal.getOrCreateInstance(modal[0]).show();
        if (!row.SATUSEHAT_ID) return;
        let loading;
        pending = $.ajax({
            url: editor.attr("data-source"), type: "GET", dataType: "json", data: { id: row.SATUSEHAT_ID },
            beforeSend: function () {
                editor.attr("aria-busy", "true");
                loading = showDataLoading("Menyiapkan Location", "Memuat data lokasi dari tabel lokal.");
            },
            success: function (data) {
                if (data.responCode !== "00" || !Array.isArray(data.responResult) || data.responResult.length !== 1 || !data.defaults) {
                    $("#loc-error").text("Data Location lokal tidak valid.");
                    return;
                }
                const r = Object.fromEntries(Object.entries(data.responResult[0]).map(([key, value]) => [key.toUpperCase(), value]));
                const set = (key, value) => editor.find("[name='" + key + "']").val(value ?? "");
                Object.entries(data.defaults).forEach(([key, value]) => {
                    if (key === "part_of") {
                        editor.find("[name=part_of]").empty().append(new Option(value, value));
                    }
                    set(key, value);
                });
                set("id", r.SATUSEHAT_ID);
                set("version", data.version);
                set("code", r.VALUE);
                set("name", r.NAME);
                set("description", r.DESCRIPTION);
                set("status", r.STATUS);
                set("type", r.TYPE);
                const parent = String(r.PARTOF || "").replace(/^Location\//, "");
                const parents = editor.find("[name=parent_location]").empty().append(new Option("Tanpa induk lokasi", ""));
                const choices = new Map(table.rows().data().toArray().filter(item => item.SATUSEHAT_ID && item.SATUSEHAT_ID !== r.SATUSEHAT_ID).map(item => [item.SATUSEHAT_ID, item.NAME]));
                if (parent && !choices.has(parent)) {
                    choices.set(parent, parent);
                }
                choices.forEach((name, id) => parents.append(new Option(name, id)));
                set("parent_location", parent);
                editor.find("select").trigger("change");
                $("#location-form-environment").text("Environment: " + data.environment + " · Sumber: tabel lokal");
                $("#loc-error").empty();
                editor.find(":submit").prop("disabled", false);
            },
            error: function (xhr, status) {
                if (status !== "abort") {
                    $("#loc-error").text(xhr.responseJSON?.responDesc || "Data Location lokal gagal dimuat.");
                }
            },
            complete: function () {
                editor.removeAttr("aria-busy");
                if (Swal.getPopup() === loading) {
                    Swal.close();
                }
            },
        });
    });
    editor.on("submit", function (event) {
        event.preventDefault();
        if (editor.attr("aria-busy") === "true") return;
        if (Date.now() < locationRetryUntil) {
            $("#loc-error").text("SATUSEHAT membatasi permintaan. Tunggu " + Math.ceil((locationRetryUntil - Date.now()) / 1000) + " detik sebelum mencoba kembali.");
            return;
        }
        let loading;
        $.ajax({
            url: this.action, type: "POST", dataType: "json", data: editor.serialize(),
            beforeSend: function () {
                savingLocation = true;
                editor.attr("aria-busy", "true").find("button").prop("disabled", true);
                loading = showDataLoading(editor.attr("data-mode") === "room" ? "Menambahkan Location Room" : "Memperbarui Location", "Mengirim data ke SATUSEHAT.");
            },
            success: function (response) {
                if (response.responCode === "00") {
                    window.location.reload();
                } else {
                    $("#loc-error").text(response.responDesc || "Pembaruan belum terkonfirmasi.");
                }
            },
            error: function (xhr) {
                if (xhr.status === 429) {
                    const retryAfter = xhr.getResponseHeader("Retry-After") || "";
                    const delay = /^\d+$/.test(retryAfter) ? Number(retryAfter) * 1000 : Date.parse(retryAfter) - Date.now();
                    locationRetryUntil = Date.now() + Math.max(60000, Number.isFinite(delay) ? delay : 60000);
                }
                $("#loc-error").text(xhr.responseJSON?.responDesc || "Pembaruan belum terkonfirmasi. Periksa data sebelum mencoba kembali.");
            },
            complete: function (xhr) {
                savingLocation = false;
                if (xhr.responseJSON?.csrf) editor.find("input[type=hidden]").not("[name=id], [name=version]").val(xhr.responseJSON.csrf);
                editor.removeAttr("aria-busy").find("button").prop("disabled", false);
                if (Date.now() < locationRetryUntil) {
                    editor.find(":submit").prop("disabled", true);
                    clearTimeout(locationRetryTimer);
                    locationRetryTimer = setTimeout(function () {
                        if (!savingLocation && editor.attr("aria-busy") !== "true") {
                            editor.find(":submit").prop("disabled", editor.attr("data-mode") === "room" ? !room.val() : !editor.find("[name=id]").val());
                        }
                    }, locationRetryUntil - Date.now());
                }
                if (Swal.getPopup() === loading) Swal.close();
            },
        });
    });
    result.on("click", "[data-location-detail]", function () {
        const row = table.row($(this).closest("tr")).data();
        const body = document.getElementById("location-detail-body");
        body.replaceChildren();
        const labels = { NAME: "Nama lokasi", DESCRIPTION: "Deskripsi", VALUE: "Kode lokal", SATUSEHAT_ID: "ID Location", PARTOF: "Induk", TYPE: "Jenis", STATUS: "Status" };
        Object.entries(labels).forEach(([key, label]) => {
            const column = document.createElement("div");
            column.className = "col-12";
            const title = document.createElement("div");
            title.className = "text-muted small";
            title.textContent = label;
            const content = document.createElement("div");
            content.className = "text-break";
            content.textContent = row[key] || "—";
            column.append(title, content);
            body.append(column);
        });
        bootstrap.Modal.getOrCreateInstance(document.getElementById("location-detail-modal")).show();
    });
    $("#location-status-filter").on("click", "button", function () {
        selectedStatus = this.dataset.locationStatus;
        $(this).attr("aria-pressed", "true").siblings("button").attr("aria-pressed", "false");
        if (table) {
            table.column(4).search(selectedStatus ? "^" + selectedStatus + "$" : "", true, false).draw();
        }
    });
    $("#location-search").on("input", function () {
        if (table) {
            table.search(this.value).draw();
        }
    });
    getDatalocation();
});
