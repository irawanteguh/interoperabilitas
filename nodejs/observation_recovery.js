'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint         : 'observation_recovery',
    controller       : 'PostObservationRecovery',
    action           : 'recover',
    intervalMs       : 60_000,
    intervalFromStart: true,
});
