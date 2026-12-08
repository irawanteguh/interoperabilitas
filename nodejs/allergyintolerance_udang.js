'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'allergyintoleranceudang',
    controller: 'PostAllergyIntolerance',
    action    : 'AllergyIntoleranceUdang',
    intervalMs: 60_000,
});
