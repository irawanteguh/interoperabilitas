'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'immunizationrj',
    controller: 'PostImmunization',
    action    : 'ImmunizationRJ',
    intervalMs: 60_000,
});
