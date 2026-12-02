'use strict';
const { startService } = require('./lib/service');
startService({
    endpoint  : 'patient',
    controller: 'GetPatient',
    action    : 'PatientByNIK',
    nameLabel : 'PATIENT NAME',
    intervalMs: 60_000,
});

