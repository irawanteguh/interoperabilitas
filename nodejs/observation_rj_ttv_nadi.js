'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'obaservation_rj_ttv_nadi',
    controller: 'PostObservation',
    action    : 'RJ_TTV_NADI',
    intervalMs: 60_000,
});
