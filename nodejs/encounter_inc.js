'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'encounterinc',
    controller: 'PostEncounter',
    action    : 'EncounterINC',
    nameLabel : 'POST ENCOUNTER INC',
    intervalMs: 60_000,
});
