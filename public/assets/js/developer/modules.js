$(function () {
    const form = $(".developer-modules .modules-search-form");
    if (!form.length) {
        return;
    }
    const search = form.find("input[name='q']");
    const reset = form.find("[data-modules-reset]");
    const result = $("#resultdatamodules");
    const pageUrl = new URL(location.href);
    search.val((pageUrl.searchParams.get("q") || "").slice(0, 100));

    function renderModules(rows) {
        const template = document.getElementById("modules-list");
        const links = new Map(Object.entries(JSON.parse(template.dataset.links)));
        const list = template.content.cloneNode(true);
        const root = list.querySelector("ul");
        const item = document.getElementById("modules-item").content;
        const nodes = new Map();

        for (const row of rows) {
            const field = key => String(row[key] ?? row[key.toLowerCase()] ?? "").trim();
            const id = field("MODULES_ID");
            if (!id || nodes.has(id)) {
                continue;
            }
            const name = field("MODULES_NAME") || id;
            const type = field("PARENT").toUpperCase();
            const route = [field("PACKAGE"), field("DEF_CONTROLLER")]
                .map(part => part.replace(/^[/ ]+|[/ ]+$/g, "")).filter(Boolean).join("/").toLowerCase();
            const li = item.firstElementChild.cloneNode(true);
            li.dataset.moduleSearch = [id, name, route].join(" ");
            li.querySelector("strong").textContent = name;
            li.querySelector("i").className = field("ICON") || (type === "N" ? "bi bi-file-earmark" : "bi bi-grid");
            li.querySelector(".modules-status").textContent = field("AKTIF") === "1" ? "Active" : "Non Active";
            li.querySelector(".dropdown-toggle").setAttribute("aria-label", "Actions " + name);
            li.querySelector("[data-module-edit]").dataset.moduleEdit = JSON.stringify({ id, name, route });
            if (links.has(route)) {
                li.querySelector("small").remove();
                li.querySelector("a").textContent = route;
                li.querySelectorAll("a").forEach(link => link.href = links.get(route));
            } else {
                li.querySelectorAll("a").forEach(link => link.remove());
                li.querySelector("small").textContent = route;
                if (!route) {
                    li.querySelector("small").remove();
                }
            }
            nodes.set(id, { li, parentId: field("MODULES_HEADER_ID") });
        }

        for (const { li, parentId } of nodes.values()) {
            const parent = nodes.get(parentId);
            if (!parent || li.contains(parent.li)) {
                root.append(li);
                continue;
            }
            if (!parent.children) {
                parent.children = root.cloneNode(false);
                parent.li.firstElementChild.classList.add("modules-parent-row");
                parent.li.append(parent.children);
            }
            parent.children.append(li);
        }
        return nodes.size ? list : document.getElementById("modules-empty").content.cloneNode(true);
    }

    function filterModules() {
        const query = search.val().trim();
        const keyword = query.toLowerCase();
        reset.prop("hidden", !query);
        const rows = result.find("[data-module-search]");
        const matches = rows.filter(function () {
            return this.dataset.moduleSearch.toLowerCase().includes(keyword);
        });
        const visible = matches.add(matches.parentsUntil(result, "[data-module-search]"));
        rows.not(visible).hide();
        visible.show();
        result.find("[data-module-count]").text(visible.length + " modul");
        result.toggle(!rows.length || visible.length > 0);
        $("#modules-no-match").prop("hidden", !rows.length || visible.length > 0);

        if (query) {
            pageUrl.searchParams.set("q", query);
        } else {
            pageUrl.searchParams.delete("q");
        }
        history.replaceState(null, "", pageUrl);
    }

    function getDataModules() {
        let loading;
        $.ajax({
            url: form.attr("data-source"),
            type: "GET",
            dataType: "json",
            data: {},
            beforeSend: function () {
                $("#resultdatamodules").empty().attr("aria-busy", "true");
                loading = showDataLoading("Menyiapkan data", "Memuat katalog modul SATUSEHAT.");
            },
            success: function (response) {
                const found = response?.responCode === "00" && Array.isArray(response.responResult) && response.responResult.length > 0;
                const empty = response?.responCode === "01" && Array.isArray(response.responResult) && response.responResult.length === 0;
                if (!found && !empty) {
                    Swal.fire({ icon: "error", title: "Gagal memuat", text: "Respons katalog tidak valid." });
                    return;
                }
                const tableresult = found ? renderModules(response.responResult) : $("#modules-empty").html();
                $("#resultdatamodules").html(tableresult);
                filterModules();
            },
            error: function (xhr, status) {
                if (status === "abort") {
                    return;
                }
                Swal.fire({
                    icon: "error",
                    title: "Gagal memuat",
                    text: xhr.responseJSON?.responDesc || "Katalog modul gagal dimuat. Silakan coba lagi.",
                });
            },
            complete: function () {
                $("#resultdatamodules").removeAttr("aria-busy");
                if (loading && Swal.getPopup() === loading) {
                    Swal.close();
                }
            },
        });
    }

    result.on("click", "[data-module-edit]", function () {
        const module = JSON.parse(this.dataset.moduleEdit);
        $("#module-edit-id").val(module.id);
        $("#module-edit-name").val(module.name);
        $("#module-edit-route").val(module.route);
        bootstrap.Modal.getOrCreateInstance(document.getElementById("module-edit-modal")).show();
    });

    search.on("input", filterModules);
    form.on("submit", function (event) {
        event.preventDefault();
        filterModules();
    });
    reset.on("click", function (event) {
        event.preventDefault();
        search.val("").trigger("focus");
        filterModules();
    });
    getDataModules();
});
