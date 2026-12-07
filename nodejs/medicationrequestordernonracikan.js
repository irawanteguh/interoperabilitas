'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'medicationrequestordernonracikan',
    controller: 'PostMedicationRequest',
    action    : 'OrderNonaRacikan',
    intervalMs: 60_000,
});
