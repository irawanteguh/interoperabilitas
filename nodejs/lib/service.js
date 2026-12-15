'use strict';

const path = require('node:path');
process.loadEnvFile(path.resolve(__dirname, '..', '..', '.env'));

function startService(configuration) {
    const intervalMs = configuration.intervalMs ?? 60_000;
    const baseUrl    = process.env.SATUSEHAT_SYNC_BASE_URL?.trim();
    const token      = process.env.SATUSEHAT_TOKEN?.trim();
    const mode       = (process.env.CI_ENVIRONMENT || 'production').toUpperCase();
    const debug      = process.env.DEBUG?.trim().toLowerCase() === 'true';

    if (!baseUrl) {
        console.error('Variabel SATUSEHAT_SYNC_BASE_URL wajib diisi.');
        process.exit(1);
    }

    if (!token) {
        console.error('Variabel SATUSEHAT_TOKEN wajib diisi.');
        process.exit(1);
    }

    const jobs = [{ ...configuration, running: false, nextJobAt: null, lines: [] }];

    const timestamp = new Intl.DateTimeFormat('sv-SE', {
        dateStyle: 'short',
        timeStyle: 'medium',
        timeZone : 'Asia/Jakarta',
    });

    const colors     = { found: 32, success: 32, not_found: 33 };
    const panelWidth = Math.max(40, (process.stdout.columns || 150) - 2);

    function paint(text, color) {
        return process.stdout.isTTY && !process.env.NO_COLOR ? `\x1b[${color}m${text}\x1b[0m` : text;
    }

    function printLine(job, value) {
        const line = String(value);
        job.lines.push(line);
        if (!process.stdout.isTTY) console.log(line);
        render();
    }

    function printRow(job, values, widths, color) {
        const available = panelWidth - (values.length - 1) * 3;
        const [timestampWidth, ...detailWidths] = widths;
        const messageWidth = 12;
        const minimumDetailWidth = 3;
        const minimumDetails = detailWidths.length * minimumDetailWidth;
        const timestampSize = Math.min(timestampWidth, available - messageWidth - minimumDetails);
        const preferred = detailWidths.reduce((sum, width) => sum + width, 0);
        const scale = Math.min(1, (available - timestampSize - messageWidth - minimumDetails) / (preferred - minimumDetails));
        const sizes = [timestampSize, ...detailWidths.map(width => minimumDetailWidth + Math.floor((width - minimumDetailWidth) * scale))];

        sizes.push(Math.max(3, available - sizes.reduce((sum, width) => sum + width, 0)));
        const cells = values.map((value, index) => {
            const characters = Array.from(String(value ?? '-').replace(/[\x00-\x1f\x7f-\x9f]/g, ' '));
            const chunks = [];
            for (let offset = 0; offset < characters.length; offset += sizes[index]) {
                chunks.push(characters.slice(offset, offset + sizes[index]).join(''));
            }
            return chunks.length ? chunks : [''];
        });
        const height = Math.max(...cells.map(cell => cell.length));
        for (let row = 0; row < height; row++) {
            const line = cells.map((cell, index) =>
                (cell[row] ?? '').padEnd(sizes[index])
            ).join(' │ ');
            printLine(job, paint(line, color));
        }
    }

    function printServiceHeader(job, method, controller, action) {
        const color = mode === 'DEVELOPMENT' ? 33 : 32;
        printLine(job, paint('╭' + '─'.repeat(panelWidth - 2) + '╮', 90));
        printLine(job, paint('  SATUSEHAT  /  ' + controller, '1;36') + '   ' + paint(mode, color));
        printLine(job, paint(`  ${method}  ${action}   │   NEXT JOB  ${nextJobLabel(job)}`, 37));
        printLine(job, paint('  Mulai ' + timestamp.format(new Date()) + ' WIB   ·   Interval ' + intervalMs / 1000 + ' detik', 90));
        printLine(job, paint('╰' + '─'.repeat(panelWidth - 2) + '╯', 90));
    }

    function nextJobLabel(job) {
        if (job.running) return 'RUNNING';
        const seconds = Math.max(0, Math.ceil((job.nextJobAt - Date.now()) / 1000));
        const minutesLeft = String(Math.floor(seconds / 60)).padStart(2, '0');
        const secondsLeft = String(seconds % 60).padStart(2, '0');
        return `${timestamp.format(new Date(job.nextJobAt))} / ${minutesLeft}:${secondsLeft}`;
    }

    async function runJob(job) {
        if (job.running) return;

        const startedAt = performance.now();
        job.running = true;
        job.retryDelayMs = 0;
        job.lines   = [];
        
        try {
            await callService(job);
        } finally {
            job.running = false;
            const elapsedMs = performance.now() - startedAt;
            const intervalDelayMs = job.intervalFromStart ? Math.max(0, intervalMs - elapsedMs) : intervalMs;
            const delayMs = Math.ceil(Math.max(intervalDelayMs, job.retryDelayMs));
            job.nextJobAt = Date.now() + delayMs;
            render();
            setTimeout(() => runJob(job), delayMs);
        }
    }

    async function callService(job) {
        const { endpoint, controller, action, nameLabel } = job;
        const isPerson = controller === 'GetPatient' || controller === 'PostPatient' || endpoint === 'practitioner';
        const isEoc = controller === 'GetEoc';
        const widths = isPerson ? [19, 16, 24, 16, 16] : [19, 16, 24, 36];
        function printDetail(result, color) {
            const values = isPerson
                ? [timestamp.format(new Date()), result.no_identitas ?? result.NO_KTP ?? '-',
                    result.patient_name || '-',
                    result.satusehat_id ?? '-', result.status ?? '-', result.message]
                : [timestamp.format(new Date()), (isEoc ? result.ihs_id ?? result.episode_id : result.episode_id ?? result.EPISODE_ID) ?? '-',
                    result.resource_type ?? result.RESOURCE_TYPE ?? '-',
                    result.satusehat_id ?? result.SATUSEHAT_ID ?? '-', result.message];
            printRow(job, values, widths, color);
        }
        const url = baseUrl.replace(/\/+$/, '') + '/' + endpoint.replace(/^\/+/, '');
        
        printServiceHeader(job, 'POST', controller, action + '()');
        printLine(job, '');
        printRow(job, isPerson ? ['TIMESTAMP', 'NO IDENTITAS', nameLabel, 'SATUSEHAT ID', 'STATUS', 'MESSAGE'] : ['TIMESTAMP', isEoc ? 'IHS ID' : 'EPISODE ID', 'RESOURCE TYPE', 'RESOURCE ID', 'MESSAGE'], widths, 36);
        printLine(job, paint('─'.repeat(panelWidth), 90));

        try {
            const response = await fetch(url, {
                method  : 'POST',
                headers : {Accept: 'application/json',Authorization: `Bearer ${token}`,},
                redirect: 'error',
            });
            const retryAfter = response.headers.get('Retry-After');
            if (retryAfter) {
                const retryMs = /^\d+$/.test(retryAfter)
                    ? Number(retryAfter) * 1000
                    : Date.parse(retryAfter) - Date.now();
                if (Number.isFinite(retryMs) && retryMs > 0) {
                    job.retryDelayMs = Math.max(intervalMs, Math.min(retryMs, 2_147_483_647));
                }
            }

            if (!response.ok) {
                await response.body?.cancel();
                printDetail({ status: 'HTTP ' + response.status, message: `Pemanggilan ${action} gagal dengan HTTP ${response.status}.` }, 31);
                return;
            }

            const report = await response.json();
            if (debug) {
                printLine(job, JSON.stringify(report, null, 2));
                return;
            }

            if (!Array.isArray(report?.results)) {
                throw new Error('Format hasil batch tidak valid.');
            }

            if (report.results.length === 0 && typeof report.message === 'string') {
                printDetail({ message: report.message }, 33);
            }

            for (const result of report.results) {
                const status = String(result.status ?? '');
                const color = /^2\d{2}(?:\s|$)/.test(status)
                    ? 32
                    : colors[status.toLowerCase().replace(/ /g, '_')] ?? 31;
                printDetail(result, color);
            }
        } catch (error) {
            printDetail({ status: 'ERROR', message: error.message }, 31);
        } finally {
            printLine(job, paint('─'.repeat(panelWidth), 90));
            printLine(job, '');
        }
    }

    function render() {
        if (!process.stdout.isTTY) {
            return;
        }

        const lines = jobs.flatMap(job => job.lines.map(line =>
            line.includes(job.action + '()')
                ? line.replace(/RUNNING|\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2} \/ \d+:\d{2}/, nextJobLabel(job))
                : line
        ));

        process.stdout.write('\x1b[3J\x1b[H\x1b[2J' + lines.join('\n') + '\n');
    }
    for (const job of jobs) {
        runJob(job);
    }

    setInterval(render, 1000);


}
module.exports = { startService };


