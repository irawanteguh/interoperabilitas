'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'observation_rj_ttv_pernapasan',
    controller: 'PostObservation',
    action    : 'RJ_TTV_PERNAPASAN',
    intervalMs: 60_000,
});
