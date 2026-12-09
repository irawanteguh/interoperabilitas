document.addEventListener('DOMContentLoaded', () => {
    const fullscreen = document.querySelector('[data-fullscreen]');
    const fullscreenStatus = document.querySelector('[data-fullscreen-status]');
    if (document.fullscreenEnabled) {
        fullscreen.classList.remove('d-none');
        fullscreen.addEventListener('click', async () => {
            fullscreenStatus.hidden = true;
            try {
                if (document.fullscreenElement) {
                    await document.exitFullscreen();
                } else {
                    await document.documentElement.requestFullscreen();
                }
            } catch {
                fullscreenStatus.textContent = 'Mode layar penuh tidak dapat diubah.';
                fullscreenStatus.hidden = false;
            }
        });
        document.addEventListener('fullscreenchange', () => {
            fullscreen.querySelector('span').textContent = document.fullscreenElement ? 'Keluar layar penuh' : 'Layar penuh';
        });
    }

    const number = new Intl.NumberFormat('id-ID');
    const time = new Intl.DateTimeFormat('id-ID', { timeStyle: 'medium', timeZone: 'Asia/Jakarta' });
    const axisTime = new Intl.DateTimeFormat('id-ID', { timeStyle: 'short', timeZone: 'Asia/Jakarta' });
    const interval = 60 * 1000;
    const historyWindow = 60 * 60 * 1000;
    const visible = new Set();
    const panels = new Map();
    const dashboard = document.querySelector('.satusehat-monitor');
    const countdown = dashboard.querySelector('[data-refresh-countdown]');
    const refreshTime = countdown.querySelector('[data-refresh-time]');
    let nextRefresh = performance.now() + interval;
    const theme = getComputedStyle(dashboard);
    const chartColor = theme.getPropertyValue('--monitor-primary').trim();
    const textColor = theme.getPropertyValue('--monitor-text').trim();
    const warningColor = theme.getPropertyValue('--monitor-warning-text').trim();
    const seriesByResource = {
        Encounter: [
            { name: 'IGD', jenis: '2', color: warningColor },
            { name: 'Rawat Jalan', jenis: '1', color: chartColor },
            { name: 'Rawat Inap', jenis: '3', color: textColor },
        ],
        PatientMapping: [
            { name: 'Terpetakan', jenis: 'mapped', color: chartColor },
            { name: 'Belum terpetakan', jenis: 'unmapped', color: warningColor },
        ],
    };
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    for (const element of dashboard.querySelectorAll('[data-resource]')) {
        const status = element.querySelector('[data-status]');
        if (typeof window.ApexCharts !== 'function') {
            status.textContent = 'Aset ApexCharts belum dapat dimuat.';
            status.dataset.severity = 'error';
            status.hidden = false;
            continue;
        }

        const url = new URL(window.location.href);
        url.search = new URLSearchParams({ resource: element.dataset.resource, format: 'json' }).toString();
        url.hash = '';
        panels.set(element, {
            url,
            status,
            resource: element.dataset.resource,
            series: seriesByResource[element.dataset.resource] ?? [{ name: 'Aktif', color: chartColor }],
            live: element.querySelector('[data-live]'),
            totalValue: element.querySelector('[data-total-value]'),
            container: element.querySelector('[data-chart]'),
            chart: null,
            samples: [],
            loading: false,
        });
    }

    async function render(panel, rows, timestamp) {
        const active = rows.reduce((sum, row) => sum + Number(row.TOTAL_AKTIF), 0);
        const values = panel.series.map(({ jenis }) => {
            if (jenis === undefined) {
                return active;
            }
            return rows.reduce((sum, row) => String(row.JENIS) === jenis ? sum + Number(row.TOTAL_AKTIF) : sum, 0);
        });
        const displayedTotal = panel.resource === 'PatientMapping'
            ? rows.reduce((sum, row) => row.JENIS === 'mapped' ? sum + Number(row.TOTAL_AKTIF) : sum, 0)
            : active;
        panel.totalValue.classList.toggle('d-none', displayedTotal === 0);
        panel.totalValue.textContent = displayedTotal > 0 ? number.format(displayedTotal) : '';

        const start = timestamp - historyWindow;
        const samples = panel.samples.filter(sample => sample.timestamp >= start);
        samples.push({ timestamp, values });

        const series = panel.series.map(({ name }, index) => ({
            name,
            data: samples.map(sample => [sample.timestamp, sample.values[index]]),
        }));
        const markers = {
            size: 0,
            discrete: panel.series.map(({ color }, index) => ({
                seriesIndex: index,
                dataPointIndex: samples.length - 1,
                fillColor: color,
                strokeColor: '#ffffff',
                size: 5,
            })),
        };
        const counts = samples.flatMap(sample => sample.values);
        const lowest = Math.min(...counts);
        const highest = Math.max(...counts);
        const padding = Math.max(1, Math.ceil((highest - lowest) * 0.15));
        const lowerBound = Math.max(0, lowest - padding);
        const upperBound = highest + padding;
        const step = Math.max(1, Math.ceil((upperBound - lowerBound) / 5));
        const min = Math.floor(lowerBound / step) * step;
        const max = Math.ceil(upperBound / step) * step;
        const yaxis = {
            min,
            max,
            tickAmount: (max - min) / step,
            decimalsInFloat: 0,
            labels: { formatter: value => number.format(value) },
        };
        const xaxis = {
            type: 'datetime',
            min: start,
            max: timestamp,
            labels: { formatter: (value, epoch) => axisTime.format(Number(epoch ?? value)) },
        };
        if (panel.chart !== null) {
            await panel.chart.updateOptions({ xaxis, yaxis, markers, series });
            panel.samples = samples;
            return;
        }

        const chart = new window.ApexCharts(panel.container, {
            chart: {
                type: 'line',
                height: 250,
                foreColor: textColor,
                toolbar: { show: false },
                zoom: { enabled: false },
                animations: { dynamicAnimation: { enabled: true, speed: 650 } },
            },
            colors: panel.series.map(({ color }) => color),
            dataLabels: { enabled: false },
            stroke: { curve: 'straight', width: 3, dashArray: 0 },
            markers,
            xaxis,
            yaxis,
            tooltip: {
                shared: true,
                intersect: false,
                x: { formatter: value => time.format(Number(value)) + ' WIB' },
                y: { formatter: value => value == null ? 'Tidak tersedia' : number.format(value) },
            },
            series,
        });
        await chart.render();
        panel.chart = chart;
        panel.samples = samples;
    }

    async function refresh(panel) {
        if (panel.loading || document.hidden) {
            return;
        }

        panel.loading = true;
        const request = new AbortController();
        const timeout = window.setTimeout(() => request.abort(), 10000);
        try {
            const response = await fetch(panel.url, {
                credentials: 'omit',
                cache: 'no-store',
                signal: request.signal,
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) {
                throw new Error('Rekap belum tersedia');
            }
            const { rows } = await response.json();
            const timestamp = Date.now();
            await render(panel, rows, timestamp);
            panel.live.classList.remove('d-none');
            panel.live.title = 'Sampel diterima pukul ' + time.format(timestamp) + ' WIB';
            if (!reducedMotion.matches) {
                panel.live.animate([{ opacity: 0.35, transform: 'scale(1.75)' }, { opacity: 1, transform: 'scale(1)' }], 450);
            }
            panel.status.textContent = '';
            panel.status.hidden = true;
        } catch {
            panel.live.classList.add('d-none');
            const hasSamples = panel.samples.length > 0;
            panel.status.dataset.severity = hasSamples ? 'warning' : 'error';
            panel.status.textContent = hasSamples
                ? 'Pembaruan gagal. Menampilkan rekap terakhir.'
                : 'Rekap belum dapat dimuat. Akan dicoba lagi otomatis.';
            panel.status.hidden = false;
        } finally {
            window.clearTimeout(timeout);
            panel.loading = false;
        }
    }

    function refreshVisible() {
        for (const element of visible) {
            refresh(panels.get(element));
        }
    }

    function updateCountdown() {
        if (document.hidden) {
            return;
        }

        const now = performance.now();
        if (now >= nextRefresh) {
            nextRefresh = now + interval;
            refreshVisible();
        }

        const seconds = Math.ceil((nextRefresh - now) / 1000);
        const minutesText = String(Math.floor(seconds / 60)).padStart(2, '0');
        const secondsText = String(seconds % 60).padStart(2, '0');
        refreshTime.textContent = minutesText + ':' + secondsText;
    }

    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                visible.add(entry.target);
                refresh(panels.get(entry.target));
            } else {
                visible.delete(entry.target);
            }
        }
    });

    for (const element of panels.keys()) {
        observer.observe(element);
    }
    if (panels.size > 0) {
        updateCountdown();
        countdown.classList.remove('d-none');
        window.setInterval(updateCountdown, 1000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                nextRefresh = performance.now() + interval;
                refreshVisible();
                updateCountdown();
            }
        });
    }
});
