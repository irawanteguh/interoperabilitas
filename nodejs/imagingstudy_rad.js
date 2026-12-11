'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'imagingstudyrad',
    controller: 'PostImagingStudy',
    action    : 'ImagingStudyRAD',
    intervalMs: 60_000,
});
