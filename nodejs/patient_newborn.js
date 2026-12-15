'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'patientnewborn',
    controller: 'PostPatient',
    action    : 'PatientNewborn',
    nameLabel : 'PATIENT NAME',
    intervalMs: 60_000,
});
