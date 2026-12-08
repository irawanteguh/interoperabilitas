'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint         : 'condition_recovery',
    controller       : 'PostConditionRecovery',
    action           : 'recover',
    intervalMs       : 60_000,
    intervalFromStart: true,
});
