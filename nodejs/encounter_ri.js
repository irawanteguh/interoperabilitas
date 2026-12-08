'use strict';
const { startService } = require('./lib/service');
startService({
    endpoint  : 'encounterri',
    controller: 'PostEncounter',
    action    : 'EncounterRI',
    nameLabel : 'POST ENCOUNTER RAWAT INAP',
    intervalMs: 60_000,
});

