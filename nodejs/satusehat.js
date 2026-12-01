'use strict';

const path = require('node:path');
process.loadEnvFile(path.resolve(__dirname, '..', '.env'));

const intervalMs = 1 * 60 * 1000;
const baseUrl    = process.env.SATUSEHAT_SYNC_BASE_URL || 'http://localhost/dataanalyst/interoperabilitas/public/index.php/restapi/satusehat/';
const token      = process.env.SATUSEHAT_TOKEN?.trim();
const mode       = (process.env.CI_ENVIRONMENT || 'production').toUpperCase();
const debug      = process.env.DEBUG?.trim().toLowerCase() === 'true';

if (!token) {
    console.error('Variabel SATUSEHAT_TOKEN wajib diisi.');
    process.exit(1);
}

const jobs = [
    // { endpoint: 'patient', controller: 'GetPatient', action: 'PatientByNIK', nameLabel: 'PATIENT NAME' },
    // { endpoint: 'practitioner', controller: 'GetPractitioner', action: 'PractitionerByNIK', nameLabel: 'PRACTITIONER NAME' },
    { endpoint: 'encounterrj', controller: 'PostEncounter', action: 'EncounterRJ', nameLabel: 'POST ENCOUNTER' },
].map(job => ({ ...job, running: false, nextJobAt: null, lines: [] }));

const timestamp = new Intl.DateTimeFormat('sv-SE', {
    dateStyle: 'short',
    timeStyle: 'medium',
    timeZone : 'Asia/Jakarta',
});

const serviceWidths = [21, 9, 15, 20, 24];
const detailWidths  = [21, 18, 30, 16, 20];
const colors        = { found: 32, success: 32, not_found: 33 };

function printLine(job, value) {
    const line = String(value);
    job.lines.push(line);
    if (!process.stdout.isTTY) console.log(line);
    render();
}

function printRow(job, values, widths, color) {
    const line = values.map((value, index) => {const cell = String(value).replace(/[\x00-\x1f\x7f-\x9f]/g, ' '); return index < widths.length ? cell.padEnd(widths[index]) : cell;}).join('');
    printLine(job, process.stdout.isTTY && !process.env.NO_COLOR ? `\x1b[${color}m${line}\x1b[0m` : line);
}

function printServiceHeader(job, method, controller, action) {
    const border = '='.repeat(150);
    const color = mode === 'DEVELOPMENT' ? 33 : 32;

    printLine(job, border);
    printRow(job, ['TIMESTAMP', 'METHOD', 'MODE', 'CONTROLLER', 'FUNCTION', 'NEXT JOB / COUNTDOWN'], serviceWidths, 36);
    printLine(job, border);
    printRow(job, [timestamp.format(new Date()), method, mode, controller, action, nextJobLabel(job)], serviceWidths, color);
    printLine(job, border);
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
    
    job.running = true;
    job.lines   = [];
    
    try {
        await callService(job);
    } finally {
        job.running = false;
        job.nextJobAt = Date.now() + intervalMs;
        render();
        setTimeout(() => runJob(job), intervalMs);
    }
}

async function callService(job) {
    const { endpoint, controller, action, nameLabel } = job;
    const isPerson = endpoint === 'patient' || endpoint === 'practitioner';
    const widths = isPerson ? detailWidths : [21, 18, 30, 38];
    function printDetail(result, color) {
        const values = isPerson
            ? [timestamp.format(new Date()), result.no_identitas ?? result.NO_KTP ?? '-',
                (result.patient_name || '-').slice(0, widths[2] - 1),
                result.satusehat_id ?? '-', result.status ?? '-', result.message]
            : [timestamp.format(new Date()), result.episode_id ?? result.EPISODE_ID ?? '-',
                result.resource_type ?? result.RESOURCE_TYPE ?? '-',
                result.satusehat_id ?? result.SATUSEHAT_ID ?? '-', result.message];
        printRow(job, values, widths, color);
    }
    const url = baseUrl.replace(/\/+$/, '') + '/' + endpoint.replace(/^\/+/, '');
    
    printServiceHeader(job, 'POST', controller, action + '()');
    printLine(job, '\n' + '*'.repeat(150));
    printRow(job, isPerson ? ['TIMESTAMP', 'NO IDENTITAS', nameLabel, 'SATUSEHAT ID', 'STATUS', 'MESSAGE'] : ['TIMESTAMP', 'EPISODE ID', 'RESOURCE TYPE', 'RESOURCE ID', 'MESSAGE'], widths, 36);
    printLine(job, '*'.repeat(150));

    try {
        const response = await fetch(url, {
            method  : 'POST',
            headers : {Accept: 'application/json',Authorization: `Bearer ${token}`,},
            redirect: 'error',
        });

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
        printLine(job, '*'.repeat(150));
        const separator = '/'.repeat(150);
        printLine(job, process.stdout.isTTY && !process.env.NO_COLOR ? `\x1b[31m${separator}\x1b[0m` : separator);
        printLine(job, '');
    }
}

function render() {
    const lines = jobs.flatMap(job => job.lines.map(line =>
        line.includes(job.action + '()') ? line.replace(/RUNNING|\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2} \/ \d+:\d{2}/, nextJobLabel(job)) : line
    ));
    
    if (process.stdout.isTTY) {
        console.clear();
        process.stdout.write(lines.join('\n') + '\n');
    }
}

for (const job of jobs) {
    runJob(job);
}

setInterval(render, 1000);
