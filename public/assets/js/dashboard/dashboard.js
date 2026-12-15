$(function () {
    const chart = $("#encounter-chart");
    const message = $("#encounter-message");
    function getDataEncounter() {
        let loading;
        $.ajax({
            url: chart.data("source"),
            type: "GET",
            dataType: "json",
            beforeSend: function () {
                chart.empty().attr("aria-busy", "true");
                loading = showDataLoading("Memuat dashboard", "Mengambil jumlah encounter per bulan.");
            },
            success: function (response) {
                const rows = response.responResult;
                if (response.responCode === "01" && Array.isArray(rows) && !rows.length) {
                    message.text("Belum ada encounter tersedia.");
                    return;
                }
                if (response.responCode !== "00" || !Array.isArray(rows)) {
                    message.text("Respons data encounter tidak valid.");
                    return;
                }
                const months = new Intl.DateTimeFormat("id-ID", { month: "short", year: "numeric" });
                const style = getComputedStyle(document.documentElement);
                const sharedMaximum = Math.max(1, ...rows.map(row => Math.max(Number(row.IGD), Number(row.RI))));
                new ApexCharts(chart[0], {
                    chart: { type: "bar", height: 360, fontFamily: "inherit", toolbar: { show: false } },
                    series: ["IGD", "RJ", "RI"].map(name => ({ name, data: rows.map(row => Number(row[name])) })),
                    colors: [style.getPropertyValue("--app-primary").trim(), "#805800", style.getPropertyValue("--app-text").trim()],
                    plotOptions: { bar: { horizontal: false, columnWidth: "65%" } },
                    dataLabels: { enabled: false },
                    xaxis: { categories: rows.map(row => months.format(new Date(row.PERIODE + "-01T00:00:00"))) },
                    yaxis: [
                        { seriesName: "IGD", min: 0, max: sharedMaximum, decimalsInFloat: 0, title: { text: "Episode IGD dan RI" } },
                        { seriesName: "RJ", opposite: true, min: 0, decimalsInFloat: 0, title: { text: "Episode RJ" } },
                        { seriesName: "RI", show: false, min: 0, max: sharedMaximum, decimalsInFloat: 0 },
                    ],
                    legend: { position: "bottom" },
                }).render();
                message.empty();
            },
            error: function (xhr) {
                message.text(xhr.responseJSON?.responDesc || "Data encounter gagal dimuat.");
            },
            complete: function () {
                chart.removeAttr("aria-busy");
                if (Swal.getPopup() === loading) {
                    Swal.close();
                }
            },
        });
    }
    getDataEncounter();
    function getDataPatientMapping() {
        const target = $("#patient-mapping-chart");
        const status = $("#patient-mapping-message");
        $.ajax({
            url: target.data("source"),
            type: "GET",
            dataType: "json",
            beforeSend: function () {
                target.empty().attr("aria-busy", "true");
            },
            success: function (response) {
                const row = response.responResult?.[0];
                if (response.responCode !== "00" || !row) {
                    status.text("Data progres mapping pasien tidak tersedia.");
                    return;
                }
                const series = [row.BELUM, row.SUDAH, row.NOTFOUND].map(Number);
                if (series.some(value => !Number.isFinite(value) || value < 0)) {
                    status.text("Respons progres mapping pasien tidak valid.");
                    return;
                }
                const total = series.reduce((sum, value) => sum + value, 0);
                if (total === 0) {
                    status.text("Belum ada data pasien tersedia.");
                    return;
                }
                const style = getComputedStyle(document.documentElement);
                new ApexCharts(target[0], {
                    chart: { type: "pie", height: 360, fontFamily: "inherit", toolbar: { show: false } },
                    labels: ["Belum mapping", "Sudah mapping", "Not found"],
                    series: series,
                    colors: ["#805800", style.getPropertyValue("--app-primary").trim(), "#A63C45"],
                    legend: { position: "bottom" },
                    tooltip: { y: { formatter: value => new Intl.NumberFormat("id-ID").format(value) + " pasien" } },
                    responsive: [{ breakpoint: 576, options: { chart: { height: 320 } } }],
                }).render();
                status.text("Total " + new Intl.NumberFormat("id-ID").format(total) + " pasien aktif.");
            },
            error: function (xhr) {
                status.text(xhr.responseJSON?.responDesc || "Progres mapping pasien gagal dimuat.");
            },
            complete: function () {
                target.removeAttr("aria-busy");
            },
        });
    }
    getDataPatientMapping();
});
