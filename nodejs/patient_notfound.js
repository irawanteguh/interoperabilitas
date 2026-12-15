'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'patientnotfound',
    controller: 'GetPatient',
    action    : 'PatientByNIKNotFound',
    nameLabel : 'PATIENT NAME',
    intervalMs: 60_000,
});
