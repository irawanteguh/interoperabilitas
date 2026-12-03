'use strict';
const { startService } = require('./lib/service');
startService({
    endpoint  : 'servicerequestrad',
    controller: 'PostServiceRequest',
    action    : 'ServiceRequestRAD',
    nameLabel : 'Service Request RAD',
    intervalMs: 60_000,
});

