$(function () {
    const result = $("#resultdatalocation");
    if (!result.length) {
        return;
    }
    const empty = (title, text) => '<div class="app-data-empty" role="status"><i class="bi bi-file-earmark-text" aria-hidden="true"></i><strong>' + title + '</strong><span>' + text + '</span></div>';
    const fields = ["SATUSEHAT_ID", "TYPE", "STATUS"];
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
    editor.find("select").select2({ dropdownParent: modal, dropdownCssClass: "app-filter-select-dropdown", width: "100%" });
    let pending;
    result.on("click", "[data-location-update]", function () {
        if (pending) pending.abort();
        const row = table.row($(this).closest("tr")).data();
        editor[0].reset();
        editor.find("select").trigger("change");
        editor.find(":submit").prop("disabled", true);
        $("#location-form-environment").text("");
        $("#loc-error").text(row.SATUSEHAT_ID ? "Memuat Location…" : "ID Location belum tersedia.");
        bootstrap.Modal.getOrCreateInstance(modal[0]).show();
        if (!row.SATUSEHAT_ID) return;
        pending = $.getJSON(editor.data("source"), { id: row.SATUSEHAT_ID }).done(function (data) {
            const r = data.resource;
            const set = (key, value) => editor.find("[name='" + key + "']").val(value ?? "");
            const address = r.address || {};
            set("id", r.id);
            set("version", r.meta?.versionId);
            set("code", r.identifier?.find(i => i.system === "http://sys-ids.kemkes.go.id/location/" + data.root)?.value ?? row.VALUE);
            ["name", "description", "status", "mode"].forEach(key => set(key, r[key]));
            set("mode", r.mode || "instance");
            set("type", r.physicalType?.coding?.[0]?.code);
            const org = r.managingOrganization?.reference?.split("/").pop();
            const orgSelect = editor.find("[name=part_of]").empty().append(new Option(data.root, data.root));
            if (org && org !== data.root) orgSelect.append(new Option(r.managingOrganization.display || org, org));
            set("part_of", org || data.root);
            const parent = r.partOf?.reference?.split("/").pop();
            const parents = editor.find("[name=parent_location]").empty().append(new Option("Tanpa induk lokasi", ""));
            const choices = new Map(table.rows().data().toArray().filter(item => item.SATUSEHAT_ID && item.SATUSEHAT_ID !== r.id).map(item => [item.SATUSEHAT_ID, item.NAME]));
            if (parent && !choices.has(parent)) choices.set(parent, r.partOf.display || parent);
            choices.forEach((name, id) => parents.append(new Option(name, id)));
            set("parent_location", parent);
            ["phone", "fax", "email", "url"].forEach(key => set(key, r.telecom?.find(t => t.system === key && (!t.use || t.use === "work"))?.value));
            set("address", address.line?.join(" "));
            set("city", address.city);
            set("postal_code", address.postalCode);
            const admin = address.extension?.find(e => e.url === "https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode")?.extension || [];
            ["province", "city_code", "district", "village", "rt", "rw"].forEach(key => set(key, admin.find(e => e.url === (key === "city_code" ? "city" : key))?.valueCode));
            ["longitude", "latitude", "altitude"].forEach(key => set(key, r.position?.[key]));
            editor.find("select").trigger("change");
            $("#location-form-environment").text("Environment: " + data.environment);
            $("#loc-error").empty();
            editor.find(":submit").prop("disabled", false);
        }).fail((xhr, status) => {
            if (status !== "abort") $("#loc-error").text(xhr.responseJSON?.responDesc || "Location gagal dimuat.");
        });
    });
    editor.on("submit", function (event) {
        event.preventDefault();
        if (editor.attr("aria-busy") === "true") return;
        let loading;
        $.ajax({
            url: this.action, type: "POST", dataType: "json", data: editor.serialize(),
            beforeSend: function () {
                editor.attr("aria-busy", "true").find("button").prop("disabled", true);
                loading = showDataLoading("Memperbarui Location", "Mengirim perubahan ke SATUSEHAT.");
            },
            success: function (response) {
                if (response.responCode === "00") {
                    window.location.reload();
                } else {
                    $("#loc-error").text(response.responDesc || "Pembaruan belum terkonfirmasi.");
                }
            },
            error: function (xhr) {
                $("#loc-error").text(xhr.responseJSON?.responDesc || "Pembaruan belum terkonfirmasi. Periksa data sebelum mencoba kembali.");
            },
            complete: function (xhr) {
                if (xhr.responseJSON?.csrf) editor.find("input[type=hidden]").not("[name=id], [name=version]").val(xhr.responseJSON.csrf);
                editor.removeAttr("aria-busy").find("button").prop("disabled", false);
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
