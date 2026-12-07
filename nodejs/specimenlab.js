'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'specimenlab',
    controller: 'PostSpecimen',
    action    : 'SpecimenLAB',
    intervalMs: 60_000,
});
