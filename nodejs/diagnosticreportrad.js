'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'diagnosticreportrad',
    controller: 'PostDiagnosticReport',
    action    : 'DiagnosticReportRAD',
    intervalMs: 60_000,
});
