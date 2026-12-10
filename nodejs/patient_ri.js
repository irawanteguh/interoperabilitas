'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'patientri',
    controller: 'GetPatient',
    action    : 'PatientByNIKRI',
    nameLabel : 'PATIENT NAME',
    intervalMs: 60_000,
});
