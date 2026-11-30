'use strict';

const intervalMs = 2 * 60 * 1000;
const endpoint = process.env.PATIENT_SYNC_URL || 'http://localhost/dataanalyst/interoperabilitas/public/index.php/restapi/satusehat/patient/get-patient/patient-by-nik';
const token = process.env.TOKEN?.trim();
const mode = (process.env.CI_ENVIRONMENT || 'production').toUpperCase();

if (!token) {
    console.error('Variabel TOKEN wajib diisi.');
    process.exit(1);
}

let running = false;

const timestamp = new Intl.DateTimeFormat('sv-SE', {
    dateStyle: 'short',
    timeStyle: 'medium',
    timeZone: 'Asia/Jakarta',
});
const serviceWidths = [21, 9, 15, 16];
const detailWidths = [21, 18, 16];
const colors = { found: 32, not_found: 33 };

function printRow(values, widths, color) {
    const line = values.map((value, index) => {
        const cell = String(value).replace(/[\x00-\x1f\x7f-\x9f]/g, ' ');
        return index < widths.length ? cell.padEnd(widths[index]) : cell;
    }).join('');

    console.log(process.stdout.isTTY && !process.env.NO_COLOR
        ? `\x1b[${color}m${line}\x1b[0m`
        : line);
}

async function runPatientSync() {
    if (running) {
        return;
    }

    running = true;
    if (process.stdout.isTTY) {
        console.clear();
    }

    console.log('='.repeat(80));
    printRow(['TIMESTAP', 'METHOD', 'MODE', 'CONTROLLER', 'FUNCTION'], serviceWidths, 36);
    console.log('='.repeat(80));
    printRow([
        timestamp.format(new Date()),
        'POST',
        mode,
        'GetPatient',
        'PatientByNIK()',
    ], serviceWidths, mode === 'DEVELOPMENT' ? 33 : 32);
    console.log('='.repeat(80));
    console.log('\n' + '*'.repeat(80));
    printRow(['TIMESTAMP', 'NO_IDENTITAS', 'SATUSEHAT_ID', 'MESSAGE'], detailWidths, 36);
    console.log('*'.repeat(80));

    try {
        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                Authorization: `Bearer ${token}`,
            },
            redirect: 'error',
        });

        if (!response.ok) {
            await response.body?.cancel();
            printRow([timestamp.format(new Date()), '-', '-', `Pemanggilan PatientByNIK gagal dengan HTTP ${response.status}.`], detailWidths, 31);
            return;
        }

        const report = await response.json();
        if (!Array.isArray(report?.results)) {
            throw new Error('Format hasil batch tidak valid.');
        }

        if (report.results.length === 0 && typeof report.message === 'string') {
            printRow([timestamp.format(new Date()), '-', '-', report.message], detailWidths, 33);
        }

        for (const result of report.results) {
            printRow([
                timestamp.format(new Date()),
                result.no_identitas ?? '-',
                result.satusehat_id ?? '-',
                result.message,
            ], detailWidths, colors[result.status] ?? 31);
        }
    } catch (error) {
        printRow([timestamp.format(new Date()), '-', '-', error.message], detailWidths, 31);
    } finally {
        console.log('*'.repeat(80));
        running = false;
    }
}

runPatientSync();
setInterval(runPatientSync, intervalMs);
