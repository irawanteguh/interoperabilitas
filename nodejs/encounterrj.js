'use strict';
const { startService } = require('./lib/service');
startService({
    endpoint  : 'encounterrj',
    controller: 'PostEncounter',
    action    : 'EncounterRJ',
    nameLabel : 'POST ENCOUNTER RJ',
    intervalMs: 60_000,
});

