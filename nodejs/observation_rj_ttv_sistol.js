'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'observation_rj_ttv_sistol',
    controller: 'PostObservation',
    action    : 'RJ_TTV_SISTOL',
    intervalMs: 60_000,
});
