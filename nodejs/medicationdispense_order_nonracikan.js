'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'medicationdispenseordernonracikan',
    controller: 'PostMedicationDispense',
    action    : 'OrderNonaRacikan',
    intervalMs: 60_000,
});
