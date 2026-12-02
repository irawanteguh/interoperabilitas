'use strict';
const { startService } = require('./lib/service');
startService({
    endpoint  : 'encounterigd',
    controller: 'PostEncounter',
    action    : 'EncounterIGD',
    nameLabel : 'POST ENCOUNTER IGD',
    intervalMs: 60_000,
});

