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
    const sampleTime = new Intl.DateTimeFormat('id-ID', { timeStyle: 'short', timeZone: 'Asia/Jakarta' });
    const interval = 60 * 1000;
    const historyWindow = 15 * 60 * 1000;
    const visible = new Set();
    const panels = new Map();
    const dashboard = document.querySelector('.satusehat-monitor');
    const slides = [...dashboard.querySelectorAll('[data-slide]')];
    const slideNavigation = dashboard.querySelector('[data-slide-navigation]');
    if (slideNavigation) {
        const buttons = [...slideNavigation.querySelectorAll('[data-slide-step]')];
        const position = slideNavigation.querySelector('[data-slide-position]');
        const rotationInterval = 30_000;
        let currentSlide = 0;
        let rotationTimer;

        function showSlide(index) {
            slides[currentSlide].hidden = true;
            slides[index].hidden = false;
            currentSlide = index;
            position.textContent = `${currentSlide + 1} / ${slides.length}`;

            for (const button of buttons) {
                const target = currentSlide + Number(button.dataset.slideStep);
                button.disabled = target < 0 || target >= slides.length;
            }
        }

        function scheduleRotation() {
            window.clearTimeout(rotationTimer);
            if (!document.hidden) {
                rotationTimer = window.setTimeout(() => {
                    showSlide((currentSlide + 1) % slides.length);
                    scheduleRotation();
                }, rotationInterval);
            }
        }

        for (const button of buttons) {
            button.addEventListener('click', () => {
                const nextSlide = currentSlide + Number(button.dataset.slideStep);
                if (nextSlide < 0 || nextSlide >= slides.length) {
                    return;
                }

                showSlide(nextSlide);
                scheduleRotation();
                if (button.disabled) {
                    buttons.find(control => !control.disabled)?.focus();
                }
            });
        }
        slideNavigation.hidden = false;
        document.addEventListener('visibilitychange', scheduleRotation);
        scheduleRotation();
    }

    const countdown = dashboard.querySelector('[data-refresh-countdown]');
    const refreshTime = countdown.querySelector('[data-refresh-time]');
    let nextRefresh = performance.now() + interval;
    const theme = getComputedStyle(dashboard);
    const chartColor = theme.getPropertyValue('--monitor-primary').trim();
    const textColor = theme.getPropertyValue('--monitor-text').trim();
    const warningColor = theme.getPropertyValue('--monitor-warning-text').trim();
    const seriesByResource = {
        Encounter: [
            { name: 'IGD', jenis: '2', color: warningColor, axis: 'IGD' },
            { name: 'Rawat Jalan', jenis: '1', color: chartColor, axis: 'RJ' },
            { name: 'Rawat Inap', jenis: '3', color: textColor, axis: 'RI' },
        ],
        PatientMapping: [
            { name: 'Terpetakan', jenis: 'mapped', color: chartColor },
        ],
    };
    const { am5, am5xy, am5themes_Animated } = window;
    const gridColor = theme.getPropertyValue('--monitor-accent').trim();
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    for (const element of dashboard.querySelectorAll('[data-resource]')) {
        const status = element.querySelector('[data-status]');
        if (!am5 || !am5xy || !am5themes_Animated) {
            status.textContent = 'Aset amCharts belum dapat dimuat.';
            status.dataset.severity = 'error';
            status.hidden = false;
            continue;
        }

        const url = new URL(window.location.href);
        url.search = new URLSearchParams({ resource: element.dataset.resource, format: 'json' }).toString();
        url.hash = '';
        const panel = {
            url,
            status,
            resource: element.dataset.resource,
            series: seriesByResource[element.dataset.resource] ?? [{ name: 'Aktif', color: chartColor }],
            live: element.querySelector('[data-live]'),
            totalValue: element.querySelector('[data-total-value]'),
            container: element.querySelector('[data-chart]'),
            chart: null,
            hasSamples: false,
            loading: false,
        };
        panels.set(element, panel);
    }

    function countAxis(counts) {
        const lowest = Math.min(...counts);
        const highest = Math.max(...counts);
        const padding = Math.max(1, Math.ceil((highest - lowest) * 0.15));
        const lowerBound = Math.max(0, lowest - padding);
        const upperBound = highest + padding;
        const step = Math.max(1, Math.ceil((upperBound - lowerBound) / 5));
        const min = Math.floor(lowerBound / step) * step;
        const max = Math.ceil(upperBound / step) * step;
        return { min, max };
    }

    function createChart(panel) {
        const root = am5.Root.new(panel.container);
        root.timezone = am5.Timezone.new('Asia/Jakarta');
        root.locale = { ...root.locale, _decimalSeparator: ',', _thousandSeparator: '.' };
        root.numberFormatter.set('numberFormat', '#,###');
        if (!reducedMotion.matches) {
            root.setThemes([am5themes_Animated.new(root)]);
        }

        const chart = root.container.children.push(am5xy.XYChart.new(root, {
            panX: true,
            wheelX: 'panX',
            wheelY: 'none',
            pinchZoomX: false,
            paddingLeft: 12,
            paddingRight: 12,
        }));

        const xRenderer = am5xy.AxisRendererX.new(root, { minGridDistance: 65 });
        xRenderer.labels.template.setAll({ fill: am5.color(textColor), fontSize: 11 });
        xRenderer.grid.template.set('visible', false);
        const xAxis = chart.xAxes.push(am5xy.DateAxis.new(root, {
            baseInterval: { timeUnit: 'second', count: 1 },
            strictMinMax: true,
            markUnitChange: false,
            dateFormats: { second: 'HH:mm', minute: 'HH:mm', hour: 'HH:mm', day: 'HH:mm' },
            tooltipDateFormat: 'HH:mm',
            renderer: xRenderer,
            tooltip: am5.Tooltip.new(root, {}),
        }));

        const series = panel.series.map(({ name, color, axis }, index) => {
            const fill = am5.color(color);
            const yRenderer = am5xy.AxisRendererY.new(root, { opposite: Boolean(axis && axis !== 'RJ'), minGridDistance: 28 });
            yRenderer.labels.template.setAll({ fill: axis ? fill : am5.color(textColor), fontSize: 11 });
            yRenderer.grid.template.setAll({ stroke: am5.color(gridColor), strokeOpacity: 1, visible: index === 0 });
            const yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
                strictMinMax: true,
                maxPrecision: 0,
                renderer: yRenderer,
            }));
            const line = chart.series.push(am5xy.SmoothedXLineSeries.new(root, {
                name,
                xAxis,
                yAxis,
                valueXField: 'date',
                valueYField: 'value',
                stroke: fill,
                fill,
                snapTooltip: true,
                tooltip: am5.Tooltip.new(root, { labelText: '{name}: {valueY.formatNumber("#,###")}' }),
            }));
            line.strokes.template.set('strokeWidth', 2);
            line.bullets.push(() => am5.Bullet.new(root, {
                sprite: am5.Circle.new(root, {
                    radius: 4,
                    fill,
                    stroke: root.interfaceColors.get('background'),
                    strokeWidth: 1,
                }),
            }));
            return line;
        });

        const cursor = chart.set('cursor', am5xy.XYCursor.new(root, {
            behavior: 'none',
            xAxis,
            snapToSeries: series,
            snapToSeriesBy: 'x',
        }));
        cursor.lineY.set('visible', false);

        if (series.length > 1) {
            const legend = chart.bottomAxesContainer.children.push(am5.Legend.new(root, {
                x: am5.p50,
                centerX: am5.p50,
                useDefaultMarker: true,
            }));
            legend.labels.template.setAll({ fill: am5.color(textColor), fontSize: 11 });
            legend.data.setAll(series);
        }

        if (!reducedMotion.matches) {
            chart.appear(1000, 100);
        }
        return { xAxis, series };
    }

    function render(panel, rows, timestamp) {
        const active = rows.reduce((sum, row) => sum + Number(row.TOTAL_AKTIF), 0);
        const values = panel.series.map(({ jenis }) => {
            if (jenis === undefined) {
                return active;
            }
            return rows.reduce((sum, row) => String(row.JENIS) === jenis ? sum + Number(row.TOTAL_AKTIF) : sum, 0);
        });
        const displayedTotal = panel.resource === 'PatientMapping' ? values[0] : active;
        panel.totalValue.classList.toggle('d-none', displayedTotal === 0);
        panel.totalValue.textContent = displayedTotal > 0 ? number.format(displayedTotal) : '';

        panel.chart ??= createChart(panel);
        const { xAxis, series } = panel.chart;
        const start = timestamp - historyWindow;
        for (const [index, line] of series.entries()) {
            while (line.data.length > 0 && line.data.getIndex(0).date < start) {
                line.data.removeIndex(0);
            }

            const previous = line.data.values[line.data.length - 1];
            const value = values[index];
            line.data.push({ date: timestamp, value });
            line.get('yAxis').setAll(countAxis(line.data.values.map(sample => sample.value)));
            if (previous && !reducedMotion.matches) {
                const latest = line.dataItems[line.dataItems.length - 1];
                latest.set('valueYWorking', previous.value);
                latest.animate({ key: 'valueYWorking', to: value, duration: 600, easing: am5.ease.linear });
            }
        }

        const firstTimestamp = series[0].data.getIndex(0).date;
        const sampleSpan = timestamp - firstTimestamp;
        const edgePadding = sampleSpan === 0 ? interval / 2 : Math.max(1000, Math.ceil(sampleSpan * 0.05));
        xAxis.setAll({ min: firstTimestamp - edgePadding, max: timestamp + edgePadding });
        panel.hasSamples = true;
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
            render(panel, rows, timestamp);
            panel.live.classList.remove('d-none');
            panel.live.title = 'Sampel diterima pukul ' + sampleTime.format(timestamp);
            if (!reducedMotion.matches) {
                panel.live.animate([{ opacity: 0.35, transform: 'scale(1.75)' }, { opacity: 1, transform: 'scale(1)' }], 450);
            }
            panel.status.textContent = '';
            panel.status.hidden = true;
        } catch {
            panel.live.classList.add('d-none');
            const hasSamples = panel.hasSamples;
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
