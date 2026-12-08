'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'medicationordernonracikan',
    controller: 'PostMedication',
    action    : 'OrderNonaRacikan',
    intervalMs: 60_000,
});
