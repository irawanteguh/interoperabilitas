'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'observationrad',
    controller: 'PostObservation',
    action    : 'ObservationRAD',
    intervalMs: 60_000,
});
