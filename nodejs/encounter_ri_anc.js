'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'encounterrianc',
    controller: 'PostEncounter',
    action    : 'EncounterRIANC',
    nameLabel : 'POST ENCOUNTER RAWAT INAP ANC',
    intervalMs: 60_000,
});
