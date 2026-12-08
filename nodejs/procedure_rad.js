'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'procedurerad',
    controller: 'PostProcedure',
    action    : 'ProcedureRAD',
    nameLabel : 'PROCEDURE RAD',
    intervalMs: 60_000,
});
