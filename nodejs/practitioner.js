'use strict';
const { startService } = require('./lib/service');
startService({
    endpoint  : 'practitioner',
    controller: 'GetPractitioner',
    action    : 'PractitionerByNIK',
    nameLabel : 'PRACTITIONER NAME',
    intervalMs: 60_000,
});

