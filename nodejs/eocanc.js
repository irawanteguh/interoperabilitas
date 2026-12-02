'use strict';
const { startService } = require('./lib/service');
startService({
    endpoint  : 'eocanc',
    controller: 'GetEoc',
    action    : 'EocANC',
    nameLabel : 'GET EOC ANC',
    intervalMs: 60_000,
});

