'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'servicerequestlab',
    controller: 'PostServiceRequest',
    action    : 'ServiceRequestLAB',
    intervalMs: 60_000,
});
