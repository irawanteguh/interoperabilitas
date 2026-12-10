'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'episodeofcareanc',
    controller: 'PostEoc',
    action    : 'EocANC',
    nameLabel : 'POST EPISODEOFCARE ANC',
    intervalMs: 60_000,
});
