'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'observation_rj_ttv_suhu',
    controller: 'PostObservation',
    action    : 'RJ_TTV_SUHU',
    intervalMs: 60_000,
});
