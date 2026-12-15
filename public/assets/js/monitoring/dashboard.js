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
    const historyWindow = 30 * 60 * 1000;
    const visible = new Set();
    const panels = new Map();
    const dashboard = document.querySelector('.satusehat-monitor');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const slides = [...dashboard.querySelectorAll('[data-slide]')];
    const slideNavigation = dashboard.querySelector('[data-slide-navigation]');
    if (slideNavigation) {
        const buttons = [...slideNavigation.querySelectorAll('[data-slide-step]')];
        const position = slideNavigation.querySelector('[data-slide-position]');
        const toggle = slideNavigation.querySelector('[data-slide-toggle]');
        const rotationInterval = 30_000;
        let currentSlide = 0;
        let rotationTimer;
        let paused = reducedMotion.matches;
        const pauseKey = 'satusehat-slideshow-paused';
        try {
            const savedPause = window.localStorage.getItem(pauseKey);
            if (savedPause !== null) paused = savedPause === 'true';
        } catch {
            // Tetap gunakan status jeda di memori bila penyimpanan browser dibatasi.
        }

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
            if (!paused && !document.hidden) {
                rotationTimer = window.setTimeout(() => {
                    if (paused || document.hidden) return;
                    showSlide((currentSlide + 1) % slides.length);
                    scheduleRotation();
                }, rotationInterval);
            }
        }

        function updateToggle() {
            toggle.textContent = paused ? 'Lanjutkan slideshow' : 'Jeda slideshow';
            toggle.setAttribute('aria-pressed', String(paused));
            scheduleRotation();
        }

        toggle.addEventListener('click', () => {
            paused = !paused;
            try {
                window.localStorage.setItem(pauseKey, String(paused));
            } catch {
                // Tombol jeda tetap berfungsi tanpa penyimpanan browser.
            }
            updateToggle();
        });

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
        updateToggle();
    }

    const activity = dashboard.querySelector('[data-activity]');
    const activityPlot = activity.querySelector('[data-activity-plot]');
    const activityNote = activity.querySelector('[data-activity-note]');
    const rateStatus = activity.querySelector('[data-rate-status]');
    const limit = 200;
    const activityData = { traffic: null, records: null };
    const activityPending = new Set();

    function resizeResourceCharts() {
        const slidesContainer = dashboard.querySelector('.satusehat-slides');
        const top = slidesContainer.getBoundingClientRect().top + window.scrollY;
        const available = document.documentElement.clientHeight - top - 16;
        slidesContainer.style.setProperty('--resource-space', `${Math.max(480, available)}px`);
    }

    const layoutResize = new ResizeObserver(resizeResourceCharts);
    layoutResize.observe(dashboard.querySelector('.app-banner'));
    layoutResize.observe(activity);
    layoutResize.observe(dashboard.querySelector('.satusehat-resources-heading'));
    window.addEventListener('resize', resizeResourceCharts);
    resizeResourceCharts();
    function createMinuteColumn(row, max) {
        const column = document.createElement('div');
        const time = sampleTime.format(row.time);
        const details = [time, row.hits == null ? 'Hit belum tersedia' : `${row.hits} hit FHIR`,
            row.records == null ? 'Log belum tersedia' : `${row.records} baris log`];
        if (row.fhir429 || row.oauth429) {
            details.push(`${row.fhir429} FHIR dan ${row.oauth429} OAuth HTTP 429`);
        }
        column.className = 'satusehat-minute';
        column.tabIndex = 0;
        column.setAttribute('role', 'listitem');
        column.setAttribute('aria-label', details.join(', '));

        const tooltip = document.createElement('span');
        tooltip.className = 'satusehat-minute-detail';
        tooltip.setAttribute('aria-hidden', 'true');
        tooltip.textContent = details.join(' · ');
        const bars = document.createElement('div');
        bars.className = 'satusehat-minute-bars';
        for (const [key, value] of [['hits', row.hits], ['records', row.records]]) {
            const bar = document.createElement('span');
            bar.className = `satusehat-bar is-${key}`;
            bar.style.height = `${(value ?? 0) / max * 100}%`;
            bars.append(bar);
        }
        const label = document.createElement('span');
        label.className = 'satusehat-minute-label';
        label.textContent = time;
        column.append(bars, label, tooltip);
        return column;
    }

    function renderActivity() {
        const { traffic, records } = activityData;
        const trafficRows = traffic?.rows ?? [];
        const recordsRows = records?.rows ?? [];
        const peak = Math.max(0, ...trafficRows.map(row => row.hits));
        const fhir429 = trafficRows.reduce((sum, row) => sum + row.fhir429, 0);
        const oauth429 = trafficRows.reduce((sum, row) => sum + row.oauth429, 0);
        const hasRecords = recordsRows.length > 0;
        const latestTraffic = trafficRows[trafficRows.length - 1];
        const latestRecords = recordsRows[recordsRows.length - 1];
        activity.querySelector('[data-hits]').textContent = traffic ? number.format(traffic.rollingHits) : '—';
        activity.querySelector('[data-peak]').textContent = traffic ? number.format(peak) : '—';
        const resourceHits = new Map();
        let unknownHits = 0;
        for (const row of trafficRows.slice(-1)) {
            let identified = 0;
            for (const [source, hits] of Object.entries(row.sources ?? {})) {
                if (!source.includes(':') || source === 'Unknown') continue;
                const [method, type, contents] = source.split(':');
                const resource = `${method} ${type}${type === 'Bundle' ? ` (${contents ? contents.split('+').join(' + ') : 'isi belum tercatat'})` : ''}`;
                resourceHits.set(resource, (resourceHits.get(resource) ?? 0) + hits);
                identified += hits;
            }
            unknownHits += row.hits - identified;
        }
        const ranking = [...resourceHits].sort((left, right) => right[1] - left[1] || left[0].localeCompare(right[0]));
        const largest = ranking[0]?.[1] ?? 1;
        dashboard.querySelector('[data-hit-ranking]').replaceChildren(...ranking.map(([resource, hits]) => {
            const row = document.createElement('div');
            row.className = 'satusehat-hit-row';
            row.setAttribute('role', 'listitem');
            row.setAttribute('aria-label', `${resource}, ${number.format(hits)} hit`);
            const label = document.createElement('span');
            label.textContent = resource;
            const track = document.createElement('span');
            track.className = 'satusehat-hit-track';
            const bar = document.createElement('span');
            bar.style.width = `${hits / largest * 100}%`;
            track.append(bar);
            const count = document.createElement('strong');
            count.textContent = number.format(hits);
            row.append(label, track, count);
            return row;
        }));
        const rankingStatus = dashboard.querySelector('[data-hit-ranking-status]');
        dashboard.querySelector('[data-hit-ranking-time]').textContent = latestTraffic
            ? `Menit berjalan ${sampleTime.format(latestTraffic.time)} WIB · diperbarui setiap 15 detik` : 'Menunggu data menit berjalan';
        rankingStatus.textContent = unknownHits > 0 ? `${number.format(unknownHits)} hit belum memiliki rincian resource pada log lama.`
            : !traffic ? 'Data hit belum tersedia.' : ranking.length === 0 ? 'Belum ada hit resource tercatat.' : '';
        rankingStatus.hidden = rankingStatus.textContent === '';
        activity.querySelector('[data-rate-count]').textContent = traffic ? `${number.format(fhir429)} / ${number.format(oauth429)}` : '—';
        activity.querySelector('[data-records]').textContent = hasRecords ? number.format(latestRecords.records) : '—';

        const crossed = traffic && Math.max(peak, traffic.rollingHits) >= limit;
        rateStatus.dataset.severity = fhir429 || oauth429 ? 'error' : crossed || !traffic?.available ? 'warning' : 'normal';
        rateStatus.textContent = fhir429 ? 'HTTP 429 FHIR terdeteksi'
            : oauth429 ? 'HTTP 429 OAuth terdeteksi'
            : crossed ? 'Ambang 200 tercapai'
            : !traffic?.available ? 'Trafik belum lengkap'
            : peak > 0 ? 'Di bawah ambang · Tanpa HTTP 429 tercatat' : 'Belum ada hit FHIR tercatat';

        const byTime = new Map([...trafficRows, ...recordsRows].map(row => [row.time, { time: row.time }]));
        for (const row of [...trafficRows, ...recordsRows]) {
            Object.assign(byTime.get(row.time), row);
        }
        const rows = [...byTime.values()].sort((left, right) => left.time - right.time).slice(-30);
        const max = Math.max(250, ...rows.map(row => Math.max(row.hits ?? 0, row.records ?? 0))) * 1.05;
        activityPlot.style.setProperty('--limit-level', `${limit / max * 100}%`);
        if (!activityPlot.contains(document.activeElement)) {
            activityPlot.replaceChildren(...rows.map(row => createMinuteColumn(row, max)));
        }

        const notes = [];
        if (!traffic?.available) notes.push('Rekap panggilan HTTP belum lengkap.');
        if (!records) notes.push('Rekap log Oracle belum tersedia.');
        if (records?.unavailable.length) notes.push(`Log belum tersedia: ${records.unavailable.join(', ')}.`);
        if (latestTraffic && latestRecords && latestTraffic.time !== latestRecords.time) notes.push('Menit terbaru kedua seri berbeda.');
        activityNote.textContent = notes.join(' ');
        activityNote.hidden = notes.length === 0;
        resizeResourceCharts();
    }

    async function refreshActivity(format) {
        if (activityPending.has(format)) return;
        activityPending.add(format);
        const url = new URL(window.location.href);
        url.search = new URLSearchParams({ format }).toString();
        url.hash = '';
        const request = new AbortController();
        const timeout = window.setTimeout(() => request.abort(), 20_000);
        try {
            const response = await fetch(url, { cache: 'no-store', signal: request.signal });
            if (!response.ok) throw new Error('Aktivitas tidak tersedia');
            activityData[format] = await response.json();
        } catch {
            activityData[format] = null;
        } finally {
            window.clearTimeout(timeout);
            activityPending.delete(format);
            renderActivity();
        }
    }

    refreshActivity('traffic');
    refreshActivity('records');
    window.setInterval(() => {
        if (!document.hidden) refreshActivity('traffic');
    }, 15_000);
    window.setInterval(() => {
        if (!document.hidden) refreshActivity('records');
    }, interval);

    const countdown = dashboard.querySelector('[data-refresh-countdown]');
    const refreshTime = countdown.querySelector('[data-refresh-time]');
    let nextRefresh = performance.now() + interval;
    const theme = getComputedStyle(dashboard);
    const chartColor = theme.getPropertyValue('--monitor-primary').trim();
    const textColor = theme.getPropertyValue('--monitor-text').trim();
    const warningColor = theme.getPropertyValue('--monitor-warning-text').trim();
    const seriesByResource = {
        ImagingStudy: [
            { name: 'Radiologi', jenis: '1', color: chartColor },
        ],
        EncounterIGD: [{ name: 'IGD', jenis: '2', color: warningColor }],
        EncounterRJ: [{ name: 'Rawat Jalan', jenis: '1', color: chartColor }],
        EncounterRI: [{ name: 'Rawat Inap', jenis: '3', color: textColor }],
        PatientMapping: [
            { name: 'Terpetakan', jenis: 'mapped', color: chartColor },
        ],
        PractitionerMapping: [
            { name: 'Terpetakan', jenis: 'mapped', color: chartColor },
        ],
    };
    const { am5, am5xy, am5themes_Animated } = window;
    const gridColor = theme.getPropertyValue('--monitor-accent').trim();

    for (const element of dashboard.querySelectorAll('[data-resource]')) {
        const status = element.querySelector('[data-status]');
        if (!am5 || !am5xy || !am5themes_Animated) {
            status.textContent = 'Aset amCharts belum dapat dimuat.';
            status.dataset.severity = 'error';
            status.hidden = false;
            continue;
        }

        const url = new URL(window.location.href);
        url.search = new URLSearchParams({ resource: element.dataset.sourceResource ?? element.dataset.resource, format: 'json' }).toString();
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
        const isMapping = ['PatientMapping', 'PractitionerMapping'].includes(panel.resource);
        const displayedTotal = isMapping ? values[0] : values.reduce((sum, value) => sum + value, 0);
        panel.totalValue.classList.toggle('d-none', !isMapping && displayedTotal === 0);
        if (isMapping) {
            panel.totalValue.textContent = `${number.format(displayedTotal)} / ${number.format(active)}`;
            panel.totalValue.title = 'Terpetakan / Total keseluruhan';
            panel.totalValue.setAttribute('aria-label', `${number.format(displayedTotal)} terpetakan dari ${number.format(active)} total keseluruhan`);
        } else {
            panel.totalValue.textContent = displayedTotal > 0 ? number.format(displayedTotal) : '';
        }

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
