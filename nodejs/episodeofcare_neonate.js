'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'eocneonate',
    controller: 'PostEoc',
    action    : 'EocNeonate',
    nameLabel : 'POST EPISODE OF CARE NEONATE',
    intervalMs: 60_000,
});
