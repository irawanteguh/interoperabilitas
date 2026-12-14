$(function () {
    const form = $(".developer-modules .modules-search-form");
    if (!form.length) {
        return;
    }
    const search = form.find("input[name='q']");
    const reset = form.find("[data-modules-reset]");
    let request = null;
    let timer = null;
    let version = 0;

    function getDataModules() {
        const currentVersion = ++version;
        if (request) {
            request.abort();
        }
        const query = search.val().trim();
        reset.prop("hidden", query === "");

        let loading;
        request = $.ajax({
            url: form.attr("data-source"),
            type: "GET",
            dataType: "json",
            data: { q: query },
            beforeSend: function () {
                $("#resultdatamodules").empty().attr("aria-busy", "true");
                Swal.fire({
                    title: "Memuat katalog modul…",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: function (popup) {
                        if (currentVersion === version && popup === Swal.getPopup()) {
                            Swal.showLoading();
                        }
                    },
                });
                loading = Swal.getPopup();
            },
            success: function (response) {
                if (currentVersion !== version) {
                    return;
                }
                const found = response?.responCode === "00" && typeof response.responResult === "string";
                const empty = response?.responCode === "01" && Array.isArray(response.responResult) && response.responResult.length === 0;
                if (!found && !empty) {
                    Swal.fire({ icon: "error", title: "Gagal memuat", text: "Respons katalog tidak valid." });
                    return;
                }
                const tableresult = found ? response.responResult : $(query ? "#modules-no-match" : "#modules-empty").html();
                $("#resultdatamodules").html(tableresult);
                const pageUrl = new URL(form.attr("action"), location.href);
                if (query) {
                    pageUrl.searchParams.set("q", query);
                }
                history.replaceState(null, "", pageUrl);
            },
            error: function (xhr, status) {
                if (status === "abort" || currentVersion !== version) {
                    return;
                }
                Swal.fire({
                    icon: "error",
                    title: "Gagal memuat",
                    text: xhr.responseJSON?.responDesc || "Katalog modul gagal dimuat. Silakan coba lagi.",
                });
            },
            complete: function () {
                if (currentVersion !== version) {
                    return;
                }
                $("#resultdatamodules").removeAttr("aria-busy");
                if (loading && Swal.getPopup() === loading) {
                    Swal.close();
                }
                request = null;
            },
        });
    }

    search.on("input", function () {
        clearTimeout(timer);
        timer = setTimeout(getDataModules, 350);
    });
    form.on("submit", function (event) {
        event.preventDefault();
        clearTimeout(timer);
        getDataModules();
    });
    reset.on("click", function (event) {
        event.preventDefault();
        clearTimeout(timer);
        search.val("");
        getDataModules();
        search.trigger("focus");
    });
    getDataModules();
});
