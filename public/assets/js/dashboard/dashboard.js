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
});
