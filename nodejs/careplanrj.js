'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'careplanrj',
    controller: 'PostCarePlan',
    action    : 'CarePlanRJ',
    intervalMs: 60_000,
});
