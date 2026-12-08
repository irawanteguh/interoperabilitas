'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'observation_rj_ttv_diastol',
    controller: 'PostObservation',
    action    : 'RJ_TTV_DIASTOL',
    intervalMs: 60_000,
});
